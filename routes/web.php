<?php

use App\Http\Controllers\AppleSalesController;

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\ExcelImportController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;
use App\Http\Controllers\GmailController;
use App\Http\Controllers\GSTINAPIController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\NewCustomerController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\RemoveMultipleController;
use App\Http\Controllers\SaleOrderController;
use App\Http\Controllers\SalesEmployeeController;
use App\Http\Controllers\SapCustomerController;
use App\Http\Controllers\UserAssignedController;
use App\Http\Controllers\SalesOrderApprovals;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\SapConsolidatedReportController;
use App\Http\Controllers\OutstandinghierarchyController;
use App\Http\Controllers\SalesCtHierarchyReportController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\CustomerAllocatedStockController;
use App\Models\SapCustomer;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerWarrantyController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;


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


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    return "Cache is cleared";
});

Route::get('symkey', [GSTINAPIController::class, 'DecryptBySymmetricKeyNew']);

Auth::routes();

// Route::get('/test-customer', function () {
//     return SapCustomer::first();
// });


Route::prefix('customer')->group(function () {

    // Show login page
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])
        ->name('customer.login');
    // Handle login submit
    Route::post('/login', [CustomerAuthController::class, 'login'])
        ->name('customer.login.submit');
    // Logout
    Route::post('/logout', [CustomerAuthController::class, 'logout'])
        ->name('customer.logout');
    // Protected routes
    Route::middleware('customer.auth')->group(function () {
        Route::get('/dashboard', [CustomerAuthController::class, 'customerDashboard'])->name('customer.dashboard');

        Route::get('/customer-allocated-stock', [CustomerAllocatedStockController::class, 'index'])
            ->name('customer.allocated-stock');

        Route::get('/customer-orders', [CustomerOrderController::class, 'index'])->name('customer.orders');

        Route::get('/customer-warranty', [CustomerWarrantyController::class, 'index'])
            ->name('customer.warranty');
    });
});


Route::get('/home', 'App\Http\Controllers\HomeController@index');
Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home');
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->post('/save-checkin', [CheckinController::class, 'saveCheckin']);



