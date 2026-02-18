<?php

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

Route::get('/home', 'App\Http\Controllers\HomeController@index');
Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home');
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::middleware('auth')->group(function () {

    Route::get('/changePassword', [App\Http\Controllers\UserController::class, 'showChangePasswordGet'])->name('changePasswordGet');
    Route::post('/changePassword', [App\Http\Controllers\UserController::class, 'changePasswordPost'])->name('changePasswordPost');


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
    Route::get('quotations', [QuotationController::class, 'index']);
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
    Route::get('saleorders', [SaleOrderController::class, 'index']);
    Route::get('saleorders-json', [SaleOrderController::class, 'getSaleOrdersJson']);
    Route::get('new-sale-order/{quotationId}', [SaleOrderController::class, 'newSaleOrder']);
    //---22-11-2024---------------------
    Route::get('new-sale-order', [SaleOrderController::class, 'newOrder']);
    Route::get('get-item-price/{itemId}/{custId}', [SaleOrderController::class, 'getItemWithPrice']);
    Route::get('saleorder-customer-search', [SaleOrderController::class, 'searchSalesCustomer']);
    Route::post('store-salesorder', [SaleOrderController::class, 'StoreSalesOrder']);


//------------------------------------------------------------
    Route::post('store-sale-order', [SaleOrderController::class, 'storeSaleOrder']);
    Route::post('store-sale-order-without-quotation', [SaleOrderController::class, 'storeSaleOrderWithoutQuotation']);
    Route::get('saleorder/{id}', [SaleOrderController::class, 'getSaleOrder']);
    Route::get('get_order_status/{id}', [SaleOrderController::class, 'getSaleOrderStatus']);
    Route::post('update_order_status', [SaleOrderController::class, 'updateSaleOrderStatus']);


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

});

Route::view('blank', 'blank');

Route::get('getGSTINDetails/{gstin}', [GSTINAPIController::class, 'getGSTIN']);
Route::get('update-webid-customers', [NewCustomerController::class, 'updateWebId']);
Route::post('verify-gst-number', [NewCustomerController::class, 'verifyGstNumber']);

Route::get('update-commonname-excel', [ExcelImportController::class, 'updateDuplicatePANCustomers']);

Route::get('update-slpname-first', [RemoveMultipleController::class,'updateSlpwithNull']);
Route::get('update-category-first', [RemoveMultipleController::class,'updateMultiCategory']);
Route::get('update-subcategory-first', [RemoveMultipleController::class,'updateMultiSubCategory']);
Route::get('update-subcategory-names', [RemoveMultipleController::class,'updateSubCategoryNames']);
Route::post('update-subcategory-names', [RemoveMultipleController::class,'updateSubCategoryNamesPost']);

Route::get('update-old-salesemp-new', [ExcelImportController::class,'updateSalesEmployeesCustomers']);
Route::get('import-new-salesemp', [ExcelImportController::class,'createSalesEmployees']);
Route::get('import-branches', [ExcelImportController::class,'importBranches']);
Route::get('update-salesemp-manager', [ExcelImportController::class,'updateManagerSalesEmployees']);
Route::get('update-item-price', [ExcelImportController::class,'updateItemPrice']);

Route::get('otc-customer-pan-update', [ProjectController::class, 'OTCCustomerPanUpdate']);

Route::get('update-inactive-customers-dbel2023', [ExcelImportController::class, 'updateInactiveCustomersdbel2023']);
Route::get('update-inactive-customers-faled2023', [ExcelImportController::class, 'updateInactiveCustomersfaled2023']);
Route::get('update-inactive-customers-fawcpltd2023', [ExcelImportController::class, 'updateInactiveCustomersfawcpltd2023']);
Route::get('update-inactive-customers-vpl2023', [ExcelImportController::class, 'updateInactiveCustomersvpl2023']);

Route::get('update-customer-category', [ExcelImportController::class,'updateCustomerCategory']);
Route::get('update-customer-subcategory', [ExcelImportController::class,'updateCustomerSubcategory']);

Route::get('update-cust-cat-subcat', [ExcelImportController::class, 'updateCatSubCatsExcel']);


Route::get('update-salesemp-manager', [SalesEmployeeController::class, 'updateSalesManager']);


