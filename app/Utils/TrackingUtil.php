<?php

namespace App\Utils;

use App;


use App\Infrastructure\Cms\Application\Gamification\Routing\UseCases\ResolveRouteContextUseCase;
use App\Infrastructure\Cms\Application\Gamification\Wallet\DTOs\FindProcessInputDTO;
use App\Infrastructure\Cms\Application\Gamification\Wallet\DTOs\TaskPreviewInputDTO;
use App\Infrastructure\Cms\Application\Gamification\Wallet\UseCases\FindProcessForBusinessTrackingUseCase;
use App\Infrastructure\Cms\Application\Gamification\Wallet\UseCases\PreviewTaskRewardUseCase;
use App\Infrastructure\Cms\Application\Gamification\Wallet\UseCases\RewardUserByTaskUseCase;
use App\Infrastructure\Cms\Application\Gamification\Wallet\DTOs\TaskRewardInputDTO;
use App\Infrastructure\Cms\Domain\Gamification\Routing\DTOs\RouteResolveInputDTO;
use App\Models\Gamification\GamificationByProcessTracking;
use App\Models\GamificationByProcess;
use App\Services\GeoIpLocalService;

use Carbon\Carbon;


use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;


class TrackingUtil
{
    const ROUTE_BUSINESS_DETAILS = "business-details";
    const TASK_TOAST = [
        -2 => [
            'type' => 'error',
            'title' => '¡Atención!',
            'desc' => 'Error de Obtencion de Datos de la Empresa!'
        ],
        -3 => [
            'type' => 'warning',
            'title' => '¡Atención!',
            'desc' => 'El Link de acceso no tiene los parametros dentro de la configuracion de juegos.!'
        ],
        -4 => [
            'type' => 'warning',
            'title' => '¡Atención!',
            'desc' => 'No existe información sobre esta tarea!'
        ],
        -5 => [
            'type' => 'warning',
            'title' => '¡Alerta!',
            'desc' => 'Hubo un error en el sistema de gestión de tareas, comunícate con soporte de meetclic.'
        ],
        -6 => [
            'type' => 'warning',
            'title' => '¡Atención!',
            'desc' => 'Para poder realizar la tarea se debe estar logeado y registrado!'
        ],
        420 => [
            'type' => 'success',
            'title' => '¡Listo!',
            'desc' => 'Ganaste YAPITAS por completar la tarea correctamente.'
        ],
        -7 => [
            'type' => 'danger',
            'title' => '¡Atención!',
            'desc' => 'Ganaste YAPITAS por completar la tarea correctamente.'
        ],
    ];
    public $cookies = [];
    const TYPE_ERROR_BUSINESS_GAMIFICATION = -2;
    const TYPE_ERROR_PARAMS_LINK_GAMIFICATION = -3;
    const TYPE_ERROR_PARAMS_PROCESS_GAMIFICATION = -4;
    const TYPE_ERROR_LIMIT_GAMIFICATION = -7;

    const TYPE_ERROR_NOT_LOGIN_GAMIFICATION = -6;

    const TYPE_ERROR_SAVE_GAMIFICATION = -5;

    const URL_MANY = 1;
    const URL_NOT_MANY = 2;
    const URL_EMPTY = 0;

    public $allowLanguage = [
        'es', 'en', 'ki'
    ];

    public $actionsAllows = [
        'login', 'register', 'password/reset', 'password/email', 'password',
        'loginBusiness', 'registerBusiness', 'logout',
        'activitiesGame', 'rewardsGame',
        'web', 'aboutUs', 'contactUs', 'services', 'shop', 'productDetails', 'wishList', 'cart', 'paymentSend', 'product',
        'checkout', 'payment', 'policies', 'terms', 'checkoutDetails',
        'refundCreditCard', 'refundCreditCardSave',
        'eventDetails', 'eventsTrailsProject', 'users',
        'eventsTrailsRegistrationPoints',
        'shopOutlets',
        'shopBalances',
        'ourStores',
        'orderService',
        'translateKichwa',

        // FREE
        'homeTest',

        // news frontend
        // SET ALLOW ACTIONS
        'indexOne', 'listingOne',
        'signPdfLocalF',
        'signPdfLocal',
        'signPdf',
        'signPdfF',
    ];

    public static function getDataGamificationTypesError()
    {
        $result =
            [
                ["id" => self:: TYPE_ERROR_BUSINESS_GAMIFICATION, "text" => "TYPE_ERROR_BUSINESS_GAMIFICATION"],
                ["id" => self:: TYPE_ERROR_PARAMS_LINK_GAMIFICATION, "text" => "TYPE_ERROR_PARAMS_LINK_GAMIFICATION"],
                ["id" => self:: TYPE_ERROR_PARAMS_PROCESS_GAMIFICATION, "text" => "TYPE_ERROR_PARAMS_PROCESS_GAMIFICATION"],
                ["id" => self:: TYPE_ERROR_NOT_LOGIN_GAMIFICATION, "text" => "TYPE_ERROR_NOT_LOGIN_GAMIFICATION"],
                ["id" => self:: TYPE_ERROR_SAVE_GAMIFICATION, "text" => "TYPE_ERROR_SAVE_GAMIFICATION"]
            ];
        return $result;
    }

    public $actionsAllows2 = [
        "maskana",
        "participantes",
        'homePage',
        'profile',
        'aboutUs',
        'contactUsBee',
        'howItWorks',
        'search',
        'prices',
        'shopBee',
        'activities',
        'rewards',
        'businessDetails',
        'searchBusinessBee',

        // user
        'account',
        'myProfile',
        'suggestionsMailBox',
        'password',
        'business',
        'bee',
        'reviewsTo',
        'listingsQueen',
        'authorSingle',
        'categoriesSearchBee',
        'pointsSales',
        'orders',
        'translateKichwa',
        'managerInvitationOtavalo',

        // FREE
        'productFlowers',
        'productFrozen',
        'productFruits',
        'productBox',
        'FAQ',
    ];

