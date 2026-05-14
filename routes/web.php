<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicineController;
use App\Models\medicine;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/medicines', [MedicineController::class, 'index'])
        ->name('medicines.index');

    Route::post('/medicines/store', [MedicineController::class, 'store'])
        ->name('medicines.store');

    Route::put('/medicines/update/{id}', [MedicineController::class, 'update'])
        ->name('medicines.update');

    Route::delete('/medicines/delete/{id}', [MedicineController::class, 'destroy'])
        ->name('medicines.destroy');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/reports', function () {

        $query = Medicine::query();

        if(request('category')) {
            $query->where('category', request('category'));
        }

        if(request('availability')) {
            $query->where('availability', request('availability'));
        }

        $medicines = $query->latest()->get();

        return view('reports', compact('medicines'));

    })->name('reports.index');

    Route::get('/reports/pdf', function () {

        $query = Medicine::query();

        if(request('category')) {
            $query->where('category', request('category'));
        }

        if(request('availability')) {
            $query->where('availability', request('availability'));
        }

        $medicines = $query->latest()->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'reports_pdf',
            compact('medicines')
        );

        return $pdf->download('medicine_reports.pdf');

    })->name('reports.pdf');

});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';