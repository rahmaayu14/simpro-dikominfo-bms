<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('mahasiswa.dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('projects', function () {
        return view('admin.projects.index');
    })->name('projects.index');

    Route::get('projects/create', function () {
        return view('admin.projects.create');
    })->name('projects.create');

    Route::get('projects/{id}', function ($id) {
        return view('admin.projects.show', compact('id'));
    })->name('projects.show');

    Route::get('projects/{id}/edit', function ($id) {
        return view('admin.projects.edit', compact('id'));
    })->name('projects.edit');

    Route::get('registrations', function () {
        return view('admin.registrations.index');
    })->name('registrations.index');

    Route::get('registrations/{id}', function ($id) {
        return view('admin.registrations.show', compact('id'));
    })->name('registrations.show');

    Route::get('chatbots', function () {
        return view('admin.chatbots.index');
    })->name('chatbots.index');

    Route::get('proposals', function () {
        return view('admin.proposals.index');
    })->name('proposals.index');

    Route::get('announcements', function () {
        return view('admin.announcements.index');
    })->name('announcements.index');

    Route::get('mahasiswa', function () {
        return view('admin.mahasiswa.index');
    })->name('mahasiswa.index');
});


Route::middleware(['auth', 'verified', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('dashboard', function () {
        return view('mahasiswa.dashboard');
    })->name('dashboard');

    Route::get('projects', function () {
        return view('mahasiswa.projects.index');
    })->name('projects.index');

    Route::get('projects/{slug}', function ($slug) {
        return view('mahasiswa.projects.show', compact('slug'));
    })->name('projects.show');

    Route::get('my-projects', function () {
        return view('mahasiswa.projects.my');
    })->name('projects.my');

    Route::get('proposals/create', function () {
        return view('mahasiswa.proposals.create');
    })->name('proposals.create');
});


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('certificate/{id}', [\App\Http\Controllers\CertificateController::class, 'show'])->name('certificate.show');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');


    Route::redirect('settings/appearance', 'settings/profile')->name('appearance.edit');
});