    public function validateActionsTrackingGaming($request)
    {
        $result = [
            "success" => false,
            "message" => "Algun error .!",
            "type" => -1,
            "data" => null
        ];
        // tracking type / source / campaign
        $typeProcess = $request->query('type-process', '');     // 'share', 'click', 'view', 'referral', 'web_tracking'
        $sourceProcess = $request->query('source-process', '');   // 'facebook', 'whatsapp', 'meetclick', etc.
        $campaign_code = $request->query('campaign_code', '');   // 'fb_234', 'campaign-00-web-tracking'
        $codeProcess = $request->query('code-process', '');   // 'fb_234', 'campaign-00-web-tracking'

        if ($typeProcess == "" || $sourceProcess == "" || $campaign_code == "" || $codeProcess == "") {

            $errors = [];
            if ($typeProcess == "") {
                $errors[] = "Tipo de Proceso";
            }

            if ($codeProcess == "") {
                $errors[] = "Código de Proceso";
            }

            if ($campaign_code == "") {
                $errors[] = "Código de Campaña";
            }

            if ($sourceProcess == "") {
                $errors[] = "Source Proceso";
            }

            if (!empty($errors)) {
                $message =
                    "No existen datos de tracking: " .
                    implode(", ", $errors);
                $result["success"] = false;
                $result["type"] = -420;
                $result["message"] = $message;
            } else {
                $result["success"] = true;
                $result["type"] = 420;
            }

        } else if ($typeProcess !== "" && $sourceProcess !== "" && $campaign_code !== "" && $codeProcess !== "") {
            $result["success"] = true;
            $result["message"] = "Datos Obtenidos desde tracking!";
            $referer = $request->headers->get('referer') ?: 'internal';
            // SOURCE
            $modelSource = new \App\Models\Tracking\TrackingSources();
            $source_origin = $sourceProcess;
            $resultSource = $modelSource->findByAttribute('code', $source_origin);
            if (!$resultSource) {
                $result["success"] = false;
                $result["message"] = "Source no existe informacion!";
                return $result;
            }
            $source_id = $resultSource->id;
            // TYPE
            $modelTypes = new \App\Models\Tracking\TrackingClickTypes();
            $type_process = $typeProcess;
            $resultTypes = $modelTypes->findByAttribute('code', $type_process);
            if (!$resultTypes) {
                $result["success"] = false;
                $result["message"] = "Type no existe informacion!";
                return $result;
            }
            $click_type_id = $resultTypes->id;
            $referer_url = $request->headers->get('referer');
            $managerClick = [
                'type' => $typeProcess,
                'type_process' => $typeProcess,
                'click_type_id' => $click_type_id,
                'id' => $source_id, // OJO: este es el id de la fuente
                'source_origin' => $sourceProcess,
                'source_id' => $source_id,
                'referer' => $referer,
                'referer_url' => $referer_url ?: 'not-referral',
                'campaign_code' => $campaign_code,
                'code_process' => $codeProcess,


            ];
            $result["data"]["managerClick"] = $managerClick;

        }


        return $result;

    }
    // =========================================
    //  PUBLIC: MANAGER ALLOW ROUTES
    // =========================================
    public function managerAllowRoutes($request, $next, $type)//CMS TRACKING
    {
        if ($type == 1) {
            return $this->handleTypeOneRoutes($request);
        }
        return $this->handleNonTypeOneRoutes($request);//CMS TRACKING
    }

    public function managerSaveRegisterGamingTaskLog($userId, $processId, $reference_code = null)
    {
        $useCase = app(PreviewTaskRewardUseCase::class);
        $dto = new TaskPreviewInputDTO(
            processId: $processId,
            nowEpochSeconds: time(),   // o el que tú envíes
            userId: (int)$userId,
        );

        return $useCase->execute($dto);


    }

    public function resolveRouteParamsForGamification($request)
    {
        $route = $request->route();
        $routeName = $route ? (string)$route->getName() : '';
        $routeParams = $route ? (array)$route->parameters() : [];
        $queryParams = (array)$request->query();

        $useCase = app(ResolveRouteContextUseCase::class);

        $dto = new RouteResolveInputDTO(
            routeName: $routeName,
            routeParams: $routeParams,
            queryParams: $queryParams,

        );
        return $useCase->execute($dto);
    }

    public function findProcess($params)
    {
        $useCase = app(FindProcessForBusinessTrackingUseCase::class);

        $dto = new FindProcessInputDTO(
            businessId: $params['business_id'],
            trackingSourceId: $params['tracking_source_id'],
            trackingClickTypeId: $params['tracking_click_type_id'],
            campaignCode: $params['campaign_code'],
            codeProcess: $params['code_process'],

        );

        return $useCase->execute($dto);
    }

