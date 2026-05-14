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

    Route::put('/medicines/update/{medicine}', [MedicineController::class, 'update'])
        ->name('medicines.update');

    Route::delete('/medicines/delete/{medicine}', [MedicineController::class, 'destroy'])
        ->name('medicines.destroy');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/reports', function () {

        $query = Medicine::query();

        // FILTER BY CATEGORY
        if (request('category')) {
            $query->where('category', request('category'));
        }

        // FILTER BY STATUS
        if (request('status')) {
            $query->where('status', request('status'));
        }

        $medicines = $query->latest()->get();

        return view('reports', compact('medicines'));

    })->name('reports.index');

    Route::get('/reports/pdf', function () {

        $query = Medicine::query();

        if (request('category')) {
            $query->where('category', request('category'));
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $medicines = $query->latest()->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'reports_pdf',
            compact('medicines')
        );

        return $pdf->download('medicine_reports.pdf');

    })->name('reports.pdf');

    Route::get('/export-medicines', function () {

        $medicines = Medicine::all();

        $filename = "medicines.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($medicines) {

            $file = fopen('php://output', 'w');

            // HEADER ROW
            fputcsv($file, [
                'ID',
                'Medicine Name',
                'Generic Name',
                'Category',
                'Quantity',
                'Expiration Date',
                'Price',
                'Status'
            ]);

            // DATA ROWS
            foreach ($medicines as $medicine) {

                fputcsv($file, [
                    $medicine->id,
                    $medicine->medicine_name,
                    $medicine->generic_name,
                    $medicine->category,
                    $medicine->quantity,
                    $medicine->expiration_date,
                    $medicine->price,
                    $medicine->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);

    })->name('medicines.export');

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