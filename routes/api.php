<?php

use App\Http\Controllers\Auth\SocialNetworkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:api')->get('/user', function (Request $request) {

    return $request->user();
});


Route::middleware(ApiAuthenticate::class)->get('/userData', function (Request $request) {
    $user = ['user' => $request->user()];
    return $user;
});
Route::post("/executePaymentPayPal", "Payment\PaymentController@executePaymentPayPal")->middleware('auth.body');
Route::post("/createPaymentPayPal", "Payment\PaymentController@createPaymentPayPal")->middleware('auth.body');
Route::get("/createPaymentPaymentez", "Payment\PaymentController@createPaymentPaymentez")->middleware('auth.body');
Route::get("/", "Payment\PaymentController@hi");


Route::post("/login", "Auth\ApiLoginController@loginRest");

Route::middleware('publicApi')->group(function () {
    Route::get('/send-reward', 'Api\CustomerAppController@sendReward')->name('sendReward');//GAMIFICATION ROUTE
    Route::get('/send-reward', 'Api\CustomerAppController@sendReward')->name('sendReward');//GAMIFICATION ROUTE
    Route::get(
        '/event/reward/typeEvent',
        [SocialNetworkController::class, 'handleSendRewardEmailUser']
    )->name('event.reward.typeEvent');

    Route::post('/auth/with/meetclic/login', 'Auth\MeetclicController@login')->name('loginMeetclic');
    Route::post('/auth/with/meetclic/register', 'Auth\MeetclicController@register')->name('registerMeetclic');
    Route::post('/business/searchNearbyBusinesses', 'Api\BusinessAppController@searchNearbyBusinesses')->name('searchNearbyBusinesses');
    Route::post('/business/searchNearbyBusinessesShopManager', 'Api\BusinessAppController@searchNearbyBusinessesShopManager')->name('searchNearbyBusinessesShopManager');

    Route::post('/business/getCategoriesBusiness', 'Api\BusinessAppController@getCategoriesBusiness')->name('getCategoriesBusiness');

    Route::post('/auth/with/resendVerificationByEmail', 'Auth\MeetclicController@resendVerificationByEmail')->name('resendVerificationByEmail');
    Route::post('/business/businessDetails', 'Api\BusinessAppController@businessDetails')->name('searchNearbyBusinesses');
    Route::get('/api-information/consultar-cedula-legal', 'Api\CustomerAppController@consultarCedula')->name('consultarCedula');
    Route::post('/saveCustomer', 'Api\CustomerAppController@saveCustomerApi')->name('saveCustomerApi');
    Route::post('/saveMaritimeDepartureApi', 'Api\CustomerAppController@saveMaritimeDepartureApi')->name('saveMaritimeDepartureApi');
    Route::get('/getDeparturesWithCustomers', 'Api\BusinessAppController@getDeparturesWithCustomers')->name('getDeparturesWithCustomers');
    Route::get('/setKichwaText', 'MintonPages\MintonPagesController@setKichwaText')->name('setKichwaText');
    Route::get('/setTxtDataCastellano', 'MintonPages\MintonPagesController@setTxtDataCastellano')->name('setCastellanoText');
    Route::post('/traductor/getDictionaryByLanguage', 'Api\CustomerAppController@getDictionaryByLanguage')->name('getDictionaryByLanguage');
    Route::post("/gamification/GamificationByProcess/getAdminGamificationFrontend", "Gamification\GamificationByProcessController@getAdminGamificationFrontend")->name('getAdminGamificationFrontend');
    Route::post("/gamification/GamificationByProcess/getAdminGamificationFrontendHome", "Gamification\GamificationByProcessController@getAdminGamificationFrontendHome")->name('getAdminGamificationFrontendHome');

    Route::post("/frontend/shop-page/get-admin", "Gamification\GamificationByProcessController@getAdminShopPageByBusiness")->name('getAdminShopPageByBusiness');

    Route::get('/test/json', function (Request $request) {
        return response()->json([
            'success' => true,
            'method' => 'GET',
            'message' => 'API funcionando correctamente',
            'ip' => $request->ip(),
            'time' => now()->toDateTimeString(),
        ]);
    });
    Route::post('/test/json', function (Request $request) {
        return response()->json([
            'success' => true,
            'method' => 'POST',
            'message' => 'API funcionando correctamente',
            'data' => $request->all(), // lo que mandes en el body te lo devuelve
            'ip' => $request->ip(),
            'time' => now()->toDateTimeString(),
        ]);
    });

    Route::post('/business/searchNearbyRoutesManager', 'Api\BusinessAppController@searchNearbyRoutesManager')->name('searchNearbyRoutesManager');
    Route::post('/route-manager/getRouteManagerById', 'Api\BusinessAppController@getRouteManagerById')->name('getRouteManagerById');
    Route::post('/business/searchNearbyEventsManager', 'Api\BusinessAppController@searchNearbyEventsManager')->name('searchNearbyEventsManager');

});

Route::get('/auth/loginWith/google/redirect', 'Auth\AuthGoogleController@redirectToGoogle')->name('redirectGoogle');
Route::get('/auth/loginWith/google/callback', 'Auth\AuthGoogleController@handleGoogleCallback')->name('callbackGoogle');


