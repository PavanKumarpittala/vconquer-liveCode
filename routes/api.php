<?php

use App\Http\Controllers\ExcelImportController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\Sap\CustomerImportController;
use App\Http\Controllers\SAPSYNC\CustomerController;
use App\Http\Controllers\SAPSYNC\SapSyncQuotationController;
use App\Http\Controllers\SAPSYNC\SapSynOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Sap\SapReportData;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

require base_path('routes/mobile_api.php');


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('import-excel-categories', [ExcelImportController::class, 'importCategories']);
Route::get('import-excel-subcategories', [ExcelImportController::class, 'importSubCategories']);

Route::get('import-excel-items', [ExcelImportController::class, 'importItems']);

Route::get('sap-customer-sync', [CustomerController::class, 'sapCustomerSync']);
Route::get('get-sap-customers', [CustomerController::class, 'getSapCustomers']);

Route::post('post-customer-to-web', [CustomerController::class, 'postCustomersToWeb']);
Route::post('update-customer-payment-term-web', [CustomerController::class, 'UpdateCustomerPaymentTermToWeb']);
Route::post('post-customer-address-to-web', [CustomerController::class, 'PostCustomerAddressesToWeb']);
Route::post('post-single-customer-to-web', [CustomerController::class, 'PostSingleCustomersToWeb']);



Route::get('import-sap-customers', [CustomerImportController::class, 'index']);
// Route::get('copy-sap-customer-sync', [CustomerController::class, 'copySapCustomerSync']);

Route::get('sap-login-session', [SapSyncQuotationController::class, 'login']);
Route::get('get-sap-quotations', [SapSyncQuotationController::class, 'getQuotations']);
Route::get('sap-quotations-sync', [SapSyncQuotationController::class, 'quotationSAPSync']);

Route::get('get-sap-items', [SapSyncQuotationController::class, 'getSapItems']);
Route::post('post-items-to-web', [SapSyncQuotationController::class, 'postItemsToWeb']);
Route::post('post-pricelist-to-web', [SapSyncQuotationController::class, 'PostPricelistToWeb']);

Route::post('post-single-item-to-web', [SapSyncQuotationController::class, 'PostSingleItemToWeb']);

Route::get('sap-orders-sync', [SapSynOrderController::class, 'orderSAPSync']);
Route::get('approval-sap-orders-sync', [SapSynOrderController::class, 'ApprovalOrderSAPSync']);
Route::post('order-update-from-sap', [SapSynOrderController::class, 'OrderUpdateFromSap']);
Route::post('order-remarks-from-sap', [SapSynOrderController::class, 'OrderRemarksFromSap']);

Route::post('update-single-item-from-sap', [SapSynOrderController::class, 'UpdateSingleItemPrice']);
Route::post('update-item-stock-from-sap', [SapSynOrderController::class, 'UpdateSingleItemStock']);

Route::get('syncorders-to-sap/{id}', [SapSynOrderController::class, 'orderSingleSAPSync']);

Route::get('gen-quot-pdf/{id}', [QuotationController::class, 'generatePDF']);

Route::get('sync_web_customers_to_sap/{id}', [SapSynOrderController::class, 'SAPSyncWebCustomers']);

Route::get('sap-sale-data', [SapReportData::class, 'SapSaleData']);
Route::get('sap-consolidated-report', [SapReportData::class, 'SapConsolidatedOSReport']);
Route::get('sap-sales-sum', [SapReportData::class, 'SapSalesSum']);

//---------------------23-05-2025--------------

Route::get('sapRepData', [SapReportData::class, 'SapRepData']);
Route::get('SapGroupType', [SapReportData::class, 'SapGroupType']);

Route::get('sales-top-bottom', [SapReportData::class, 'getSalesTopBottom']);
//------------------------------08-07-2025-------------------------
Route::get('refresh-data', [SapReportData::class, 'RefreshReportImport']);
//------------------------------07-08-2025-------------------------
Route::get('account-recovery-data', [SapReportData::class, 'AccountRecoberyDetails']);


//----------------------------------04-11-2025----------------------
Route::get('apple-sales-web', [SapReportData::class, 'SalesCtAppleWeb']);


//----------------------------------21-11-2025----------------------
Route::get('sap_sales_orders', [SapReportData::class, 'openSalesOrders']);
