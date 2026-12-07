<?php

use App\Mail\ContactConfirmation;
use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
Route::view('/layanan/ai-workflow', 'services.ai')->name('services.ai');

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

    Log::info('Pesan kontak Linidepan', $validated);

    Mail::to(config('site.email'))->send(new ContactMessage($validated));

    try {
        Mail::to($validated['email'])->send(new ContactConfirmation($validated));
    } catch (Throwable $e) {
        Log::warning('Gagal mengirim email konfirmasi kontak', [
            'email' => $validated['email'],
            'error' => $e->getMessage(),
        ]);
    }

    return redirect()
        ->route('contact')
        ->with('contact_status', 'Pesan Anda sudah saya terima. Saya akan membalas dalam 1–2 hari kerja.');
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

    Log::info('Lead magnet Linidepan', $validator->validated());

    return redirect()
        ->route('home')
        ->withFragment('bedah-masalah')
        ->with('lead_status', 'Saya akan menghubungi Anda dalam 1–2 hari kerja untuk mendiskusikan langkah berikutnya.');
})->name('lead.send');

Route::get('/sitemap.xml', function () {
    $siteUrl = rtrim(config('site.website'), '/');

    $paths = [
        route('home', absolute: false),
        route('about', absolute: false),
        route('process', absolute: false),
        route('contact', absolute: false),
        route('privacy', absolute: false),
        route('services.index', absolute: false),
        route('services.web', absolute: false),
        route('services.mobile', absolute: false),
        route('services.system', absolute: false),
        route('services.ai', absolute: false),
        route('work.index', absolute: false),
        route('journal.index', absolute: false),
    ];

    foreach (array_keys(config('site.projects')) as $slug) {
        $paths[] = route('work.'.$slug, absolute: false);
    }

    foreach (array_keys(config('site.articles')) as $slug) {
        $paths[] = route('journal.'.$slug, absolute: false);
    }

    $urls = array_map(
        fn (string $path): string => $siteUrl.'/'.ltrim($path, '/'),
        array_values(array_unique($paths))
    );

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
        .'Sitemap: '.rtrim(config('site.website'), '/')."/sitemap.xml\n";

    return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');