Route::post("/register", "Auth\ApiLoginController@registerRest");
Route::group(['middleware' => 'auth:api'], function () {
    Route::get("/viewDataAdmin", "Auth\ApiLoginController@viewDataRest");
    Route::get("/viewData", "Auth\ApiLoginController@viewDataRest");

    Route::get("/user", function (Request $request) {
        return $request->user();
    });

});

Route::post("/executePaymentPayPalEvents", "Payment\PaymentController@executePaymentPayPalEvents")->middleware('auth.body');
Route::post("/createPaymentPayPalEvents", "Payment\PaymentController@createPaymentPayPalEvents")->middleware('auth.body');


Route::prefix('pointsales')->group(function () {

    // 🔓 LOGIN (sin token)
    Route::post('/login', 'Auth\MeetclicController@loginPointSales');

    // 🔒 TODO lo demás protegido
    Route::middleware(['pointsales.auth'])->group(function () {
        Route::get('/products-sales', 'PointSales\ProductController@getProductsSales');
        Route::post('/business/customer/admin', 'Crm\CustomerController@getAdminBusiness');

        Route::post('/generate-ticket', 'PointSales\ProductController@generateTicket');
        Route::post('/business/customer/save', 'PointSales\ProductController@businessCustomerByPointSales')->name('businessCustomerByPointSales');


        Route::post('/transform-draft-invoice-register', 'PointSales\ProductController@transformDraftInvoiceRegister');

        Route::get('/tickets-sales', 'PointSales\TicketManagerController@getTicketsSales');

        Route::get('/catalog-measure', 'PointSales\ProductController@getCatalogMeasure');
        Route::get('/catalog-tax', 'PointSales\ProductController@getCatalogTax');

        Route::post('/product-type-save', 'PointSales\ProductController@setProductTypeSave');
        Route::post('/product-type-update', 'PointSales\ProductController@setProductTypeUpdate');

        Route::post('/product-item-recipe-save', 'PointSales\ProductController@setProductItemRecipeSave');
        Route::post('/product-recipe-yield-save', 'PointSales\ProductController@setProductRecipeYieldSave');
        Route::post('/product-recipe-yield-get', 'PointSales\ProductController@getProductRecipeYield');

        Route::get('/products-sales-recipe', 'PointSales\ProductController@getProductsRecipeSales');
        Route::post('/save-product-recipe', 'PointSales\ProductController@saveProductRecipe');

        Route::get('/products-by-type-for-recipe', 'PointSales\ProductController@getProductsByTypeForRecipe');
        Route::get('/products-management', 'PointSales\ProductController@getProductsManagement');

        Route::get('/products-categories-by-business', 'PointSales\ProductController@getProductsCategoriesByBusiness');

        Route::get('/category-by-business', 'PointSales\ProductController@getCategoryByBusiness');
        Route::post('/category-by-business-save', 'PointSales\ProductController@setCategoryByBusinessSave');
        Route::post('/category-by-business-update', 'PointSales\ProductController@setCategoryByBusinessUpdate');

        Route::get('/subcategory-by-business', 'PointSales\ProductController@getSubCategoryByBusiness');
        Route::post('/subcategory-by-business-save', 'PointSales\ProductController@setSubCategoryByBusinessSave');
        Route::post('/subcategory-by-business-update', 'PointSales\ProductController@setSubCategoryByBusinessUpdate');

        Route::get('/generate-keys-manager', 'PointSales\ProductController@generateKeysManager');


        Route::post('/generate-movement-product', 'PointSales\ProductController@generateMovementProduct');


        Route::post('/generate-movement-product', 'PointSales\ProductController@generateMovementProduct');

        Route::post(
            '/get-user-point-of-sale-cash',
            'PointSales\ManagementCashController@getUserPointOfSaleCash'
        );

        Route::post(
            '/open-point-of-sale-cash',
            'PointSales\ManagementCashController@openPointOfSaleCash'
        );
        Route::post(
            '/close-point-of-sale-cash',
            'PointSales\ManagementCashController@closePointOfSaleCash'
        );

        Route::get(
            '/get-cash-movements',
            'PointSales\ManagementCashController@getCashMovements'
        );
        Route::post(
            '/get-point-of-sale-cash-close-summary',
            'PointSales\ManagementCashController@getPointOfSaleCashCloseSummary'
        );
        Route::post(
            '/generate-movement-cash',
            'PointSales\ManagementCashController@generateMovementCash'
        );
        Route::get('/cash-reasons-search', 'PointSales\ManagementCashController@cashReasonsSearch');

    });

});
Route::prefix("v1")
    ->middleware("agent")
    ->group(function () {

        Route::get(
            "/business/{id}/agent",
            "Api\AgentController@getBusinessDataAgent"
        );


        Route::post('/business-process/check-availability-by-business', 'Api\AgentController@checkAvailabilityByBusiness')->name('check-availability-by-business-api');
        Route::post('/business-process/check-availability-by-date', 'Api\AgentController@getAvailableByDate')->name('check-availability-by-date');

    });
