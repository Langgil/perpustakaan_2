    <?php


    use App\Http\Controllers\Auth\LoginController;
    use App\Http\Controllers\Auth\RegisterController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\BukuController;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\PinjamController;
    use App\Http\Controllers\PengembalianController;
    use Illuminate\Support\Facades\Route;

    /*
|--------------------------------------------------------------------------
| GUEST (BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/', [BukuController::class, 'home'])->name('home');
Route::get('/katalog-buku', [BukuController::class, 'katalog'])->name('buku.katalog');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

    // ========================================================
    // 🔹 ANGGOTA
    // ================================================x========
    Route::middleware(['auth', 'role:anggota,superadmin'])->group(function () {
        Route::get('/riwayat', [PinjamController::class, 'riwayat'])->name('riwayat');
    });
/*
|--------------------------------------------------------------------------
| ADMIN & SUPERADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {

    Route::get('/buku/{id}', [BukuController::class, 'show']);

    // PINJAM
    Route::get('/pinjam', [PinjamController::class, 'index'])->name('pinjam.index');
    Route::post('/pinjam', [PinjamController::class, 'store'])->name('pinjam.store');
    Route::get('/pinjam/{pinjam}/edit', [PinjamController::class, 'edit'])->name('pinjam.edit');
    Route::put('/pinjam/{pinjam}', [PinjamController::class, 'update'])->name('pinjam.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // PENGEMBALIAN
    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/pilih/{id}', [PengembalianController::class, 'pilih'])->name('pengembalian.pilih');
    Route::post('/pengembalian/store', [PengembalianController::class, 'store'])->name('pengembalian.store');
     // CETAK RIWAYAT
    Route::get('/pengembalian/riwayat/pdf', [PengembalianController::class, 'cetakRiwayat'])
        ->name('pengembalian.cetak');
});

/*
|--------------------------------------------------------------------------
| SUPERADMIN SAJA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:superadmin'])->group(function () {

    // HAPUS PINJAM
    Route::delete('/pinjam/{pinjam}', [PinjamController::class, 'destroy'])->name('pinjam.destroy');

    // BUKU
    Route::resource('buku', BukuController::class);
    Route::post('/buku/import', [BukuController::class, 'import'])->name('buku.import');

    // USER
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // CETAK RIWAYAT
    Route::get('/pengembalian/riwayat/pdf', [PengembalianController::class, 'cetakRiwayat'])
        ->name('pengembalian.cetak');
});

/*
|--------------------------------------------------------------------------
| API
|--------------------------------------------------------------------------
*/
Route::get('/api/pinjaman-kuota/{id}', function ($id) {
    $aktif = \App\Models\Pinjam::where('user_id', $id)
        ->where('status', 'pinjam')
        ->count();

    return response()->json(['sisa' => 3 - $aktif]);
});



Route::post('/buku/import', [BukuController::class, 'import'])->name('buku.import');
Route::get('/katalog-buku', [BukuController::class, 'katalog'])->name('buku.katalog');
Route::get('/', [BukuController::class, 'home'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');