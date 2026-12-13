<?php

use App\Http\Controllers\OssController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

// Public routes (portfolio)
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

// Studio — the architect redesign (isolated from the legacy portfolio).
Route::prefix('studio')->group(function () {
    Route::get('/', function () {
        return Inertia::render('Studio/Index');
    })->name('studio.index');
});

// Route::get('/dev', function () {
//     return Inertia::render('Dev/Index');
// })->name('dev');

Route::prefix('dev')->group(function () {
    Route::get('/', function () {
        return Inertia::render('Dev/Index');
    })->name('dev.index');

    Route::get('/showcase', function () {
        return Inertia::render('Dev/Showcase');
    })->name('dev.showcase');
});

if (! app()->isProduction()) {
    Route::get('/dev/snippets', function () {
        return Inertia::render('Dev/Snippets');
    })->name('dev.snippets');
}

Route::prefix('oss')->group(function () {
    Route::get('/', [OssController::class, 'index'])->name('oss.index');
    Route::get('/{package}', [OssController::class, 'show'])->name('oss.show');
});

Route::prefix('talks')->group(function () {
    // Route::get('/', function () {
    //     return Inertia::render('talks/Index', [
    //         'talks' => [
    //             [
    //                 'slug' => 'views-are-great',
    //                 'title' => 'Views Are Great',
    //                 'description' => 'Database views, Eloquent, and laravel-rome',
    //             ],
    //             [
    //                 'slug' => 'wordpress-jeopardized',
    //                 'title' => 'WordPress Jeopardized My Laravel App',
    //                 'description' => 'Infrastructure resilience through visibility — a true story.',
    //             ],
    //         ],
    //     ]);
    // })->name('talks.index');

    // Route::get('/views-are-great', function () {
    //     return Inertia::render('talks/deck/views-are-great/Index', [
    //         'surveyUrl' => config('services.talks.survey_url'),
    //     ])->rootView('talks');
    // })->name('talks.views-are-great');

    // Route::get('/wordpress-jeopardized', function () {
    //     return Inertia::render('talks/deck/wordpress-jeopardized/Index')->rootView('talks');
    // })->name('talks.wordpress-jeopardized');
    require __DIR__.'/talks.php';
});

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

Route::get('/privacy', function () {
    return Inertia::render('Privacy');
})->name('privacy');

Route::get('/rickroll', function () {
    return Inertia::render('Rickroll');
})->name('rickroll');

// Admin routes (protected)
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/', function () {
        return Inertia::render('Admin/Dashboard');
    })->name('admin.dashboard');

    // Availability management will be added in Phase 3
    // Route::get('/availability', [AvailabilityController::class, 'index'])->name('admin.availability');
});

// Legacy dashboard route - redirect to admin
Route::get('dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