Route::middleware('auth')->group(function () {

    Route::get('registration', [App\Http\Controllers\RegistrationController::class, 'index']);
    Route::post('registration', [App\Http\Controllers\RegistrationController::class, 'store'])->name('registration.store');
    Route::get('fetch-gst/{gst}', [App\Http\Controllers\RegistrationController::class, 'fetchGST']);

    Route::get('/changePassword', [App\Http\Controllers\UserController::class, 'showChangePasswordGet'])->name('changePasswordGet');
    Route::post('/changePassword', [App\Http\Controllers\UserController::class, 'changePasswordPost'])->name('changePasswordPost');

    // Route::post('/save-checkin', [CheckinController::class, 'saveCheckin']);

    Route::get('sap-customers', [SapCustomerController::class, 'index'])->name('sap.customers');
    Route::get('pan_from_gst', [App\Http\Controllers\ProjectController::class, 'panFromGst'])->name('pan_from_gst');
    Route::get('pan_from_gst_last_3month', [App\Http\Controllers\ProjectController::class, 'panFromGstLast3MonthsCustomer']);

    Route::get('common_null_pan_from_gst', [App\Http\Controllers\ProjectController::class, 'panFromGstCommonNameNull']);

    Route::get('sap-customers-json', [SapCustomerController::class, 'customersJson'])->name('sap.customers.json');

    Route::get('sap-customer-companies/{id}', [SapCustomerController::class, 'customerCompanies']);
    Route::get('sap-customers-companies-json', [SapCustomerController::class, 'customerCompaniesJson']);
    Route::post('update_customer_pan', [SapCustomerController::class, 'updateCustomerPan']);
    Route::post('update_customer_address', [SapCustomerController::class, 'updateCustomerAddress']);
    Route::post('update_customer_contact', [SapCustomerController::class, 'updateCustomerContact']);

    Route::get('sap-duplicate-pan-customers', [App\Http\Controllers\SapDuplicateCustomerController::class, 'panIndex']);
    Route::get('sap-duplicate-pan-customers-json', [App\Http\Controllers\SapDuplicateCustomerController::class, 'panCustomersJson']);

    Route::get('sap-duplicate-commonname-customers', [App\Http\Controllers\SapDuplicateCustomerController::class, 'commonnameIndex']);
    Route::get('sap-duplicate-commonname-customers-json', [App\Http\Controllers\SapDuplicateCustomerController::class, 'commonnameCustomersJson']);

    Route::get('sap-duplicate-slpname-customers', [App\Http\Controllers\SapDuplicateCustomerController::class, 'slpnameIndex']);
    Route::get('sap-duplicate-slpname-customers-json', [App\Http\Controllers\SapDuplicateCustomerController::class, 'slpnameCustomersJson']);

    Route::get('sap-multi-category-customers', [App\Http\Controllers\SapDuplicateCustomerController::class, 'categoryIndex']);
    Route::get('sap-multi-category-customers-json', [App\Http\Controllers\SapDuplicateCustomerController::class, 'categoryCustomersJson']);

    Route::get('sap-multi-subcategory-customers', [App\Http\Controllers\SapDuplicateCustomerController::class, 'subcategoryIndex']);
    Route::get('sap-multi-subcategory-customers-json', [App\Http\Controllers\SapDuplicateCustomerController::class, 'subcategoryCustomersJson']);

    Route::get('get-customer-detail/{id}', [SapCustomerController::class, 'getCustomerDetail']);
    Route::get('get-address-detail/{id}', [SapCustomerController::class, 'getAddressDetail']);
    Route::get('get-contact-detail/{id}', [SapCustomerController::class, 'getContactDetail']);

    Route::get('get-customer-contacts/{commonName}', [App\Http\Controllers\CustomerContactController::class, 'index']);
    Route::get('get-customer-contacts-json', [App\Http\Controllers\CustomerContactController::class, 'customerContactsJson']);

    Route::get('new-customer', [App\Http\Controllers\NewCustomerController::class, 'index']);
    Route::post('new-customer', [App\Http\Controllers\NewCustomerController::class, 'index']);
    Route::get('search-customer-by-contactno', [App\Http\Controllers\NewCustomerController::class, 'searchCustomerByContactNo'])->name('search.customer.contactno');
    Route::get('search-customer-by-gstin', [App\Http\Controllers\NewCustomerController::class, 'searchCustomerByGSTIN'])->name('search.customer.gstin');
    Route::post('store-new-customer', [App\Http\Controllers\NewCustomerController::class, 'storeNewCustomer'])->name('store.new.customer');
    Route::post('store-new-company-customer', [App\Http\Controllers\NewCustomerController::class, 'storeNewCompanyCustomer'])->name('store.new.company.customer');

    Route::get('states/{country_name}', [App\Http\Controllers\NewCustomerController::class, 'getStates'])->name('get.states');
    Route::get('states_iso2/{country_code}', [App\Http\Controllers\NewCustomerController::class, 'getStatesByIso2'])->name('get.states.iso2');
    Route::get('cities/{state_name}', [App\Http\Controllers\NewCustomerController::class, 'getCities'])->name('get.cities');

    Route::get('get-location-zipcode/{zipcode}', [App\Http\Controllers\NewCustomerController::class, 'getLocationZipCode']);

    //--------22-11-2024---
    // Route::post('gstverification', [NewCustomerController::class, 'GstVerification'])->name('gstverification');
    Route::get('sap-webid-customers', [SapCustomerController::class, 'indexwebid'])->name('sap.customers.webid');

    Route::get('sap-customers-webid-json', [SapCustomerController::class, 'customersWEBIDJson'])->name('sap.customers.webid.json');


    Route::get('sap-webid-customer-companies/{id}', [SapCustomerController::class, 'webIDCustomerCompanies']);
    Route::get('sap-webid-customers-companies-json', [SapCustomerController::class, 'webIDCustomerCompaniesJson']);


    Route::get('sales-emp-categories/{salesEmpName}', [SapCustomerController::class, 'getSalesEmpCategories']);
    Route::get('sales-emp-cat-subcats/{salesEmpName}/{category}', [SapCustomerController::class, 'getSalesEmpCatSubcategory']);


    Route::get('sap-dup-pan-webid', [App\Http\Controllers\SapDuplicateCustomerController::class, 'duplicatePanDiffentWebIdIndex']);
    Route::get('sap-dup-pan-webid-json', [App\Http\Controllers\SapDuplicateCustomerController::class, 'duplicatePanDiffentWebIdJson']);

    Route::get('sap-dup-pan-db-webid', [App\Http\Controllers\SapDuplicateCustomerController::class, 'duplicatePanDBSameWebIdIndex']);
    Route::get('sap-dup-pan-db-webid-json', [App\Http\Controllers\SapDuplicateCustomerController::class, 'duplicatePanDBSameWebIdJson']);

    Route::get('users', [SalesEmployeeController::class, 'getSalesEmps']);
    Route::get('sales-employees-json', [SalesEmployeeController::class, 'getSalesEmpsJson']);
    Route::get('add-user', [SalesEmployeeController::class, 'createEmployee']);
    Route::post('add_user', [SalesEmployeeController::class, 'addEmployees']);
    Route::get('get_user/{userId}', [SalesEmployeeController::class, 'getUsers']);
    Route::get('edit-user/{userId}', [SalesEmployeeController::class, 'editUser']);
    Route::get('view-user/{userId}', [SalesEmployeeController::class, 'viewUser']);
    Route::post('update_users', [SalesEmployeeController::class, 'updateUser']);
    Route::get('delete_users/{id}', [SalesEmployeeController::class, 'DeleteUsers']);


    /* Quotation */
    Route::get('new-quotation', [QuotationController::class, 'newQuotation']);
    Route::get('new-opportunity-quotation/{opId}', [QuotationController::class, 'newOpportunityQuotation']);
    Route::get('quotation-customer-search', [QuotationController::class, 'searchCustomer']);
    Route::get('get-cust-addrs-contacts/{webId}', [QuotationController::class, 'getCustomerAddressesAndContacts']);
    Route::get('item-search/{type?}', [QuotationController::class, 'getItemSearch']);
    Route::get('get-item/{itemId}', [QuotationController::class, 'getItem']);
    Route::get('get-item-price/{itemId}/{custId}', [QuotationController::class, 'getQuotationItemWithPrice']);
    Route::post('store-quotation', [QuotationController::class, 'storeQuotation']);
    Route::post('update-quotation', [QuotationController::class, 'updateQuotation']);
    Route::get('quotations_list', [QuotationController::class, 'index']);
    Route::get('quotations-json', [QuotationController::class, 'getQuotationsJson']);
    Route::get('quotation/{id}', [QuotationController::class, 'getQuotation']);
    Route::get('edit-quotation/{id}', [QuotationController::class, 'editQuotation']);
    Route::get('quotationpdf/{id}/{versionid?}', [QuotationController::class, 'generatePDF']);
    Route::get('get_quotation_status/{id}', [QuotationController::class, 'getQuotationStatus']);
    Route::post('update_quotation_status', [QuotationController::class, 'updateQuotationStatus']);
    Route::post('store-quotation-opportunity', [QuotationController::class, 'storeQuotationOpportunity']);

    /* Opportunity */
    Route::get('new-opportunity', [OpportunityController::class, 'newOpportunity']);
    Route::post('store-opportunity', [OpportunityController::class, 'storeOpportunity']);
    Route::post('update-opportunity', [OpportunityController::class, 'updateQuotation']);
    Route::get('opportunities', [OpportunityController::class, 'index']);
    Route::get('opportunities-json', [OpportunityController::class, 'getOpportunitiesJson']);
    Route::get('opportunity/{id}', [OpportunityController::class, 'getOpertunities']);

    //-----21-11-2024
    Route::post('update_opportunity_status', [OpportunityController::class, 'updateProsalStatus']);
    Route::get('get_opportunity_status/{id}', [OpportunityController::class, 'getProposalStatus']);
    //---------------22-11-2024------------
    Route::get('edit-opportunity/{id}', [OpportunityController::class, 'editOpportunity']);
    Route::post('update-opportunity', [OpportunityController::class, 'updateOpportunity']);
    Route::get('get-item-price/{itemId}/{custId}', [OpportunityController::class, 'getItemWithPrice']);
    Route::get('saleorders_list', [SaleOrderController::class, 'index']);
    Route::get('saleorders-json', [SaleOrderController::class, 'getSaleOrdersJson']);
    Route::get('new-sale-order/{quotationId}', [SaleOrderController::class, 'newSaleOrder']);
    //---22-11-2024---------------------
    Route::get('new-sale-order', [SaleOrderController::class, 'newOrder']);
    Route::get('get-item-price/{itemId}/{custId}', [SaleOrderController::class, 'getItemWithPrice']);
    Route::get('saleorder-customer-search', [SaleOrderController::class, 'searchSalesCustomer']);
    Route::post('store-salesorder', [SaleOrderController::class, 'StoreSalesOrder']);
    //---------------------25-11-2024--------------------
    Route::get('new-quotation-sales/{opId}', [SaleOrderController::class, 'newquotationSales']);
    Route::post('store-sales-quotation', [SaleOrderController::class, 'storeSalesQuotation']);
    Route::get('salesorderpdf/{id}/{versionid?}', [SaleOrderController::class, 'generateSalesPDF']);


    Route::get('sales-order-approvals', [SalesOrderApprovals::class, 'index']);
    Route::get('saleorders-approval-json', [SalesOrderApprovals::class, 'getSaleOrdersJson']);
    Route::get('saleorder-approvals/{id}', [SalesOrderApprovals::class, 'getSaleOrder']);
    Route::post('update_order_status', [SalesOrderApprovals::class, 'updateSaleOrderStatus']);
    Route::get('get_order_status/{id}', [SalesOrderApprovals::class, 'getSaleOrderStatus']);



    //------------------------------------------------------------
    Route::post('store-sale-order', [SaleOrderController::class, 'storeSaleOrder']);
    Route::post('store-sale-order-without-quotation', [SaleOrderController::class, 'storeSaleOrderWithoutQuotation']);
    Route::get('saleorder/{id}', [SaleOrderController::class, 'getSaleOrder']);
    Route::get('get_order_status/{id}', [SaleOrderController::class, 'getSaleOrderStatus']);


    Route::get('cart-products', [CartController::class, 'getCartProducts']);
    Route::get('cart-products-json', [CartController::class, 'getCartProductsJson']);
    Route::post('add-to-cart', [CartController::class, 'addToCart']);
    Route::get('item-cat-subcats/{category}', [CartController::class, 'getItemCatSubCats']);
    Route::get('cart', [CartController::class, 'viewCart']);
    Route::post('delete-cart-item', [CartController::class, 'deleteCartItem']);


    Route::post('copy_customer_database', [NewCustomerController::class, 'copyCustomerFromSourceDatabase']);

    Route::get('items', [ItemController::class, 'index']);
    Route::get('items-json', [ItemController::class, 'itemsJson']);


    Route::get('get-customer-search', [NewCustomerController::class, 'searchCustomer']);
    Route::post('store-customers', [NewCustomerController::class, 'store']);
    Route::get('get-customer-addresses-contacts/{webId}', [NewCustomerController::class, 'getCustomerAddressesAndContactsSearch']);
    //------------------------------18-12-2024-----------------------------------------------

    Route::get('user_assigned', [UserAssignedController::class, 'index']);
    Route::get('assigned_user_json', [UserAssignedController::class, 'assignedUserJson']);
    Route::post('add_user_assigned', [UserAssignedController::class, 'addUserAssigned']);
    Route::get('edit_user/{id}', [UserAssignedController::class, 'EditUserAssigned']);
    Route::get('get_users/{id}', [UserAssignedController::class, 'getUsers']);
    Route::post('update-users', [UserAssignedController::class, 'updateUser']);

    //-------------------------4-02-2025-------------------------------------

    Route::get('sales-reports-json', [ReportsController::class, 'SaleOrdersReportsJson']);
    Route::get('sales-reports', [ReportsController::class, 'index']);
    Route::get('opportunity-reports', [ReportsController::class, 'opportunity']);
    Route::get('opportunity-reports-json', [ReportsController::class, 'OpportunityReportsJson']);

    //------------------06-02-2025-----------------------------------
    Route::post('update_lead_status', [SapCustomerController::class, 'UpdateLeadStatus']);

    //------------------19-02-2025-----------------------------------

    Route::get('sap-sales-excel', [SalesReportController::class, 'SalesIndex']);
    Route::get('sap-sales-report-json', [SalesReportController::class, 'SapSalesReportJson']);
    Route::get('export-sales-report', [SalesReportController::class, 'exportSalesReport']);

    //------------------22-02-2025-----------------------------------
    Route::get('sap-consolidate-report', [SapConsolidatedReportController::class, 'SapConsolidateIndex']);
    Route::get('sap-consolidate-report-json', [SapConsolidatedReportController::class, 'SapConsolidateReportJson']);
    Route::get('export-sales-report', [SapConsolidatedReportController::class, 'exportSalesReport']);

    //------------------15-04-2025-----------------------------------
    Route::get('outstanding-hierarchy', [OutstandinghierarchyController::class, 'OutstandingHierarchy']);
    Route::get('hierarcchy_tree_display', [OutstandinghierarchyController::class, 'HierarchyDisplay']);

    //------------------17-04-2025-----------------------------------
    Route::get('outstanding-hierarchy', [SalesCtHierarchyReportController::class, 'OutstandingHierarchy']);
    Route::get('sales_hierarcchy_tree_display', [SalesCtHierarchyReportController::class, 'SalesHierarchyDisplay']);
    //------------------07-05-2025-----------------------------------
    Route::post('/fetch-monthly-sales-hierarchy', [SalesCtHierarchyReportController::class, 'fetchMonthlySalesHierarchy']);
    Route::post('/fetchTotalSalesHierarchy', [SalesCtHierarchyReportController::class, 'fetchyearlyTotalHierarchy']);
    Route::post('/fetchQuarterlySalesHierarchy', [SalesCtHierarchyReportController::class, 'fetchQuarterlySalesHierarchy']);

    //----------------------------22-05-2025---------------
    Route::get('sales-ct-grouptype', [SalesReportController::class, 'SalesCTGroupType']);
    Route::get('sales-ct-report-json', [SalesReportController::class, 'SalesCTReportJson']);

    //----------------------------16-06-2025---------------------
    Route::post('update_opportunity_sales_name', [OpportunityController::class, 'updateSalesEmployee']);
    Route::post('update_quotation_sales_name', [QuotationController::class, 'QuotationSalesEmployee']);
    Route::post('update_salesorder_sales_name', [SaleOrderController::class, 'UpdateSalesOrderSalesEmployee']);

    //----------------------------28-05-2025---------------
    Route::get('sales-top-bottom-reports', [SalesReportController::class, 'SalesTopLineBottomLine']);
    Route::get('top_bottom_reports', [SalesReportController::class, 'SalesTopBottomReportJson']);


    //----------------------------09-07-2025---------------
    Route::get('warranty_refresh_report', [SalesReportController::class, 'WarrantyReportData']);
    Route::get('sales_warranty_refresh_report', [SalesReportController::class, 'WarrantyReportJson']);
    Route::post('update-warranty-status', [SalesReportController::class, 'UpdateWarrantyRefreshData']);


    //----------------------------07-08-2025---------------
    Route::get('accounts_report', [SalesReportController::class, 'AccounntDetailsPage']);
    Route::get('account_details_report_json', [SalesReportController::class, 'AccountDetailsReportJson']);


    //----------------------------25--11-2025---------------
    Route::get('call-attendance', [App\Http\Controllers\CallAttendanceController::class, 'index'])->name('call-attendance.index');
    Route::get('call-attendance/search-customers', [App\Http\Controllers\CallAttendanceController::class, 'searchCustomers'])->name('call-attendance.search-customers');
    Route::get('call-attendance/customer-address/{id}', [App\Http\Controllers\CallAttendanceController::class, 'getCustomerAddress'])->name('call-attendance.customer-address');
    Route::post('call-attendance/store', [App\Http\Controllers\CallAttendanceController::class, 'store'])->name('call-attendance.store');
});