    public function managerGamingTask($request, $typeMiddleware)
    {


        $resultDataByParams = $this->resolveRouteParamsForGamification($request, $typeMiddleware);
        $type = -1;
        $success = false;
        $message = "";
        $resultTask = [
            "success" => $success,
            "message" => $message,
            "type" => $type,
            "typeMiddleware" => $typeMiddleware

        ];
        $res = $resultDataByParams;
        if ($res->success) {

            $routingData = $res->data["routing"];
            $relationManager = $res->data["relationManager"];
            $typeProcess = $relationManager["typeProcess"];
            $resultManager = $this->validateActionsTrackingGaming($request);

            if ($resultManager["success"] && $typeProcess == "business") {

                $user = $request->user();
                if ($user) {
                    $managerClick = $resultManager["data"]["managerClick"];
                    $dataRelation = $relationManager["relation"];
                    $business_id = $dataRelation["business_id"];

                    $tracking_source_id = $managerClick["source_id"];
                    $campaign_code = $managerClick["campaign_code"];
                    $tracking_click_type_id = $managerClick["click_type_id"];
                    $code_process = $managerClick["code_process"];
                    $findParamsProcess = [
                        "business_id" => $business_id,
                        "tracking_source_id" => $tracking_source_id,
                        "tracking_click_type_id" => $tracking_click_type_id,
                        "campaign_code" => $campaign_code,
                        "code_process" => $code_process,

                    ];
                    $processDataGet = $this->findProcess($findParamsProcess);

                    if ($processDataGet->success) {

                        $rowDataProcess = $processDataGet->data["row"];
                        $userId = $user->id;
                        $processId = $rowDataProcess["id"];
                        $resultAllowDepositLog = $this->managerSaveRegisterGamingTaskLog($userId, $processId);

                        if ($resultAllowDepositLog->success) {
                            $model = new GamificationByProcessTracking();
                            $tz = 'America/Guayaquil';
                            $now = Carbon::now($tz)->format('Y-m-d H:i:s');
                            $assigned_at = $now;
                            $completed_at = $now;
                            $attributesSet = [
                                "user_id" => $userId,
                                "gamification_by_process_id" => $processId,
                                "status" => $model::STATE_COMPLETED,
                                "assigned_at" => $assigned_at,
                                "completed_at" => $completed_at,
                            ];
                            $model->fill($attributesSet);
                            $success = $model->save();
                            $processData = $rowDataProcess;
                            $processManager = $processData;
                            $typeMoney = 0;
                            $reference_code = "business-code";
                            $performed_by_id = null;
                            $amount = $processData["points"];
                            $useCase = app(RewardUserByTaskUseCase::class);
                            $dto = new TaskRewardInputDTO(
                                userId: $userId,
                                process: $processManager,
                                amount: $amount,
                                typeMoney: $typeMoney,
                                referenceCode: $reference_code,
                                performedById: $performed_by_id,
                                business_id: $business_id
                            );
                            $result = $useCase->execute($dto);
                            $type = $result["success"] ? 420 : self::TYPE_ERROR_SAVE_GAMIFICATION;
                            $resultTask["success"] = $result["success"];
                            $resultTask["message"] = $result["success"] ? 'Tarea realizada' : 'Tarea no realizada algun problema en el registro comuniquese con el area de soporte';
                            $resultTask["type"] = $type;
                        } else {
                            $resultTask["success"] = false;
                            $resultTask["message"] = $resultAllowDepositLog->message;
                            $resultTask["type"] = self::TYPE_ERROR_LIMIT_GAMIFICATION;
                        }
                    } else {
                        $resultTask["success"] = false;
                        $resultTask["message"] = $processDataGet->message;
                        $resultTask["type"] = self::TYPE_ERROR_PARAMS_PROCESS_GAMIFICATION;
                    }
                } else {
                    $resultTask["success"] = false;
                    $resultTask["message"] = "Es necesario registrarse para poder realizar la tarea y ganar YAPITAS";
                    $resultTask["type"] = self::TYPE_ERROR_NOT_LOGIN_GAMIFICATION;
                }
            } else {

                $resultTask["success"] = false;
                $resultTask["message"] = $resultManager["message"];
                $resultTask["type"] = $resultManager["type"] != -420 ? self::TYPE_ERROR_PARAMS_LINK_GAMIFICATION : $resultManager["type"];

            }

        } else {
            $resultTask["success"] = false;
            $resultTask["message"] = $res->message;
            $resultTask["type"] = self::TYPE_ERROR_BUSINESS_GAMIFICATION;

        }

        return $resultTask;
    }

    public static function getPageCookiesSGamification()
    {


        $mc_gamification_result = Cookie::get('mc_gamification_result');
        $result = $mc_gamification_result;
        return $result;
    }

    public function mcSetGamificationResult(array $data): void
    {
        $payload = [
            'success' => $data['success'],
            'message' => $data['message'],
            'type' => $data['type'], // success|warning|error
            'typeMiddleware' => $data['typeMiddleware'],
            'ts' => time(),
        ];


        if (Cookie::get('mc_gamification_result') == null) {

        } else {
            //  Cookie::queue(Cookie::forget('mc_gamification_result'));
        }
        Cookie::queue(cookie(
            'mc_gamification_result',
            json_encode($payload),
            1,     // minutos
            '/',    // path
            null,   // domain
            false,  // secure (true en https)
            false   // httpOnly false para leer en JS
        ));
    }
    // =========================================
    //  PUBLIC: MANAGER COUNTERS
    // =========================================
    public function managerCounters($params)//CMS TRACKING
    {
        $hasToken = Session::has('_token');
        $token = $hasToken ? Session::get('_token') : null;
        $type = $params['type'];
        $urlSegments = isset($params['data']['urlSegments'])
            ? $params['data']['urlSegments']
            : [];
        $user = isset($params['data']['user'])
            ? $params['data']['user']
            : null;
        $is_guest = $user == null;
        $user_id = $is_guest ? 0 : $user->id;
        $businessIdCurrent = null;
        $business_id = null;
        $allowManagerProcess = false;
        $routeName = $params['data']["routeName"];
        // -------------------------
        // DETERMINAR NEGOCIO
        // -------------------------
        if ($type == self::ROUTE_BUSINESS_DETAILS) {//COUNTER-INIT
            $business_id = collect($urlSegments)->first(function ($item) {
                return is_numeric($item);
            });
            $allowManagerProcess = !empty($business_id);

            if ($allowManagerProcess) {
                $business_id = (int)$business_id;
            }

        } else if ($routeName == "shop-business") {
            $paramsFilters = $params['data']["urlSegments"];
            if (count($paramsFilters) < 4) {

            } else {
                $business_id = $paramsFilters[3];
                $businessIdCurrent = $business_id;
            }
        } else {
            $modelBusiness = new \App\Models\Business();
            $business_id = $modelBusiness::BUSINESS_MAIN_ID;
            $businessIdCurrent = $business_id;
        }

        $modelBusiness = new \App\Models\Business();
        $information = $modelBusiness->getDetailsBee([
            'filters' => [
                'business_id' => $business_id
            ]
        ]);
        if ($information) {
            $allowManagerProcess = true;
            if ($type == self::ROUTE_BUSINESS_DETAILS) {
                $businessIdCurrent = $information->id;
            }
        } else {
            $allowManagerProcess = false;
        }
        if ($allowManagerProcess) {
            // -------------------------
            // EXTRAER DATA DE MANAGER CLICK
            // -------------------------
            $clickContext = $this->extractManagerClickContextFromParams($params);
            $sendParams = [
                'business_id' => $businessIdCurrent,
                'user_id' => $user_id,
                'is_guess' => $is_guest,
                'token' => $token,
                'user' => $user,
                'manager_click_id' => $clickContext['manager_click_id'],//tracking_click_types-typeProcess
                'manager_click_type' => $clickContext['manager_click_type'],
                'action_name' => $routeName,
                'section' => $type,
                'source_origin' => $clickContext['source_origin'],
                'referer' => $clickContext['referer'],
                'device_agent' => $clickContext['device_agent'],
                'ip_address' => $clickContext['ip_address'],
                'campaign_code' => $clickContext['campaign_code'],
                'referer_url' => $clickContext['referer_url'],
                'country' => $clickContext['country'],
                'region' => $clickContext['region'],
                'city' => $clickContext['city'],
                'latitude' => $clickContext['latitude'],
                'longitude' => $clickContext['longitude'],
                'type_process' => $clickContext['type_process'],
                'click_type_id' => $clickContext['click_type_id'],
                'source_id' => $clickContext['source_id'],
                'language_code' => $params['data']['language_code'],
                'placement_code' => $params['data']['placement_code'],




            ];

            $modelCounter = new \App\Models\BusinessByCounter();
            $resultDataManagerLog = $modelCounter->managerCounter([
                'filters' => $sendParams
            ]);
        }
    }

