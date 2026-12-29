<?php
//FRONTEND-ROUTES
namespace App\Routes;
use Route;
class FrontendCmsCityBook
{
    public function __construct(array $attributes = [])
    {

        $this->initRoutes([]);
    }

    public function initRoutes($params)
    {
        Route::get('/', function () {

            $lang = App::getLocale();
            return redirect()->route('homeEatPura', ['language' => $lang]);
        })->name('homePage');
        Route::group(['prefix' => '{language}', 'middleware' => ['frontendCityBook']], function () {
            Route::get('/search', 'Frontend\FrontendCityBookController@search')->name('search');//GAMIFICATION ROUTE
            Route::get('/listing5', 'Frontend\FrontendCityBookController@listing5')->name('listing5');
            Route::get('/listingSingle/{id?}', 'Frontend\FrontendCityBookController@listingSingle')->name('listingSingle');
            Route::get('/listingSingle2', 'Frontend\FrontendCityBookController@listingSingle2')->name('listingSingle2');
            Route::get('/listingSingle3', 'Frontend\FrontendCityBookController@listingSingle3')->name('listingSingle3');
            Route::get('/listingSingle4', 'Frontend\FrontendCityBookController@listingSingle4')->name('listingSingle4');
            Route::get('/blog', 'Frontend\FrontendCityBookController@blog')->name('blog');
            Route::get('/howItWorks', 'Frontend\FrontendCityBookController@howItWorks')->name('authorSingle');
            Route::get('/dashboardMyProfile', 'Frontend\FrontendCityBookController@dashboardMyProfile')->name('dashboardMyProfile');
            Route::get('/blogSingle', 'Frontend\FrontendCityBookController@blogSingle')->name('blogSingle');
            Route::get('/dashboardMyProfileAddListing', 'Frontend\FrontendCityBookController@dashboardMyProfileAddListing')->name('dashboardMyProfileAddListing');
            Route::get('/header2', 'Frontend\FrontendCityBookController@header2')->name('header2');
            Route::get('/footerFixed', 'Frontend\FrontendCityBookController@footerFixed')->name('footerFixed');
//CMS-TEMPLATE-MENU-ACTION
            Route::get('/comingSoon', 'Frontend\FrontendCityBookController@comingSoon')->name('comingSoon');
            Route::get('/contactUsBee', 'Frontend\FrontendCityBookController@contactUsBee')->name('contactUsBee');
            Route::get('/aboutUsBee', 'Frontend\FrontendCityBookController@aboutUsBee')->name('aboutUsBee');//GAMIFICATION ROUTE
            Route::get('/maskana', 'Frontend\FrontendCityBookController@maskana')->name('maskana');//GAMIFICATION ROUTE
            Route::get('/karay', 'Frontend\FrontendCityBookController@karay')->name('karay');
            Route::get('/participantes/{id?}', 'Frontend\FrontendCityBookController@participantes')->name('participantes');//GAMIFICATION ROUTE

            Route::get('/ourServicesBee', 'Frontend\FrontendCityBookController@ourServicesBee')->name('ourServicesBee');
            Route::get('/shopBee', 'Frontend\FrontendCityBookController@shopBee')->name('shopBee');
            Route::get('/dictionary/{type}', 'Frontend\FrontendCityBookController@getDictionaryType')->name('dictionaryType');//CMS-TEMPLATE-MENU-ACTION---KICHWA-CASTILIAN
            Route::post("/dictionary/dictionaryKichwaToCastilian/admin", "Frontend\FrontendCityBookController@getDictionaryKichwaToCastilianAdmin")->name('getDictionaryKichwaToCastilianAdmin');
            Route::post("/apuntes/admin", "Frontend\FrontendCityBookController@getApuntesAdmin")->name('getApuntesAdmin');


            Route::get("/dictionary/dictionaryKichwaToCastilian/listS2admin", "Frontend\FrontendCityBookController@getListS2DictionaryKichwaToCastilianAdmin")->name('getListS2DictionaryKichwaToCastilianAdmin');

            Route::get('/contactUs', 'Frontend\FrontendCityBookController@contactUs')->name('contactUs');
            Route::get('/productFlowers', 'Frontend\FrontendCityBookController@productFlowers')->name('productFlowers');
            Route::get('/productFrozen', 'Frontend\FrontendCityBookController@productFrozen')->name('productFrozen');
            Route::get('/productFruits', 'Frontend\FrontendCityBookController@productFruits')->name('productFruits');
            Route::get('/productBox', 'Frontend\FrontendCityBookController@productBox')->name('productBox');
            Route::get('/productProducts', 'Frontend\FrontendCityBookController@productProducts')->name('productProducts');

            Route::get('/FAQ', 'Frontend\FrontendCityBookController@FAQ')->name('FAQ');

            Route::get('/aboutUs', 'Frontend\FrontendCityBookController@aboutUs')->name('aboutUs');




            Route::get('/activities', 'Frontend\FrontendCityBookController@activities')->name('activities');
            Route::get('/rewards', 'Frontend\FrontendCityBookController@rewards')->name('rewards');
            Route::get('/pricing', 'Frontend\FrontendCityBookController@pricing')->name('pricing');

            Route::post("/business/adminBee", "Business\BusinessController@getAdminBee");
            Route::get('/business-details/{id?}/{type?}', 'Frontend\FrontendCityBookController@businessDetails')->name('businessDetails');//GAMIFICATION ROUTE
            Route::get('/business-pullkay/{id?}', 'Frontend\FrontendCityBookController@businessPullkay')->name('businessPullkay');//GAMIFICATION ROUTE

            Route::get('/authorSingle/{id?}', 'Frontend\FrontendCityBookController@authorSingle')->name('authorSingle');


            Route::get('/categoriesSearchBee', 'Frontend\FrontendCityBookController@categoriesSearchBee')->name('categoriesSearchBee');
            Route::post('/searchBusinessBee', 'Frontend\FrontendCityBookController@searchBusinessBee')->name('searchBusinessBee');
            Route::get('/howItWorks', 'Frontend\FrontendCityBookController@howItWorks')->name('howItWorks');//GAMIFICATION ROUTE
            Route::get('/ourAllies', 'Frontend\FrontendCityBookController@ourAllies')->name('ourAllies');//GAMIFICATION ROUTE
            Route::get('/shop-business-antes', 'Frontend\FrontendCityBookController@shopBusiness')->name('shopBusinessAntes');//GAMIFICATION ROUTE
            Route::get('/shop-business', 'Frontend\FrontendCityBookController@shopBusinessV2')->name('shopBusiness');//MAIN HOME CMS-TEMPLATE-home

            Route::get('/report-view-manager', 'Frontend\FrontendCityBookController@reportViewManager')->name('reportViewManager');//GAMIFICATION ROUTE
            Route::post('/tracking/reports/getReportData', 'Frontend\FrontendCityBookController@getTrackingReportData')->name('getTrackingReportData');//GAMIFICATION ROUTE

            Route::get('/prices', 'Frontend\FrontendCityBookController@prices')->name('prices');

            Route::get('/account/', 'Frontend\FrontendCityBookController@account')->name('profileAccount');//GAMIFICATION ROUTE
            Route::get('/accountV2/', 'Frontend\FrontendCityBookController@accountV2')->name('profileAccountV2');//GAMIFICATION ROUTE

            Route::get('/orders/', 'Frontend\FrontendCityBookController@orders')->name('orders');//GAMIFICATION ROUTE

            Route::get('/myProfile', 'Frontend\FrontendCityBookController@myProfile')->name('myProfile');//GAMIFICATION ROUTE
            Route::get('/suggestionsMailBox', 'Frontend\FrontendCityBookController@suggestionsMailBox')->name('suggestionsMailBox');//GAMIFICATION ROUTE
            Route::get('/password', 'Frontend\FrontendCityBookController@password')->name('password');//GAMIFICATION ROUTE
            Route::get('/business', 'Frontend\FrontendCityBookController@business')->name('business');//GAMIFICATION ROUTE
            Route::get('/businessEmployer', 'Frontend\FrontendCityBookController@businessEmployer')->name('businessEmployer');//GAMIFICATION ROUTE

            Route::get('/bee', 'Frontend\FrontendCityBookController@bee')->name('bee');
            Route::get('/reviewsTo', 'Frontend\FrontendCityBookController@reviewsTo')->name('reviewsTo');
            Route::get('/listingsQueen', 'Frontend\FrontendCityBookController@listingsQueen')->name('listingsQueen');

            Route::get('/pointsSales/', 'Frontend\FrontendCityBookController@pointsSales')->name('pointsSales');//GAMIFICATION ROUTE
            Route::get('/boardingEmbarkation/', 'Frontend\FrontendCityBookController@boardingEmbarkation')->name('boardingEmbarkation');//GAMIFICATION ROUTE
            Route::get('/boarding-embarkation-management', 'Frontend\FrontendCityBookController@boardingEmbarkationManagement')->name('boardingEmbarkationManagement');//GAMIFICATION ROUTE


            Route::get('/presentationCard/{id?}/{type?}', 'Frontend\FrontendCityBookController@presentationCard')->name('presentationCard');

            Route::get('/ricksichishun', 'Frontend\ChaskishimiController@index')->name('ricksichishun');//GAMIFICATION ROUTE
            Route::get('/yachashun', 'Frontend\ChaskishimiController@yachashun')->name('yachashun');//GAMIFICATION ROUTE
            Route::get('/apuntes', 'Frontend\ChaskishimiController@apuntes')->name('apuntes');//GAMIFICATION ROUTE
            Route::get('/diccionario', 'Frontend\ChaskishimiController@diccionario')->name('diccionario');//GAMIFICATION ROUTE
            Route::get('/traductor', 'Frontend\ChaskishimiController@traductor')->name('traductor');//GAMIFICATION ROUTE
            Route::get('/homeBackLine', 'Frontend\BackLineController@index')->name('homeBackLine');//GAMIFICATION ROUTE
            Route::get('/events-manager', 'Frontend\FrontendCityBookController@eventsManager')->name('events-manager');//GAMIFICATION ROUTE


            Route::get('/shop/business/{id?}', 'Frontend\FrontendController@shopPage')->name('shop-business');//GAMIFICATION ROUTE


            Route::get('/homeEatPura', 'Frontend\EatPuraController@index')->name('homeEatPura');
            Route::get('/userAccount', 'Frontend\EatPuraController@userAccount')->name('userAccount');
            Route::get('/shopPage', 'Frontend\EatPuraController@shopPage')->name('shopPage');

            Route::get('/checkoutPage', 'Frontend\EatPuraController@checkoutPage')->name('checkoutPage');

            Route::post("/shopPage/product/productShopAdmin", "Frontend\EatPuraController@getProductShopAdmin")->name('getProductShopAdmin');

            Route::post("/shopPage/product/productShopAdmin", "Frontend\EatPuraController@getProductShopAdmin")->name('getProductShopAdmin');

            Route::post('/user/equals/emailUniqueCheckout', 'Frontend\EatPuraController@validateEmailCheckout')->name('validateEmailCheckout');//TODO VERIFY

            Route::post('customerUserShop/saveCustomerAddressInformationShop', 'Frontend\CustomerUserShopController@saveCustomerAddressInformationShop')->name('saveCustomerAddressInformationShop');; //




            Route::get('/generateElectronicReceiptsGenerateInformation', 'Frontend\ManagerDocumentController@generateElectronicReceiptsGenerateInformation')->name('generateElectronicReceiptsGenerateInformation');
            Route::get('/managementElectronicReceiptsGenerateInformation', 'Frontend\ManagerDocumentController@managementElectronicReceiptsGenerateInformation')->name('managementElectronicReceiptsGenerateInformation');
            Route::post('/generateInformationElectronic', 'Frontend\ManagerDocumentController@generateInformationElectronic')->name('generateInformationElectronic');


            Route::get('/getDataInteraction', 'Frontend\ManagerDocumentController@getDataInteraction')->name('getDataInteraction');

            Route::get('/kineticDisc', 'Frontend\ManagerDocumentController@kineticDisc')->name('kineticDisc');




            Route::get('/dictionary-words-management', 'Frontend\FrontendCityBookController@dictionaryWordsManagement')->name('dictionary-words-management');


            Route::get('/management-products-generate-information', 'Frontend\ManagerDocumentController@managementProductsGenerateInformation')->name('managementProductsGenerateInformation');
            Route::post('/products-generate-information', 'Frontend\ManagerDocumentController@productsGenerateInformation')->name('productsGenerateInformation');
            Route::post('/measure-conversion/by-type', 'Frontend\ManagerDocumentController@measureConversionByType')->name('measureConversionByType');


            Route::get('/shop-business-resource/{slug}', 'Frontend\FrontendPagesDynamicController@renderDynamicPage')->where('slug', '[a-zA-Z0-9-]+')->name('shopBusinessResource');
            Route::get('/rondin-manager', 'Frontend\FrontendPagesDynamicController@rondinManager')->name('rondinManager');
            Route::post('/rondin/score/save-data', 'Frontend\FrontendPagesDynamicController@rondinManagerSave')->name('rondin.score.saveData');


            Route::get('/rondin-management', 'Frontend\FrontendCityBookController@rondinManagement')->name('rondin-management');



        });
 }
}

