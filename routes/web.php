<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

Route::view('/', 'home')->name('home');
Route::view('/tentang', 'about')->name('about');
Route::view('/proses', 'process')->name('process');
Route::view('/kontak', 'contact')->name('contact');
Route::view('/privasi', 'privacy')->name('privacy');

Route::view('/layanan', 'services.index')->name('services.index');
Route::view('/layanan/website', 'services.web')->name('services.web');
Route::view('/layanan/aplikasi-mobile', 'services.mobile')->name('services.mobile');
Route::view('/layanan/sistem-kustom', 'services.system')->name('services.system');

Route::view('/karya', 'work.index', [
    'projects' => config('site.projects'),
])->name('work.index');

$projects = config('site.projects');

foreach ($projects as $slug => $project) {
    Route::view("/karya/{$slug}", 'work.show', [
        'project' => $project,
        'projects' => $projects,
    ])->name("work.{$slug}");
}

Route::view('/journal', 'journal.index', [
    'articles' => config('site.articles'),
])->name('journal.index');

$articles = config('site.articles');

foreach ($articles as $slug => $article) {
    Route::view("/journal/{$slug}", 'journal.show', [
        'article' => $article,
        'articles' => $articles,
    ])->name("journal.{$slug}");
}

Route::post('/kontak', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:80'],
        'email' => ['required', 'email', 'max:120'],
        'company' => ['nullable', 'string', 'max:100'],
        'service' => ['required', 'string', 'max:60'],
        'message' => ['required', 'string', 'min:20', 'max:3000'],
    ]);

    Log::info('Pesan kontak LiniDepan', $validated);

    return redirect()
        ->route('contact')
        ->with('contact_status', 'Pesan Anda sudah kami terima. Kami akan membalas dalam 1–2 hari kerja.');
})->name('contact.send');

Route::post('/bedah-masalah', function (Request $request) {
    $validator = Validator::make($request->all(), [
        'name' => ['required', 'string', 'max:100'],
        'company' => ['required', 'string', 'max:120'],
        'problem' => ['required', 'string', 'min:20', 'max:3000'],
    ]);

    if ($validator->fails()) {
        return redirect()
            ->route('home')
            ->withFragment('bedah-masalah')
            ->withErrors($validator)
            ->withInput();
    }

    Log::info('Lead magnet FDE LiniDepan', $validator->validated());

    return redirect()
        ->route('home')
        ->withFragment('bedah-masalah')
        ->with('lead_status', 'Kami akan menghubungi Anda dalam 1–2 hari kerja untuk mendiskusikan langkah berikutnya.');
})->name('lead.send');

Route::get('/sitemap.xml', function () {
    $urls = [
        route('home'),
        route('about'),
        route('process'),
        route('contact'),
        route('privacy'),
        route('services.index'),
        route('services.web'),
        route('services.mobile'),
        route('services.system'),
        route('work.index'),
        route('journal.index'),
    ];

    foreach (array_keys(config('site.projects')) as $slug) {
        $urls[] = route('work.'.$slug);
    }

    foreach (array_keys(config('site.articles')) as $slug) {
        $urls[] = route('journal.'.$slug);
    }

    return response()
        ->view('sitemap', [
            'urls' => array_values(array_unique($urls)),
            'lastmod' => now()->toDateString(),
        ])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::get('/robots.txt', function () {
    $content = "User-agent: *\n"
        ."Allow: /\n"
        ."Disallow: /bedah-masalah\n\n"
        .'Sitemap: '.route('sitemap')."\n";

    return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');