    /**
     * Normalize tracking URL parameters.
     *
     * Canonical:
     * - type-process
     * - source-process
     * - campaign_code
     * - code-process
     *
     * Supports legacy camelCase parameters.
     */

    /**
     * Normalize tracking URL parameters.
     *
     * Supports legacy and canonical parameter names.
     *
     * placement_code is optional:
     * - entrada-01
     * - ventana-01
     * - mesa-01
     * - caja-01
     */
    private function getTrackingQueryParams($request): array
    {
        $read = function (array $keys) use ($request): string {

            foreach ($keys as $key) {

                $value = $request->query($key);

                if (
                    is_scalar($value) &&
                    trim((string) $value) !== ''
                ) {
                    return trim((string) $value);
                }
            }

            return '';
        };

        $data = [
            'type_process' => $read([
                'type-process',
                'typeProcess'
            ]),

            'source_process' => $read([
                'source-process',
                'sourceProcess'
            ]),

            'campaign_code' => $read([
                'campaign_code',
                'campaign-code',
                'campaignCode'
            ]),

            'code_process' => $read([
                'code-process',
                'codeProcess'
            ]),

            // OPTIONAL: PHYSICAL QR PLACEMENT
            'placement_code' => $read([
                'placement-code',
                'placement_code',
                'placementCode'
            ])
        ];

        // ==========================================
        // FACEBOOK TRACKING OVERRIDE
        // ==========================================

        $fbclid = $request->query('fbclid');

        if (
            is_scalar($fbclid) &&
            trim((string) $fbclid) !== ''
        ) {
            $data['type_process'] = 'click';
            $data['source_process'] = 'facebook';
            $data['campaign_code'] = trim((string) $fbclid);
        }

        return $data;
    }


