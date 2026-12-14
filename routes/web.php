<?php

use App\Mail\ContactConfirmation;
use App\Mail\ContactMessage;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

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

$articles = collect(config('site.articles'))
    ->sortByDesc(fn (array $article): int => Carbon::createFromLocaleFormat('d M Y', 'id', $article['date'])->timestamp)
    ->all();

Route::view('/journal', 'journal.index', [
    'articles' => $articles,
])->name('journal.index');

foreach ($articles as $slug => $article) {
    Route::view("/journal/{$slug}", 'journal.show', [
        'article' => $article,
        'articles' => $articles,
    ])->name("journal.{$slug}");
}

Route::post('/kontak', function (Request $request) {
    $textFields = ['source', 'name', 'email', 'company', 'service', 'message'];

    $request->merge(
        collect($request->only($textFields))
            ->map(fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value)
            ->all()
    );

    $validator = Validator::make($request->all(), [
        'source' => ['nullable', 'string', 'in:contact,home'],
        'name' => ['required', 'string', 'max:80'],
        'email' => ['required', 'email', 'max:120'],
        'company' => ['nullable', 'string', 'max:100'],
        'service' => ['required', 'string', 'max:60'],
        'message' => ['required', 'string', 'min:20', 'max:3000'],
        'g-recaptcha-response' => [new Recaptcha],
    ]);

    $redirect = $request->input('source') === 'home'
        ? redirect()->route('home')->withFragment('bedah-masalah')
        : redirect()->route('contact');

    if ($validator->fails()) {
        if ($request->expectsJson()) {
            throw new ValidationException($validator);
        }

        return $redirect
            ->withErrors($validator)
            ->withInput();
    }

    $validated = $validator->validated();

    unset($validated['source'], $validated['g-recaptcha-response']);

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

    return $redirect->with('contact_status', 'Pesan Anda sudah saya terima. Saya akan membalas dalam 1–2 hari kerja.');
})->name('contact.send');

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
        ])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->withoutMiddleware(['web'])->name('sitemap');

Route::get('/robots.txt', function () {
    $content = "User-agent: *\n"
        ."Allow: /\n\n"
        .'Sitemap: '.rtrim(config('site.website'), '/')."/sitemap.xml\n";

    return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->withoutMiddleware(['web'])->name('robots');
