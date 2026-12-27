<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\RoutesMapByRoutesDrawing;
use App\Models\RouteMapByAdventureTypes;

class BusinessByRoutesMap extends Model
{
    const STATUS_ACTIVE = 'ACTIVE';
    const STATUS_INACTIVE = 'INACTIVE';
    /**
     * The database table used by the model.
     *
     * @var string
     */

    protected $table = 'business_by_routes_map';

    protected $fillable = array('business_id', 'routes_map_id', 'status');

    public $timestamps = true;

    public function getAdminBusiness($params)
    {
        $sort = 'asc';
        $field = 'status';
        $query = DB::table($this->table);

        $business_id = isset($params["filters"]["business_id"]) ? $params["filters"]["business_id"] : null;
        if (isset($params['sort'])) {
            $field = $column = array_keys($params['sort']);
            $field = $field[0];
            $sort = $params['sort'][$column[0]];

        }
        $page = isset($params['current']) ? (int)$params['current'] : 0;
        $perpage = isset($params['rowCount']) ? $params['rowCount'] : 10;
        $selectString = "$this->table.id ,$this->table.routes_map_id,$this->table.status,$this->table.type_shortcut
        ,routes_map.name,routes_map.description,routes_map.options_map,routes_map.src";

        $select = DB::raw($selectString);
        $query->select($select);
        $query->join('routes_map', 'business_by_routes_map.routes_map_id', '=', 'routes_map.id');
        if ($business_id) {

            $query->where("business_id", $business_id);
        }


        if ($params['searchPhrase'] != null) {
            $searchValue = $params['searchPhrase'];
            $likeSet = "%" . $searchValue . "%";
            $query->where('routes_map.name', 'like', $likeSet)
                ->orWhere('routes_map.description', 'like', $likeSet);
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


    public function getRouteManagerById($params)
    {
        // ==========================================
        // VALIDAR ID
        // ==========================================

        $routesMapId = filter_var(
            $params['routes_map_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($routesMapId === false || $routesMapId === null) {
            throw new \InvalidArgumentException(
                'El ID de la ruta no es válido.'
            );
        }

        // ==========================================
        // MODELOS
        // ==========================================

        $modelRMBRD = new RoutesMapByRoutesDrawing();
        $modelRMBAT = new RouteMapByAdventureTypes();
        $modelBBP = new \App\Models\BusinessByPanorama();

        // ==========================================
        // HELPER PARA ASSETS
        // ==========================================

        $getPublicAsset = static function ($src) {

            $src = trim((string)($src ?? ''));

            if ($src === '' || strtolower($src) === 'nothing') {
                return null;
            }


            // Evitar duplicar el prefijo public.
            $path = ltrim($src, '/');

            $resultAsset = asset('public/' . $path);
            return $resultAsset;
        };

        // ==========================================
        // VERIFICAR RUTA
        // ==========================================

        $route = DB::table('routes_map')
            ->where('id', $routesMapId)
            ->first([
                'id',
                'name',
                'description',
                'src',
                'options_map',
                'latitude',
                'longitude'
            ]);

        if (!$route) {
            return null;
        }

        // ==========================================
        // OBTENER DRAWINGS
        // ==========================================

        $drawings = $modelRMBRD->getRoutesDrawing([
            'routes_map_id' => $routesMapId
        ]);

        $routesDrawingData = [];
        foreach ($drawings as $drawing) {

            $item = (array)$drawing;

            // ======================================
            // ASSETS DEL DRAWING
            // ======================================

            $item['rd_src'] = $getPublicAsset(
                $drawing->rd_src ?? null
            );

            $item['rd_src_glb'] = $getPublicAsset(
                $drawing->rd_src_glb ?? null
            );

            // ======================================
            // OPCIONES DE DIBUJO
            // ======================================

            $options = $item['rd_options_type'] ?? null;

            if (is_string($options) && $options !== '') {

                $decoded = json_decode($options, true);

                if (json_last_error() === JSON_ERROR_NONE) {
                    $item['rd_options_type'] = $decoded;
                }
            }

            // ======================================
            // MULTIMEDIA SOLO PARA MARKERS
            // ======================================

            if (($drawing->rd_type ?? '') === 'marker') {

                $multimedia = $modelBBP->getMultimedia([
                    'filters' => [
                        'routes_map_id' => $routesMapId,
                        'routes_drawing_id' =>
                            $drawing->routes_drawing_id
                    ]
                ]);

                $item['data'] = array_map(
                    static function ($media) use ($getPublicAsset) {

                        $mediaItem = (array)$media;

                        $mediaItem['p_source'] = $getPublicAsset(
                            $mediaItem['p_src'] ?? null
                        );

                        return $mediaItem;
                    },
                    $multimedia
                );
            }

            $routesDrawingData[] = $item;
        }

        // ==========================================
        // EMPRESAS ASOCIADAS
        // ==========================================

        $businessRouteIds = DB::table(
            'business_by_routes_map'
        )
            ->where('routes_map_id', $routesMapId)
            ->pluck('id');

        // ==========================================
        // TIPOS DE AVENTURA
        // ==========================================

        $adventureTypeData = [];

        foreach ($businessRouteIds as $businessRouteId) {

            $types = $modelRMBAT->getAdventureTypes([
                'business_by_routes_map_id' =>
                    $businessRouteId
            ]);

            foreach ($types as $type) {
                $adventureTypeData[] = $type;
            }
        }

        // ==========================================
        // RESPUESTA COMPLETA
        // ==========================================
        $modelRoutes=new RoutesMap();
        $getTouristGuidesByRoute=$modelRoutes->getTouristGuidesByRoute([
            'routes_map_id' => $routesMapId
        ]);
        return [
            'routes_map_id' => $route->id,
            'name' => $route->name,
            'description' => $route->description,

            // Imagen principal.
            'src' => $route->src,
            'source' => $getPublicAsset($route->src),

            'options_map' => $route->options_map,
            'latitude' => $route->latitude,
            'longitude' => $route->longitude,

            // Dibujos y multimedia.
            'routes_drawing_data' => $routesDrawingData,

            // Actividades de aventura.
            'adventure_type_data' => $adventureTypeData,

            "tourist_guides"=>$getTouristGuidesByRoute
        ];
    }


    public function getAdminBusinessData($params)
    {
        $result = $this->getAdminBusiness($params);
        $modelRMBRD = new RoutesMapByRoutesDrawing;
        $modelRMBAT = new RouteMapByAdventureTypes();
        foreach ($result["rows"] as $key => $row) {


            $setPush = json_decode(json_encode($row), true);
            $result["rows"][$key] = $setPush;
            $routes_map_id = $row->routes_map_id;
            $routes_drawing_data = $modelRMBRD->getRoutesDrawing(array("routes_map_id" => $routes_map_id));
            $business_by_routes_map_id = $row->id;
            $adventure_type_data = $modelRMBAT->getAdventureTypes(array("business_by_routes_map_id" => $business_by_routes_map_id));
            $result["rows"][$key]["routes_drawing_data"] = $routes_drawing_data;
            $result["rows"][$key]["adventure_type_data"] = $adventure_type_data;

        }

        return $result;

    }

    public function getDataRoutesManagerYapitas($params)
    {
        return $this->getDataRoutesYapitas($params);
    }
    public function getDataEventsManagerYapitas($params)
    {
        return $this->getDataEventsYapitas($params);
    }

    public function getDataRoutesYapitas($params)
    {
        $params = is_array($params) ? $params : [];

        // =====================================
        // FORM DATA
        // =====================================

        $current = max(1, (int)($params['current'] ?? 1));

        $rowCount = max(
            1,
            min(30, (int)($params['rowCount'] ?? 10))
        );

        $searchPhrase = trim(
            (string)($params['searchPhrase'] ?? '')
        );
        $latitude = $params['latitude'] ?? null;
        $longitude = $params['longitude'] ?? null;
        $radiusKm = $params['radiusKm'] ?? null;

        // =====================================
        // MULTIPLE VALUES
        // =====================================

        $normalizeIds = static function ($value) {

            $values = is_array($value)
                ? $value
                : explode(',', (string)($value ?? ''));

            $ids = [];

            foreach ($values as $item) {

                if (
                    is_scalar($item) &&
                    preg_match('/^\d+$/', trim((string)$item))
                ) {
                    $ids[] = (int)$item;
                }
            }

            return array_values(array_unique($ids));
        };

        $routeTypes = array_values(array_filter(
            $normalizeIds($params['type_shortcut'] ?? ''),
            static fn($id) => $id >= 0 && $id <= 7
        ));

        $adventureTypes = array_values(array_filter(
            $normalizeIds($params['adventure_type'] ?? ''),
            static fn($id) => $id >= 0 && $id <= 15
        ));

        // =====================================
        // MAIN ROUTES QUERY
        // =====================================

        $query = DB::table('routes_map as rm')
            ->where('rm.status', 'ACTIVE')
            ->whereNull('rm.deleted_at');

        // =====================================
        // ACTIVE ROUTE RELATIONSHIPS
        // =====================================

        $query->whereExists(
            function ($subQuery) use (
                $routeTypes,
                $adventureTypes
            ) {

                $subQuery
                    ->selectRaw('1')
                    ->from('business_by_routes_map as br')
                    ->whereColumn(
                        'br.routes_map_id',
                        'rm.id'
                    )
                    ->where('br.status', 'ACTIVE')
                    ->whereNull('br.deleted_at');

                if (!empty($routeTypes)) {

                    $subQuery->whereIn(
                        'br.type_shortcut',
                        $routeTypes
                    );
                }

                if (!empty($adventureTypes)) {

                    $subQuery->whereExists(
                        function ($adventureQuery) use (
                            $adventureTypes
                        ) {

                            $adventureQuery
                                ->selectRaw('1')
                                ->from(
                                    'route_map_by_adventure_types as at'
                                )
                                ->whereColumn(
                                    'at.business_by_routes_map_id',
                                    'br.id'
                                )
                                ->whereIn(
                                    'at.adventure_type',
                                    $adventureTypes
                                );
                        }
                    );
                }
            }
        );

        // =====================================
        // SEARCH PHRASE
        // =====================================

        if ($searchPhrase !== '') {

            $query->where(
                function ($q) use ($searchPhrase) {

                    $like = '%' . $searchPhrase . '%';

                    $q->where('rm.name', 'LIKE', $like)
                        ->orWhere(
                            'rm.description',
                            'LIKE',
                            $like
                        );
                }
            );
        }

        // =====================================
        // GEOGRAPHICAL FILTER
        // =====================================

        $geoProvided = (
            $latitude !== null &&
            $longitude !== null &&
            $radiusKm !== null &&
            $latitude !== '' &&
            $longitude !== '' &&
            $radiusKm !== ''
        );

        if ($geoProvided) {

            if (
                !is_numeric($latitude) ||
                !is_numeric($longitude) ||
                !is_numeric($radiusKm) ||
                (float)$latitude < -90 ||
                (float)$latitude > 90 ||
                (float)$longitude < -180 ||
                (float)$longitude > 180 ||
                (float)$radiusKm <= 0
            ) {
                throw new \InvalidArgumentException(
                    'Coordenadas o radio de búsqueda inválidos.'
                );
            }

            $lat = (float)$latitude;
            $lng = (float)$longitude;
            $radius = (float)$radiusKm;

            $distanceSql = '
            6371 * 2 * ASIN(
                SQRT(
                    POWER(
                        SIN(RADIANS(rm.latitude - ?) / 2),
                        2
                    )
                    +
                    COS(RADIANS(?))
                    * COS(RADIANS(rm.latitude))
                    * POWER(
                        SIN(RADIANS(rm.longitude - ?) / 2),
                        2
                    )
                )
            )
        ';

            $query
                ->whereNotNull('rm.latitude')
                ->whereNotNull('rm.longitude')
                ->whereRaw(
                    "($distanceSql) <= ?",
                    [$lat, $lat, $lng, $radius]
                );
        }

        // =====================================
        // TOTAL MATCHING ROUTES
        // =====================================

        $total = (clone $query)->count();

        // =====================================
        // LIGHTWEIGHT ROUTE DATA
        // =====================================

        $rows = $query
            ->select([
                'rm.id',
                'rm.id as routes_map_id',
                'rm.name',
                'rm.description',
                'rm.src',
                'rm.options_map',
                'rm.latitude',
                'rm.longitude'
            ])
            ->orderBy('rm.name', 'asc')
            ->orderBy('rm.id', 'asc')
            ->offset(($current - 1) * $rowCount)
            ->limit($rowCount)
            ->get()
            ->toArray();

        foreach ($rows as &$row) {

            $src = trim((string)($row->src ?? ''));

            $row->src = $src !== ''
                ? asset('public/' . ltrim($src, '/'))
                : null;
        }
        // =====================================
        // INFINITE SCROLL
        // =====================================

        $returned = count($rows);

        $hasMore = (
                ($current - 1) * $rowCount + $returned
            ) < $total;

        return [
            'total' => (int)$total,
            'rows' => $rows,
            'current' => $current,
            'rowCount' => $rowCount,
            'returned' => $returned,
            'hasMore' => $hasMore,
            'nextPage' => $hasMore
                ? $current + 1
                : null
        ];
    }

    public function getAdminRoutes($params)
    {
        $sort = 'asc';
        $field = 'status';
        $query = DB::table($this->table);

        $business_id = isset($params["filters"]["business_id"]) ? $params["filters"]["business_id"] : null;
        $allowFilters = ($params["filters"]["categories"]["keys"] == "" && $params["filters"]["categories"]["all"] == "false" && $params["filters"]["subcategories"]["keys"] == "") ? false : true;

        if (isset($params['sort'])) {
            $field = $column = array_keys($params['sort']);
            $field = $field[0];
            $sort = $params['sort'][$column[0]];

        }
        $page = isset($params['current']) ? (int)$params['current'] : 0;
        $perpage = isset($params['rowCount']) ? $params['rowCount'] : 10;
        $selectString = "$this->table.id ,$this->table.routes_map_id,$this->table.status,$this->table.type_shortcut
        ,routes_map.name,routes_map.description,routes_map.options_map,routes_map.src";

        $select = DB::raw($selectString);
        $query->select($select);
        $query->join('routes_map', 'business_by_routes_map.routes_map_id', '=', 'routes_map.id');
        if ($business_id) {
            $query->where("business_id", $business_id);
        }
        $query->where("$this->table.status", "ACTIVE");
        $allowCondition = false;
        $nameColumn = "";
        $dataIn = array();
        if ($allowFilters) {

            if ($params["filters"]["categories"]["keys"] != "") {//only categories


            } else {//only subcategories


            }
            $categoriesIn = explode(',', $params["filters"]["subcategories"]["keys"]);
            $dataIn = $categoriesIn;
            $allowCondition = true;
            $nameColumn = "$this->table.type_shortcut";
            if ($allowCondition) {
                $query->whereIn($nameColumn, $dataIn);
            }

        }


        if ($params['searchPhrase'] != null) {
            $searchValue = $params['searchPhrase'];
            $likeSet = "%" . $searchValue . "%";
            $query->where('routes_map.name', 'like', $likeSet)
                ->orWhere('routes_map.description', 'like', $likeSet);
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

    public function getAdminRoutesData($params)
    {
        $result = $this->getAdminRoutes($params);
        $modelRMBRD = new RoutesMapByRoutesDrawing;

        /*  foreach ($result["rows"] as $key => $row) {


              $setPush = json_decode(json_encode($row), true);
              $result["rows"][$key] = $setPush;
              $routes_map_id = $row->routes_map_id;
              $routes_drawing_data = $modelRMBRD->getRoutesDrawing(array("routes_map_id" => $routes_map_id));
              $result["rows"][$key]["routes_drawing_data"] = $routes_drawing_data;
          }*/

        return $result;

    }

    public function getRouteById($params = array())
    {
        $select = "*";
        $id = $params["id"];
        $query = BusinessByRoutesMap::query()->select($select);
        $query->where("status", '=', self::STATUS_ACTIVE);
        $query->where("id", '=', $id);
        $data = $query->get()->toArray();

        return $data;
    }

    public function getListSelect2($params)
    {
        $business_id = $params["filters"]['business_id'];
        $selectString = "$this->table.routes_map_id,$this->table.status,$this->table.type_shortcut
        ,routes_map.id ,routes_map.name,routes_map.name text,routes_map.description,routes_map.options_map,routes_map.src";
        $query = DB::table($this->table);

        $select = DB::raw($selectString);
        $query->select($select);
        $query->join('routes_map', 'business_by_routes_map.routes_map_id', '=', 'routes_map.id');
        if ($business_id) {
            $query->where("business_id", $business_id);
        }
        $query->where("$this->table.status", "ACTIVE");
        if (isset($params["filters"]['search_value']["term"])) {

            $likeSet = $params["filters"]['search_value']["term"];
            $query->where(function ($query) use ($likeSet
            ) {
                $query->orWhere($this->table . '.id', 'like', '%' . $likeSet . '%');
                $query->orWhere("routes_map.name", 'like', '%' . $likeSet . '%');
                $query->orWhere("routes_map.description", 'like', '%' . $likeSet . '%');

            });;

        }

        $query->limit(10)->orderBy('routes_map.name', 'asc');
        $resultData = $query->get()->toArray();

        $modelRMBRD = new RoutesMapByRoutesDrawing;
        $modelRMBAT = new RouteMapByAdventureTypes();
        $modelBBP = new \App\Models\BusinessByPanorama();
        $result = [];
        foreach ($resultData as $key => $row) {


            $setPush = (array)$row;

            $routes_map_id = $row->routes_map_id;
            $business_by_routes_map_id = $row->id;
            $adventure_type_data = $modelRMBAT->getAdventureTypes(array("business_by_routes_map_id" => $business_by_routes_map_id));
            $routes_drawing_data_management = $modelRMBRD->getRoutesDrawing(array("routes_map_id" => $routes_map_id));
            $routes_drawing_data = [];

            foreach ($routes_drawing_data_management as $key => $value) {
                $setPushRoute = (array)$value;
                if ($value->rd_type == 'marker') {
                    $routes_map_id = $value->routes_map_id;
                    $routes_drawing_id = $value->routes_drawing_id;
                    $dataMarkerMultimedia = $modelBBP->getMultimedia([
                        'filters' => [
                            'routes_map_id' => $routes_map_id,
                            'routes_drawing_id' => $routes_drawing_id,

                        ]
                    ]);
                    if (count($dataMarkerMultimedia)) {

                        $setPushRoute['data'] = $dataMarkerMultimedia;
                    }
                }
                $routes_drawing_data[] = $setPushRoute;


            }
            $setPush["routes_drawing_data"] = $routes_drawing_data;
            $setPush["adventure_type_data"] = $adventure_type_data;

            $result[] = $setPush;


        }


        return $result;

    }

    public function getRoutesListSelect2($params)
    {
        $business_id = $params["filters"]['business_id'];
        $selectString = "$this->table.routes_map_id,$this->table.status,$this->table.type_shortcut
        ,routes_map.id ,routes_map.name,routes_map.name text,routes_map.description,routes_map.options_map,routes_map.src";
        $query = DB::table($this->table);

        $select = DB::raw($selectString);
        $query->select($select);
        $query->join('routes_map', 'business_by_routes_map.routes_map_id', '=', 'routes_map.id');
        if ($business_id) {
            $query->where("business_id", $business_id);
        }
        $query->where("$this->table.status", "ACTIVE");
        if (isset($params["filters"]['search_value']["term"])) {

            $likeSet = $params["filters"]['search_value']["term"];
            $query->where(function ($query) use ($likeSet
            ) {
                $query->orWhere($this->table . '.id', 'like', '%' . $likeSet . '%');
                $query->orWhere("routes_map.name", 'like', '%' . $likeSet . '%');
                $query->orWhere("routes_map.description", 'like', '%' . $likeSet . '%');

            });;

        }

        $query->limit(10)->orderBy('routes_map.name', 'asc');
        $resultData = $query->get()->toArray();

        $modelRMBRD = new RoutesMapByRoutesDrawing;
        $modelRMBAT = new RouteMapByAdventureTypes();
        $modelBBP = new \App\Models\BusinessByPanorama();
        $result = [];
        foreach ($resultData as $key => $row) {


            $setPush = (array)$row;

            $routes_map_id = $row->routes_map_id;
            $business_by_routes_map_id = $row->id;
            $adventure_type_data = $modelRMBAT->getAdventureTypes(array("business_by_routes_map_id" => $business_by_routes_map_id));
            $routes_drawing_data_management = $modelRMBRD->getRoutesDrawing(array("routes_map_id" => $routes_map_id));
            $routes_drawing_data = [];

            foreach ($routes_drawing_data_management as $key => $value) {
                $setPushRoute = (array)$value;
                if ($value->rd_type == 'marker') {
                    $routes_map_id = $value->routes_map_id;
                    $routes_drawing_id = $value->routes_drawing_id;
                    $dataMarkerMultimedia = $modelBBP->getMultimedia([
                        'filters' => [
                            'routes_map_id' => $routes_map_id,
                            'routes_drawing_id' => $routes_drawing_id,

                        ]
                    ]);
                    if (count($dataMarkerMultimedia)) {

                        $setPushRoute['data'] = $dataMarkerMultimedia;
                    }
                }
                $routes_drawing_data[] = $setPushRoute;


            }
            $setPush["routes_drawing_data"] = $routes_drawing_data;
            $setPush["adventure_type_data"] = $adventure_type_data;

            $result[] = $setPush;


        }


        return $result;

    }

    public function getDataRoute($params)
    {
        $routes_map_id = $params['filters']['id'];
        $selectString = "$this->table.id business_by_routes_map_id ,$this->table.routes_map_id,$this->table.status,$this->table.type_shortcut
        ,routes_map.id id ,routes_map.name,routes_map.name text,routes_map.description,routes_map.options_map,routes_map.src";
        $query = DB::table($this->table);
        $select = DB::raw($selectString);
        $query->select($select);
        $query->join('routes_map', 'business_by_routes_map.routes_map_id', '=', 'routes_map.id');
        $query->where("routes_map.id", '=', $routes_map_id);

        $row = $query->get()->first();

        $modelRMBRD = new RoutesMapByRoutesDrawing;
        $modelRMBAT = new RouteMapByAdventureTypes();
        $modelBBP = new \App\Models\BusinessByPanorama();

        $setPush = (array)$row;
        $result = $setPush;
        $routes_map_id = $row->routes_map_id;
        $routes_drawing_data_management = $modelRMBRD->getRoutesDrawing(array("routes_map_id" => $routes_map_id));
        $routes_drawing_data = [];

        foreach ($routes_drawing_data_management as $key => $value) {
            $setPush = (array)$value;
            if ($value->rd_type == 'marker') {
                $routes_map_id = $value->routes_map_id;
                $routes_drawing_id = $value->routes_drawing_id;
                $dataMarkerMultimedia = $modelBBP->getMultimedia([
                    'filters' => [
                        'routes_map_id' => $routes_map_id,
                        'routes_drawing_id' => $routes_drawing_id,

                    ]
                ]);
                if (count($dataMarkerMultimedia)) {

                    $setPush['data'] = $dataMarkerMultimedia;
                }
            }
            $routes_drawing_data[] = $setPush;


        }
        $business_by_routes_map_id = $row->id;
        $adventure_type_data = $modelRMBAT->getAdventureTypes(array("business_by_routes_map_id" => $business_by_routes_map_id));
        $result["routes_drawing_data"] = $routes_drawing_data;
        $result["adventure_type_data"] = $adventure_type_data;


        return $result;

    }
}