    /**
     * HANDLE TYPE ONE ROUTES
     *
     * Resolves frontend routes and tracking information.
     *
     * Preserves:
     * - URL segments and allowed actions.
     * - Language validation.
     * - Route access permissions.
     * - Existing route cases (1-8).
     * - Redirect and unauthorized handling.
     *
     * Tracking improvements:
     * - Standardized URL parameters.
     * - Supports historical camelCase parameters.
     * - Supports code-process.
     * - Preserves Facebook tracking.
     * - Returns tracking validation errors.
     *
     * Depends on:
     * - getTrackingQueryParams()
     * - buildTrackingContext()
     */
    private function handleTypeOneRoutes($request)
    {
        // ==========================================
        // 1. INITIALIZATION
        // ==========================================

        $url = Request::segments();
        $language = $request->language;

        $success = true;
        $typeRender = '';
        $params = [];
        $case = null;
        $actionCurrent = '';

        $input = $request->all();
        $user = $request->user();

        // ==========================================
        // 2. STANDARDIZED TRACKING PARAMETERS
        // ==========================================

        $trackingQuery = $this->getTrackingQueryParams(
            $request
        );

        $typeProcess =
            $trackingQuery['type_process'];

        $sourceProcess =
            $trackingQuery['source_process'];

        $campaign_code =
            $trackingQuery['campaign_code'];

        $codeProcess =
            $trackingQuery['code_process'];
// NEW: PHYSICAL QR PLACEMENT (OPTIONAL)
        $placementCode = $trackingQuery['placement_code'] ?? null;
        // ==========================================
        // 3. FACEBOOK TRACKING
        // ==========================================

        // Preserve the existing fbclid behavior.
        if (isset($input['fbclid'])) {

            $code = $input['fbclid'];

            $sourceProcess = 'facebook';
            $typeProcess = 'click';
            $campaign_code = $code;
        }

        // ==========================================
        // 4. BUILD TRACKING CONTEXT
        // ==========================================

        $tracking = $this->buildTrackingContext(
            $request,
            $typeProcess,
            $sourceProcess,
            $campaign_code,
            $codeProcess,
            $placementCode
        );

        $managerClick = $tracking['managerClick'];

        // Tracking validation is independent
        // from frontend route authorization.
        $trackingValid = $tracking['success'] ?? false;
        $trackingErrors = $tracking['errors'] ?? [];

        // ==========================================
        // 5. URL TYPE
        // ==========================================

        $typeUrl = $this->getUrlType($url);

        $actionsTotal = $this->getAllAllowedActions();

        // ==========================================
        // 6. URL / LANGUAGE / ACTION LOGIC
        // ==========================================

        if (
            $typeUrl == self::URL_EMPTY ||
            $typeUrl == self::URL_MANY ||
            $typeUrl == self::URL_NOT_MANY
        ) {

            if (
                $typeUrl == self::URL_MANY &&
                $language != null
            ) {

                // ==================================
                // CASE 01
                // ==================================

                $success =
                    in_array($url[1], $actionsTotal) &&
                    in_array($url[0], $this->allowLanguage);

                $actionCurrent = $url[1];
                $case = 1;

            } elseif (
                $typeUrl == self::URL_NOT_MANY &&
                $language
            ) {

                $success = false;

                $allowActionsFrontend = in_array(
                    $url[0],
                    $actionsTotal
                );

                if ($allowActionsFrontend) {

                    // ==============================
                    // CASE 02
                    // ==============================

                    $typeRender = '202';
                    $params = ['language' => 'es'];
                    $case = 2;

                } else {

                    $success = in_array(
                        $url[0],
                        $this->allowLanguage
                    );

                    if ($success) {

                        // ==========================
                        // CASE 03
                        // ==========================

                        $case = 3;

                    } else {

                        // ==========================
                        // CASE 04
                        // ==========================

                        $case = 4;
                    }
                }

                $actionCurrent = $url[0];
            }

        } else {

            // ==================================
            // CASE 05 => 404
            // ==================================

            $typeRender = '404';
            $case = 5;
        }

        // ==========================================
        // 7. RESOLVE DEFAULT ACTION
        // ==========================================

        if (
            $case === null &&
            $actionCurrent === ''
        ) {

            if (count($url) == 2) {
                $actionCurrent = $url[0];
            }

            if (count($url) == 0) {
                $actionCurrent = 'homeInit';
            }
        }

        // ==========================================
        // 8. ACCESS CONTROL BY ROLE
        // ==========================================

        if ($success) {

            if (
                $this->isProtectedUserAction(
                    $actionCurrent
                )
            ) {

                $allowManager = false;

                if ($user) {

                    if ($user->id == 1) {

                        // SUPER ADMIN
                        $success = true;
                        $case = 6;

                    } else {

                        $band = $this->userHasAccessToAction(
                            $user,
                            $actionCurrent,
                            $allowManager
                        );

                        if ($band == 0) {

                            // UNAUTHORIZED
                            $typeRender = '401';
                            $success = false;
                            $case = 7;
                        }
                    }

                } else {

                    // LOGIN REQUIRED
                    $typeRender = 'login';
                    $success = false;
                    $case = 8;
                }
            }

        } else {

            if (
                $this->isProtectedUserAction(
                    $actionCurrent
                )
            ) {

                $allowManager = false;

                if ($user) {

                    if ($user->id == 1) {

                        // SUPER ADMIN
                        $success = true;
                        $case = 6;

                    } else {

                        $band = $this->userHasAccessToAction(
                            $user,
                            $actionCurrent,
                            $allowManager
                        );

                        if ($band == 0) {

                            // UNAUTHORIZED
                            $typeRender = '401';
                            $success = false;
                            $case = 7;
                        }
                    }

                } else {

                    // LOGIN REQUIRED
                    $typeRender = 'login';
                    $success = false;
                    $case = 8;
                }
            }
        }

        // ==========================================
        // 9. ROUTE INFORMATION
        // ==========================================

        $routeName = $request->route()?->getName();

        $language = app()->getLocale();

        // ==========================================
        // 10. RESPONSE DATA
        // ==========================================

        $data = [

            // --------------------------------------
            // ORIGINAL ROUTE INFORMATION
            // --------------------------------------

            'url' => $actionCurrent,

            'params' => $params,

            'case' => $case,

            'urlSegments' => $url,

            'user' => $user,

            'managerClick' => $managerClick,

            'routeName' => $routeName,

            'language_code' => $language,

            // --------------------------------------
            // NEW TRACKING INFORMATION
            // --------------------------------------

            'trackingValid' => $trackingValid,

            'trackingErrors' => $trackingErrors,

            'code_process' =>
                $tracking['code_process'] ?? null,
            'placement_code' =>
                $placementCode,



        ];

        // ==========================================
        // 11. RESPONSE
        // ==========================================

        return [
            'success' => $success,
            'typeRender' => $typeRender,
            'data' => $data
        ];
    }

