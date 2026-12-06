
<?php

use App\Http\Controllers\Asset\AssetAssignmentController;
use App\Http\Controllers\Asset\AssetAttachmentController;
use App\Http\Controllers\Asset\AssetCategoryController;
use App\Http\Controllers\Asset\AssetController;
use App\Http\Controllers\Asset\AssetMaintenanceController;
use App\Http\Controllers\Procurement\ProcurementRequestController;
use App\Http\Controllers\Report\ReportController;
use App\Http\Controllers\Asset\LocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Master\CategoryController;
use App\Http\Controllers\Master\SubsystemController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\Ticket\SlaPolicyController;
use App\Http\Controllers\Ticket\TicketCommentController;
use App\Http\Controllers\Ticket\TicketController;
use App\Http\Controllers\User\EmployeeController;
use App\Http\Controllers\User\PermissionController;
use App\Http\Controllers\User\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Login, Register, Logout, Password Reset, dll.
require __DIR__ . '/auth.php';


/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/',
        [DashboardController::class, 'index']
    );

    Route::get(
        'dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | In-App Notifications
    |--------------------------------------------------------------------------
    */
    Route::patch('notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    /*
    |--------------------------------------------------------------------------
    | Profile & Security Settings
    |--------------------------------------------------------------------------
    */
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | User Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:users.view')->group(function () {
        Route::resource('users', UserController::class)->names('users');
    });

    Route::middleware('permission:employees.view')->group(function () {
        Route::resource('employees', EmployeeController::class)->names('employees');
    });


    /*
    |--------------------------------------------------------------------------
    | Access Management (RBAC)
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:roles.view|permissions.view')->group(function () {
        Route::resource('roles', RoleController::class)->names('roles');
        Route::resource('permissions', PermissionController::class)->names('permissions');

        Route::get(
            'roles/{role}/permissions',
            [RolePermissionController::class, 'permission']
        )->name('roles.permissions');

        Route::put(
            'roles/{role}/permissions',
            [RolePermissionController::class, 'update']
        )->name('roles.permissions.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Master Data
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:categories.view')->group(function () {
        Route::resource('categories', CategoryController::class)->names('categories');
        Route::resource('subsystems', SubsystemController::class)->names('subsystems');
    });

    /*
    |--------------------------------------------------------------------------
    | Ticket Management
    |--------------------------------------------------------------------------
    */
    Route::middleware('permission:tickets.view')->group(function () {
        Route::post('tickets/predict-category', [TicketController::class, 'predictCategory'])
            ->name('tickets.predict-category');
        Route::resource('tickets', TicketController::class)
            ->only(['index', 'create', 'show'])
            ->names('tickets');
        Route::post('tickets/{ticket}/comments', [TicketCommentController::class, 'store'])
            ->name('tickets.comments.store');
    });

    Route::post('tickets', [TicketController::class, 'store'])
        ->middleware('permission:tickets.create')
        ->name('tickets.store');

    Route::middleware('permission:tickets.update')->group(function () {
        Route::resource('tickets', TicketController::class)
            ->only(['edit', 'update'])
            ->names('tickets');
    });

    Route::delete('tickets/{ticket}', [TicketController::class, 'destroy'])
        ->middleware('permission:tickets.delete')
        ->name('tickets.destroy');

    Route::patch('tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->middleware('permission:tickets.update-status')
        ->name('tickets.status.update');

    Route::post('tickets/{ticket}/assign', [TicketController::class, 'assignTechnician'])
        ->middleware('permission:tickets.assign')
        ->name('tickets.assign');

    /*
    |--------------------------------------------------------------------------
    | SLA Policy Management
    |--------------------------------------------------------------------------
    */
    Route::middleware('permission:sla-policies.view')->group(function () {
        Route::get('sla-policies', [SlaPolicyController::class, 'index'])->name('sla-policies.index');
        Route::put('sla-policies/{sla_policy}', [SlaPolicyController::class, 'update'])
            ->middleware('permission:sla-policies.update')
            ->name('sla-policies.update');
        Route::patch('sla-policies/{sla_policy}/toggle', [SlaPolicyController::class, 'toggle'])
            ->middleware('permission:sla-policies.update')
            ->name('sla-policies.toggle');
    });

    /*
    |--------------------------------------------------------------------------
    | Asset Management
    |--------------------------------------------------------------------------
    */
    Route::middleware('permission:assets.view')->group(function () {
        Route::resource('assets', AssetController::class)->names('assets');
        Route::resource('asset-categories', AssetCategoryController::class)->names('asset-categories');
        Route::resource('asset-attachments', AssetAttachmentController::class)->names('asset-attachments');
        Route::resource('asset-assignments', AssetAssignmentController::class)->names('asset-assignments');
        Route::patch('asset-assignments/{asset_assignment}/return', [AssetAssignmentController::class, 'returnAsset'])
            ->name('asset-assignments.return');
    });

    Route::middleware('permission:maintenances.view')->group(function () {
        Route::resource('asset-maintenances', AssetMaintenanceController::class)->names('asset-maintenances');
        Route::patch('asset-maintenances/{asset_maintenance}/complete', [AssetMaintenanceController::class, 'complete'])
            ->name('asset-maintenances.complete');
    });

    Route::middleware('permission:procurements.view')->group(function () {
        Route::resource('procurement-requests', ProcurementRequestController::class)->names('procurement-requests');
        Route::post('procurement-requests/{procurement_request}/approve', [ProcurementRequestController::class, 'approve'])
            ->middleware('permission:procurements.approve')
            ->name('procurement-requests.approve');
    });

    Route::middleware('permission:locations.view')->group(function () {
        Route::resource('locations', LocationController::class)->names('locations');
    });

    /*
    |--------------------------------------------------------------------------
    | Laporan & Rekapitulasi (Reports & Analytics)
    |--------------------------------------------------------------------------
    */
    Route::middleware('permission:reports.view')->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class, 'export'])
            ->middleware('permission:reports.export')
            ->name('reports.export');
        Route::get('reports/print', [ReportController::class, 'print'])->name('reports.print');
    });
});