Route::view('blank', 'blank');

Route::get('getGSTINDetails/{gstin}', [GSTINAPIController::class, 'getGSTIN']);
Route::get('update-webid-customers', [NewCustomerController::class, 'updateWebId']);
Route::post('verify-gst-number', [NewCustomerController::class, 'verifyGstNumber']);

Route::get('update-commonname-excel', [ExcelImportController::class, 'updateDuplicatePANCustomers']);

Route::get('update-slpname-first', [RemoveMultipleController::class, 'updateSlpwithNull']);
Route::get('update-category-first', [RemoveMultipleController::class, 'updateMultiCategory']);
Route::get('update-subcategory-first', [RemoveMultipleController::class, 'updateMultiSubCategory']);
Route::get('update-subcategory-names', [RemoveMultipleController::class, 'updateSubCategoryNames']);
Route::post('update-subcategory-names', [RemoveMultipleController::class, 'updateSubCategoryNamesPost']);

Route::get('update-old-salesemp-new', [ExcelImportController::class, 'updateSalesEmployeesCustomers']);
Route::get('import-new-salesemp', [ExcelImportController::class, 'createSalesEmployees']);
Route::get('import-branches', [ExcelImportController::class, 'importBranches']);
Route::get('update-salesemp-manager', [ExcelImportController::class, 'updateManagerSalesEmployees']);
Route::get('update-item-price', [ExcelImportController::class, 'updateItemPrice']);

