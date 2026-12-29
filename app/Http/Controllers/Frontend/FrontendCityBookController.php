<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Controllers\FrontendBaseController;
use App\Models\Events\EventBusinessPrize;
use App\Models\Events\MapZoneEvent;
use App\Models\FrontendCityBookManager;
use App;
use App\Models\Tourism\TouristGuide;
use App\Services\BusinessAppService;
use App\Utils\Tracking\TrackingReportUtil;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use InvalidArgumentException;
use Throwable;
use Illuminate\Support\Facades\Validator;

class FrontendCityBookController extends FrontendBaseController
{
    const LAYOUT_MAIN = 'cityBook';
    const LAYOUT_PRESENTATION_CARD = 'presentationCard';

    const PROJECT_NAME_FOLDER = "managerSystemTest";
    public $modelInit = null;
    public $modelInitLanguage = null;

    public function __construct(BusinessAppService $service)
    {
        $this->modelInit = new FrontendCityBookManager();
        $this->modelInitLanguage = new App\Models\LanguageConfigManager();
        $this->serviceUser = $service;
    }

    public function eventsManager($language = 'es')
    {
        $project = "eventsManager";
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.indexPage';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'eventsManager',
            'paramsRequest' => $paramsRequest
        ]);

        return view($renderView, $paramsSend);
    }

    public function managerInvitationOtavalo($language = 'es', $document = null)
    {
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];

        if ($document == null) {

            $renderView = "errors.modelsView.404";
            return view($renderView, ['error' => 'Parametros mal enviados.!']);

        } else {

            $renderView = self::LAYOUT_MAIN . '.web.invitations.otavalo';
            $modelPage = $this->modelInit;
            $paramsRequest = [];
            $paramsRequest['language'] = $language;
            $paramsRequest['id'] = $document;

            $paramsSend = $modelPage->getParamsPage([
                'page' => 'managerInvitationOtavalo',
                'id' => $document,
                'paramsRequest' => $paramsRequest

            ]);

            if ($paramsSend['viewPage']) {
                return view($renderView, $paramsSend);
            } else {
                return view('errors.modelsView.404', ['msg' => 'No existe informacion de esta persona.']);
            }

            return view($renderView, $paramsSend);
        }
    }

    public function homePage($language = 'es', $type = 1)
    {


        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.homePage';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $paramsRequest['type'] = $type;

        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'homePage',
            'paramsRequest' => $paramsRequest
        ]);

        return view($renderView, $paramsSend);
    }

    public function account($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.web.account';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'account',
            'paramsRequest' => $paramsRequest

        ]);
        if ($paramsSend['dataManagerPage']['menuAccountManagementUser']['success']) {

            return view($renderView, $paramsSend);

        }
        return view($renderView, $paramsSend);
    }
    public function accountV2($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.web.account-v2';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'account',
            'paramsRequest' => $paramsRequest

        ]);
        $params = [
            'filters' => [
                'search_value' => [
                    'term' => ''
                ],
                'category_id' => 'all'
            ]
        ];
        $data = $this->serviceUser->getCategoriesBusiness($params);
        $yapitaMenu = $this->getMenuYapita($paramsSend);
        $paramsSend["categories"] = $data;
        $paramsSend["yapitaMenu"] = $yapitaMenu;
        if ($paramsSend['dataManagerPage']['menuAccountManagementUser']['success']) {

            return view($renderView, $paramsSend);

        }
        return view($renderView, $paramsSend);
    }
    public function orders($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.web.account';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;

        $paramsSend = $modelPage->getParamsPage([
            'page' => 'orders',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function pointsSales($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.management.pointsSales.index';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'pointsSales',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function boardingEmbarkation($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.management.boardingEmbarkation.index';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'boardingEmbarkation',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);

    }

    public function boardingEmbarkationManagement($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.management.boardingEmbarkationManagement.index';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'boardingEmbarkationManagement',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function myProfile($language = 'es')//CMS-TEMPLATE-MY-PROFILE-ACTION
    {

        $renderView = self::LAYOUT_MAIN . '.web.account';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;

        $paramsSend = $modelPage->getParamsPage([
            'page' => 'myProfile',
            'paramsRequest' => $paramsRequest
        ]);
        return view($renderView, $paramsSend);

    }

    public function suggestionsMailBox($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.web.account';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'suggestionsMailBox',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function password($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.web.account';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'password',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function bee($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.web.account';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'bee',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function business($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.management.business.index';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'business',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function businessEmployer($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.management.businessEmployer.index';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'businessEmployer',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function reviewsTo($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.web.account';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'reviewsTo',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function listingsQueen($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.web.account';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'listings',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function prices($language = 'es', $type = 1)
    {

        $renderView = self::LAYOUT_MAIN . '.web.prices';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $paramsRequest['type'] = $type;

        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'prices',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function search($language = 'es')
    {
        $dataPost = Request::all();
        $search_term = isset($dataPost['keywords']) ? $dataPost['keywords'] : null;
        $category = isset($dataPost['category']) ? $dataPost['category'] : null;

        $renderView = self::LAYOUT_MAIN . '.web.search';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $paramsRequest['keywords'] = $search_term;
        $paramsRequest['category'] = $category;

        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'search',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function searchBusinessBee($language = 'es')
    {

        $dataPost = Request::all();
        $modelPage = $this->modelInit;
        $result = $modelPage->getValuesBusiness($dataPost);
        $result = ['items' => $result];
        return Response::json(
            $result
        );
    }

    public function businessPullkay($language = 'es', $id = null, $type = 2)
    {
        if ($id) {
            $nameProcess = 'businessPullkay';
            $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
            $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
            $language = $languageManager['language'];
            $paramsRequest = [];
            $paramsRequest['language'] = $language;
            $paramsRequest['id'] = $id;
            $paramsRequest['type'] = $type;

            $modelPage = $this->modelInit;
            $paramsSend = $modelPage->getParamsPage([
                'page' => $nameProcess,
                'paramsRequest' => $paramsRequest

            ]);

            if ($paramsSend['viewPage']) {
                return view($renderView, $paramsSend);
            } else {
                return view('errors.modelsView.404', ['msg' => 'No existe informacion de esta Empresa.']);
            }

        } else {
            return view('errors.modelsView.404', ['msg' => 'No se envio los parametros correctos.']);

        }
    }

    public function businessDetails($language = 'es', $id = null, $type = 2)
    {
        if ($id) {
            $nameProcess = 'businessDetails';
            $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
            $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
            $language = $languageManager['language'];
            $paramsRequest = [];
            $paramsRequest['language'] = $language;
            $paramsRequest['id'] = $id;
            $paramsRequest['type'] = $type;

            $modelPage = $this->modelInit;
            $paramsSend = $modelPage->getParamsPage([
                'page' => $nameProcess,
                'paramsRequest' => $paramsRequest

            ]);

            if ($paramsSend['viewPage']) {
                return view($renderView, $paramsSend);
            } else {
                return view('errors.modelsView.404', ['msg' => 'No existe informacion de esta Empresa.']);
            }

        } else {
            return view('errors.modelsView.404', ['msg' => 'No se envio los parametros correctos.']);

        }
    }


    public function categoriesSearchBee($language = 'es')
    {
        $model = new App\Models\BusinessCategories();
        $dataPost = Request::all();

        $result = $model->getCategoriesSearchBee($dataPost);
        return Response::json(
            $result
        );
    }


    public function blog($language = 'es')
    {
        $nameProcess = 'blog';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

//new
    public function contactUs($language = 'es')
    {
        $nameProcess = 'contactUs';
        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.contactUs';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function contactUsBee($language = 'es')
    {
        $nameProcess = 'contactUs';
        $renderView = self::LAYOUT_MAIN . '.web.contactUs';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    //new
    public function productFlowers($language = 'es')
    {
        $nameProcess = 'productFlowers';
        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.productFlowers';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    //new
    public function productProducts($language = 'es')
    {
        $nameProcess = 'productProducts';
        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.productProducts';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    //new
    public function productFrozen($language = 'es')
    {
        $nameProcess = 'productProducts';
        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.productProducts';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    //new
    public function productFruits($language = 'es')
    {
        $nameProcess = 'productFruits';
        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.productFruits';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    //new
    public function productBox($language = 'es')
    {
        $nameProcess = 'productBox';
        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.productBox';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    //new
    public function FAQ($language = 'es')
    {
        $nameProcess = 'contactUs';

        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.contactUs';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function howItWorks($language = 'es')
    {
        $nameProcess = 'howItWorks';
        $renderView = self::LAYOUT_MAIN . '.web.howItWorks';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }


    public function ourAllies($language = 'es')
    {
        $dataPost = Request::all();
        $search_term = isset($dataPost['keywords']) ? $dataPost['keywords'] : null;
        $category = isset($dataPost['category']) ? $dataPost['category'] : null;

        $renderView = self::LAYOUT_MAIN . '.web.search';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $paramsRequest['keywords'] = $search_term;
        $paramsRequest['category'] = $category;

        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'search',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function getDictionaryType($language = 'es', $type = -1)//CMS-TEMPLATE-MENU-CONTROLLER---KICHWA-CASTILIAN
    {
        $nameProcess = 'dictionaryType';
        $renderView = self::LAYOUT_MAIN . '.web.dictionaryType';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $dataPost = Request::all();

        $paramsRequest = $dataPost;
        $paramsRequest['type'] = $type;
        $paramsRequest['language'] = $language;

        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);

    }

    public function getDictionaryKichwaToCastilianAdmin()//CMS-TEMPLATE-MENU-CONTROLLER---KICHWA-CASTILIAN
    {

        $dataPost = Request::all();
        $model = new App\Models\Dictionary\DictionaryByWords();
        $result = $model->getDictionaryData($dataPost);

        return Response::json(
            $result
        );
    }

    public function getListS2DictionaryKichwaToCastilianAdmin()//CMS-TEMPLATE-MENU-CONTROLLER---KICHWA-CASTILIAN
    {

        $dataPost = Request::all();
        $model = new App\Models\Dictionary\DictionaryByWords();
        $result = $model->getListS2DictionaryData($dataPost);

        return Response::json(
            $result
        );
    }

    public function getApuntesAdmin($language = 'es')//CMS-TEMPLATE-MENU-CONTROLLER---KICHWA-CASTILIAN
    {

        $dataPost = Request::all();
        $model = new App\Models\LanguageCourses\LanguageCourseBySection();
        $result = $model->getApuntesChaskishimiData($dataPost);

        return Response::json(
            $result
        );
    }

//new

    public function aboutUs($language = 'es')
    {
        $nameProcess = 'aboutUs';
        $project = self::PROJECT_NAME_FOLDER;
        $renderView = self::LAYOUT_MAIN . '.web.' . $project . '.aboutUs';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    //news
    public function rewards($language = 'es')
    {
        $nameProcess = 'rewards';

        $allowViewGaming = env('allowGaming');
        $renderView = $allowViewGaming ? self::LAYOUT_MAIN . '.web.rewards' : self::LAYOUT_MAIN . '.web.coming-soon';

        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function aboutUsBee($language = 'es')
    {
        $nameProcess = 'aboutUs';
        $renderView = self::LAYOUT_MAIN . '.web.aboutUs';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function ourServicesBee($language = 'es')
    {
        $nameProcess = 'ourServicesBee';
        $renderView = self::LAYOUT_MAIN . '.web.ourServices';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }


    public function activities($language = 'es')
    {
        $nameProcess = 'activities';
        $allowViewGaming = env('allowGaming');
        $renderView = $allowViewGaming ? self::LAYOUT_MAIN . '.web.activities' : self::LAYOUT_MAIN . '.web.coming-soon';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function shopBee($language = 'es')
    {
        $nameProcess = 'shop';

        $allowViewGaming = env('allowGaming');
        $renderView = $allowViewGaming ? self::LAYOUT_MAIN . '.web.shop' : self::LAYOUT_MAIN . '.web.coming-soon';

        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function authorSingle($language = 'es', $id = null)
    {
        $nameProcess = 'authorSingle';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $paramsRequest['id'] = $id;

        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);
        $tourismData = TouristGuide::getDataByUserId(
            $id
        );
        $paramsSend ["dataManagerPage"] ['authorSingleData']["tourismData"] = $tourismData;
        return view($renderView, $paramsSend);
    }


    public function pricing($language = 'es')
    {
        $nameProcess = 'pricing';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function dashboardMyProfile($language = 'es')
    {
        $nameProcess = 'dashboardMyProfile';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function blogSingle($language = 'es')
    {
        $nameProcess = 'blogSingle';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function dashboardMyProfileAddListing($language = 'es')
    {
        $nameProcess = 'dashboardMyProfileAddListing';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function comingSoon($language = 'es')
    {
        $nameProcess = 'comingSoon';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function header2($language = 'es')
    {
        $nameProcess = 'header2';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function footerFixed($language = 'es')
    {
        $nameProcess = 'footerFixed';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function listingSingle($language = 'es')
    {
        $nameProcess = 'listingSingle';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function listingSingle2($language = 'es')
    {
        $nameProcess = 'listingSingle2';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function listingSingle3($language = 'es')
    {
        $nameProcess = 'listingSingle3';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function listingSingle4($language = 'es')
    {
        $nameProcess = 'listingSingle4';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function listing5($language = 'es')
    {
        $nameProcess = 'listing5';
        $renderView = self::LAYOUT_MAIN . '.web.' . $nameProcess;
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    //ECCOMERCE
    public function productDetails($language = 'es', $id = null)
    {
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        if ($id == null) {
            $renderView = "errors.modelsView.404";
            return view($renderView, ['error' => 'Parametros mal enviados.!']);

        } else {

            $renderView = self::LAYOUT_MAIN . '.web.productDetails';
            $modelPage = $this->modelInit;
            $paramsRequest = [];
            $paramsRequest['language'] = $language;
            $paramsRequest['id'] = $id;
            $paramsSend = $modelPage->getParamsPage([
                'page' => 'productDetails',
                'productId' => $id,
                'paramsRequest' => $paramsRequest

            ]);
            return view($renderView, $paramsSend);
        }

    }

    public function cart($language = 'es')
    {

        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];

        $renderView = self::LAYOUT_MAIN . '.web.cart';
        $modelPage = $this->modelInit;
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'cart',
            'paramsRequest' => $paramsRequest
        ]);
        return view($renderView, $paramsSend);
    }

    public function checkout($language = 'es')
    {

        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];


        $renderView = self::LAYOUT_MAIN . '.web.checkout';

        $modelPage = $this->modelInit;
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'checkout',
            'paramsRequest' => $paramsRequest
        ]);
        return view($renderView, $paramsSend);
    }

    public function checkoutDetails($language = 'es', $id = null, $checkout = null)
    {
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];

        if ($id == null) {

            $renderView = "errors.modelsView.404";
            return view($renderView, ['error' => 'Parametros mal enviados.!']);

        } else {


            $renderView = self::LAYOUT_MAIN . '.web.checkoutDetails';

            $modelPage = $this->modelInit;
            $paramsRequest = [];
            $paramsRequest['language'] = $language;
            $paramsRequest['id'] = $id;
            $paramsRequest['checkout'] = $checkout;

            $paramsSend = $modelPage->getParamsPage([
                'page' => 'checkoutDetails',
                'id' => $id,
                'paramsRequest' => $paramsRequest

            ]);
            return view($renderView, $paramsSend);
        }

    }

    public function presentationCard($language = 'es', $id = null, $type = 2)
    {
        if ($id) {
            $nameProcess = 'businessDetails';
            $renderView = self::LAYOUT_PRESENTATION_CARD . '.web.' . $nameProcess;
            $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
            $language = $languageManager['language'];
            $paramsRequest = [];
            $paramsRequest['language'] = $language;
            $paramsRequest['id'] = $id;
            $paramsRequest['type'] = $type;

            $modelPage = $this->modelInit;
            $paramsSend = $modelPage->getParamsPage([
                'page' => $nameProcess,
                'paramsRequest' => $paramsRequest

            ]);

            if ($paramsSend['viewPage']) {
                return view($renderView, $paramsSend);
            } else {
                return view('errors.modelsView.404', ['msg' => 'No existe informacion de esta Empresa.']);
            }

        } else {
            return view('errors.modelsView.404', ['msg' => 'No se envio los parametros correctos.']);

        }
    }

    public function dictionaryWordsManagement($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.management.dictionaryWordsManagement.index';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'dictionaryWordsManagement',
            'paramsRequest' => $paramsRequest

        ]);

        return view($renderView, $paramsSend);
    }

    public function rondinManagement($language = 'es')
    {

        $renderView = self::LAYOUT_MAIN . '.management.rondinManagement.index';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => 'rondinManagement',
            'paramsRequest' => $paramsRequest

        ]);
        return view($renderView, $paramsSend);
    }

    public function participantes($language = 'es', $idEvent = 0)
    {
        $nameProcess = 'participantes';
        $renderView = self::LAYOUT_MAIN . '.web.participantes';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $modelType = new MapZoneEvent();
        $zonesManager = $modelType->findActiveAll();
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);
        $paramsSend["zonesManager"] = $zonesManager;
        $modelRewards = new EventBusinessPrize();
        $canManage = true;
        $users = $modelRewards->getUsersEvent(1, $canManage);
        $paramsSend["users"] = $users;
        $rewards = $modelRewards->getPrizesByEventId(1);
        $paramsSend["rewards"] = $rewards;
        $paramsSend["canManage"] = $canManage;

        return view($renderView, $paramsSend);
    }

    public function shopBusiness($language = 'es')//MAIN HOME CMS-TEMPLATE-home
    {
        $nameProcess = 'shopBusiness';
        $renderView = self::LAYOUT_MAIN . '.web.shop-business';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);


        $params = [
            'filters' => [
                'search_value' => [
                    'term' => ''
                ],
                'category_id' => 'all'
            ]
        ];

        $data = $this->serviceUser->getCategoriesBusiness($params);
        $paramsSend["categories"] = $data;
        return view($renderView, $paramsSend);
    }

    public function shopBusinessV2($language = "es")
    {

        $nameProcess = 'shopBusiness';
        $renderView = self::LAYOUT_MAIN . '.web.shop-business-v2';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);


        $params = [
            'filters' => [
                'search_value' => [
                    'term' => ''
                ],
                'category_id' => 'all'
            ]
        ];

        $data = $this->serviceUser->getCategoriesBusiness($params);
        $yapitaMenu = $this->getMenuYapita($paramsSend);
        $paramsSend["categories"] = $data;
        $paramsSend["yapitaMenu"] = $yapitaMenu;

        return view($renderView, $paramsSend);
    }
    private function getMenuYapita($params)
    {
        $userGamification = $params["userGamification"];

        // Mantener el locale de las rutas y resolver el idioma mostrado.
        $localeCode = strtolower(str_replace('_', '-', app()->getLocale()));
        $localeCode = explode('-', $localeCode)[0];

        $languageCode = [
            'es' => 'es',
            'en' => 'en',
            'ki' => 'ki',
            'qu' => 'ki',
            'kichwa' => 'ki'
        ][$localeCode] ?? 'es';

        // ==========================================
        // CONFIGURACIÓN GENERAL
        // ==========================================

        $yapitaMenuBase = [

            'enabled' => true,

            'keepNavigationVisible' => true,

            'labels' => [

                'menu' => __('frontend.yapita.menu.labels.menu'),
                'welcome' => __('frontend.yapita.menu.labels.welcome'),
                'login' => __('frontend.yapita.menu.labels.login'),
                'register' => __('frontend.web.customer.login.footer.registerTwo'),
                'hello' => __('frontend.yapita.menu.labels.hello'),
                'profile' => __('frontend.yapita.menu.labels.profile'),
                'points' => __('shop-business-catalog-points'),
                'wallet' => __('frontend.yapita.menu.labels.wallet'),
                'manage' => __('frontend.yapita.menu.labels.manage'),
                'management' => __('frontend.yapita.menu.labels.management'),
                'shortcuts' => __('frontend.yapita.menu.labels.shortcuts'),
                'exploration' => __('frontend.yapita.menu.labels.exploration'),
                'close' => __('frontend.yapita.map.search.close'),
                'back' => __('frontend.buttons.return'),
                'return' => __('frontend.yapita.menu.labels.return'),
                'logout' => __('frontend.yapita.menu.labels.logout')

            ],

            'icons' => [

                'menu' => 'bi bi-list',
                'close' => 'bi bi-x-lg',
                'back' => 'bi bi-arrow-left',
                'login' => 'bi bi-person',
                'avatar' => 'bi bi-person-circle',
                'wallet' => 'bi bi-coin',
                'manage' => 'bi bi-gear',
                'return' => 'bi bi-map',
                'logout' => 'bi bi-box-arrow-right',
                'expand' => 'bi bi-chevron-down',
                'next' => 'bi bi-chevron-right'

            ]

        ];


        // ==========================================
        // MENÚ PÚBLICO
        // Disponible con o sin autenticación
        // ==========================================

        $yapitaMenuPublic = [

            // ======================================
            // COMUNIDAD
            // ======================================

            [

                'key' => 'community',

                'label' => __('maskana-business-community-title'),

                'icon' => 'bi bi-people',

                'children' => [

                    [

                        'key' => 'earn',

                        'label' => __('frontend.menu.home'),

                        'icon' => 'bi bi-coin',

                        'url' => route('shopBusiness', app()->getLocale()),

                        'highlight' => true

                    ],

                    [

                        'key' => 'how-it-works',

                        'label' => __('frontend.menu.gamification.activities'),

                        'icon' => 'bi bi-info-circle',

                        'url' => route('howItWorks', app()->getLocale())

                    ],

                    [

                        'key' => 'about-us',

                        'label' => __('frontend.menu.about-us'),

                        'icon' => 'bi bi-people',

                        'url' => route('aboutUsBee', app()->getLocale())

                    ],

                    // ==============================
                    // SUBMENÚ CULTURA
                    // ==============================

                    [

                        'key' => 'culture',

                        'label' => __('frontend.menu.project'),

                        'icon' => 'bi bi-book',

                        'expanded' => false,

                        'children' => [

                            [

                                'key' => 'kichwa',

                                'label' => __('frontend.menu.project.one'),

                                'icon' => 'bi bi-translate',

                                'url' => route('ricksichishun', app()->getLocale())

                            ],

                            [

                                'key' => 'events',

                                'label' => __('frontend.menu.experiencesEvents'),

                                'icon' => 'bi bi-calendar-event',

                                'url' => route('events-manager', app()->getLocale())

                            ]

                        ]

                    ]

                ]

            ],

            // ======================================
            // AYUDA
            // ======================================

            [

                'key' => 'help',

                'label' => __('frontend.yapita.menu.public.help'),

                'icon' => 'bi bi-headset',

                'children' => [

                    [

                        'key' => 'contact',

                        'label' => __('frontend.menu.contact-us'),

                        'icon' => 'bi bi-headset',

                        'url' => route('contactUsBee', app()->getLocale())

                    ],

                    [

                        'key' => 'language',

                        'label' => __('frontend.yapita.menu.public.language'),

                        'icon' => 'bi bi-globe',

                        'action' => 'language',

                        'description' => __('frontend.yapita.menu.languages.' . $languageCode)

                    ]

                ]

            ]

        ];


        // ==========================================
        // CONFIGURACIÓN SIN AUTENTICACIÓN
        // ==========================================

        $yapitaMenuGuest = array_merge(

            $yapitaMenuBase,

            [

                'auth' => [

                    'login' => [

                        'url' => route("homePage") . "/" . app()->getLocale() . "/login"

                    ],

                    'register' => [

                        'url' => null

                    ]

                ],

                'public' => $yapitaMenuPublic,

                'shortcuts' => [],

                'management' => []

            ]

        );


        // ==========================================
        // CONFIGURACIÓN CON AUTENTICACIÓN
        // ==========================================

        $yapitaMenuAuth = array_merge(

            $yapitaMenuBase,

            [

                // ==================================
                // DATOS DEL USUARIO
                // ==================================

                'user' => [

                    'name' => $userGamification["user"]["name"] ?? "",//TODO DATA USER

                    'avatar' => ($userGamification["user"]["avatar"]) ?? "",//TODO DATA USER

                    'balance' => ($userGamification["points"]["bee"]) ?? 0,//TODO DATA USER

                ],

                // ==================================
                // ACCIONES DE CUENTA
                // ==================================

                'auth' => [

                    'profile' => [

                        'url' => route('myProfile', app()->getLocale())

                    ],

                    'wallet' => [

                        'url' => route('profileAccount', app()->getLocale())

                    ],

                    'logout' => [

                        'url' => route("homePage") . "/" . app()->getLocale() . "/logout"

                    ]

                ],

                // ==================================
                // MENÚ PÚBLICO
                // ==================================

                'public' => $yapitaMenuPublic,

                // ==================================
                // ACCESOS DIRECTOS
                // ==================================

                'shortcuts' => [

                    [

                        'key' => 'profile',

                        'label' => __('frontend.account.menu.profile'),

                        'icon' => 'bi bi-person',

                        'url' => route('myProfile', app()->getLocale())

                    ],

                    [

                        'key' => 'business',

                        'label' => __('frontend.account.menu.my-business'),

                        'icon' => 'bi bi-shop',

                        'url' => route('business', app()->getLocale())

                    ],

                    [

                        'key' => 'partners',

                        'label' => __('frontend.account.menu.my-bees'),

                        'icon' => 'bi bi-buildings',

                        'url' => route('bee', app()->getLocale())

                    ],

                    [

                        'key' => 'suggestions',

                        'label' => __('frontend.account.menu.reviews'),

                        'icon' => 'bi bi-chat-dots',

                        'url' => route('reviewsTo', app()->getLocale())

                    ]

                ],

                // ==================================
                // GESTIÓN DE PROCESOS
                // ==================================

                'management' => [

                    // ==============================
                    // 1. MI CUENTA
                    // ==============================

                    [

                        'key' => 'account',

                        'label' => __('frontend.yapita.menu.management.account'),

                        'icon' => 'bi bi-person-gear',

                        'expanded' => true,

                        'children' => [

                            [

                                'key' => 'dashboard',

                                'label' => __('frontend.account.menu.dashboard'),

                                'icon' => 'bi bi-speedometer2',

                                'url' => route('profileAccount', app()->getLocale())

                            ],

                            [

                                'key' => 'profile',

                                'label' => __('frontend.account.menu.profile'),

                                'icon' => 'bi bi-person',

                                'url' => route('myProfile', app()->getLocale())

                            ],

                            [

                                'key' => 'password',

                                'label' => __('frontend.account.menu.change-password'),

                                'icon' => 'bi bi-lock',

                                'url' => route('password', app()->getLocale())

                            ],

                            [

                                'key' => 'mailbox',

                                'label' => __('frontend.account.menu.suggestions-mailbox'),

                                'icon' => 'bi bi-envelope',

                                'url' => route('suggestionsMailBox', app()->getLocale())

                            ]

                        ]

                    ],

                    // ==============================
                    // 2. MI ACTIVIDAD
                    // ==============================

                    [

                        'key' => 'activity',

                        'label' => __('frontend.yapita.menu.management.activity'),

                        'icon' => 'bi bi-activity',

                        'expanded' => true,

                        'children' => [

                            [

                                'key' => 'orders',

                                'label' => __('frontend.account.menu.records.one'),

                                'icon' => 'bi bi-cart-check',

                                'url' => route('orders', app()->getLocale())

                            ],

                            [

                                'key' => 'friends',

                                'label' => __('frontend.account.menu.my-bees'),

                                'icon' => 'bi bi-people',

                                'url' => route('bee', app()->getLocale())

                            ],

                            [

                                'key' => 'suggestions',

                                'label' => __('frontend.account.menu.reviews'),

                                'icon' => 'bi bi-chat-dots',

                                'url' => route('reviewsTo', app()->getLocale())

                            ]

                        ]

                    ],

                    // ==============================
                    // 3. NEGOCIOS Y TRABAJO
                    // ==============================

                    [

                        'key' => 'business-management',

                        'label' => __('frontend.yapita.menu.management.business_management'),

                        'icon' => 'bi bi-briefcase',

                        'expanded' => true,

                        'children' => [

                            [

                                'key' => 'business',

                                'label' => __('frontend.account.menu.my-business'),

                                'icon' => 'bi bi-shop',

                                'url' => route('business', app()->getLocale())

                            ],

                            [

                                'key' => 'employment',

                                'label' => __('frontend.account.menu.my-businessEmployer'),

                                'icon' => 'bi bi-briefcase',

                                'url' => route('businessEmployer', app()->getLocale())

                            ],

                            [

                                'key' => 'partners',

                                'label' => __('frontend.account.menu.my-queens'),

                                'icon' => 'bi bi-buildings',

                                'url' => route('listingsQueen', app()->getLocale())

                            ],

                            [

                                'key' => 'points-sales',

                                'label' => __('frontend.account.menu.records.two'),

                                'icon' => 'bi bi-geo-alt',

                                'url' => route('pointsSales', app()->getLocale())

                            ]

                        ]

                    ],

                    // ==============================
                    // 4. HERRAMIENTAS ESPECIALES
                    // ==============================

                    [

                        'key' => 'special-tools',

                        'label' => __('frontend.yapita.menu.management.special_tools'),

                        'icon' => 'bi bi-layers',

                        'expanded' => false,

                        'children' => [

                            // ======================
                            // GESTIÓN MARÍTIMA
                            // ======================

                            [

                                'key' => 'maritime-management',

                                'label' => __('frontend.yapita.menu.management.maritime_management'),

                                'icon' => 'bi bi-water',

                                'expanded' => false,

                                'children' => [

                                    [

                                        'key' => 'boarding',

                                        'label' => __('frontend.account.menu.records.three'),

                                        'icon' => 'bi bi-water',

                                        'url' => route('boardingEmbarkation', app()->getLocale())

                                    ],

                                    [

                                        'key' => 'boarding-management',

                                        'label' => __('frontend.account.menu.records.four'),

                                        'icon' => 'bi bi-gear',

                                        'url' => route('boardingEmbarkationManagement', app()->getLocale())

                                    ]

                                ]

                            ],

                            // ======================
                            // GESTIÓN CULTURAL
                            // ======================

                            [

                                'key' => 'culture-management',

                                'label' => __('frontend.yapita.menu.management.culture_management'),

                                'icon' => 'bi bi-book',

                                'expanded' => false,

                                'children' => [

                                    [

                                        'key' => 'dictionary-management',

                                        'label' => __('frontend.account.menu.records.five'),

                                        'icon' => 'bi bi-translate',

                                        'url' => route('dictionary-words-management', app()->getLocale())

                                    ],

                                    [

                                        'key' => 'rondin-management',

                                        'label' => __('frontend.account.menu.records.six'),

                                        'icon' => 'bi bi-music-note-beamed',

                                        'url' => route('rondin-management', app()->getLocale())

                                    ]

                                ]

                            ]

                        ]

                    ]

                ]

            ]

        );


        // ==========================================
        // CONFIGURACIÓN A ENVIAR AL COMPONENTE
        // ==========================================

        return Auth::check()

            ? $yapitaMenuAuth

            : $yapitaMenuGuest;


    }

    private function getMenuYapita2($params)
    {
        $userGamification = $params["userGamification"];
        // ==========================================
        // CONFIGURACIÓN GENERAL
        // ==========================================

        $yapitaMenuBase = [

            'enabled' => true,

            'keepNavigationVisible' => true,

            'labels' => [

                'menu' => 'Menú Yapita',
                'welcome' => 'Explora Yapita',
                'login' => 'Ingresar',
                'register' => 'Crear cuenta',
                'hello' => 'Hola,',
                'profile' => 'Mi perfil',
                'points' => 'Yapitas',
                'wallet' => 'Mis Yapitas',
                'manage' => 'Gestionar mi cuenta',
                'management' => 'Gestión',
                'shortcuts' => 'Accesos directos',
                'exploration' => 'Exploración',
                'close' => 'Cerrar',
                'back' => 'Regresar',
                'return' => 'Volver al mapa',
                'logout' => 'Cerrar sesión'

            ],

            'icons' => [

                'menu' => 'bi bi-list',
                'close' => 'bi bi-x-lg',
                'back' => 'bi bi-arrow-left',
                'login' => 'bi bi-person',
                'avatar' => 'bi bi-person-circle',
                'wallet' => 'bi bi-coin',
                'manage' => 'bi bi-gear',
                'return' => 'bi bi-map',
                'logout' => 'bi bi-box-arrow-right',
                'expand' => 'bi bi-chevron-down',
                'next' => 'bi bi-chevron-right'

            ]

        ];


        // ==========================================
        // MENÚ PÚBLICO
        // Disponible con o sin autenticación
        // ==========================================

        $yapitaMenuPublic = [

            // ======================================
            // COMUNIDAD
            // ======================================

            [

                'key' => 'community',

                'label' => 'Comunidad',

                'icon' => 'bi bi-people',

                'children' => [

                    [

                        'key' => 'earn',

                        'label' => __('frontend.menu.home'),

                        'icon' => 'bi bi-coin',

                        'url' => route('shopBusiness', app()->getLocale()),

                        'highlight' => true

                    ],

                    [

                        'key' => 'how-it-works',

                        'label' => __('frontend.menu.gamification.activities'),

                        'icon' => 'bi bi-info-circle',

                        'url' => route('howItWorks', app()->getLocale())

                    ],

                    [

                        'key' => 'about-us',

                        'label' => __('frontend.menu.about-us'),

                        'icon' => 'bi bi-people',

                        'url' => route('aboutUsBee', app()->getLocale())

                    ],

                    // ==============================
                    // SUBMENÚ CULTURA
                    // ==============================

                    [

                        'key' => 'culture',

                        'label' => __('frontend.menu.project'),

                        'icon' => 'bi bi-book',

                        'expanded' => false,

                        'children' => [

                            [

                                'key' => 'kichwa',

                                'label' => __('frontend.menu.project.one'),

                                'icon' => 'bi bi-translate',

                                'url' => route('ricksichishun', app()->getLocale())

                            ],

                            [

                                'key' => 'events',

                                'label' => __('frontend.menu.experiencesEvents'),

                                'icon' => 'bi bi-calendar-event',

                                'url' => route('events-manager', app()->getLocale())

                            ]

                        ]

                    ]

                ]

            ],

            // ======================================
            // AYUDA
            // ======================================

            [

                'key' => 'help',

                'label' => 'Ayuda',

                'icon' => 'bi bi-headset',

                'children' => [

                    [

                        'key' => 'contact',

                        'label' => __('frontend.menu.contact-us'),

                        'icon' => 'bi bi-headset',

                        'url' => route('contactUsBee', app()->getLocale())

                    ],

                    [

                        'key' => 'language',

                        'label' => 'Idioma',

                        'icon' => 'bi bi-globe',

                        'action' => 'language',

                        'description' => 'Español'

                    ]

                ]

            ]

        ];


        // ==========================================
        // CONFIGURACIÓN SIN AUTENTICACIÓN
        // ==========================================

        $yapitaMenuGuest = array_merge(

            $yapitaMenuBase,

            [

                'auth' => [

                    'login' => [

                        'url' => route("homePage") . "/" . app()->getLocale() . "/login"

                    ],

                    'register' => [

                        'url' => null

                    ]

                ],

                'public' => $yapitaMenuPublic,

                'shortcuts' => [],

                'management' => []

            ]

        );


        // ==========================================
        // CONFIGURACIÓN CON AUTENTICACIÓN
        // ==========================================

        $yapitaMenuAuth = array_merge(

            $yapitaMenuBase,

            [

                // ==================================
                // DATOS DEL USUARIO
                // ==================================

                'user' => [

                    'name' => $userGamification["user"]["name"] ?? "",//TODO DATA USER

                    'avatar' => ($userGamification["user"]["avatar"]) ?? "",//TODO DATA USER

                    'balance' => ($userGamification["points"]["bee"]) ?? 0,//TODO DATA USER

                ],

                // ==================================
                // ACCIONES DE CUENTA
                // ==================================

                'auth' => [

                    'profile' => [

                        'url' => route('myProfile', app()->getLocale())

                    ],

                    'wallet' => [

                        'url' => route('profileAccount', app()->getLocale())

                    ],

                    'logout' => [

                        'url' => route("homePage") . "/" . app()->getLocale() . "/logout"

                    ]

                ],

                // ==================================
                // MENÚ PÚBLICO
                // ==================================

                'public' => $yapitaMenuPublic,

                // ==================================
                // ACCESOS DIRECTOS
                // ==================================

                'shortcuts' => [

                    [

                        'key' => 'profile',

                        'label' => __('frontend.account.menu.profile'),

                        'icon' => 'bi bi-person',

                        'url' => route('myProfile', app()->getLocale())

                    ],

                    [

                        'key' => 'business',

                        'label' => __('frontend.account.menu.my-business'),

                        'icon' => 'bi bi-shop',

                        'url' => route('business', app()->getLocale())

                    ],

                    [

                        'key' => 'partners',

                        'label' => __('frontend.account.menu.my-bees'),

                        'icon' => 'bi bi-buildings',

                        'url' => route('bee', app()->getLocale())

                    ],

                    [

                        'key' => 'suggestions',

                        'label' => __('frontend.account.menu.reviews'),

                        'icon' => 'bi bi-chat-dots',

                        'url' => route('reviewsTo', app()->getLocale())

                    ]

                ],

                // ==================================
                // GESTIÓN DE PROCESOS
                // ==================================

                'management' => [

                    // ==============================
                    // 1. MI CUENTA
                    // ==============================

                    [

                        'key' => 'account',

                        'label' => 'Mi cuenta',

                        'icon' => 'bi bi-person-gear',

                        'expanded' => true,

                        'children' => [

                            [

                                'key' => 'dashboard',

                                'label' => __('frontend.account.menu.dashboard'),

                                'icon' => 'bi bi-speedometer2',

                                'url' => route('profileAccount', app()->getLocale())

                            ],

                            [

                                'key' => 'profile',

                                'label' => __('frontend.account.menu.profile'),

                                'icon' => 'bi bi-person',

                                'url' => route('myProfile', app()->getLocale())

                            ],

                            [

                                'key' => 'password',

                                'label' => __('frontend.account.menu.change-password'),

                                'icon' => 'bi bi-lock',

                                'url' => route('password', app()->getLocale())

                            ],

                            [

                                'key' => 'mailbox',

                                'label' => __('frontend.account.menu.suggestions-mailbox'),

                                'icon' => 'bi bi-envelope',

                                'url' => route('suggestionsMailBox', app()->getLocale())

                            ]

                        ]

                    ],

                    // ==============================
                    // 2. MI ACTIVIDAD
                    // ==============================

                    [

                        'key' => 'activity',

                        'label' => 'Mi actividad',

                        'icon' => 'bi bi-activity',

                        'expanded' => true,

                        'children' => [

                            [

                                'key' => 'orders',

                                'label' => __('frontend.account.menu.records.one'),

                                'icon' => 'bi bi-cart-check',

                                'url' => route('orders', app()->getLocale())

                            ],

                            [

                                'key' => 'friends',

                                'label' => __('frontend.account.menu.my-bees'),

                                'icon' => 'bi bi-people',

                                'url' => route('bee', app()->getLocale())

                            ],

                            [

                                'key' => 'suggestions',

                                'label' => __('frontend.account.menu.reviews'),

                                'icon' => 'bi bi-chat-dots',

                                'url' => route('reviewsTo', app()->getLocale())

                            ]

                        ]

                    ],

                    // ==============================
                    // 3. NEGOCIOS Y TRABAJO
                    // ==============================

                    [

                        'key' => 'business-management',

                        'label' => 'Negocios y trabajo',

                        'icon' => 'bi bi-briefcase',

                        'expanded' => true,

                        'children' => [

                            [

                                'key' => 'business',

                                'label' => __('frontend.account.menu.my-business'),

                                'icon' => 'bi bi-shop',

                                'url' => route('business', app()->getLocale())

                            ],

                            [

                                'key' => 'employment',

                                'label' => __('frontend.account.menu.my-businessEmployer'),

                                'icon' => 'bi bi-briefcase',

                                'url' => route('businessEmployer', app()->getLocale())

                            ],

                            [

                                'key' => 'partners',

                                'label' => __('frontend.account.menu.my-queens'),

                                'icon' => 'bi bi-buildings',

                                'url' => route('listingsQueen', app()->getLocale())

                            ],

                            [

                                'key' => 'points-sales',

                                'label' => __('frontend.account.menu.records.two'),

                                'icon' => 'bi bi-geo-alt',

                                'url' => route('pointsSales', app()->getLocale())

                            ]

                        ]

                    ],

                    // ==============================
                    // 4. HERRAMIENTAS ESPECIALES
                    // ==============================

                    [

                        'key' => 'special-tools',

                        'label' => 'Herramientas especiales',

                        'icon' => 'bi bi-layers',

                        'expanded' => false,

                        'children' => [

                            // ======================
                            // GESTIÓN MARÍTIMA
                            // ======================

                            [

                                'key' => 'maritime-management',

                                'label' => 'Gestión marítima',

                                'icon' => 'bi bi-water',

                                'expanded' => false,

                                'children' => [

                                    [

                                        'key' => 'boarding',

                                        'label' => __('frontend.account.menu.records.three'),

                                        'icon' => 'bi bi-water',

                                        'url' => route('boardingEmbarkation', app()->getLocale())

                                    ],

                                    [

                                        'key' => 'boarding-management',

                                        'label' => __('frontend.account.menu.records.four'),

                                        'icon' => 'bi bi-gear',

                                        'url' => route('boardingEmbarkationManagement', app()->getLocale())

                                    ]

                                ]

                            ],

                            // ======================
                            // GESTIÓN CULTURAL
                            // ======================

                            [

                                'key' => 'culture-management',

                                'label' => 'Gestión cultural',

                                'icon' => 'bi bi-book',

                                'expanded' => false,

                                'children' => [

                                    [

                                        'key' => 'dictionary-management',

                                        'label' => __('frontend.account.menu.records.five'),

                                        'icon' => 'bi bi-translate',

                                        'url' => route('dictionary-words-management', app()->getLocale())

                                    ],

                                    [

                                        'key' => 'rondin-management',

                                        'label' => __('frontend.account.menu.records.six'),

                                        'icon' => 'bi bi-music-note-beamed',

                                        'url' => route('rondin-management', app()->getLocale())

                                    ]

                                ]

                            ]

                        ]

                    ]

                ]

            ]

        );


        // ==========================================
        // CONFIGURACIÓN A ENVIAR AL COMPONENTE
        // ==========================================

        return Auth::check()

            ? $yapitaMenuAuth

            : $yapitaMenuGuest;


    }

    public function reportViewManager($language = 'es')
    {
        $nameProcess = 'reportViewManager';
        $renderView = self::LAYOUT_MAIN . '.web.report-view-manager';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);

        $reportFilterConfig =
            TrackingReportUtil::getFilterConfig();
        $paramsSend["dataManagerPage"]["managerDataReports"] = $reportFilterConfig;
        return view($renderView, $paramsSend);
    }

    /**
     * Validates report filters and returns statistical data
     * for the available report dimensions.
     */
    private function getTrackingReportDiagnostics(
        Request $request,
        array   $filters = [],
        array   $scope = []
    ): array
    {

        $database = DB::selectOne("
        SELECT
            VERSION() AS database_version,
            @@GLOBAL.sql_mode AS global_sql_mode,
            @@SESSION.sql_mode AS session_sql_mode,
            @@GLOBAL.time_zone AS global_timezone,
            @@SESSION.time_zone AS session_timezone
    ");

        $connection = config('database.default');

        return [

            'environment' => app()->environment(),

            'phpVersion' => PHP_VERSION,

            'laravelVersion' => app()->version(),

            'database' => [

                'connection' => $connection,

                'driver' => config(
                    "database.connections.{$connection}.driver"
                ),

                'version' => $database->database_version,

                'globalSqlMode' => $database->global_sql_mode,

                'sessionSqlMode' => $database->session_sql_mode,

                'globalTimezone' => $database->global_timezone,

                'sessionTimezone' => $database->session_timezone,

                'strict' => config(
                    "database.connections.{$connection}.strict"
                ),

                'modes' => config(
                    "database.connections.{$connection}.modes"
                ),

                'onlyFullGroupBy' => in_array(
                    'ONLY_FULL_GROUP_BY',
                    explode(',', $database->session_sql_mode),
                    true
                )

            ],

            'filters' => [

                'received' => $request->input('filters', []),

                'validated' => $filters,

                'businessIdReceived' => $request->input(
                    'filters.business.businessId'
                ),

                'businessIdValidated' =>
                    $filters['business']['businessId'] ?? null

            ],

            'scope' => $scope

        ];
    }

    public function getTrackingReportData(Request $request)
    {

        $result = [
            'success' => false,
            'message' => '',
            'errors' => [],
            'data' => null
        ];

        // TEMPORARY DIAGNOSTICS
        // Disable after comparing environments.

        $debug = true;

        try {

            // ==========================================
            // VALIDATION
            // ==========================================

            $validator = Validator::make(
                $request->all(),
                [

                    'filters' => 'required|array',

                    // ==================================
                    // BUSINESS FILTER
                    // ==================================

                    'filters.business' =>
                        'nullable|array',

                    'filters.business.businessId' =>
                        'nullable|integer|min:1|exists:business,id',

                    // ==================================
                    // TEMPORAL FILTER
                    // ==================================

                    'filters.temporal' =>
                        'required|array',

                    'filters.temporal.period' =>
                        'required|string',

                    'filters.temporal.startDate' =>
                        'required|date_format:Y-m-d',

                    'filters.temporal.endDate' =>
                        'required|date_format:Y-m-d|after_or_equal:filters.temporal.startDate',

                    'filters.temporal.groupBy' =>
                        'required|in:hour,day,week,month,year',

                    'filters.temporal.comparePrevious' =>
                        'nullable|boolean'

                ],
                [

                    'filters.required' =>
                        'Los filtros son obligatorios.',

                    // ==================================
                    // BUSINESS MESSAGES
                    // ==================================

                    'filters.business.array' =>
                        'El filtro empresarial no es válido.',

                    'filters.business.businessId.integer' =>
                        'El identificador de la empresa no es válido.',

                    'filters.business.businessId.min' =>
                        'El identificador de la empresa debe ser mayor a cero.',

                    'filters.business.businessId.exists' =>
                        'La empresa seleccionada no existe.',

                    // ==================================
                    // TEMPORAL MESSAGES
                    // ==================================

                    'filters.temporal.required' =>
                        'Los filtros temporales son obligatorios.',

                    'filters.temporal.startDate.required' =>
                        'La fecha inicial es obligatoria.',

                    'filters.temporal.endDate.required' =>
                        'La fecha final es obligatoria.',

                    'filters.temporal.endDate.after_or_equal' =>
                        'La fecha final no puede ser menor a la fecha inicial.',

                    'filters.temporal.groupBy.in' =>
                        'La agrupación temporal no es válida.'

                ]
            );

            if ($validator->fails()) {

                $result['message'] =
                    $validator->errors()->first();

                $result['errors'] =
                    $validator->errors()->toArray();

                return response()->json($result, 422);
            }

            // ==========================================
            // VALIDATED FILTERS
            // ==========================================

            $validated = $validator->validated();

            $filters = $validated['filters'];

            // ==========================================
            // REPORT SCOPE
            // ==========================================

            $scope = [];

            // ==========================================
            // TEMPORARY DIAGNOSTICS
            // ==========================================

            if ($debug) {

                $result['debug'] =
                    $this->getTrackingReportDiagnostics(
                        $request,
                        $filters,
                        $scope
                    );
            }

            // ==========================================
            // GET REPORT DATA
            // ==========================================

            $data = TrackingReportUtil::getReportData(
                $filters,
                $scope
            );

            // ==========================================
            // SUCCESS RESPONSE
            // ==========================================

            $result['success'] = true;

            $result['message'] =
                'Información obtenida correctamente.';

            $result['data'] = $data;

            return response()->json($result, 200);

        } catch (InvalidArgumentException $exception) {

            $result['message'] =
                $exception->getMessage();

            return response()->json($result, 422);

        } catch (Throwable $exception) {

            report($exception);

            $result['message'] =
                'No fue posible obtener la información del reporte.';

            // ==========================================
            // TEMPORARY EXCEPTION DIAGNOSTICS
            // ==========================================

            if ($debug) {

                $result['debug']['exception'] = [

                    'type' => get_class($exception),

                    'message' => $exception->getMessage(),

                    'code' => $exception->getCode(),

                    'file' => $exception->getFile(),

                    'line' => $exception->getLine()

                ];
            }

            return response()->json($result, 500);
        }
    }

    public function getTrackingReportData2(Request $request)
    {

        $result = [
            'success' => false,
            'message' => '',
            'errors' => [],
            'data' => null
        ];

        try {

            // ==========================================
            // VALIDATION
            // ==========================================
            $validator = Validator::make(
                $request->all(),
                [
                    'filters' => 'required|array',

                    'filters.temporal' => 'required|array',

                    'filters.temporal.period' =>
                        'required|string',

                    'filters.temporal.startDate' =>
                        'required|date_format:Y-m-d',

                    'filters.temporal.endDate' =>
                        'required|date_format:Y-m-d|after_or_equal:filters.temporal.startDate',

                    'filters.temporal.groupBy' =>
                        'required|in:hour,day,week,month,year',

                    'filters.temporal.comparePrevious' =>
                        'nullable|boolean'
                ],
                [
                    'filters.required' =>
                        'Los filtros son obligatorios.',

                    'filters.temporal.required' =>
                        'Los filtros temporales son obligatorios.',

                    'filters.temporal.startDate.required' =>
                        'La fecha inicial es obligatoria.',

                    'filters.temporal.endDate.required' =>
                        'La fecha final es obligatoria.',

                    'filters.temporal.endDate.after_or_equal' =>
                        'La fecha final no puede ser menor a la fecha inicial.',

                    'filters.temporal.groupBy.in' =>
                        'La agrupación temporal no es válida.'
                ]
            );

            if ($validator->fails()) {

                $result['message'] =
                    $validator->errors()->first();

                $result['errors'] =
                    $validator->errors()->toArray();

                return response()->json($result, 422);
            }

            // ==========================================
            // VALIDATED FILTERS
            // ==========================================

            $validated = $validator->validated();

            $filters = $validated['filters'];

            // ==========================================
            // REPORT SCOPE
            // ==========================================

            $scope = [];

            // ==========================================
            // GET REPORT DATA
            // ==========================================

            $data = TrackingReportUtil::getReportData(
                $filters,
                $scope
            );

            $result['success'] = true;

            $result['message'] =
                'Información obtenida correctamente.';

            $result['data'] = $data;

            return response()->json($result, 200);

        } catch (InvalidArgumentException $exception) {

            $result['message'] =
                $exception->getMessage();

            return response()->json($result, 422);

        } catch (Throwable $exception) {

            report($exception);

            $result['message'] =
                'No fue posible obtener la información del reporte.' . $exception->getMessage();

            return response()->json($result, 500);
        }
    }

    public function maskana($language = 'es')
    {
        $nameProcess = 'maskana';
        $renderView = self::LAYOUT_MAIN . '.web.maskana';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $type = request()->query('type');
        $modelType = new MapZoneEvent();
        $zoneManager = $modelType->findActiveById($type);
        $zonesManager = $modelType->findActiveAll();

        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);
        $paramsSend["zoneManager"] = $zoneManager;
        $paramsSend["zonesManager"] = $zonesManager;
        $modelRewards = new EventBusinessPrize();
        $rewards = $modelRewards->getPrizesByEventId(1);
        $paramsSend["rewards"] = $rewards;

        $paramsSend["typeId"] = $type;

        return view($renderView, $paramsSend);
    }

    public function karay($language = 'es')
    {
        $nameProcess = 'karay';
        $renderView = self::LAYOUT_MAIN . '.web.karay';
        $languageManager = $this->modelInitLanguage->managerLanguagePage($language);
        $modelType = new MapZoneEvent();
        $zoneManager = $modelType->findActiveById(0);
        $zonesManager = $modelType->findActiveAll();

        $language = $languageManager['language'];
        $paramsRequest = [];
        $paramsRequest['language'] = $language;
        $modelPage = $this->modelInit;
        $paramsSend = $modelPage->getParamsPage([
            'page' => $nameProcess,
            'paramsRequest' => $paramsRequest

        ]);


        return view($renderView, $paramsSend);
    }
}
