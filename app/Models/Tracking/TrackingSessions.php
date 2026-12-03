<?php


namespace App\Models\Tracking;

use Illuminate\Support\Facades\DB;
use App\Models\ModelManager;
use Auth;

class TrackingSessions extends ModelManager
{
    protected $table = 'tracking_sessions';
    public $timestamps = false;

    protected $fillable = [
        'token',
        'user_id',
        'business_id',
        'business_by_counter_id',
        'is_guest',
        'source_id',
        'referer_url',
        'campaign_code',
        'device_agent',
        'ip_address',
        'country',
        'region',
        'city',
        'latitude',
        'longitude',
        'created_at',
        'language_code',



    ];

    protected $attributesData = [
        ['column' => 'token',                  'type' => 'string',  'defaultValue' => '',               'required' => 'true'],
        ['column' => 'user_id',                'type' => 'integer', 'defaultValue' => null,            'required' => 'false'],
        ['column' => 'business_id',            'type' => 'integer', 'defaultValue' => '',              'required' => 'true'],
        ['column' => 'business_by_counter_id', 'type' => 'integer', 'defaultValue' => null,            'required' => 'false'],
        ['column' => 'is_guest',               'type' => 'boolean', 'defaultValue' => false,           'required' => 'true'],
        ['column' => 'source_id',              'type' => 'integer', 'defaultValue' => '',              'required' => 'true'],
        ['column' => 'referer_url',            'type' => 'string',  'defaultValue' => 'internal',      'required' => 'false'],
        ['column' => 'campaign_code',          'type' => 'string',  'defaultValue' => null,            'required' => 'false'],
        ['column' => 'device_agent',           'type' => 'string',  'defaultValue' => 'default-agent', 'required' => 'false'],
        ['column' => 'ip_address',             'type' => 'string',  'defaultValue' => '0.0.0.0',        'required' => 'false'],
        ['column' => 'country',                'type' => 'string',  'defaultValue' => null,            'required' => 'false'],
        ['column' => 'region',                 'type' => 'string',  'defaultValue' => null,            'required' => 'false'],
        ['column' => 'city',                   'type' => 'string',  'defaultValue' => null,            'required' => 'false'],
        ['column' => 'latitude',               'type' => 'decimal', 'defaultValue' => null,            'required' => 'false'],
        ['column' => 'longitude',              'type' => 'decimal', 'defaultValue' => null,            'required' => 'false'],
        ['column' => 'created_at',             'type' => 'datetime','defaultValue' => null,            'required' => 'false'],
        ['column' => 'language_code',             'type' => 'string','defaultValue' => "es",            'required' => 'true'],


    ];

    protected $field_main = 'id';

    public static function getRulesModel()
    {
        return [
            'token'       => 'required|string|max:250',
            'language_code'       => 'required|string',
            'business_id' => 'required|integer',
            'source_id'   => 'required|integer|exists:tracking_sources,id',
            'is_guest'    => 'required|boolean',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'ip_address'  => 'nullable|string|max:45',
        ];
    }

    public function saveData($params)
    {
        $success = false;
        $msj = "";
        $result = [];
        $errors = [];

        DB::beginTransaction();

        try {
            $modelName = 'TrackingSession';
            $data = $params['attributesPost'][$modelName];
            $createUpdate = true;
            $model = new TrackingSession();

            if (!empty($data['id']) && $data['id'] !== "null" && $data['id'] !== "-1") {
                $model = TrackingSession::find($data['id']);
                $createUpdate = false;
            }

            $attributesSet = $this->getValuesModel([
                'fillAble' => $this->fillable,
                'haystack' => $data,
                'attributesData' => $this->attributesData
            ]);

            $validateResult = $this->validateModel([
                'modelAttributes' => $attributesSet,
                'rules' => self::getRulesModel()
            ]);

            if ($validateResult['success']) {
                $model->fill($attributesSet);
                $success = $model->save();
            } else {
                $success = false;
                $msj = "Error al guardar TrackingSession.";
                $errors = $validateResult['errors'];
            }

            if ($success) {
                DB::commit();
            } else {
                DB::rollBack();
            }

            return [
                'success' => $success,
                'msj'     => $msj,
                'errors'  => $errors
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'msj'     => $e->getMessage(),
                'errors'  => $errors
            ];
        }
    }

    public function getListSelect2($params)
    {
        $field = $this->table . '.' . $this->field_main;
        $query = DB::table($this->table);
        $selectString = "$this->table.id, $this->table.token as text";
        $query->select(DB::raw($selectString));

        if (!empty($params['filters']['search_value']['term'])) {
            $term = $params['filters']['search_value']['term'];
            $query->where('token', 'like', '%' . $term . '%');
        }

        $query->limit(10)->orderBy('created_at', 'desc');
        return $query->get()->toArray();
    }
    public function getDataAllTracking($params)
    {
        $startDate = $params["startDate"];
        $endDate = $params["endDate"];
        $business_id = isset($params["business_id"]) ? $params["business_id"] : null;
        $actionNames = $params["actionNames"] ?? [];

        $selectString = "ts.language_code,ts.id ts_id,ts.token,ts.user_id,ts.business_id,ts.is_guest ,ts.source_id,ts.referer_url,ts.campaign_code,ts.device_agent,ts.ip_address,ts.country,ts.region,ts.city,ts.latitude,ts.longitude,ts.created_at,DATE_FORMAT(ts.created_at, '%d/%m/%Y %H:%i:%s') as createdAtFormatted";
        $selectString .= ",te.click_type_id ,te.action_name,te.manager_click_type,te.url,te.section,te.count,te.placement_code";
        $selectString .= ",b.title as companyName,b.business_subcategories_id";
        $selectString .= ",tct.uid tct_uid,tct.code tct_code";
        $selectString .= ",tbs.uid tbs_uid,tbs.code tbs_code";
        $select = DB::raw($selectString);
        $query = DB::table('tracking_sessions as ts')
            ->join('tracking_events as te', 'ts.id', '=', 'te.session_id')
            ->join('business as b', 'ts.business_id', '=', 'b.id')
            ->join('business_subcategories as bs', 'b.business_subcategories_id', '=', 'bs.id')
            ->join('tracking_sources as tbs', 'ts.source_id', '=', 'tbs.id')
            ->join('tracking_click_types as tct', 'te.click_type_id', '=', 'tct.id')
            ->select(
                $select
            )
            ->whereBetween('te.created_at', [$startDate, $endDate]);
        if ($business_id !== null) {
            $query->where('ts.business_id', '=', $business_id);

        }
        if (count($actionNames)>0) {
            $query->whereIn('te.action_name', $actionNames);

        }
        return $query->get()
            ->toArray();
    }