    // ==================================================
    //  PRIVATE: LÓGICA TYPE == 1 (ROUTES CON SEGMENTS)
    // ==================================================
    private function handleTypeOneRoutes2($request)
{
    $url = Request::segments();
    $language = $request->language;
    $success = true;
    $typeRender = '';
    $params = [];
    $case = null;
    $actionCurrent = '';

    $input = $request->all();
    $user = $request->user();

    // tracking type / source / campaign
    $typeProcess = $request->query('typeProcess', '');     // 'share', 'click', 'view', 'referral', 'web_tracking'
    $sourceProcess = $request->query('sourceProcess', '');   // 'facebook', 'whatsapp', 'meetclick', etc.
    $campaign_code = $request->query('campaign_code', '');   // 'fb_234', 'campaign-00-web-tracking'

    // fbclid sobrescribe -> usar códigos válidos en BDD
    if (isset($input['fbclid'])) {
        $code = $input['fbclid'];
        $sourceProcess = 'facebook';     // tracking_sources.code
        $typeProcess = 'click';        // tracking_click_types.code
        $campaign_code = $code;
    }

    // tracking (tipo, source, location, etc.)
    $tracking = $this->buildTrackingContext($request, $typeProcess, $sourceProcess, $campaign_code);
    $managerClick = $tracking['managerClick'];


    $typeUrl = $this->getUrlType($url);

    $actionsTotal = $this->getAllAllowedActions();

    // -------------------------
    // LÓGICA DE CASOS URL / IDIOMA / ACTION
    // -------------------------
    if (
        $typeUrl == self::URL_EMPTY ||
        $typeUrl == self::URL_MANY ||
        $typeUrl == self::URL_NOT_MANY
    ) {
        if ($typeUrl == self::URL_MANY && $language != null) {
            // case 01
            $success = in_array($url[1], $actionsTotal) && in_array($url[0], $this->allowLanguage);
            $actionCurrent = $url[1];
            $case = 1;
        } elseif ($typeUrl == self::URL_NOT_MANY && $language) {
            $success = false;

            $allowActionsFrontend = in_array($url[0], $actionsTotal);
            if ($allowActionsFrontend) {
                // case 02
                $typeRender = '202';
                $params = ['language' => 'es'];
                $case = 2;
            } else {
                $success = in_array($url[0], $this->allowLanguage);
                if ($success) {
                    // case 03
                    $case = 3;
                } else {
                    // case 04
                    $case = 4;
                }
            }
            $actionCurrent = $url[0];
        }
    } else {
        // case 05 => 404
        $typeRender = '404';
        $case = 5;
    }

    // Definir acción actual si aún no se ha definido
    if ($case === null && $actionCurrent === '') {
        if (count($url) == 2) {
            $actionCurrent = $url[0];
        }
        if (count($url) == 0) {
            $actionCurrent = 'homeInit';
        }
    }

    // -------------------------
    // CONTROL DE ACCESO POR ROL
    // -------------------------

    if ($success) {
        if ($this->isProtectedUserAction($actionCurrent)) {
            $allowManager = false; // comportamiento actual
            if ($user) {
                if ($user->id == 1) {
                    // super admin
                    $success = true;
                    $case = 6;
                } else {
                    $band = $this->userHasAccessToAction($user, $actionCurrent, $allowManager);

                    if ($band == 0) {
                        // no tiene permiso
                        $typeRender = '401';
                        $success = false;
                        $case = 7;
                    }
                }
            } else {
                // no autenticado, mandar a login
                $typeRender = 'login';
                $success = false;
                $case = 8;
            }
        }
    } else {
        if ($this->isProtectedUserAction($actionCurrent)) {

            $allowManager = false; // comportamiento actual

            if ($user) {
                if ($user->id == 1) {
                    // super admin
                    $success = true;
                    $case = 6;
                } else {
                    $band = $this->userHasAccessToAction($user, $actionCurrent, $allowManager);

                    if ($band == 0) {
                        // no tiene permiso
                        $typeRender = '401';
                        $success = false;
                        $case = 7;
                    }
                }
            } else {
                // no autenticado, mandar a login
                $typeRender = 'login';
                $success = false;
                $case = 8;
            }
        }
    }
    $routeName = $request->route()?->getName();
    $language = app()->getLocale();

    $data = [
        'url' => $actionCurrent,
        'params' => $params,
        'case' => $case,
        'urlSegments' => $url,
        'user' => $user,
        'managerClick' => $managerClick,
        "routeName" => $routeName,
        "language_code" => $language,
    ];

    return [
        'success' => $success,
        'typeRender' => $typeRender,
        'data' => $data,
    ];
}

    // ==================================================
    //  PRIVATE: LÓGICA TYPE != 1 (ROUTES MODERNAS)
    // ==================================================
    private function handleNonTypeOneRoutes($request)
    {
        $url = Request::segments();
        $success = true;
        $typeRender = '';

        $input = $request->all();
        $user = $request->user();

        // tracking type / source / campaign
        $typeProcess = $request->query('typeProcess', '');
        $sourceProcess = $request->query('sourceProcess', '');
        $campaign_code = $request->query('campaign_code', '');

        // fbclid sobrescribe -> usar códigos válidos en BDD
        if (isset($input['fbclid'])) {
            $code = $input['fbclid'];
            $sourceProcess = 'facebook';     // tracking_sources.code
            $typeProcess = 'click';        // tracking_click_types.code
            $campaign_code = $code;
        }

        // tracking (tipo, source, location, etc.)
        $tracking = $this->buildTrackingContext($request, $typeProcess, $sourceProcess, $campaign_code);
        $managerClick = $tracking['managerClick'];
        $typeProcess = $tracking['typeProcess'];
        $sourceProcess = $tracking['sourceProcess'];
        $campaign_code = $tracking['campaign_code'];

        // -----------------------------------------
        // INFORMACIÓN DE RUTA / CONTROLLER / MÉTODO
        // -----------------------------------------
        $route = $request->route();
        $routeName = $route ? $route->getName() : null;
        $actionName = $route ? $route->getActionName() : null;
        $actionMethod = $route ? $route->getActionMethod() : null;
        $params = $route ? $route->parameters() : [];

        // Si quieres valores específicos:
        $slug = $request->route('slug');
        $section = $request->route('section');
        $id = $request->route('id');

        $actionCurrent = $routeName ?: $actionMethod ?: 'homeInit';
        $routeName = $request->route()?->getName();
        $language = app()->getLocale();

        $data = [
            'url' => $actionCurrent,
            'route_name' => $routeName,
            'action_name' => $actionName,
            'action_method' => $actionMethod,
            'params' => $params,
            'urlSegments' => $url,
            'user' => $user,
            'managerClick' => $managerClick,
            "routeName" => $routeName,
            "language_code" => $language,


        ];
        return [
            'success' => $success,
            'typeRender' => $typeRender,
            'data' => $data,
        ];
    }

    // ==================================================
    //  PRIVATE: HELPERS GENERALES
    // ==================================================

    private function getUrlType($segments)
    {
        $count = count($segments);

        if ($count > 1) {
            return self::URL_MANY;
        }

        if ($count == 0) {
            return self::URL_EMPTY;
        }

        return self::URL_NOT_MANY;
    }

    private function getAllAllowedActions()
    {
        return array_merge($this->actionsAllows, $this->actionsAllows2);
    }

    private function isProtectedUserAction($actionCurrent)//PROTECTED PROCESS
    {
        $actionsUserLogin = [
            'account',
            'myProfile',
            'suggestionsMailBox',
            'password',
            'business',
            'bee',
            'reviewsTo',
            'listingsQueen',
            'orders',
            'pointsSales',
            'boardingEmbarkation',
            'boardingEmbarkationManagement',

            "dictionary-words-management",
        ];

        return in_array($actionCurrent, $actionsUserLogin);
    }

