<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SenderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecipientController;
use App\Http\Controllers\PrintHistoryController;
use App\Http\Controllers\WarehouseProductController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/warehouse', function () {
    return Inertia::render('Warehouse');
})->middleware(['auth', 'verified'])->name('warehouse');

Route::get('/production', function () {
    return Inertia::render('Production');
})->middleware(['auth', 'verified'])->name('production');



Route::get('/media', function () {
    return Inertia::render('Media');
})->middleware(['auth', 'verified'])->name('media');

Route::get('/print-history', [PrintHistoryController::class, 'index'])
    ->middleware(['auth', 'verified', 'admin'])->name('print-history');

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/manage', function () {
        return Inertia::render('Manage');
    })->name('manage');

    Route::post('/users', [UserController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); 

    Route::get('/senders', [SenderController::class, 'index'])->name('senders.index');
    Route::post('/senders', [SenderController::class, 'store']);
    Route::put('/senders/{id}', [SenderController::class, 'update']);
    Route::delete('/senders/{id}', [SenderController::class, 'destroy']);

    // Warehouse Multi and Locations
    Route::post('/user/switch-warehouse', [\App\Http\Controllers\WarehouseController::class, 'switchWarehouse']);
    Route::get('/warehouse/locations', [\App\Http\Controllers\WarehouseLocationController::class, 'index']);
    Route::post('/warehouse/locations', [\App\Http\Controllers\WarehouseLocationController::class, 'store']);
    Route::put('/warehouse/locations/{id}', [\App\Http\Controllers\WarehouseLocationController::class, 'update']);
    Route::delete('/warehouse/locations/{id}', [\App\Http\Controllers\WarehouseLocationController::class, 'destroy']);

    // Warehouse API
    Route::get('/warehouse/categories', [WarehouseProductController::class, 'categories']);
    Route::post('/warehouse/categories', [WarehouseProductController::class, 'storeCategory']);
    Route::get('/warehouse/products', [WarehouseProductController::class, 'index']);
    Route::post('/warehouse/products', [WarehouseProductController::class, 'store']);
    Route::put('/warehouse/products/{id}', [WarehouseProductController::class, 'update']);
    Route::delete('/warehouse/products/{id}', [WarehouseProductController::class, 'destroy']);


    // Manufacturing Workflow API
    Route::get('/warehouse/manufacturing/steps', [\App\Http\Controllers\ManufacturingController::class, 'indexSteps']);
    Route::post('/warehouse/manufacturing/steps', [\App\Http\Controllers\ManufacturingController::class, 'storeStep']);
    Route::put('/warehouse/manufacturing/steps/{id}', [\App\Http\Controllers\ManufacturingController::class, 'updateStep']);
    Route::delete('/warehouse/manufacturing/steps/{id}', [\App\Http\Controllers\ManufacturingController::class, 'deleteStep']);

    Route::get('/warehouse/manufacturing/product/{productId}/steps', [\App\Http\Controllers\ManufacturingController::class, 'getProductSteps']);
    Route::post('/warehouse/manufacturing/product/step', [\App\Http\Controllers\ManufacturingController::class, 'addProductStep']);
    Route::put('/warehouse/manufacturing/product/step/{id}', [\App\Http\Controllers\ManufacturingController::class, 'updateProductStep']);
    Route::delete('/warehouse/manufacturing/product/step/{id}', [\App\Http\Controllers\ManufacturingController::class, 'deleteProductStep']);

    // Workflow Templates & Steps
    Route::get('/warehouse/workflows', [\App\Http\Controllers\ManufacturingController::class, 'indexTemplates']);
    Route::post('/warehouse/workflows', [\App\Http\Controllers\ManufacturingController::class, 'storeTemplate']);
    Route::put('/warehouse/workflows/{id}', [\App\Http\Controllers\ManufacturingController::class, 'updateTemplate']);
    Route::delete('/warehouse/workflows/{id}', [\App\Http\Controllers\ManufacturingController::class, 'deleteTemplate']);

    Route::get('/warehouse/workflows/{workflowId}/steps', [\App\Http\Controllers\ManufacturingController::class, 'indexWorkflowSteps']);
    Route::post('/warehouse/workflows/{workflowId}/steps', [\App\Http\Controllers\ManufacturingController::class, 'storeWorkflowStep']);
    Route::put('/warehouse/workflow-steps/{id}', [\App\Http\Controllers\ManufacturingController::class, 'updateWorkflowStep']);
    Route::delete('/warehouse/workflow-steps/{id}', [\App\Http\Controllers\ManufacturingController::class, 'deleteWorkflowStep']);

    Route::post('/warehouse/steps/{stepId}/outputs', [\App\Http\Controllers\ManufacturingController::class, 'storeStepOutput']);
    Route::put('/warehouse/step-outputs/{id}', [\App\Http\Controllers\ManufacturingController::class, 'updateStepOutput']);
    Route::delete('/warehouse/step-outputs/{id}', [\App\Http\Controllers\ManufacturingController::class, 'deleteStepOutput']);

    // Production Flow Board Dashboard API
    Route::get('/warehouse/production-flow-board', [\App\Http\Controllers\ProductionOrderController::class, 'getFlowBoardData']);

    // Simple Visual Stage Pipeline (Kanban) Routes
    Route::get('/warehouse/product-stages', [\App\Http\Controllers\ProductStageController::class, 'index']);
    Route::post('/warehouse/product-stages', [\App\Http\Controllers\ProductStageController::class, 'store']);
    Route::put('/warehouse/product-stages/reorder', [\App\Http\Controllers\ProductStageController::class, 'reorder']);
    Route::put('/warehouse/product-stages/{id}', [\App\Http\Controllers\ProductStageController::class, 'update']);
    Route::delete('/warehouse/product-stages/{id}', [\App\Http\Controllers\ProductStageController::class, 'destroy']);
    Route::post('/warehouse/product-stages/{stageId}/materials', [\App\Http\Controllers\ProductStageController::class, 'addMaterial']);
    Route::delete('/warehouse/stage-materials/{id}', [\App\Http\Controllers\ProductStageController::class, 'deleteMaterial']);

    // Production Orders
    Route::get('/warehouse/production-orders', [\App\Http\Controllers\ProductionOrderController::class, 'index']);
    Route::get('/warehouse/production-orders/{id}', [\App\Http\Controllers\ProductionOrderController::class, 'show']);
    Route::post('/warehouse/production-orders', [\App\Http\Controllers\ProductionOrderController::class, 'store']);
    Route::post('/warehouse/production-orders/{orderId}/steps/{stepId}/start', [\App\Http\Controllers\ProductionOrderController::class, 'startStep']);
    Route::post('/warehouse/production-orders/{orderId}/steps/{stepId}/record', [\App\Http\Controllers\ProductionOrderController::class, 'recordPartialStep']);
    Route::post('/warehouse/production-orders/{orderId}/steps/{stepId}/complete', [\App\Http\Controllers\ProductionOrderController::class, 'completeStep']);

    // QC Records
    Route::get('/warehouse/qc-records', [\App\Http\Controllers\QcRecordController::class, 'index']);
    Route::post('/warehouse/qc-records', [\App\Http\Controllers\QcRecordController::class, 'store']);
    Route::put('/warehouse/qc-records/{id}', [\App\Http\Controllers\QcRecordController::class, 'update']);

    // Stock Movements
    Route::get('/warehouse/stock-movements', [\App\Http\Controllers\InventoryController::class, 'movements']);
    Route::post('/warehouse/stock-movements', [\App\Http\Controllers\InventoryController::class, 'record']);

    // Simple Production (3-Tab System) API Routes
    Route::get('/warehouse/simple-production/boms', [\App\Http\Controllers\SimpleProductionController::class, 'getBoms']);
    Route::post('/warehouse/simple-production/boms', [\App\Http\Controllers\SimpleProductionController::class, 'saveBom']);
    Route::get('/warehouse/simple-production/orders', [\App\Http\Controllers\SimpleProductionController::class, 'getProductionOrders']);
    Route::post('/warehouse/simple-production/orders', [\App\Http\Controllers\SimpleProductionController::class, 'storeProductionOrder']);
    Route::post('/warehouse/simple-production/orders/{id}/execute', [\App\Http\Controllers\SimpleProductionController::class, 'executeProductionOrder']);
    Route::post('/warehouse/simple-production/orders/{id}/cancel', [\App\Http\Controllers\SimpleProductionController::class, 'cancelProductionOrder']);
    // Batch routes
    Route::post('/warehouse/simple-production/calculate-batch', [\App\Http\Controllers\SimpleProductionController::class, 'calculateBatch']);
    Route::post('/warehouse/simple-production/execute-batch', [\App\Http\Controllers\SimpleProductionController::class, 'executeBatch']);
});

    Route::get('/contacts', [RecipientController::class, 'index'])->name('contacts.index');
    Route::post('/recipients', [RecipientController::class, 'store'])->name('recipients.store');
    Route::put('/recipients/{id}', [RecipientController::class, 'update'])->name('recipients.update');
    Route::post('/print-history', [PrintHistoryController::class, 'store'])
    ->middleware(['auth', 'verified']);
    Route::get('/print-history', [PrintHistoryController::class, 'index'])->name('print-history');
    Route::delete('/print-history/{id}', [PrintHistoryController::class, 'destroy'])
        ->middleware(['auth', 'verified', 'admin']);

require __DIR__.'/auth.php';
