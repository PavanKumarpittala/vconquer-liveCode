<?php

use App\Http\Controllers\Mobile\MobileAuthController;
use App\Http\Controllers\Mobile\MobileCustomerController;
use App\Http\Controllers\Mobile\MobileItemController;
use App\Http\Controllers\Mobile\MobileMasterController;
use App\Http\Controllers\Mobile\MobileQuotationController;
use App\Http\Controllers\Mobile\MobileOrderController;
use App\Http\Controllers\NewCustomerController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\SapCustomerController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('get-customers', [SapCustomerController::class, 'customersWEBIDJsonMobileApp']);
    Route::get('get-customer-info/{id}/{type}', [SapCustomerController::class, 'webIDCustomerCompanies']);


    Route::get('get-branches', [MobileMasterController::class, 'branches']);
    Route::get('search-customer-by-gstin', [NewCustomerController::class, 'searchCustomerByGSTIN']);
    Route::get('search-customer-by-contactno', [NewCustomerController::class, 'searchCustomerByContactNo']);
    Route::post('store-new-company-customer', [NewCustomerController::class, 'storeNewCompanyCustomer']);
    Route::post('store-new-customer', [NewCustomerController::class, 'storeNewCustomer']);

    // Master
    Route::get('get-branches', [MobileMasterController::class, 'branches']);
    Route::get('get-categories', [MobileMasterController::class, 'categories']);
    Route::get('get-subcategories', [MobileMasterController::class, 'subcategories']);
    Route::get('sales-emps', [MobileMasterController::class, 'saleEmps']);
    Route::get('countries', [MobileMasterController::class, 'countries']);

    Route::get('get-items', [MobileMasterController::class, 'items']);
    Route::get('get-cust-items-price/{custId}', [MobileItemController::class, 'getCustomerItemsWithPrices']);

    Route::get('get-quotations', [QuotationController::class, 'getQuotationsJson']);
    Route::get('quotation/{id}/{type}', [QuotationController::class, 'getQuotation']);

    Route::post('quotation-cart', [MobileQuotationController::class, 'addToCart']);
    Route::get('get-quotation-cart/{customerId}', [MobileQuotationController::class, 'getCartDetailsByCustomerId']);
    Route::post('create-quotation', [MobileQuotationController::class, 'createQuotationFromCart']);

    Route::get('get-orders', [OrderController::class, 'getOrdersJson']);
    Route::get('order/{id}/{type}', [OrderController::class, 'getOrder']);

    Route::post('order-cart', [MobileOrderController::class, 'OrderaddToCart']);
    Route::get('get-order-cart/{customerId}', [MobileOrderController::class, 'getCartDetailsByCustomerId']);
    Route::post('create-order', [MobileOrderController::class, 'createOrderFromCart']);

    Route::get('get-customer-contacts/{custId}', [MobileCustomerController::class, 'contacts']);

    Route::get('get-cust-bill-addresses/{custId}', [MobileCustomerController::class, 'billAddresses']);
    Route::get('get-cust-ship-addresses/{custId}', [MobileCustomerController::class, 'shipAddresses']);
    Route::get('get-payment-terms', [MobileCustomerController::class, 'paymentTerms']);



});

Route::get('sap-cust-contact-map', [MobileCustomerController::class, 'contactsMap']);
Route::get('sap-cust-address-map', [MobileCustomerController::class, 'addressMap']);
Route::get('sap-cust-saleemp-map', [MobileCustomerController::class, 'salesEmpMap']);

Route::get('sap-cust-cat-map', [MobileCustomerController::class, 'categoryMap']);


Route::post('/mobile-login', [MobileAuthController::class, 'login']);



