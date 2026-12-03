<?php

namespace App\Models;

use App\Utils\Util;
use Exception;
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
    public function getCounterBusiness2($params)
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
        $language_code = $filters['language_code '];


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
                    ? (string)$managerClickId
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
            $query->where('ts.is_guest', 1);
            $query->where('ts.token', $token);

        } else {
            $query->where('ts.is_guest', 0);
            $query->where('ts.user_id', $userId);
        }


        return $query->first();

    }

    /**
     * Find an existing business tracking event for the current day.
     *
     * Supports:
     * - Guest and authenticated visitors
     * - Multilingual tracking: es, ki, en
     * - Web, QR and other interaction types
     * - Optional manager click parameters
     * - Optional source and campaign filters
     *
     * Missing optional filters are ignored.
     * Explicit null values match SQL NULL.
     *
     * Returns the latest matching event or null.
     */

    /**
     * Search for an existing business tracking event.
     *
     * Supports:
     * - Guest and authenticated users
     * - Languages: es, ki, en
     * - QR, web and other interaction sources
     * - Optional tracking filters
     * - Current day in America/Guayaquil
     *
     * Response:
     * [
     *     'success' => bool,
     *     'message' => string,
     *     'data'    => object|null,
     *     'type'    => 'FOUND'|'NOT_FOUND'|'VALIDATION_ERROR'|'QUERY_ERROR'
     * ]
     *
     * success = true means the query completed successfully,
     * even when no matching event was found.
     */
    public function getCounterBusiness1($params)
    {
        try {

            // ==========================================
            // 1. FILTERS
            // ==========================================

            $filters = $params['filters'] ?? [];

            $businessId = $filters['business_id'] ?? null;
            $actionName = $filters['action_name'] ?? null;

            $userId = $filters['user_id'] ?? null;
            $token = $filters['token'] ?? null;

            $isGuest = !empty($filters['is_guess']);

            // ==========================================
            // 2. LANGUAGE
            // ==========================================

            $languageCode = strtolower(
                trim((string) ($filters['language_code'] ?? ''))
            );

            if (!in_array($languageCode, ['es', 'ki', 'en'], true)) {
                throw new \InvalidArgumentException(
                    'Código de idioma inválido.'
                );
            }

            // ==========================================
            // 3. REQUIRED DATA
            // ==========================================

            if (
                filter_var($businessId, FILTER_VALIDATE_INT) === false ||
                (int) $businessId <= 0 ||
                !is_string($actionName) ||
                trim($actionName) === ''
            ) {
                throw new \InvalidArgumentException(
                    'Parámetros de seguimiento inválidos.'
                );
            }

            // ==========================================
            // 4. USER IDENTITY
            // ==========================================

            if ($isGuest) {

                if (
                    !is_scalar($token) ||
                    trim((string) $token) === ''
                ) {
                    throw new \InvalidArgumentException(
                        'El visitante anónimo requiere un token válido.'
                    );
                }

            } else {

                if (
                    filter_var($userId, FILTER_VALIDATE_INT) === false ||
                    (int) $userId <= 0
                ) {
                    throw new \InvalidArgumentException(
                        'El usuario autenticado requiere un ID válido.'
                    );
                }
            }

            // ==========================================
            // 5. CURRENT DAY RANGE
            // ==========================================

            $now = now('America/Guayaquil');

            $startDate = $now->copy()
                ->startOfDay()
                ->toDateTimeString();

            $endDate = $now->copy()
                ->addDay()
                ->startOfDay()
                ->toDateTimeString();

            // ==========================================
            // 6. BASE QUERY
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
                    'ts.is_guest',
                    'ts.language_code',
                    'ts.source_id',
                    'ts.campaign_code'
                ])
                ->where('ts.business_id', (int) $businessId)
                ->where('te.action_name', trim($actionName))
                ->where('ts.language_code', $languageCode)
                ->where('te.created_at', '>=', $startDate)
                ->where('te.created_at', '<', $endDate);

            // ==========================================
            // 7. OPTIONAL EVENT FILTERS
            // ==========================================

            $eventFilters = [
                'click_type_id' => 'te.click_type_id',
                'manager_click_id' => 'te.manager_click_id',
                'manager_click_type' => 'te.manager_click_type',
            ];

            foreach ($eventFilters as $key => $column) {

                if (!array_key_exists($key, $filters)) {
                    continue;
                }

                $value = $filters[$key];

                if (
                    $key === 'manager_click_id' &&
                    $value !== null
                ) {
                    $value = (string) $value;
                }

                if ($value === null) {
                    $query->whereNull($column);
                } else {
                    $query->where($column, $value);
                }
            }

            // ==========================================
            // 8. OPTIONAL SESSION FILTERS
            // ==========================================

            $sessionFilters = [
                'source_id' => 'ts.source_id',
                'campaign_code' => 'ts.campaign_code',
            ];

            foreach ($sessionFilters as $key => $column) {

                if (!array_key_exists($key, $filters)) {
                    continue;
                }

                $value = $filters[$key];

                if ($value === null) {
                    $query->whereNull($column);
                } else {
                    $query->where($column, $value);
                }
            }

            // ==========================================
            // 9. VISITOR IDENTIFICATION
            // ==========================================

            if ($isGuest) {

                $query
                    ->where('ts.is_guest', 1)
                    ->where('ts.token', (string) $token);

            } else {

                $query
                    ->where('ts.is_guest', 0)
                    ->where('ts.user_id', (int) $userId);
            }

            // ==========================================
            // 10. EXECUTE QUERY
            // ==========================================

            $tracking = $query
                ->orderByDesc('te.id')
                ->first();

            // ==========================================
            // 11. TRACKING FOUND
            // ==========================================

            if ($tracking !== null) {

                return [
                    'success' => true,
                    'message' => 'La interacción ya fue registrada.',
                    'data' => $tracking,
                    'type' => 'FOUND'
                ];
            }

            // ==========================================
            // 12. TRACKING NOT FOUND
            // ==========================================

            return [
                'success' => true,
                'message' => 'No existe una interacción registrada con estos parámetros.',
                'data' => null,
                'type' => 'NOT_FOUND'
            ];

        } catch (\InvalidArgumentException $exception) {

            // ==========================================
            // 13. VALIDATION ERROR
            // ==========================================

            return [
                'success' => false,
                'message' => $exception->getMessage(),
                'data' => null,
                'type' => 'VALIDATION_ERROR'
            ];

        } catch (\Throwable $exception) {

            // ==========================================
            // 14. QUERY ERROR
            // ==========================================

            report($exception);

            return [
                'success' => false,
                'message' => 'No se pudo consultar el registro de seguimiento.',
                'data' => null,
                'type' => 'QUERY_ERROR'
            ];
        }
    }

    /**
     * CHECK EXISTING BUSINESS TRACKING
     *
     * Searches tracking_sessions and tracking_events.
     *
     * Deduplication considers:
     * - Business
     * - Action
     * - Language
     * - Current day
     * - Visitor identity
     * - Tracking source and interaction
     * - Campaign
     * - Optional physical QR placement
     *
     * placement_code:
     * - When provided, searches the exact placement.
     * - When absent or empty, searches NULL.
     *
     * Return:
     * success, message, errors, data, type
     */
    public function getCounterBusiness($params)
    {
        try {

            // ==========================================
            // 1. FILTERS
            // ==========================================

            $filters = $params['filters'] ?? [];

            $businessId = $filters['business_id'] ?? null;
            $actionName = $filters['action_name'] ?? null;

            $userId = $filters['user_id'] ?? null;
            $token = $filters['token'] ?? null;

            $isGuest = !empty($filters['is_guess']);

            // ==========================================
            // 2. LANGUAGE
            // ==========================================

            $languageCode = strtolower(
                trim((string) ($filters['language_code'] ?? ''))
            );

            if (!in_array($languageCode, ['es', 'ki', 'en'], true)) {
                throw new \InvalidArgumentException(
                    'Código de idioma inválido.'
                );
            }

            // ==========================================
            // 3. REQUIRED DATA
            // ==========================================

            if (
                filter_var($businessId, FILTER_VALIDATE_INT) === false ||
                (int) $businessId <= 0 ||
                !is_string($actionName) ||
                trim($actionName) === ''
            ) {
                throw new \InvalidArgumentException(
                    'Parámetros de seguimiento inválidos.'
                );
            }

            // ==========================================
            // 4. USER IDENTITY
            // ==========================================

            if ($isGuest) {

                if (
                    !is_scalar($token) ||
                    trim((string) $token) === ''
                ) {
                    throw new \InvalidArgumentException(
                        'El visitante anónimo requiere un token válido.'
                    );
                }

            } else {

                if (
                    filter_var($userId, FILTER_VALIDATE_INT) === false ||
                    (int) $userId <= 0
                ) {
                    throw new \InvalidArgumentException(
                        'El usuario autenticado requiere un ID válido.'
                    );
                }
            }

            // ==========================================
            // 5. OPTIONAL PLACEMENT
            // ==========================================

            $placementValue = $filters['placement_code'] ?? null;

            if (
                $placementValue !== null &&
                !is_scalar($placementValue)
            ) {
                throw new \InvalidArgumentException(
                    'El código de ubicación no es válido.'
                );
            }

            $placementCode = trim(
                (string) ($placementValue ?? '')
            );

            $placementCode = $placementCode !== ''
                ? $placementCode
                : null;

            if (
                $placementCode !== null &&
                strlen($placementCode) > 100
            ) {
                throw new \InvalidArgumentException(
                    'El código de ubicación supera los 100 caracteres.'
                );
            }

            // ==========================================
            // 6. CURRENT DAY RANGE
            // ==========================================

            $now = now('America/Guayaquil');

            $startDate = $now->copy()
                ->startOfDay()
                ->toDateTimeString();

            $endDate = $now->copy()
                ->addDay()
                ->startOfDay()
                ->toDateTimeString();

            // ==========================================
            // 7. BASE QUERY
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
                    'te.placement_code',
                    'te.manager_click_id',
                    'te.manager_click_type',
                    'te.click_type_id',
                    'te.created_at',

                    'ts.id as session_id',
                    'ts.business_id',
                    'ts.user_id',
                    'ts.token',
                    'ts.is_guest',
                    'ts.language_code',
                    'ts.source_id',
                    'ts.campaign_code'
                ])
                ->where('ts.business_id', (int) $businessId)
                ->where('te.action_name', trim($actionName))
                ->where('ts.language_code', $languageCode)
                ->where('te.created_at', '>=', $startDate)
                ->where('te.created_at', '<', $endDate);

            // ==========================================
            // 8. OPTIONAL EVENT FILTERS
            // ==========================================

            $eventFilters = [
                'click_type_id' => 'te.click_type_id',
                'manager_click_id' => 'te.manager_click_id',
                'manager_click_type' => 'te.manager_click_type',
            ];

            foreach ($eventFilters as $key => $column) {

                if (!array_key_exists($key, $filters)) {
                    continue;
                }

                $value = $filters[$key];

                if (
                    $key === 'manager_click_id' &&
                    $value !== null
                ) {
                    $value = (string) $value;
                }

                if ($value === null) {
                    $query->whereNull($column);
                } else {
                    $query->where($column, $value);
                }
            }

            // ==========================================
            // 9. PLACEMENT FILTER
            // ==========================================

            if ($placementCode !== null) {

                $query->where(
                    'te.placement_code',
                    '=',
                    $placementCode
                );

            } else {

                // Normal visits must not match
                // interactions from physical QR placements.
                $query->whereNull(
                    'te.placement_code'
                );
            }

            // ==========================================
            // 10. OPTIONAL SESSION FILTERS
            // ==========================================

            $sessionFilters = [
                'source_id' => 'ts.source_id',
                'campaign_code' => 'ts.campaign_code',
            ];

            foreach ($sessionFilters as $key => $column) {

                if (!array_key_exists($key, $filters)) {
                    continue;
                }

                $value = $filters[$key];

                if ($value === null) {
                    $query->whereNull($column);
                } else {
                    $query->where($column, $value);
                }
            }

            // ==========================================
            // 11. VISITOR IDENTIFICATION
            // ==========================================

            if ($isGuest) {

                $query
                    ->where('ts.is_guest', 1)
                    ->where('ts.token', (string) $token);

            } else {

                $query
                    ->where('ts.is_guest', 0)
                    ->where('ts.user_id', (int) $userId);
            }

            // ==========================================
            // 12. EXECUTE QUERY
            // ==========================================

            $tracking = $query
                ->orderByDesc('te.id')
                ->first();

            // ==========================================
            // 13. TRACKING FOUND
            // ==========================================

            if ($tracking !== null) {

                return [
                    'success' => true,
                    'message' =>
                        'La interacción ya fue registrada.',
                    'errors' => [],
                    'data' => $tracking,
                    'type' => 'FOUND'
                ];
            }

            // ==========================================
            // 14. TRACKING NOT FOUND
            // ==========================================

            return [
                'success' => true,
                'message' =>
                    'No existe una interacción registrada con estos parámetros.',
                'errors' => [],
                'data' => null,
                'type' => 'NOT_FOUND'
            ];

        } catch (\InvalidArgumentException $exception) {

            // ==========================================
            // 15. VALIDATION ERROR
            // ==========================================

            return [
                'success' => false,
                'message' => $exception->getMessage(),
                'errors' => [
                    'validation' => [
                        $exception->getMessage()
                    ]
                ],
                'data' => null,
                'type' => 'VALIDATION_ERROR'
            ];

        } catch (\Throwable $exception) {

            // ==========================================
            // 16. QUERY ERROR
            // ==========================================

            report($exception);

            return [
                'success' => false,
                'message' =>
                    'No se pudo consultar el registro de seguimiento.',
                'errors' => [
                    'query' => [
                        'Error al consultar el seguimiento.'
                    ]
                ],
                'data' => null,
                'type' => 'QUERY_ERROR'
            ];
        }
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
    public function managerCounter3($params)//TRACKING MANAGER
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
                            'language_code' => $filters['language_code'],
                            "created_at" => now('America/Guayaquil')->toDateTimeString()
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
                            'section' => $filters['section'],
                            'click_type_id' => $filters['click_type_id'],
                            "created_at" => now('America/Guayaquil')->toDateTimeString()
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
                        'Error saving Session and Events'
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
                DB::commit();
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
            DB::rollBack();

            return [

                'success' => false,

                'registered' => false,

                'status' => 'TRACKING_ERROR',

                'message' => 'No se pudo registrar la interacción.'

            ];

        }

    }

