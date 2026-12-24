<?php

namespace App\Models\Events;

use App\Models\Business;
use App\Models\ModelManager;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class Event extends ModelManager
{
    const STATE_ACTIVE = 'ACTIVE';
    const STATE_INACTIVE = 'INACTIVE';

    const TYPE_EVENT = 'EVENT';
    const TYPE_ACTIVITY = 'ACTIVITY';
    const TYPE_EXPERIENCE = 'EXPERIENCE';

    const PRICE_FREE = 'FREE';
    const PRICE_PAID = 'PAID';

    // Los DATETIME existentes se interpretan como hora local de Ecuador.
    const EVENT_TIMEZONE = 'America/Guayaquil';

    protected $table = 'event';

    protected $fillable = [
        'business_id',
        'event_category_id',
        'event_type',
        'name',
        'description',
        'source',
        'start_at',
        'end_at',
        'price_type',
        'price_min',
        'price_max',
        'currency',
        'venue_name',
        'address',
        'latitude',
        'longitude',
        'booking_url',
        'state',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'price_min' => 'decimal:2',
        'price_max' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'business_id' => 'integer',
        'event_category_id' => 'integer',
    ];

    public $timestamps = true;

    // =====================================
    // RELATIONSHIPS
    // =====================================

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id', 'id');
    }

    // =====================================
    // DISCOVERY: EVENT / ACTIVITY / EXPERIENCE
    // =====================================

    public function getDataEventsYapitas($params = [])
    {
        $params = is_array($params) ? $params : [];

        // ==========================================
        // PAGINATION
        // ==========================================

        $current = max(
            1,
            (int)($params['current'] ?? 1)
        );

        $rowCount = max(
            1,
            min(30, (int)($params['rowCount'] ?? 10))
        );

        $current = min(
            $current,
            intdiv(PHP_INT_MAX, $rowCount)
        );

        $offset = ($current - 1) * $rowCount;

        // ==========================================
        // SEARCH FILTERS
        // ==========================================

        $searchPhrase = trim(
            (string)($params['searchPhrase'] ?? '')
        );

        $date = strtolower(
            trim((string)($params['date'] ?? ''))
        );

        $onlyFree = filter_var(
            $params['onlyFree'] ?? false,
            FILTER_VALIDATE_BOOLEAN
        );

        $onlyOpenNow = filter_var(
            $params['onlyOpenNow'] ?? false,
            FILTER_VALIDATE_BOOLEAN
        );

        // ==========================================
        // GEOGRAPHICAL FILTERS
        // ==========================================

        $latitude = $params['latitude'] ?? null;

        $longitude = $params['longitude'] ?? null;

        $radiusKm = $params['radiusKm'] ?? null;

        // ==========================================
        // TIMEZONE
        // ==========================================

        $now = CarbonImmutable::now(
            self::EVENT_TIMEZONE
        );

        $nowDateTime = $now->toDateTimeString();

        // ==========================================
        // MAIN EVENTS QUERY
        // ==========================================

        $query = DB::table('event as e')
            ->leftJoin('business as b', function ($join) {

                $join->on(
                    'b.id',
                    '=',
                    'e.business_id'
                )
                    ->where(
                        'b.status',
                        '=',
                        self::STATE_ACTIVE
                    )
                    ->whereNull('b.deleted_at');

            })
            ->leftJoin('event_category as ec', function ($join) {

                $join->on(
                    'ec.id',
                    '=',
                    'e.event_category_id'
                )
                    ->where(
                        'ec.state',
                        '=',
                        self::STATE_ACTIVE
                    );

            })
            ->where(
                'e.state',
                self::STATE_ACTIVE
            )
            ->where(
                'e.end_at',
                '>',
                $nowDateTime
            );

        // ==========================================
        // REUSABLE SCHEDULE QUERIES
        // ==========================================

        $scheduleExists = static function ($schedule) {

            $schedule
                ->selectRaw('1')
                ->from('event_schedule as es')
                ->whereColumn(
                    'es.event_id',
                    'e.id'
                );

        };

        $activeSchedules = static function ($schedule) {

            $schedule
                ->selectRaw('1')
                ->from('event_schedule as es')
                ->whereColumn(
                    'es.event_id',
                    'e.id'
                )
                ->where(
                    'es.state',
                    self::STATE_ACTIVE
                );

        };

        // ==========================================
        // VALIDATE AVAILABLE SCHEDULES
        // ==========================================
        //
        // Simple event:
        //   No records in event_schedule.
        //
        // Scheduled event:
        //   Must have at least one active future
        //   or currently running schedule.
        //
        // ==========================================

        $query->where(function ($q) use (
            $scheduleExists,
            $activeSchedules,
            $nowDateTime
        ) {

            $q->whereNotExists(
                $scheduleExists
            )
                ->orWhereExists(function ($schedule) use (
                    $activeSchedules,
                    $nowDateTime
                ) {

                    $activeSchedules($schedule);

                    $schedule
                        ->where(
                            'es.end_at',
                            '>',
                            $nowDateTime
                        );

                });

        });

        // ==========================================
        // SEARCH PHRASE
        // ==========================================

        if ($searchPhrase !== '') {

            $like = '%' . $searchPhrase . '%';

            $query->where(function ($q) use ($like) {

                $q->where(
                    'e.name',
                    'LIKE',
                    $like
                )
                    ->orWhere(
                        'e.description',
                        'LIKE',
                        $like
                    )
                    ->orWhere(
                        'e.venue_name',
                        'LIKE',
                        $like
                    )
                    ->orWhere(
                        'e.address',
                        'LIKE',
                        $like
                    )
                    ->orWhere(
                        'b.title',
                        'LIKE',
                        $like
                    )
                    ->orWhere(
                        'ec.name',
                        'LIKE',
                        $like
                    );

            });

        }

        // ==========================================
        // FREE EVENTS
        // ==========================================

        if ($onlyFree) {

            $query->where(
                'e.price_type',
                self::PRICE_FREE
            );

        }

        // ==========================================
        // PRICE TYPE
        // ==========================================

        $priceType = strtoupper(
            trim((string)($params['priceType'] ?? ''))
        );

        if ($priceType !== '') {

            if (!in_array(
                $priceType,
                [
                    self::PRICE_FREE,
                    self::PRICE_PAID
                ],
                true
            )) {

                throw new InvalidArgumentException(
                    'Tipo de precio inválido.'
                );

            }

            if (
                $onlyFree &&
                $priceType === self::PRICE_PAID
            ) {

                throw new InvalidArgumentException(
                    'Los filtros de precio son incompatibles.'
                );

            }

            $query->where(
                'e.price_type',
                $priceType
            );

        }

        // ==========================================
        // EVENT TYPE
        // ==========================================

        $eventType = strtoupper(
            trim((string)($params['eventType'] ?? ''))
        );

        if ($eventType !== '') {

            if (!in_array(
                $eventType,
                [

                    self::TYPE_EVENT,

                    self::TYPE_ACTIVITY,

                    self::TYPE_EXPERIENCE

                ],
                true
            )) {

                throw new InvalidArgumentException(
                    'Tipo de evento inválido.'
                );

            }

            $query->where(
                'e.event_type',
                $eventType
            );

        }

        // ==========================================
        // EVENT CATEGORIES
        // ==========================================

        $categoryIds = $this->normalizeDiscoveryIds(

            $params['categoryIds']

            ?? $params['categoryId']

            ?? []

        );

        if ($categoryIds !== []) {

            $query->whereIn(
                'ec.id',
                $categoryIds
            );

        }

        // ==========================================
        // ORGANIZER FILTER
        // ==========================================

        $businessId = $params['business_id'] ?? null;

        if ($businessId !== null && $businessId !== '') {

            $businessId = filter_var(

                $businessId,

                FILTER_VALIDATE_INT,

                [

                    'options' => [

                        'min_range' => 1

                    ]

                ]

            );

            if ($businessId === false) {

                throw new InvalidArgumentException(
                    'Empresa inválida.'
                );

            }

            $query->where(
                'b.id',
                $businessId
            );

        }

        // ==========================================
        // DATE FILTER
        // ==========================================

        $from = null;

        $to = null;

        switch ($date) {

            // ======================================
            // ALL AVAILABLE EVENTS
            // ======================================

            case '':

            case 'all':

                break;

            // ======================================
            // TODAY
            // ======================================

            case 'today':

                $from = $now->startOfDay();

                $to = $from->addDay();

                break;

            // ======================================
            // TOMORROW
            // ======================================

            case 'tomorrow':

                $from = $now
                    ->addDay()
                    ->startOfDay();

                $to = $from->addDay();

                break;

            // ======================================
            // WEEKEND
            // ======================================

            case 'weekend':

                $from = $now
                    ->startOfWeek(
                        CarbonImmutable::MONDAY
                    )
                    ->addDays(5)
                    ->startOfDay();

                $to = $from->addDays(2);

                break;

            // ======================================
            // NEXT 7 DAYS
            // ======================================

            case 'week':

                $from = $now->startOfDay();

                $to = $from->addDays(7);

                break;

            // ======================================
            // CURRENT MONTH
            // ======================================

            case 'month':

                $from = $now->startOfMonth();

                $to = $from->addMonth();

                break;

            // ======================================
            // CUSTOM DATE RANGE
            // ======================================

            case 'range':

                $validated = \Illuminate\Support\Facades\Validator::make(
                    [
                        'dateFrom' => $params['dateFrom'] ?? null,
                        'dateTo' => $params['dateTo'] ?? null,
                    ],
                    [
                        'dateFrom' => [
                            'required',
                            'date_format:Y-m-d',
                        ],
                        'dateTo' => [
                            'required',
                            'date_format:Y-m-d',
                            'after_or_equal:dateFrom',
                        ],
                    ]
                )->validate();

                $from = CarbonImmutable::createFromFormat(
                    '!Y-m-d',
                    $validated['dateFrom'],
                    self::EVENT_TIMEZONE
                );

                // Exclusive upper bound: include the entire last day.
                $to = CarbonImmutable::createFromFormat(
                    '!Y-m-d',
                    $validated['dateTo'],
                    self::EVENT_TIMEZONE
                )->addDay();

                break;

            default:

                throw new InvalidArgumentException(
                    'Filtro de fecha inválido.'
                );

        }

        // ==========================================
        // FILTER SIMPLE AND SCHEDULED EVENTS
        // ==========================================

        if (
            $from !== null &&
            $to !== null &&
            $to->lessThanOrEqualTo($now)
        ) {

            // Entire range is in the past. Return the normal empty
            // pagination contract rather than returning past events.

            $query->whereRaw('1 = 0');

        } elseif ($from !== null && $to !== null) {

            // Do not show schedules that already ended.

            $dateFrom = max(

                $from->toDateTimeString(),

                $nowDateTime

            );

            $dateTo = $to->toDateTimeString();

            $query->where(function ($q) use (
                $dateFrom,
                $dateTo,
                $scheduleExists,
                $activeSchedules
            ) {

                // ==================================
                // SIMPLE EVENT
                // ==================================

                $q->where(function ($simple) use (
                    $dateFrom,
                    $dateTo,
                    $scheduleExists
                ) {

                    $simple
                        ->whereNotExists(
                            $scheduleExists
                        )
                        ->where(
                            'e.start_at',
                            '<',
                            $dateTo
                        )
                        ->where(
                            'e.end_at',
                            '>',
                            $dateFrom
                        );

                })

                    // ==================================
                    // MULTIPLE SCHEDULES
                    // ==================================

                    ->orWhereExists(function ($schedule) use (
                        $dateFrom,
                        $dateTo,
                        $activeSchedules
                    ) {

                        $activeSchedules($schedule);

                        $schedule
                            ->where(
                                'es.start_at',
                                '<',
                                $dateTo
                            )
                            ->where(
                                'es.end_at',
                                '>',
                                $dateFrom
                            );

                    });

            });

        }

        // ==========================================
        // OPEN NOW FILTER
        // ==========================================

        if ($onlyOpenNow) {

            $query->where(function ($q) use (
                $nowDateTime,
                $scheduleExists,
                $activeSchedules
            ) {

                // ==================================
                // SIMPLE EVENT RUNNING
                // ==================================

                $q->where(function ($simple) use (
                    $nowDateTime,
                    $scheduleExists
                ) {

                    $simple
                        ->whereNotExists(
                            $scheduleExists
                        )
                        ->where(
                            'e.start_at',
                            '<=',
                            $nowDateTime
                        )
                        ->where(
                            'e.end_at',
                            '>',
                            $nowDateTime
                        );

                })

                    // ==================================
                    // ACTIVE EVENT SCHEDULE
                    // ==================================

                    ->orWhereExists(function ($schedule) use (
                        $nowDateTime,
                        $activeSchedules
                    ) {

                        $activeSchedules($schedule);

                        $schedule
                            ->where(
                                'es.start_at',
                                '<=',
                                $nowDateTime
                            )
                            ->where(
                                'es.end_at',
                                '>',
                                $nowDateTime
                            );

                    });

            });

        }

        // ==========================================
        // GEOGRAPHICAL FILTER - HAVERSINE
        // ==========================================

        $hasValue = static fn($value) => $value !== null &&

            (
                !is_string($value) ||

                trim($value) !== ''
            );

        $geoProvided =

            $hasValue($latitude) ||

            $hasValue($longitude) ||

            $hasValue($radiusKm);

        $distanceSql = null;

        $distanceBindings = [];

        if ($geoProvided) {

            if (

                !$hasValue($latitude) ||

                !$hasValue($longitude) ||

                !$hasValue($radiusKm) ||

                !is_numeric($latitude) ||

                !is_numeric($longitude) ||

                !is_numeric($radiusKm) ||

                !is_finite((float)$latitude) ||

                !is_finite((float)$longitude) ||

                !is_finite((float)$radiusKm) ||

                abs((float)$latitude) > 90 ||

                abs((float)$longitude) > 180 ||

                (float)$radiusKm <= 0

            ) {

                throw new InvalidArgumentException(
                    'Coordenadas o radio de búsqueda inválidos.'
                );

            }

            $lat = (float)$latitude;

            $lng = (float)$longitude;

            $radius = (float)$radiusKm;

            $distanceSql = '

        6371 * 2 * ASIN(

            SQRT(

                LEAST(

                    1,

                    GREATEST(

                        0,

                        POWER(
                            SIN(
                                RADIANS(e.latitude - ?) / 2
                            ),
                            2
                        )

                        +

                        COS(RADIANS(?))

                        * COS(RADIANS(e.latitude))

                        * POWER(
                            SIN(
                                RADIANS(e.longitude - ?) / 2
                            ),
                            2
                        )

                    )

                )

            )

        )

    ';

            $distanceBindings = [

                $lat,

                $lat,

                $lng

            ];

            $query
                ->whereNotNull('e.latitude')
                ->whereNotNull('e.longitude')
                ->whereRaw(

                    "($distanceSql) <= ?",

                    array_merge(
                        $distanceBindings,
                        [$radius]
                    )

                );

        }

        // ==========================================
        // TOTAL MATCHING EVENTS
        // ==========================================
        //
        // Count events, NOT schedules.
        //
        // ==========================================

        $total = (int)(clone $query)->count();

        // ==========================================
        // MAIN EVENT DATA
        // ==========================================

        $query->select([

            'e.id',

            'e.id as event_id',

            'e.name',

            'e.description',

            'e.source as src',

            'e.start_at',

            'e.end_at',

            'e.event_type',

            'e.price_type',

            'e.price_min',

            'e.price_max',

            'e.currency',

            'e.venue_name',

            'e.address',

            'e.latitude',

            'e.longitude',

            'e.booking_url',

            'b.id as business_id',

            'b.title as business_name',

            'b.source as business_src',

            'ec.id as event_category_id',

            'ec.name as category_name',

            'ec.icon as category_icon'

        ]);

        // ==========================================
        // DETECT SCHEDULED EVENT
        // ==========================================

        $query->selectRaw('

    EXISTS (

        SELECT 1

        FROM event_schedule es

        WHERE es.event_id = e.id

    ) AS has_schedule

');

        // ==========================================
        // CURRENT SCHEDULE
        // ==========================================

        $currentSchedule = DB::table(
            'event_schedule as es'
        )
            ->whereColumn(
                'es.event_id',
                'e.id'
            )
            ->where(
                'es.state',
                self::STATE_ACTIVE
            )
            ->where(
                'es.start_at',
                '<=',
                $nowDateTime
            )
            ->where(
                'es.end_at',
                '>',
                $nowDateTime
            )
            ->orderBy(
                'es.start_at',
                'desc'
            )
            ->orderBy(
                'es.id',
                'desc'
            )
            ->limit(1);

        $query->selectSub(

            (clone $currentSchedule)
                ->select('es.start_at'),

            'current_schedule_start_at'

        );

        $query->selectSub(

            (clone $currentSchedule)
                ->select('es.end_at'),

            'current_schedule_end_at'

        );

        // ==========================================
        // NEXT SCHEDULE
        // ==========================================

        $nextSchedule = DB::table(
            'event_schedule as es'
        )
            ->whereColumn(
                'es.event_id',
                'e.id'
            )
            ->where(
                'es.state',
                self::STATE_ACTIVE
            )
            ->where(
                'es.start_at',
                '>',
                $nowDateTime
            )
            ->orderBy(
                'es.start_at',
                'asc'
            )
            ->orderBy(
                'es.id',
                'asc'
            )
            ->limit(1);

        $query->selectSub(

            (clone $nextSchedule)
                ->select('es.start_at'),

            'next_schedule_start_at'

        );

        $query->selectSub(

            (clone $nextSchedule)
                ->select('es.end_at'),

            'next_schedule_end_at'

        );

        // ==========================================
        // DISTANCE
        // ==========================================

        if ($distanceSql !== null) {

            $query->selectRaw(

                "ROUND(($distanceSql), 3) as distance_km",

                $distanceBindings

            );

        } else {

            $query->selectRaw(
                'NULL as distance_km'
            );

        }

        // ==========================================
        // PAGINATED RESULTS
        // ==========================================

        $rows = $query
            ->orderBy(
                'e.start_at',
                'asc'
            )
            ->orderBy(
                'e.id',
                'asc'
            )
            ->offset($offset)
            ->limit($rowCount)
            ->get()
            ->toArray();

        // ==========================================
        // PROCESS RESPONSE DATA
        // ==========================================

        foreach ($rows as $row) {

            // ======================================
            // IMAGES
            // ======================================

            $row->src = $this->discoveryAsset(
                $row->src
            );

            $row->business_src = $this->discoveryAsset(
                $row->business_src
            );

            // ======================================
            // PRICE
            // ======================================

            $row->is_free = $row->price_type === null

                ? null

                : $row->price_type === self::PRICE_FREE;

            // ======================================
            // SCHEDULE TYPE
            // ======================================

            $row->has_schedule = (bool)$row->has_schedule;

            $row->schedule_type = $row->has_schedule

                ? 'SCHEDULED'

                : 'SIMPLE';

            // ======================================
            // INITIAL STATUS
            // ======================================

            $row->is_open_now = false;

            $row->schedule_status = 'UPCOMING';

            // ======================================
            // SCHEDULED EVENT
            // ======================================

            if ($row->has_schedule) {

                $row->is_open_now =

                    $row->current_schedule_start_at !== null &&

                    $row->current_schedule_end_at !== null;

                if ($row->is_open_now) {

                    $row->schedule_status = 'OPEN';

                } elseif ($row->start_at <= $nowDateTime) {

                    $row->schedule_status = 'CLOSED';

                }

            } else {

                // ==================================
                // SIMPLE EVENT
                // ==================================

                $row->is_open_now =

                    $row->start_at <= $nowDateTime &&

                    $row->end_at > $nowDateTime;

                if ($row->is_open_now) {

                    $row->schedule_status = 'OPEN';

                    $row->current_schedule_start_at =

                        $row->start_at;

                    $row->current_schedule_end_at =

                        $row->end_at;

                } else {

                    $row->schedule_status = 'UPCOMING';

                    $row->next_schedule_start_at =

                        $row->start_at;

                    $row->next_schedule_end_at =

                        $row->end_at;

                }

            }

            // ======================================
            // CURRENT SCHEDULE OBJECT
            // ======================================

            $row->current_schedule =

                $row->current_schedule_start_at !== null

                    ? [

                    'start_at' =>
                        $row->current_schedule_start_at,

                    'end_at' =>
                        $row->current_schedule_end_at

                ]

                    : null;

            // ======================================
            // NEXT SCHEDULE OBJECT
            // ======================================

            $row->next_schedule =

                $row->next_schedule_start_at !== null

                    ? [

                    'start_at' =>
                        $row->next_schedule_start_at,

                    'end_at' =>
                        $row->next_schedule_end_at

                ]

                    : null;

            // ======================================
            // CLEAN INTERNAL FIELDS
            // ======================================

            unset(

                $row->current_schedule_start_at,

                $row->current_schedule_end_at,

                $row->next_schedule_start_at,

                $row->next_schedule_end_at

            );

        }

        // ==========================================
        // INFINITE SCROLL - SAME ROUTES CONTRACT
        // ==========================================

        $returned = count($rows);

        $hasMore =

            $returned > 0 &&

            ($offset + $returned) < $total;

        return [

            'total' => $total,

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


    // =====================================
    // PRIVATE HELPERS
    // =====================================

    private function normalizeDiscoveryIds($value): array
    {
        $values = is_array($value) ? $value : explode(',', (string)$value);
        $ids = [];

        foreach ($values as $item) {
            if (is_scalar($item) && preg_match('/^\d+$/', trim((string)$item))) {
                $id = (int)$item;
                if ($id > 0) {
                    $ids[] = $id;
                }
            }
        }

        return array_values(array_unique($ids));
    }

    private function discoveryAsset($source): ?string
    {
        $source = trim((string)$source);

        if ($source === '' || in_array(strtolower($source), ['null', 'nothing'], true)) {
            return null;
        }

        if (preg_match('~^https?://~i', $source)) {
            return $source;
        }

        $source = ltrim($source, '/');
        $prefix = env('APP_IS_SERVER') ? 'public/' : '';

        if (str_starts_with($source, 'public/')) {
            return asset($source);
        }

        return asset($prefix . $source);
    }

    public function schedules()
    {
        return $this->hasMany(
            EventSchedule::class,
            'event_id',
            'id'
        );
    }
}
