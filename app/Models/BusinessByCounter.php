<?php

namespace App\Models;

use App\Utils\Util;
use Illuminate\Support\Facades\DB;
use Auth;


class BusinessByCounter extends ModelManager
{
    const STATE_ACTIVE = 'ACTIVE';
    const STATE_INACTIVE = 'INACTIVE';
    protected $table = 'business_by_counter';

    protected $fillable = array(
        'count',//*
        'business_id',//*
        'action_name',

        "source_origin",
        "referer_url",
        "campaign_code",
        "device_agent",
        "ip_address",
        "type_process",

    );
    protected $attributesData = [
        ['column' => 'count', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'business_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],

        ['column' => 'source_origin', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'referer_url', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'campaign_code', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'device_agent', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'ip_address', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'type_process', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],

    ];
    public $timestamps = false;

    protected $field_main = 'id';

    public static function getRulesModel()
    {
        $rules = ["count" => "required|numeric",
            "business_id" => "required|numeric"
        ];
        return $rules;
    }


    /*MANAGER MAINS*/

    public function getAdmin($params)
    {
        $sort = 'asc';
        $field = $this->field_main;
        $query = DB::table($this->table);

        if (isset($params['sort'])) {
            $field = $column = array_keys($params['sort']);
            $field = $field[0];
            $sort = $params['sort'][$column[0]];
        }

        $page = isset($params['current']) ? (int)$params['current'] : 0;
        $perpage = isset($params['rowCount']) ? $params['rowCount'] : 10;

        $selectString = "$this->table.id,$this->table.count,business.title as business,
business.id as business_id
";

        $select = DB::raw($selectString);
        $query->select($select);
        $query->join('business', 'business.id', '=', $this->table . '.business_id');
        if ($params['searchPhrase'] != null) {
            $searchValue = $params['searchPhrase'];
            $likeSet = $searchValue;
            $query->where(function ($query) use ($likeSet
            ) {
                $query->orWhere($this->table . '.id', 'like', '%' . $likeSet . '%');
                $query->orWhere($this->table . '.count', 'like', '%' . $likeSet . '%');
                $query->orWhere("business.title", 'like', '%' . $likeSet . '%');
            });;

        }

        $recordsTotal = $query->get()->count();
        $pages = 1;
        $total = $recordsTotal; // total items in array
// sort
        $query->orderBy($field, $sort);
// Pagination: $perpage 0; get all data
        if ($perpage > 0) {
            $pages = ceil($total / $perpage); // calculate total pages
            $page = max($page, 1); // get 1 page when $_REQUEST['page'] <= 0
            $page = min($page, $pages); // get last page when $_REQUEST['page'] > $totalPages
            $offset = ($page - 1) * $perpage;
            if ($offset < 0) {
                $offset = 0;
            }
            $query->offset((int)$offset);
            $query->limit((int)$perpage);
        }
        $current_page = isset($params['current']) ? (int)$params['current'] : 0;
        $data = $query->get()->toArray();

        $result['total'] = $total;
        $result['rows'] = $data;
        $result['current'] = $current_page;
        $limit = isset($params['rowCount']) ? $params['rowCount'] : 10;
        $result['rowCount'] = $limit;

        return $result;
    }


    public function saveData($params)
    {
        $success = false;
        $msj = "";
        $result = array();
        $attributesPost = $params["attributesPost"];
        $errors = array();
        DB::beginTransaction();
        try {
            $modelName = 'BusinessByCounter';
            $model = new BusinessByCounter();
            $createUpdate = true;

            if (isset($attributesPost[$modelName]["id"]) && $attributesPost[$modelName]["id"] != "null" && $attributesPost[$modelName]["id"] != "-1") {
                $model = BusinessByCounter::find($attributesPost[$modelName]['id']);
                $createUpdate = false;
            } else {
                $createUpdate = true;
            }


            $businessByCounterData = $attributesPost[$modelName];
            $attributesSet = $this->getValuesModel(array('fillAble' => $this->fillable, 'haystack' => $businessByCounterData, 'attributesData' => $this->attributesData));
            $paramsValidate = array(
                'modelAttributes' => $attributesSet,
                'rules' => self::getRulesModel(),

            );
            $validateResult = $this->validateModel($paramsValidate);
            $success = $validateResult["success"];
            if ($success) {
                $model->fill($attributesSet);
                $success = $model->save();
            } else {
                $success = false;
                $msj = "Problemas al guardar  BusinessByCounter.";
                $errors = $validateResult["errors"];
            }
            if (!$success) {
                DB::rollBack();

            } else {
                DB::commit();
            }
            $result = [
                "errors" => $errors,
                "msj" => $msj,
                "success" => $success
            ];


            return ($result);
        } catch (Exception $e) {

            $msj = $e->getMessage();
            $result = array(
                "success" => $success,
                "msj" => $msj,
                "errors" => $errors
            );
            return ($result);
        }

    }

    public function getListSelect2($params)
    {
        $textValue = $this->table . '.' . $this->field_main;
        $field = $textValue;
        $query = DB::table($this->table);
        $selectString = "$this->table.id,$textValue as text";
        $select = DB::raw($selectString);
        $query->select($select);
        $query->join('business', 'business.id', '=', $this->table . '.business_id');
        if (isset($params["filters"]['search_value']["term"])) {

            $likeSet = $params["filters"]['search_value']["term"];
            $query->where(function ($query) use ($likeSet
            ) {
                $query->orWhere($this->table . '.id', 'like', '%' . $likeSet . '%');
                $query->orWhere($this->table . '.count', 'like', '%' . $likeSet . '%');
                $query->orWhere("business.title", 'like', '%' . $likeSet . '%');
            });;

        }

        $query->limit(10)->orderBy($field, 'asc');
        $result = $query->get()->toArray();
        return $result;

    }

//COUNTER-001
    /**
     * Verifica si existe una interacción registrada durante el día actual.
     *
     * Reglas de identificación:
     *
     * - Invitados: se identifican mediante el token del navegador.
     * - Autenticados: se identifican únicamente mediante user_id,
     *   independientemente del token, navegador, dispositivo o IP.
     *
     * La unicidad considera:
     *
     * - Empresa.
     * - Acción.
     * - Tipo de interacción.
     * - Tipo e identificador de la entidad relacionada.
     * - Identidad del usuario.
     * - Día actual.
     *
     * Retorna el registro existente o null cuando no existe.
     *
     * @param array $params
     * @return object|null
     * @throws \InvalidArgumentException
     */
    public function getCounterBusiness($params)
    {
        $filters = $params['filters'];

        $businessId = $filters['business_id'];

        $actionName = $filters['action_name'];

        $clickTypeId = $filters['click_type_id'];

        $managerClickId = $filters['manager_click_id'] ?? null;

        $managerClickType = $filters['manager_click_type'] ?? null;

        $userId = $filters['user_id'] ?? null;

        $token = $filters['token'] ?? null;

        $isGuest = !empty($filters['is_guess']);


        // ==========================================
        // VALIDATE IDENTITY
        // ==========================================

        if ($isGuest && empty($token)) {

            throw new \InvalidArgumentException(
                'Guest tracking requires a valid token.'
            );

        }

        if (!$isGuest && empty($userId)) {

            throw new \InvalidArgumentException(
                'Authenticated tracking requires a user ID.'
            );

        }


        // ==========================================
        // CURRENT DAY RANGE
        // ==========================================

        $now = now('America/Guayaquil');

        $startDate = $now->copy()->startOfDay();

        $endDate = $startDate->copy()->addDay();


        // ==========================================
        // BASE QUERY
        // ==========================================

        $query = DB::table('tracking_events as te')

            ->join(
                'tracking_sessions as ts',
                'ts.id',
                '=',
                'te.session_id'
            )

            ->select([

                'te.id',
                'te.count',
                'te.action_name',
                'te.manager_click_id',
                'te.manager_click_type',
                'te.click_type_id',
                'te.created_at',

                'ts.id as session_id',
                'ts.business_id',
                'ts.user_id',
                'ts.token',
                'ts.is_guest'

            ])

            ->where('ts.business_id', $businessId)

            ->where('te.action_name', $actionName)

            ->where('te.click_type_id', $clickTypeId)

            ->where(
                'te.manager_click_id',
                $managerClickId !== null
                    ? (string) $managerClickId
                    : null
            )

            ->where(
                'te.manager_click_type',
                $managerClickType
            )

            ->where('te.created_at', '>=', $startDate)

            ->where('te.created_at', '<', $endDate);


        // ==========================================
        // USER IDENTIFICATION
        // ==========================================

        if ($isGuest) {

            // GUEST USER: TOKEN

            $query->where('ts.is_guest', 1);

            $query->where('ts.token', $token);

        } else {

            // AUTHENTICATED USER: USER ID

            $query->where('ts.is_guest', 0);

            $query->where('ts.user_id', $userId);

        }


        return $query->first();

    }
    /**
     * Gestiona el registro único diario de interacciones de una empresa.
     *
     * Política de tracking:
     *
     * - UNIQUE_DAILY: una interacción por identidad, empresa,
     *   acción, entidad y tipo de interacción durante el día.
     *
     * - Los invitados se identifican mediante su token.
     * - Los autenticados se identifican mediante user_id.
     * - No se incrementan contadores de registros existentes.
     * - No se generan logs ni ubicaciones duplicadas.
     *
     * Procesos de persistencia:
     *
     * 1. TrackingSessions.
     * 2. TrackingEvents.
     * 3. CounterByLogUserToBusiness.
     * 4. CounterTrackingRegistry.
     *
     * Todas las operaciones de escritura se ejecutan dentro
     * de una transacción para garantizar la integridad de datos.
     *
     * Estados de respuesta:
     *
     * - REGISTERED: interacción registrada correctamente.
     * - ALREADY_REGISTERED: interacción previamente registrada.
     * - TRACKING_ERROR: error durante el proceso de registro.
     *
     * @param array $params
     * @return array
     */
    public function managerCounter($params)
    {
        try {

            return DB::transaction(function () use ($params) {

                $filters = $params['filters'];

                $isGuest = !empty($filters['is_guess']) ? 1 : 0;


                // ==========================================
                // 1. CHECK EXISTING TRACKING
                // ==========================================

                $counterBusiness = $this->getCounterBusiness(
                    $params
                );
                if ($counterBusiness !== null) {

                    return [

                        'success' => true,

                        'registered' => false,

                        'status' => 'ALREADY_REGISTERED',

                        'event_id' => $counterBusiness->id,

                        'session_id' => $counterBusiness->session_id

                    ];

                }


                // ==========================================
                // 2. CREATE SESSION AND EVENT DATA
                // ==========================================

                $managerData = [

                    'attributesPost' => [

                        'TrackingSessions' => [

                            'token' => $filters['token'],

                            'user_id' => $filters['user_id'],

                            'business_id' => $filters['business_id'],

                            'business_by_counter_id' => 1,

                            'is_guest' => $isGuest,

                            'source_origin' => $filters['source_origin'],

                            'referer_url' => $filters['referer_url'],

                            'campaign_code' => $filters['campaign_code'],

                            'device_agent' => $filters['device_agent'],

                            'ip_address' => $filters['ip_address'],

                            'country' => $filters['country'],

                            'region' => $filters['region'],

                            'city' => $filters['city'],

                            'latitude' => $filters['latitude'],

                            'longitude' => $filters['longitude'],

                            'source_id' => $filters['source_id'],
"created_at"=>    now('America/Guayaquil') ->toDateTimeString()


                        ],

                        'TrackingEvents' => [

                            'type_process' => $filters['type_process'],

                            'action_name' => $filters['action_name'],

                            'manager_click_id' =>
                                $filters['manager_click_id'],

                            'manager_click_type' =>
                                $filters['manager_click_type'],

                            'count' => 1,

                            'url' => $filters['referer_url'],

                            'section' => $filters['action_name'],

                            'click_type_id' => $filters['click_type_id'],
                            "created_at"=>    now('America/Guayaquil') ->toDateTimeString()


                        ]

                    ]

                ];


                // ==========================================
                // 3. SAVE TRACKING SESSION AND EVENT
                // ==========================================

                $resultAll = $this->saveDataCounter(
                    $managerData
                );

                if (empty($resultAll['success'])) {

                    throw new \RuntimeException(
                        'Error saving tracking session and event.'
                    );

                }


                // ==========================================
                // 4. SAVE TRACKING LOG
                // ==========================================

                $modelLog =
                    new \App\Models\CounterByLogUserToBusiness();

                $resultSaveLog = $modelLog->saveData([

                    'attributesPost' => [

                        'CounterByLogUserToBusiness' => [

                            'is_guess' => $isGuest,

                            'token' => $filters['token'],

                            'business_id' => $filters['business_id'],

                            'user_id' => $filters['user_id'],

                            'manager_click_type' =>
                                $filters['manager_click_type'],

                            'manager_click_id' =>
                                $filters['manager_click_id'],

                            'action_name' => $filters['action_name'],

                            'source_origin' => $filters['source_origin'],

                            'referer_url' => $filters['referer_url'],

                            'campaign_code' => $filters['campaign_code'],

                            'device_agent' => $filters['device_agent'],

                            'ip_address' => $filters['ip_address'],

                            'type_process' => $filters['type_process']

                        ]

                    ]

                ]);

                if (
                    empty($resultSaveLog['success']) ||
                    empty($resultSaveLog['model']->id)
                ) {

                    throw new \RuntimeException(
                        'Error saving tracking log.'
                    );

                }


                // ==========================================
                // 5. BUILD LOCATION DATA
                // ==========================================

                $modelLocation =
                    new \App\Models\Tracking\CounterTrackingRegistry();

                $attributesSetLocation = [

                    'country' => $filters['country'],

                    'region' => $filters['region'],

                    'city' => $filters['city'],

                    'latitude' => $filters['latitude'],

                    'longitude' => $filters['longitude'],

                    'source_id' => $resultSaveLog['model']->id,

                    'source_table' =>
                        $modelLocation::TYPE_SOURCE_TABLE_CBLUTB

                ];


                // ==========================================
                // 6. VALIDATE LOCATION
                // ==========================================

                $paramsValidateLocation = [

                    'modelAttributes' => $attributesSetLocation,

                    'rules' => $modelLocation::getRulesModel()

                ];

                $validateResultLocation = $modelLocation
                    ->validateModel($paramsValidateLocation);

                if (empty($validateResultLocation['success'])) {

                    throw new \RuntimeException(
                        'Invalid tracking location data.'
                    );

                }


                // ==========================================
                // 7. SAVE LOCATION
                // ==========================================

                $modelLocation->fill(
                    $attributesSetLocation
                );

                if (!$modelLocation->save()) {

                    throw new \RuntimeException(
                        'Error saving tracking location.'
                    );

                }


                // ==========================================
                // 8. SUCCESS RESPONSE
                // ==========================================

                return [

                    'success' => true,

                    'registered' => true,

                    'status' => 'REGISTERED',

                    'log_id' => $resultSaveLog['model']->id,

                    'location_id' => $modelLocation->id

                ];

            });

        } catch (\Throwable $exception) {

            // ==========================================
            // EXCEPTION MANAGEMENT
            // ==========================================

            report($exception);

            return [

                'success' => false,

                'registered' => false,

                'status' => 'TRACKING_ERROR',

                'message' => 'No se pudo registrar la interacción.'

            ];

        }

    }
//COUNTER-001
    public function saveDataCounter($params)
    {
        $success = false;
        $msj = "";
        $result = array();
        $attributesPost = $params["attributesPost"];
        $errors = array();
        DB::beginTransaction();
        try {
            $modelName = 'TrackingSessions';
            $model = new  \App\Models\Tracking\TrackingSessions();
            $attributesSet = $attributesPost[$modelName];
            $paramsValidate = array(
                'modelAttributes' => $attributesSet,
                'rules' => $model::getRulesModel(),

            );

            //type_process
            $validateResult = $this->validateModel($paramsValidate);

            $success = $validateResult["success"];
            if ($success) {
                $model->fill($attributesSet);
                $success = $model->save();

                $session_id = $model->id;
                $modelParent = new \App\Models\Tracking\TrackingEvents();
                $attributesSetParent = $attributesPost["TrackingEvents"];
                $attributesSetParent["session_id"] = $session_id;
                if (!is_string($attributesSetParent["manager_click_id"])) {

                    $attributesSetParent["manager_click_id"] = (string)$attributesSetParent["manager_click_id"];
                }
                $paramsValidateParent = array(
                    'modelAttributes' => $attributesSetParent,
                    'rules' => $modelParent::getRulesModel(),
                );

                $validateResultParent = $modelParent->validateModel($paramsValidateParent);
                $success = $validateResultParent["success"];

                if ($success) {
                    $modelParent->fill($attributesSetParent);
                    $success = $modelParent->save();


                } else {
                    $success = false;
                    $msj = "Problemas al guardar Events.";
                    $errors = $validateResultParent["errors"];
                }


            } else {
                $success = false;
                $msj = "Problemas al guardar  .";
                $errors = $validateResult["errors"];
            }
            if (!$success) {
                DB::rollBack();

            } else {
                DB::commit();
            }
            $result = [
                "errors" => $errors,
                "msj" => $msj,
                "success" => $success
            ];


            return ($result);
        } catch (Exception $e) {

            $msj = $e->getMessage();
            $result = array(
                "success" => $success,
                "msj" => $msj,
                "errors" => $errors
            );

        }

        return ($result);
    }


}