    private function userHasAccessToAction($user, $actionCurrent, $allowManager)
    {
        $band = 0;
        $roles = $user->roles;
        $urlSetCompare = $actionCurrent;

        foreach ($roles as $role) {
            $actions = $role->actions;

            foreach ($actions as $action) {
                if ($allowManager) {
                    // comportamiento original, con AllowedAction
                    $allowed_actions = \App\Models\AllowedAction::where('action_id', '=', $action->id)->get();
                    foreach ($allowed_actions as $all_act) {
                        if ($all_act->url == $urlSetCompare) {
                            $band = 1;
                        }
                    }
                } else {
                    // comportamiento original: comparar link directo
                    if ($action->link == $urlSetCompare) {
                        $band = 1;
                    }
                }
            }
        }

        return $band;
    }

    // ==================================================
    //  PRIVATE: TRACKING / GEO / SOURCE / TYPE
    // ==================================================
    private function buildTrackingContext2($request, $typeProcess, $sourceProcess, $campaign_code)
    {
        // Normalizar nulos a string vacío para comparar
        $typeProcess = $typeProcess ?? '';
        $sourceProcess = $sourceProcess ?? '';
        $campaign_code = $campaign_code ?? '';

        // Si no vino nada, defaults -> usar códigos válidos en BDD
        if ($typeProcess === '' && $sourceProcess === '' && $campaign_code === '') {
            $typeProcess = 'web_tracking';                 // tracking_click_types.code
            $sourceProcess = 'meetclick';                    // tracking_sources.code
            $campaign_code = 'campaign-00-web-tracking';
        }

        $referer = $request->headers->get('referer') ?: 'internal';
        $agent = $request->userAgent() ?: 'unknown';
        $ip = $request->ip() ?: 'unknown';
        $geo = new GeoIpLocalService();
        // SOURCE
        $modelSource = new \App\Models\Tracking\TrackingSources();
        $source_origin = $sourceProcess;
        $resultSource = $modelSource->findByAttribute('code', $source_origin);
        $source_id = $resultSource ? $resultSource->id : 1;

        // TYPE
        $modelTypes = new \App\Models\Tracking\TrackingClickTypes();
        $type_process = $typeProcess;
        $resultTypes = $modelTypes->findByAttribute('code', $type_process);
        $click_type_id = $resultTypes ? $resultTypes->id : 1;

        // GEOLOCATION
        $country = 'none';
        $region = 'none';
        $city = 'none';
        $latitude = 0;
        $longitude = 0;

        $location = $geo->locate($ip);
        if ($location) {
            $country = $location['countryName'];
            $region = $location['regionName'];
            $city = $location['cityName'];
            $latitude = $location['latitude'];
            $longitude = $location['longitude'];
        }

        $referer_url = $request->headers->get('referer');

        $managerClick = [
            'type' => $typeProcess,
            'type_process' => $typeProcess,
            'click_type_id' => $click_type_id,
            'id' => $source_id, // OJO: este es el id de la fuente
            'source_origin' => $sourceProcess,
            'source_id' => $source_id,
            'referer' => $referer,
            'device_agent' => $agent,
            'ip_address' => $ip,
            'referer_url' => $referer_url ?: 'not-referral',
            'campaign_code' => $campaign_code ?: '00-web-tracking',
            'country' => $country,
            'region' => $region,
            'city' => $city,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];

        return [
            'typeProcess' => $typeProcess,
            'sourceProcess' => $sourceProcess,
            'campaign_code' => $campaign_code,
            'managerClick' => $managerClick,
        ];
    }