Route::get('otc-customer-pan-update', [ProjectController::class, 'OTCCustomerPanUpdate']);

Route::get('update-inactive-customers-dbel2023', [ExcelImportController::class, 'updateInactiveCustomersdbel2023']);
Route::get('update-inactive-customers-faled2023', [ExcelImportController::class, 'updateInactiveCustomersfaled2023']);
Route::get('update-inactive-customers-fawcpltd2023', [ExcelImportController::class, 'updateInactiveCustomersfawcpltd2023']);
Route::get('update-inactive-customers-vpl2023', [ExcelImportController::class, 'updateInactiveCustomersvpl2023']);

Route::get('update-customer-category', [ExcelImportController::class, 'updateCustomerCategory']);
Route::get('update-customer-subcategory', [ExcelImportController::class, 'updateCustomerSubcategory']);

Route::get('update-cust-cat-subcat', [ExcelImportController::class, 'updateCatSubCatsExcel']);

Route::get('update-salesemp-manager', [SalesEmployeeController::class, 'updateSalesManager']);

//---------------------------------------04-11-2025-----------------------------
Route::get('apple-sales', [AppleSalesController::class, 'index']);

Route::get('apple_sales_report', [AppleSalesController::class, 'OnlyAppleSalesWeb']);

Route::get('check-in-out-reports', [AppleSalesController::class, 'checkinIndex']);

Route::get('checkin_reports_data', [AppleSalesController::class, 'checkinReportsData']);


//---------------------------------------22-11-2025-----------------------------
Route::get('open-sales-orders', [AppleSalesController::class, 'opensalesPage']);

Route::get('open-sales-reportsjson', [AppleSalesController::class, 'SapOpenSalesReportjson']);
