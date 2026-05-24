<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CaptchaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/captcha', [CaptchaController::class, 'generate'])->name('captcha');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/bia/inovasi', [App\Http\Controllers\InovasiController::class, 'index'])
    ->name('inovasi')
    ->middleware('auth');

Route::get('/bia/pendaftaran-inovasi', [App\Http\Controllers\InovasiController::class, 'create'])
    ->name('pendaftaran-inovasi')
    ->middleware('auth');

Route::post('/bia/pendaftaran-inovasi', [App\Http\Controllers\InovasiController::class, 'store'])
    ->name('pendaftaran-inovasi.store')
    ->middleware('auth');

Route::post('/bia/inovasi/{id}/approve', [App\Http\Controllers\InovasiController::class, 'approve'])
    ->name('inovasi.approve')
    ->middleware('auth');

Route::post('/bia/inovasi/{id}/reject', [App\Http\Controllers\InovasiController::class, 'reject'])
    ->name('inovasi.reject')
    ->middleware('auth');

Route::delete('/bia/inovasi/{id}', [App\Http\Controllers\InovasiController::class, 'destroy'])
    ->name('inovasi.destroy')
    ->middleware('auth');

Route::get('/bia/administrasi', [App\Http\Controllers\AdministrasiController::class, 'index'])
    ->name('administrasi')
    ->middleware('auth');

Route::get('/bia/notifikasi', function () {
    return view('notifikasi');
})->name('notifikasi')->middleware('auth');

Route::get('/bia/profile', function () {
    return view('profile');
})->name('profile')->middleware('auth');

Route::get('/bia/bidang-lomba', [App\Http\Controllers\BidangLombaController::class, 'index'])
    ->name('bidang-lomba')
    ->middleware('auth');

Route::post('/bia/bidang-lomba', [App\Http\Controllers\BidangLombaController::class, 'store'])
    ->name('bidang-lomba.store')
    ->middleware('auth');

Route::delete('/bia/bidang-lomba/{id}', [App\Http\Controllers\BidangLombaController::class, 'destroy'])
    ->name('bidang-lomba.destroy')
    ->middleware('auth');

Route::get('/bia/kategori', [App\Http\Controllers\KategoriController::class, 'index'])
    ->name('kategori')
    ->middleware('auth');

Route::post('/bia/kategori', [App\Http\Controllers\KategoriController::class, 'store'])
    ->name('kategori.store')
    ->middleware('auth');

Route::delete('/bia/kategori/{id}', [App\Http\Controllers\KategoriController::class, 'destroy'])
    ->name('kategori.destroy')
    ->middleware('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/how-we-work/{step}', function (string $step) {
    $steps = [
        'tentang-bia' => [
            'number' => '01',
            'icon' => 'bi-clipboard-data',
            'title' => 'Tentang BIA',
            'summary' => 'Aenean vulputate eleifend tellus. Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim.',
            'description' => 'Aenean vulputate eleifend tellus. Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Aliquam lorem ante, dapibus in, viverra quis, feugiat a, tellus.',
            'highlights' => [
                'Requirements gathering',
                'Timeline & milestones',
                'Budget estimation'
            ]
        ],
        'maksud-tujuan' => [
            'number' => '02',
            'icon' => 'bi-bullseye',
            'title' => 'Maksud & Tujuan',
            'summary' => 'Donec vitae sapien ut libero venenatis faucibus. Nullam quis ante. Etiam sit amet orci eget eros faucibus.',
            'description' => 'Donec vitae sapien ut libero venenatis faucibus. Nullam quis ante. Etiam sit amet orci eget eros faucibus. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes.',
            'highlights' => [
                'Implementation & coding',
                'Version control',
                'Regular updates'
            ]
        ],
        'manfaat-bia' => [
            'number' => '03',
            'icon' => 'bi-award',
            'title' => 'Manfaat BIA',
            'summary' => 'Phasellus ullamcorper ipsum rutrum nunc. Nunc nonummy metus. Vestibulum volutpat pretium libero.',
            'description' => 'Phasellus ullamcorper ipsum rutrum nunc. Nunc nonummy metus. Vestibulum volutpat pretium libero. Cras id dui. Aenean ut eros et nisl sagittis vestibulum.',
            'highlights' => [
                'Functional testing',
                'Performance checks',
                'Bug fixing & validation'
            ]
        ],
        'dasar-hukum' => [
            'number' => '04',
            'icon' => 'bi-hammer',
            'title' => 'Dasar Hukum',
            'summary' => 'Nam quam nunc, blandit vel, luctus pulvinar, hendrerit id, lorem. Maecenas nec odio et ante tincidunt.',
            'description' => 'Nam quam nunc, blandit vel, luctus pulvinar, hendrerit id, lorem. Maecenas nec odio et ante tincidunt tempus. Donec vitae sapien ut libero venenatis faucibus.',
            'highlights' => [
                'Deployment',
                'Monitoring',
                'Ongoing support'
            ]
        ],
    ];

    abort_unless(array_key_exists($step, $steps), 404);

    return view('about-detail', [
        'step' => $steps[$step],
        'slug' => $step,
    ]);
})->name('how-we-work.details');

require __DIR__.'/auth.php';
