 <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    RouterController,
    AccessPointController,
    LocationController,
    CustomerController,
    InvoiceController,
    PaymentController,
    PlanController,
    SubscriptionController,
    SmsTemplateController,
    SmsLogController,
    UserController,
    RoleController,
    ActivityLogController,
    BillingController
};

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root → login page
Route::get('/', function () {
    return redirect()->route('login');
});

// Example static page
Route::get('/tables', function () {
    return view('tables'); // make sure resources/views/tables.blade.php exists
})->name('tables');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    // Routers
    Route::resource('routers', RouterController::class);
    Route::post('routers/import', [RouterController::class,'import'])->name('routers.import');

    // Access Points
    Route::resource('access-points', AccessPointController::class);
    Route::post('access-points/import', [AccessPointController::class,'import'])->name('access-points.import');
Route::get('access-points/export', [AccessPointController::class, 'export'])->name('access-points.export');

    // Locations
    Route::resource('locations', LocationController::class);

    // Customers
    Route::resource('customers', CustomerController::class);
Route::post('customers/import', [CustomerController::class, 'import'])->name('customers.import');


    // Billing area


Route::prefix('billing')->name('billing.')->group(function () {
    Route::resource('plans', PlanController::class);
    Route::resource('subscriptions', SubscriptionController::class);
    Route::resource('invoices', InvoiceController::class);
    Route::resource('payments', PaymentController::class);
});

    // Plans & Subscriptions
    Route::resource('plans', PlanController::class);
    Route::resource('subscriptions', SubscriptionController::class);

    // SMS
    Route::resource('sms-templates', SmsTemplateController::class);
    Route::resource('sms-logs', SmsLogController::class)->only(['index','show','destroy']);

    // Users & Roles
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
Route::get('/access-points/{access_point}/assign', [AccessPointController::class, 'assign'])->name('access-points.assign');
Route::post('/access-points/{access_point}/assign', [AccessPointController::class, 'storeAssign'])->name('access-points.storeAssign');
    // Activity Logs

    Route::get('/routers/{id}/hierarchy', [RouterController::class, 'hierarchy'])->name('routers.hierarchy');

    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});
