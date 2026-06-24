<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {

    Route::get('/admin', [AdminController::class, 'showPage'])->name('admin');

    // 📥 GET данные
    Route::get('/data/{table}', function ($table) {

        $map = [
            'farms' => \App\Models\Farm::class,
            'fields' => \App\Models\Field::class,
            'crops' => \App\Models\Crop::class,
            'field_crops' => \App\Models\FieldCrop::class,
            'harvest' => \App\Models\Harvest::class,
            'inventory' => \App\Models\Inventory::class,
            'inventory_transactions' => \App\Models\InventoryTransaction::class,
            'inv_trans' => \App\Models\InventoryTransaction::class,
            'machinery' => \App\Models\Machinery::class,
            'maintenance' => \App\Models\Maintenance::class,
            'operations' => \App\Models\Operation::class,
            'operation_inputs' => \App\Models\OperationInput::class,
            'op_inputs' => \App\Models\OperationInput::class,
            'observations' => \App\Models\Observation::class,
            'users' => \App\Models\User::class,
            'field_boundaries' => \App\Models\FieldBoundary::class,
        ];

        $table = trim($table);

        if (!isset($map[$table])) {
            return response()->json([
                'error' => 'Table not found',
                'table' => $table
            ], 404);
        }

        return response()->json($map[$table]::all());
    });

    // 📤 POST данные
    Route::post('/data/{table}', function (Request $request, $table) {

        $map = [
            'farms' => \App\Models\Farm::class,
            'fields' => \App\Models\Field::class,
            'crops' => \App\Models\Crop::class,
            'field_crops' => \App\Models\FieldCrop::class,
            'harvest' => \App\Models\Harvest::class,
            'inventory' => \App\Models\Inventory::class,
            'inventory_transactions' => \App\Models\InventoryTransaction::class,
            'inv_trans' => \App\Models\InventoryTransaction::class,
            'machinery' => \App\Models\Machinery::class,
            'maintenance' => \App\Models\Maintenance::class,
            'operations' => \App\Models\Operation::class,
            'operation_inputs' => \App\Models\OperationInput::class,
            'op_inputs' => \App\Models\OperationInput::class,
            'observations' => \App\Models\Observation::class,
            'users' => \App\Models\User::class,
            'field_boundaries' => \App\Models\FieldBoundary::class,
        ];

        $table = trim($table);

        if (!isset($map[$table])) {
            return response()->json([
                'error' => 'Table not found',
                'table' => $table
            ], 404);
        }

        $model = $map[$table];

        $data = $request->json()->all();

    \Log::info($data); // или $request->json()->all()

        try {
            $item = $model::create($data);
            return response()->json($item);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    });

});

require __DIR__.'/auth.php';