    /**
     * BUILD TRACKING CONTEXT
     *
     * Resolves tracking information using the existing
     * tracking_sources and tracking_click_types catalogs.
     *
     * Supports:
     * - Default web tracking.
     * - Explicit tracking source and type.
     * - Campaign codes.
     * - Optional gamification process codes.
     * - Request metadata and geolocation.
     *
     * Compatibility:
     * - Preserves the original parameters.
     * - Preserves managerClick.id = source_id.
     * - Preserves existing managerClick keys.
     * - Adds standardized tracking properties.
     *
     * Return:
     * [
     *     'success' => bool,
     *     'message' => string,
     *     'errors' => array,
     *     'typeProcess' => string,
     *     'sourceProcess' => string,
     *     'campaign_code' => string,
     *     'code_process' => string|null,
     *     'managerClick' => array
     * ]
     */
    private function buildTrackingContext(
        $request,
        $typeProcess,
        $sourceProcess,
        $campaign_code,
        $codeProcess = null,
        $placementCode=null
    ) {
        // ==========================================
        // 1. NORMALIZE INPUT VALUES
        // ==========================================

        $typeProcess = trim((string) ($typeProcess ?? ''));
        $sourceProcess = trim((string) ($sourceProcess ?? ''));
        $campaign_code = trim((string) ($campaign_code ?? ''));
        $codeProcess = trim((string) ($codeProcess ?? ''));

        $errors = [];

        // ==========================================
        // 2. DEFAULT WEB TRACKING
        // ==========================================

        // Preserve the current automatic tracking behavior.
        if (
            $typeProcess === '' &&
            $sourceProcess === '' &&
            $campaign_code === ''
        ) {
            $typeProcess = 'web_tracking';
            $sourceProcess = 'meetclick';
            $campaign_code = 'campaign-00-web-tracking';
        }

        // ==========================================
        // 3. REQUEST INFORMATION
        // ==========================================

        $referer = $request->headers->get('referer')
            ?: 'internal';

        $agent = $request->userAgent()
            ?: 'unknown';

        $ip = $request->ip()
            ?: 'unknown';

        $referer_url = $request->headers->get('referer');

        // ==========================================
        // 4. SOURCE CATALOG
        // ==========================================

        $modelSource = new
        \App\Models\Tracking\TrackingSources();

        $source_origin = $sourceProcess;

        $resultSource = $modelSource->findByAttribute(
            'code',
            $source_origin
        );

        // Preserve the existing fallback for compatibility.
        $source_id = $resultSource
            ? $resultSource->id
            : 1;

        if (!$resultSource) {
            $errors['source_process'] = [
                "El origen '{$sourceProcess}' no existe en tracking_sources."
            ];
        }

        // ==========================================
        // 5. CLICK TYPE CATALOG
        // ==========================================

        $modelTypes = new
        \App\Models\Tracking\TrackingClickTypes();

        $type_process = $typeProcess;

        $resultTypes = $modelTypes->findByAttribute(
            'code',
            $type_process
        );

        // Preserve the existing fallback for compatibility.
        $click_type_id = $resultTypes
            ? $resultTypes->id
            : 1;

        if (!$resultTypes) {
            $errors['type_process'] = [
                "El tipo '{$typeProcess}' no existe en tracking_click_types."
            ];
        }

        // ==========================================
        // 6. GEOLOCATION
        // ==========================================

        $country = 'none';
        $region = 'none';
        $city = 'none';
        $latitude = 0;
        $longitude = 0;

        $geo = new GeoIpLocalService();

        $location = $geo->locate($ip);

        if ($location) {
            $country = $location['countryName'] ?? 'none';
            $region = $location['regionName'] ?? 'none';
            $city = $location['cityName'] ?? 'none';
            $latitude = $location['latitude'] ?? 0;
            $longitude = $location['longitude'] ?? 0;
        }

        // ==========================================
        // 7. PROCESS IDENTIFIER
        // ==========================================

        /*
         * IMPORTANT:
         *
         * The existing "id" property continues to
         * represent the tracking source ID.
         *
         * Do not replace it with code_process because
         * other methods already depend on this behavior.
         *
         * The generated process code is stored separately.
         */

        $normalizedCodeProcess = $codeProcess !== ''
            ? $codeProcess
            : null;

        // ==========================================
        // 8. MANAGER CLICK CONTEXT
        // ==========================================

        $managerClick = [

            // --------------------------------------
            // ORIGINAL FIELDS
            // --------------------------------------

            'type' => $typeProcess,

            'type_process' => $typeProcess,

            'click_type_id' => $click_type_id,

            'id' => $source_id,

            'source_origin' => $sourceProcess,

            'source_id' => $source_id,

            'referer' => $referer,

            'device_agent' => $agent,

            'ip_address' => $ip,

            'referer_url' =>
                $referer_url ?: 'not-referral',

            'campaign_code' =>
                $campaign_code ?: '00-web-tracking',

            'country' => $country,

            'region' => $region,

            'city' => $city,

            'latitude' => $latitude,

            'longitude' => $longitude,

            // --------------------------------------
            // NEW STANDARDIZED FIELDS
            // --------------------------------------

            'code_process' => $normalizedCodeProcess,

            // Preserve current tracking relationship.
            'manager_click_id' => $source_id,

            'manager_click_type' => $typeProcess,
            'placement_code' => $placementCode,


        ];

        // ==========================================
        // 9. RESPONSE
        // ==========================================

        $success = empty($errors);

        return [

            'success' => $success,

            'message' => $success
                ? 'Contexto de tracking obtenido correctamente.'
                : 'No se encontraron algunos códigos en los catálogos.',

            'errors' => $errors,

            'typeProcess' => $typeProcess,

            'sourceProcess' => $sourceProcess,

            'campaign_code' => $campaign_code,

            'code_process' => $normalizedCodeProcess,

            'managerClick' => $managerClick

        ];
    }

    private function extractManagerClickContextFromParams($params)//CMS TRACKING
    {
        $defaults = [
            'source_origin' => 'NONE',
            'referer' => 'NONE',
            'device_agent' => 'NONE',
            'ip_address' => 'NONE',
            'campaign_code' => 'NONE',
            'referer_url' => 'NONE',
            'type_process' => 'NONE',
            'country' => 'NONE',
            'region' => 'NONE',
            'city' => 'NONE',
            'latitude' => 0,
            'longitude' => 0,
            'click_type_id' => 1,//tracking_click_types
            'manager_click_type' => 'default',//tracking_click_types
            'source_id' => 1,//tracking_sources
            'manager_click_id' => '1',//tracking_sources
        ];

        if (!isset($params['data']['managerClick']) || !is_array($params['data']['managerClick'])) {
            return $defaults;
        }

        $mc = $params['data']['managerClick'];

        $defaults['manager_click_type'] = isset($mc['type']) ? $mc['type'] : $defaults['manager_click_type'];
        $defaults['manager_click_id'] = isset($mc['id']) ? $mc['id'] : $defaults['manager_click_id'];
        $defaults['source_origin'] = isset($mc['source_origin']) ? $mc['source_origin'] : $defaults['source_origin'];
        $defaults['referer'] = isset($mc['referer']) ? $mc['referer'] : $defaults['referer'];
        $defaults['device_agent'] = isset($mc['device_agent']) ? $mc['device_agent'] : $defaults['device_agent'];
        $defaults['ip_address'] = isset($mc['ip_address']) ? $mc['ip_address'] : $defaults['ip_address'];
        $defaults['campaign_code'] = isset($mc['campaign_code']) ? $mc['campaign_code'] : $defaults['campaign_code'];
        $defaults['referer_url'] = isset($mc['referer_url']) ? $mc['referer_url'] : $defaults['referer_url'];
        $defaults['type_process'] = isset($mc['type_process']) ? $mc['type_process'] : $defaults['type_process'];

        $defaults['country'] = isset($mc['country']) ? $mc['country'] : $defaults['country'];
        $defaults['region'] = isset($mc['region']) ? $mc['region'] : $defaults['region'];
        $defaults['city'] = isset($mc['city']) ? $mc['city'] : $defaults['city'];
        $defaults['latitude'] = isset($mc['latitude']) ? $mc['latitude'] : $defaults['latitude'];
        $defaults['longitude'] = isset($mc['longitude']) ? $mc['longitude'] : $defaults['longitude'];
        $defaults['source_id'] = isset($mc['source_id']) ? $mc['source_id'] : $defaults['source_id'];
        $defaults['click_type_id'] = isset($mc['click_type_id']) ? $mc['click_type_id'] : $defaults['click_type_id'];

        return $defaults;
    }
}
