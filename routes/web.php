<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemPenjualanController;
use App\Http\Controllers\JenisProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// --- GUEST ROUTES ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/auth', [AuthController::class, 'auth'])->name('auth');
});

// --- AUTHENTICATED ROUTES ---
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Tentang Aplikasi
    Route::get('/tentang', function () {
        return view('tentang');
    })->name('tentang');

    // Profile
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    // Edit Profile
    Route::get('/profile/edit', function () {
        return view('profile-edit');
    })->name('profile.edit');

    // Update Profile
    Route::post('/profile/edit', function (Request $request) {

        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;

        // Jika password diisi, ubah password
        if ($request->filled('password')) {

            $request->validate([
                'password' => 'required|min:8|confirmed',
            ]);

            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Profile berhasil diperbarui.');

    })->name('profile.update');

    // Update Foto Profile
    Route::put('/profile/photo', function (Request $request) {

        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        // Hapus foto lama jika ada
        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');

        $user->photo = $path;
        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Foto profile berhasil diperbarui.');

    })->name('profile.photo.update');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // --- KHUSUS ADMIN ---
    Route::middleware('role:Admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Kelola Users
            Route::get('/users', [UserController::class, 'index'])
                ->name('users.index');

            Route::get('/users/create', [UserController::class, 'create'])
                ->name('users.create');

            Route::post('/users/store', [UserController::class, 'store'])
                ->name('users.store');

            Route::get('/users/edit/{user}', [UserController::class, 'edit'])
                ->name('users.edit');

            Route::put('/users/update/{user}', [UserController::class, 'update'])
                ->name('users.update');

            Route::delete('/users/destroy/{user}', [UserController::class, 'destroy'])
                ->name('users.destroy');

            // Kelola Jenis Produk
            Route::resource('jenis_produk', JenisProdukController::class);
        });


    // --- ADMIN & KASIR ---
    Route::middleware(['role:Admin,Kasir'])->group(function () {

        Route::resource('produk', ProdukController::class);

        Route::resource('penjualan', PenjualanController::class);

        Route::resource('itempenjualan', ItemPenjualanController::class);
    });
});