    /**
     * GET UNIQUE BUSINESS VISITORS
     *
     * Returns one record per unique visitor and business,
     * considering the selected actions and date range.
     *
     * Identification:
     * - Authenticated visitors: user_id
     * - Guest visitors: token
     *
     * Language, source, campaign and placement_code
     * do not create additional unique visitors.
     *
     * For visitors without a valid identifier,
     * the session ID is used as a fallback.
     *
     * The first recorded interaction is preserved.
     */
    public function getDataAllTrackingUnique($params)
    {
        // ==========================================
        // 1. PARAMETERS
        // ==========================================

        $startDate = $params['startDate'];
        $endDate = $params['endDate'];

        $business_id = $params['business_id'] ?? null;
        $actionNames = $params['actionNames'] ?? [];

        // ==========================================
        // 2. SELECT
        // ==========================================

        $selectString = "
        ts.language_code,
        ts.id AS ts_id,
        ts.token,
        ts.user_id,
        ts.business_id,
        ts.is_guest,
        ts.source_id,
        ts.referer_url,
        ts.campaign_code,
        ts.device_agent,
        ts.ip_address,
        ts.country,
        ts.region,
        ts.city,
        ts.latitude,
        ts.longitude,
        ts.created_at,
        DATE_FORMAT(
            ts.created_at,
            '%d/%m/%Y %H:%i:%s'
        ) AS createdAtFormatted
    ";

        $selectString .= "
        ,te.id AS event_id
        ,te.created_at AS event_created_at
        ,te.click_type_id
        ,te.action_name
        ,te.manager_click_type
        ,te.url
        ,te.section
        ,te.count
        ,te.placement_code
    ";

        $selectString .= "
        ,b.title AS companyName
        ,b.business_subcategories_id
    ";

        $selectString .= "
        ,tct.uid AS tct_uid
        ,tct.code AS tct_code
    ";

        $selectString .= "
        ,tbs.uid AS tbs_uid
        ,tbs.code AS tbs_code
    ";

        // ==========================================
        // 3. BASE QUERY
        // ==========================================

        $query = DB::table('tracking_sessions as ts')
            ->join(
                'tracking_events as te',
                'ts.id',
                '=',
                'te.session_id'
            )
            ->join(
                'business as b',
                'ts.business_id',
                '=',
                'b.id'
            )
            ->join(
                'business_subcategories as bs',
                'b.business_subcategories_id',
                '=',
                'bs.id'
            )
            ->join(
                'tracking_sources as tbs',
                'ts.source_id',
                '=',
                'tbs.id'
            )
            ->join(
                'tracking_click_types as tct',
                'te.click_type_id',
                '=',
                'tct.id'
            )
            ->select(DB::raw($selectString))
            ->whereBetween(
                'te.created_at',
                [$startDate, $endDate]
            );

        // ==========================================
        // 4. BUSINESS FILTER
        // ==========================================

        if ($business_id !== null) {

            $query->where(
                'ts.business_id',
                '=',
                $business_id
            );
        }

        // ==========================================
        // 5. ACTION FILTER
        // ==========================================

        if (count($actionNames) > 0) {

            $query->whereIn(
                'te.action_name',
                $actionNames
            );
        }

        // ==========================================
        // 6. GET EVENTS IN CHRONOLOGICAL ORDER
        // ==========================================

        $tracking = $query
            ->orderBy('te.created_at', 'asc')
            ->orderBy('te.id', 'asc')
            ->get();

        // ==========================================
        // 7. UNIQUE VISITORS
        // ==========================================

        $uniqueTracking = $tracking->unique(
            function ($item) {

                $businessId = (int) $item->business_id;

                $isGuest = (int) $item->is_guest === 1;

                if (!$isGuest && (int) $item->user_id > 0) {

                    return $businessId
                        . ':user:'
                        . (int) $item->user_id;
                }

                $token = trim(
                    (string) ($item->token ?? '')
                );

                if ($token !== '') {

                    return $businessId
                        . ':guest:'
                        . $token;
                }

                // Unknown identity:
                // Avoid merging unrelated visitors.
                return $businessId
                    . ':session:'
                    . $item->ts_id;
            }
        );

        // ==========================================
        // 8. RETURN
        // ==========================================

        return $uniqueTracking
            ->values()
            ->toArray();
    }

}