//COUNTER-001

    /**
     * BUSINESS TRACKING MANAGER
     *
     * Coordinates the registration of business interactions
     * using a single database transaction.
     *
     * Workflow:
     * 1. Normalize tracking filters.
     * 2. Check existing interaction.
     * 3. Save tracking session and event.
     * 4. Save business tracking log.
     * 5. Validate tracking location.
     * 6. Save tracking location.
     *
     * Transaction:
     * - REGISTERED: automatic COMMIT.
     * - ALREADY_REGISTERED: normal return without new records.
     * - ERROR: automatic ROLLBACK.
     *
     * Response:
     * [
     *     'success' => bool,
     *     'message' => string,
     *     'errors'  => array,
     *     'data'    => array,
     *     'type'    => string,
     *     'step'    => string
     * ]
     *
     * External persistence methods must not manage transactions.
     */
    public function managerCounter($params)
    {
        // ==========================================
        // 1. PROCESS STATE
        // ==========================================

        $step = 'INITIALIZATION';
        $type = 'TRACKING_ERROR';
        $errors = [];

        $processData = [
            'registered' => false,
            'session' => null,
            'event' => null,
            'log' => null,
            'location' => null
        ];

        try {

            // ==========================================
            // 2. SINGLE DATABASE TRANSACTION
            // ==========================================

            return DB::transaction(function () use (
                $params,
                &$step,
                &$type,
                &$errors,
                &$processData
            ) {

                // ==========================================
                // 3. FILTERS
                // ==========================================

                $step = 'VALIDATE_FILTERS';
                $type = 'VALIDATION_ERROR';

                $filters = $params['filters'] ?? [];

                if (!is_array($filters)) {

                    $errors = [
                        'filters' => [
                            'Los filtros de seguimiento deben ser un arreglo.'
                        ]
                    ];

                    throw new \InvalidArgumentException(
                        'Los filtros de seguimiento no son válidos.'
                    );
                }

                $isGuest = !empty($filters['is_guess']) ? 1 : 0;

                $languageCode = strtolower(
                    trim((string) ($filters['language_code'] ?? ''))
                );

                $filters['is_guess'] = $isGuest;
                $filters['language_code'] = $languageCode;

                $filters['token'] = $filters['token'] ?? null;
                $filters['user_id'] = $filters['user_id'] ?? null;
                $filters['source_id'] = $filters['source_id'] ?? null;

                $filters['manager_click_id'] =
                    $filters['manager_click_id'] ?? null;

                $filters['manager_click_type'] =
                    $filters['manager_click_type'] ?? null;

                $filters['click_type_id'] =
                    $filters['click_type_id'] ?? null;

                $filters['source_origin'] =
                    $filters['source_origin'] ?? null;

                $filters['referer_url'] =
                    $filters['referer_url'] ?? null;

                $filters['campaign_code'] =
                    $filters['campaign_code'] ?? null;

                $filters['device_agent'] =
                    $filters['device_agent'] ?? null;

                $filters['ip_address'] =
                    $filters['ip_address'] ?? null;

                $filters['type_process'] =
                    $filters['type_process'] ?? null;

                $filters['section'] =
                    $filters['section'] ?? null;

                $filters['action_name'] =
                    $filters['action_name'] ?? null;

                foreach ([
                             'country',
                             'region',
                             'city',
                             'latitude',
                             'longitude'
                         ] as $key) {

                    $filters[$key] = $filters[$key] ?? null;
                }

                if (
                    $filters['manager_click_id'] !== null
                ) {
                    $filters['manager_click_id'] =
                        (string) $filters['manager_click_id'];
                }

                // ==========================================
                // 4. VALIDATE LANGUAGE
                // ==========================================

                if (!in_array(
                    $languageCode,
                    ['es', 'ki', 'en'],
                    true
                )) {

                    $errors = [
                        'language_code' => [
                            'El idioma debe ser es, ki o en.'
                        ]
                    ];

                    throw new \InvalidArgumentException(
                        'El idioma de seguimiento no es válido.'
                    );
                }

                // ==========================================
                // 5. CHECK EXISTING TRACKING
                // ==========================================

                $step = 'CHECK_EXISTING_TRACKING';
                $type = 'TRACKING_LOOKUP_ERROR';

                $trackingResult = $this->getCounterBusiness([
                    'filters' => $filters
                ]);
          if (
                    !is_array($trackingResult) ||
                    empty($trackingResult['success'])
                ) {

                    $errors = is_array($trackingResult)
                        ? ($trackingResult['errors'] ?? [])
                        : [];

                    $message = is_array($trackingResult)
                        ? ($trackingResult['message'] ?? null)
                        : null;

                    throw new \RuntimeException(
                        $message
                            ?: 'No se pudo consultar el tracking existente.'
                    );
                }

                // ==========================================
                // 6. ALREADY REGISTERED - NOT AN ERROR
                // ==========================================

                $existingTracking =
                    $trackingResult['data'] ?? null;

                if ($existingTracking !== null) {

                    return [
                        'success' => true,
                        'message' =>
                            'La interacción ya se encuentra registrada.',
                        'errors' => [],
                        'data' => [
                            'registered' => false,
                            'existing_tracking' => $existingTracking,

                            'event_id' =>
                                $existingTracking->id,

                            'session_id' =>
                                $existingTracking->session_id,

                            'business_id' =>
                                $existingTracking->business_id,

                            'language_code' =>
                                $existingTracking->language_code,

                            'is_guest' =>
                                $existingTracking->is_guest
                        ],
                        'type' => 'ALREADY_REGISTERED',
                        'step' => 'CHECK_EXISTING_TRACKING'
                    ];
                }

                // ==========================================
                // 7. BUILD TRACKING ATTRIBUTES
                // ==========================================

                $step = 'BUILD_TRACKING_DATA';
                $type = 'TRACKING_DATA_ERROR';

                $createdAt = now(
                    'America/Guayaquil'
                )->toDateTimeString();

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
                            'language_code' => $languageCode,
                            'created_at' => $createdAt,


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
                            'section' => $filters['section'],
                            'click_type_id' => $filters['click_type_id'],
                            'created_at' => $createdAt,
                            'placement_code' => $filters['placement_code'],
                        ]
                    ]
                ];
                // ==========================================
                // 8. SAVE TRACKING SESSION AND EVENT
                // ==========================================

                $step = 'SAVE_TRACKING_SESSION_EVENT';
                $type = 'TRACKING_SAVE_ERROR';
                $resultAll = $this->saveDataCounter(
                    $managerData
                );

                if (
                    !is_array($resultAll) ||
                    empty($resultAll['success'])
                ) {

                    $errors = is_array($resultAll)
                        ? ($resultAll['errors'] ?? [])
                        : [];

                    $message = is_array($resultAll)
                        ? (
                            $resultAll['message']
                            ?? $resultAll['msj']
                            ?? null
                        )
                        : null;

                    throw new \RuntimeException(
                        $message
                            ?: 'Error al guardar la sesión y el evento.'
                    );
                }

                // ==========================================
                // 9. STORE SESSION AND EVENT DATA
                // ==========================================

                $trackingData = $resultAll['data'] ?? [];

                if (!is_array($trackingData)) {
                    $trackingData = [];
                }

                $processData['session'] =
                    $trackingData['session']
                    ?? $resultAll['session']
                    ?? null;

                $processData['event'] =
                    $trackingData['event']
                    ?? $resultAll['event']
                    ?? null;

                // ==========================================
                // 10. BUILD TRACKING LOG
                // ==========================================

                $step = 'BUILD_TRACKING_LOG';
                $type = 'TRACKING_LOG_DATA_ERROR';

                $modelLog = new
                \App\Models\CounterByLogUserToBusiness();

                $logAttributes = [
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
                ];

                // ==========================================
                // 11. SAVE TRACKING LOG
                // ==========================================

                $step = 'SAVE_TRACKING_LOG';
                $type = 'TRACKING_LOG_ERROR';

                $resultSaveLog = $modelLog->saveData([
                    'attributesPost' => [
                        'CounterByLogUserToBusiness' =>
                            $logAttributes
                    ]
                ]);

                if (
                    !is_array($resultSaveLog) ||
                    empty($resultSaveLog['success']) ||
                    empty($resultSaveLog['model']->id)
                ) {

                    $errors = is_array($resultSaveLog)
                        ? ($resultSaveLog['errors'] ?? [])
                        : [];

                    $message = is_array($resultSaveLog)
                        ? (
                            $resultSaveLog['message']
                            ?? $resultSaveLog['msj']
                            ?? null
                        )
                        : null;

                    throw new \RuntimeException(
                        $message
                            ?: 'Error al guardar el log de seguimiento.'
                    );
                }

                $savedLog = $resultSaveLog['model'];

                $processData['log'] =
                    $savedLog->toArray();

                // ==========================================
                // 12. BUILD LOCATION ATTRIBUTES
                // ==========================================

                $step = 'BUILD_TRACKING_LOCATION';
                $type = 'TRACKING_LOCATION_DATA_ERROR';

                $modelLocation = new
                \App\Models\Tracking\CounterTrackingRegistry();

                $attributesSetLocation = [
                    'country' => $filters['country'],
                    'region' => $filters['region'],
                    'city' => $filters['city'],
                    'latitude' => $filters['latitude'],
                    'longitude' => $filters['longitude'],

                    'source_id' => $savedLog->id,

                    'source_table' =>
                        $modelLocation::TYPE_SOURCE_TABLE_CBLUTB
                ];

                // ==========================================
                // 13. VALIDATE LOCATION
                // ==========================================

                $step = 'VALIDATE_TRACKING_LOCATION';
                $type = 'TRACKING_LOCATION_VALIDATION_ERROR';

                $paramsValidateLocation = [
                    'modelAttributes' => $attributesSetLocation,
                    'rules' => $modelLocation::getRulesModel()
                ];

                $validateResultLocation = $modelLocation
                    ->validateModel($paramsValidateLocation);

                if (
                    !is_array($validateResultLocation) ||
                    empty($validateResultLocation['success'])
                ) {

                    $errors = is_array($validateResultLocation)
                        ? ($validateResultLocation['errors'] ?? [])
                        : [];

                    $message = is_array($validateResultLocation)
                        ? (
                            $validateResultLocation['message']
                            ?? $validateResultLocation['msj']
                            ?? null
                        )
                        : null;

                    throw new \RuntimeException(
                        $message
                            ?: 'Los datos de ubicación no son válidos.'
                    );
                }

                // ==========================================
                // 14. SAVE TRACKING LOCATION
                // ==========================================

                $step = 'SAVE_TRACKING_LOCATION';
                $type = 'TRACKING_LOCATION_ERROR';

                $modelLocation->fill(
                    $attributesSetLocation
                );

                if (!$modelLocation->save()) {

                    $errors = [
                        'location' => [
                            'El modelo no pudo guardar la ubicación.'
                        ]
                    ];

                    throw new \RuntimeException(
                        'Error al guardar la ubicación del visitante.'
                    );
                }

                $processData['location'] =
                    $modelLocation->toArray();

                // ==========================================
                // 15. REGISTERED SUCCESSFULLY
                // ==========================================

                $processData['registered'] = true;

                return [
                    'success' => true,
                    'message' =>
                        'Interacción registrada correctamente.',
                    'errors' => [],
                    'data' => [
                        'registered' => true,
                        'business_id' => $filters['business_id'],
                        'language_code' => $languageCode,
                        'is_guest' => $isGuest,

                        'session' => $processData['session'],
                        'event' => $processData['event'],
                        'log' => $processData['log'],
                        'location' => $processData['location'],

                        'log_id' => $savedLog->id,
                        'location_id' => $modelLocation->id
                    ],
                    'type' => 'REGISTERED',
                    'step' => 'COMPLETED'
                ];

            });

        } catch (\InvalidArgumentException $exception) {

            // DB::transaction() already rolled back.

            return [
                'success' => false,
                'message' => $exception->getMessage(),
                'errors' => $errors,
                'data' => [
                    'registered' => false,
                    'rolled_back' => true,
                    'failed_step' => $step
                ],
                'type' => 'VALIDATION_ERROR',
                'step' => $step
            ];

        } catch (\Throwable $exception) {

            // DB::transaction() already rolled back.

            report($exception);

            return [
                'success' => false,
                'message' => $exception->getMessage(),
                'errors' => $errors,
                'data' => [
                    'registered' => false,
                    'rolled_back' => true,
                    'failed_step' => $step
                ],
                'type' => $type,
                'step' => $step
            ];
        }
    }

    public function saveDataCounter($params)
    {
        $success = false;
        $msj = "";
        $result = array();
        $attributesPost = $params["attributesPost"];
        $errors = array();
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
