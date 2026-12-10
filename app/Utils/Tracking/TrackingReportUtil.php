<?php
namespace App\Utils\Tracking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TrackingReportUtil
{
    public static function getPlacementCatalog(): array
    {
        return [
            'qr_entry' => [
                'name' => 'Entrada principal',
                'icon' => 'bi-door-open',
                'color' => '#2454d6'
            ],
            'qr_table' => [
                'name' => 'Hablador de mesa',
                'icon' => 'bi-grid',
                'color' => '#16a34a'
            ],
            'qr_wall' => [
                'name' => 'Publicidad en pared',
                'icon' => 'bi-image',
                'color' => '#0891b2'
            ],
            'qr_menu' => [
                'name' => 'Menú',
                'icon' => 'bi-journal-text',
                'color' => '#f59e0b'
            ],
            'qr_ticket' => [
                'name' => 'Ticket de compra',
                'icon' => 'bi-receipt',
                'color' => '#ec4899'
            ],
            'qr_stand' => [
                'name' => 'Punto de venta',
                'icon' => 'bi-shop',
                'color' => '#8b5cf6'
            ],
            'qr_flyer' => [
                'name' => 'Volante publicitario',
                'icon' => 'bi-file-earmark-text',
                'color' => '#ea580c'
            ],
            'qr_camera' => [
                'name' => 'QR genérico',
                'icon' => 'bi-camera',
                'color' => '#64748b'
            ],
            'qr_showcase' => [
                'name' => 'Vitrina',
                'icon' => 'bi-window',
                'color' => '#0ea5e9'
            ],
            'qr_card' => [
                'name' => 'Tarjeta de presentación',
                'icon' => 'bi-person-vcard',
                'color' => '#6366f1'
            ],
            'qr_event' => [
                'name' => 'Evento',
                'icon' => 'bi-calendar-event',
                'color' => '#be123c'
            ],
            'qr_packaging' => [
                'name' => 'Empaque de producto',
                'icon' => 'bi-box-seam',
                'color' => '#92400e'
            ],
            'qr_mupi' => [
                'name' => 'Mobiliario publicitario',
                'icon' => 'bi-signpost',
                'color' => '#475569'
            ]
        ];
    }
    /**
     * Builds the base query for QR placement reports.
     */
    public static function getPlacementBaseQuery(
        array $filters = [],
        array $scope = []
    ) {

        $query = self::getBaseQuery();

        self::applyReportFilters(
            $query,
            $filters,
            $scope
        );

        $query->join(
            'tracking_sources as src',
            'src.id',
            '=',
            'ts.source_id'
        );

        $query->whereIn(
            'src.code',
            array_keys(self::getPlacementCatalog())
        );

        return $query;
    }
    /**
     * Retrieves QR advertising activity by source
     * and individual business placement.
     */
    public static function getPlacementReport(
        array $filters = [],
        array $scope = []
    ): array {

        $query = self::getPlacementBaseQuery(
            $filters,
            $scope
        );

        $placementExpression = "
        NULLIF(TRIM(te.placement_code), '')
    ";

        // ==========================================
        // GENERAL SUMMARY
        // ==========================================

        $summaryData = (clone $query)
            ->selectRaw(
                self::getMetricsExpression()
            )
            ->selectRaw("
            COUNT(
                DISTINCT
                ts.business_id,
                ts.source_id,
                {$placementExpression}
            ) AS total_placements
        ")
            ->selectRaw("
            COALESCE(
                SUM(
                    CASE
                        WHEN {$placementExpression} IS NULL
                        THEN te.count
                        ELSE 0
                    END
                ),
                0
            ) AS unassigned_interactions
        ")
            ->first();

        // ==========================================
        // ACTIVITY BY QR SOURCE
        // ==========================================

        $sourceData = (clone $query)
            ->selectRaw("
            src.code AS source_code
        ")
            ->selectRaw(
                self::getMetricsExpression()
            )
            ->groupBy('src.code')
            ->orderByDesc('total_interactions')
            ->get();

        // ==========================================
        // ACTIVITY BY SPECIFIC PLACEMENT
        // ==========================================

        // ==========================================
// ACTIVITY BY SPECIFIC PLACEMENT
// Compatible with MySQL and MariaDB
// ==========================================

        $placementData = (clone $query)
            ->selectRaw("
        ts.business_id,
        src.code AS source_code,
        {$placementExpression} AS placement_code
    ")
            ->selectRaw(
                self::getMetricsExpression()
            )
            ->groupByRaw('1, 2, 3')
            ->orderByDesc('total_interactions')
            ->get();

        return self::mapPlacementReport(
            $summaryData,
            $sourceData,
            $placementData
        );
    }
    /**
     * Maps QR placement metrics and chart series.
     */
    public static function mapPlacementReport(
        $summaryData,
        $sourceData,
        $placementData
    ): array {

        $catalog = self::getPlacementCatalog();

        $summary = self::mapMetrics(
            $summaryData
        );

        $summary['totalPlacements'] = (int) (
            $summaryData->total_placements ?? 0
        );

        $summary['unassignedInteractions'] = (int) (
            $summaryData->unassigned_interactions ?? 0
        );

        $total = $summary['totalInteractions'];

        $sourceRows = [];

        $placementRows = [];

        // ==========================================
        // SOURCE DISTRIBUTION
        // ==========================================

        $sourceData = $sourceData->keyBy(
            'source_code'
        );

        foreach ($catalog as $code => $config) {

            $item = $sourceData->get($code);

            $metrics = self::mapMetrics($item);

            $percentage = $total > 0
                ? round(
                    ($metrics['totalInteractions'] / $total)
                    * 100,
                    2
                )
                : 0;

            $sourceRows[] = array_merge(
                [
                    'code' => $code,
                    'name' => $config['name'],
                    'icon' => $config['icon'],
                    'color' => $config['color'],
                    'percentage' => $percentage
                ],
                $metrics
            );
        }

        usort($sourceRows, function ($a, $b) {

            return $b['totalInteractions']
                <=> $a['totalInteractions'];
        });

        // ==========================================
        // SPECIFIC PLACEMENTS
        // ==========================================

        foreach ($placementData as $item) {

            $sourceCode = $item->source_code;

            $config = $catalog[$sourceCode];

            $metrics = self::mapMetrics($item);

            $percentage = $total > 0
                ? round(
                    ($metrics['totalInteractions'] / $total)
                    * 100,
                    2
                )
                : 0;

            $placementRows[] = array_merge(
                [
                    'businessId' => (int) $item->business_id,

                    'sourceCode' => $sourceCode,

                    'sourceName' => $config['name'],

                    'placementCode' => $item->placement_code,

                    'assigned' => $item->placement_code !== null,

                    'color' => $config['color'],

                    'percentage' => $percentage
                ],
                $metrics
            );
        }

        // ==========================================
        // HIGHCHARTS SERIES
        // ==========================================

        $series = array_map(function ($item) {

            return [
                'name' => $item['name'],

                'y' => $item['totalInteractions'],

                'color' => $item['color'],

                'custom' => [
                    'percentage' => $item['percentage'],

                    'uniqueVisitors' =>
                        $item['uniqueVisitors']
                ]
            ];

        }, $sourceRows);

        // ==========================================
        // FINAL REPORT
        // ==========================================

        return [

            'key' => 'placement_activity',

            'title' => 'Rendimiento de publicidad física',

            'description' =>
                'Actividad registrada desde fuentes QR.',

            'metric' => 'totalInteractions',

            'total' => $total,

            'summary' => $summary,

            'sources' => [

                'chart' => [

                    'type' => 'bar',

                    'categories' => array_column(
                        $sourceRows,
                        'name'
                    ),

                    'series' => [
                        [
                            'name' => 'Interacciones',
                            'data' => $series
                        ]
                    ],

                    'rows' => $sourceRows
                ]
            ],

            'placements' => [

                'rows' => $placementRows
            ]
        ];
    }
    const TIMEZONE = 'America/Guayaquil';

    // ==========================================
    // REPORT DIMENSIONS
    // ==========================================

    const DIMENSION_TEMPORAL = 'temporal';
    const DIMENSION_BUSINESS = 'business';
    const DIMENSION_LANGUAGE = 'language';
    const DIMENSION_AUDIENCE = 'audience';
    const DIMENSION_GEOGRAPHIC = 'geographic';
    const DIMENSION_TECHNOLOGY = 'technology';
    const DIMENSION_ACQUISITION = 'acquisition';
    const DIMENSION_PLACEMENT = 'placement';
    const DIMENSION_BEHAVIOR = 'behavior';
    const DIMENSION_ENTITY = 'entity';

    // ==========================================
    // TEMPORAL PERIODS
    // ==========================================

    const PERIOD_TODAY = 'today';
    const PERIOD_YESTERDAY = 'yesterday';

    const PERIOD_LAST_7_DAYS = 'last_7_days';
    const PERIOD_LAST_30_DAYS = 'last_30_days';

    const PERIOD_THIS_WEEK = 'this_week';
    const PERIOD_LAST_WEEK = 'last_week';

    const PERIOD_THIS_MONTH = 'this_month';
    const PERIOD_LAST_MONTH = 'last_month';

    const PERIOD_THIS_YEAR = 'this_year';
    const PERIOD_LAST_YEAR = 'last_year';

    const PERIOD_ALL_TIME = 'all_time';
    const PERIOD_CUSTOM = 'custom';

    // ==========================================
    // TEMPORAL GROUPING
    // ==========================================

    const GROUP_HOUR = 'hour';
    const GROUP_DAY = 'day';
    const GROUP_WEEK = 'week';
    const GROUP_MONTH = 'month';
    const GROUP_YEAR = 'year';
    public static function applyBusinessFilters(
        $query,
        array $filters = []
    ) {
        $businessId =
            $filters['business']['businessId'] ?? null;

        if (
            $businessId === null ||
            $businessId === ''
        ) {
            return $query;
        }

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

            throw new \InvalidArgumentException(
                'El identificador de empresa no es válido.'
            );
        }

        $query->where(
            'ts.business_id',
            $businessId
        );

        return $query;
    }
    /**
     * Returns the main report filter configuration.
     *
     * Centralizes all available report dimensions,
     * their configuration and default values.
     */
    public static function getFilterConfig(
        array $params = [],
        array $scope = []

    ): array {

        return [

            'timezone' => self::TIMEZONE,

            'dimensions' => self::getDimensions(),

            'filters' => [
                self::DIMENSION_BUSINESS =>
                    self::getBusinessFilters($scope),

                self::DIMENSION_TEMPORAL =>
                    self::getTemporalFilters($params),

            ]

        ];
    }

    /**
     * Returns the available report dimensions.
     */
    public static function getDimensions(): array
    {
        return [

            [
                'key' => self::DIMENSION_TEMPORAL,
                'label' => 'Temporal',
                'icon' => 'bi-calendar-range',
                'enabled' => true
            ],
            [
                'key' => self::DIMENSION_BUSINESS,
                'label' => 'Empresarial',
                'icon' => 'bi-shop',
                'enabled' => true
            ],
            [
                'key' => self::DIMENSION_LANGUAGE,
                'label' => 'Lingüística',
                'icon' => 'bi-translate',
                'enabled' => false
            ],
            [
                'key' => self::DIMENSION_AUDIENCE,
                'label' => 'Audiencia',
                'icon' => 'bi-people',
                'enabled' => false
            ],
            [
                'key' => self::DIMENSION_GEOGRAPHIC,
                'label' => 'Geográfica',
                'icon' => 'bi-geo-alt',
                'enabled' => false
            ],
            [
                'key' => self::DIMENSION_TECHNOLOGY,
                'label' => 'Tecnológica',
                'icon' => 'bi-phone',
                'enabled' => false
            ],
            [
                'key' => self::DIMENSION_ACQUISITION,
                'label' => 'Adquisición',
                'icon' => 'bi-megaphone',
                'enabled' => false
            ],
            [
                'key' => self::DIMENSION_PLACEMENT,
                'label' => 'Publicidad física',
                'icon' => 'bi-qr-code',
                'enabled' => false
            ],
            [
                'key' => self::DIMENSION_BEHAVIOR,
                'label' => 'Comportamiento',
                'icon' => 'bi-cursor',
                'enabled' => false
            ],
            [
                'key' => self::DIMENSION_ENTITY,
                'label' => 'Entidades',
                'icon' => 'bi-box-seam',
                'enabled' => false
            ]

        ];
    }

    /**
     * Returns the complete temporal filter configuration.
     */
    public static function getTemporalFilters(
        array $params = []
    ): array {

        $now = Carbon::now(self::TIMEZONE);

        $availableDates =
            self::getAvailableDateRange($params);

        $periods = self::getPeriods(
            $now,
            $availableDates
        );

        $defaultPeriod = self::PERIOD_THIS_MONTH;

        return [

            'key' => self::DIMENSION_TEMPORAL,
            'label' => 'Período de análisis',
            'icon' => 'bi-calendar-range',
            'enabled' => true,

            'timezone' => self::TIMEZONE,

            'availableDates' => $availableDates,

            'periods' => $periods,

            'groupings' => self::getGroupings(),

            'quickPeriods' => [
                self::PERIOD_TODAY,
                self::PERIOD_LAST_7_DAYS,
                self::PERIOD_LAST_30_DAYS,
                self::PERIOD_THIS_MONTH,
                self::PERIOD_THIS_YEAR
            ],

            'defaults' => [

                'period' => $defaultPeriod,

                'startDate' => $now->copy()
                    ->startOfMonth()
                    ->toDateString(),

                'endDate' => $now->toDateString(),

                'groupBy' => self::GROUP_DAY,

                'comparePrevious' => false

            ]

        ];
    }

    /**
     * Returns the minimum and maximum registered event dates.
     *
     * Supports an optional business scope.
     */
    public static function getAvailableDateRange(
        array $params = []
    ): array {

        $query = DB::table('tracking_events as te')
            ->join(
                'tracking_sessions as ts',
                'ts.id',
                '=',
                'te.session_id'
            )
            ->whereNotNull('te.created_at');

        if (!empty($params['business_id'])) {

            $query->where(
                'ts.business_id',
                (int) $params['business_id']
            );
        }

        $result = $query
            ->selectRaw('
                MIN(te.created_at) AS min_date,
                MAX(te.created_at) AS max_date
            ')
            ->first();

        return [

            'hasData' => !empty($result->min_date),

            'minDate' => !empty($result->min_date)
                ? Carbon::parse(
                    $result->min_date,
                    self::TIMEZONE
                )->toDateString()
                : null,

            'maxDate' => !empty($result->max_date)
                ? Carbon::parse(
                    $result->max_date,
                    self::TIMEZONE
                )->toDateString()
                : null

        ];
    }

    /**
     * Returns the predefined date periods.
     *
     * All ranges use inclusive calendar dates.
     */
    public static function getPeriods(
        Carbon $now,
        array $availableDates = []
    ): array {

        $today = $now->copy()->startOfDay();

        $yesterday = $today->copy()->subDay();

        $weekStart = $today->copy()
            ->startOfWeek(Carbon::MONDAY);

        $lastWeekStart = $weekStart->copy()
            ->subWeek();

        $monthStart = $today->copy()
            ->startOfMonth();

        $lastMonthStart = $monthStart->copy()
            ->subMonth();

        $yearStart = $today->copy()
            ->startOfYear();

        $lastYearStart = $yearStart->copy()
            ->subYear();

        return [

            self::buildPeriod(
                self::PERIOD_TODAY,
                'Hoy',
                $today,
                $today,
                self::GROUP_HOUR
            ),

            self::buildPeriod(
                self::PERIOD_YESTERDAY,
                'Ayer',
                $yesterday,
                $yesterday,
                self::GROUP_HOUR
            ),

            self::buildPeriod(
                self::PERIOD_LAST_7_DAYS,
                'Últimos 7 días',
                $today->copy()->subDays(6),
                $today,
                self::GROUP_DAY
            ),

            self::buildPeriod(
                self::PERIOD_LAST_30_DAYS,
                'Últimos 30 días',
                $today->copy()->subDays(29),
                $today,
                self::GROUP_DAY
            ),

            self::buildPeriod(
                self::PERIOD_THIS_WEEK,
                'Esta semana',
                $weekStart,
                $today,
                self::GROUP_DAY
            ),

            self::buildPeriod(
                self::PERIOD_LAST_WEEK,
                'Semana anterior',
                $lastWeekStart,
                $weekStart->copy()->subDay(),
                self::GROUP_DAY
            ),

            self::buildPeriod(
                self::PERIOD_THIS_MONTH,
                'Este mes',
                $monthStart,
                $today,
                self::GROUP_DAY
            ),

            self::buildPeriod(
                self::PERIOD_LAST_MONTH,
                'Mes anterior',
                $lastMonthStart,
                $monthStart->copy()->subDay(),
                self::GROUP_DAY
            ),

            self::buildPeriod(
                self::PERIOD_THIS_YEAR,
                'Este año',
                $yearStart,
                $today,
                self::GROUP_MONTH
            ),

            self::buildPeriod(
                self::PERIOD_LAST_YEAR,
                'Año anterior',
                $lastYearStart,
                $yearStart->copy()->subDay(),
                self::GROUP_MONTH
            ),

            [
                'value' => self::PERIOD_ALL_TIME,
                'label' => 'Todo el historial',
                'startDate' =>
                    $availableDates['minDate'] ?? null,
                'endDate' => $today->toDateString(),
                'groupBy' => self::GROUP_MONTH,
                'enabled' =>
                    $availableDates['hasData'] ?? false
            ],

            [
                'value' => self::PERIOD_CUSTOM,
                'label' => 'Personalizado',
                'startDate' => null,
                'endDate' => null,
                'groupBy' => self::GROUP_DAY,
                'enabled' => true
            ]

        ];
    }

    /**
     * Maps a temporal period into a standard structure.
     */
    private static function buildPeriod(
        string $value,
        string $label,
        Carbon $startDate,
        Carbon $endDate,
        string $groupBy
    ): array {

        return [
            'value' => $value,
            'label' => $label,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'groupBy' => $groupBy,
            'enabled' => true
        ];
    }

    /**
     * Returns the available temporal grouping options.
     */
    public static function getGroupings(): array
    {
        return [

            [
                'value' => self::GROUP_HOUR,
                'label' => 'Por hora',
                'icon' => 'bi-clock'
            ],
            [
                'value' => self::GROUP_DAY,
                'label' => 'Por día',
                'icon' => 'bi-calendar-day'
            ],
            [
                'value' => self::GROUP_WEEK,
                'label' => 'Por semana',
                'icon' => 'bi-calendar-week'
            ],
            [
                'value' => self::GROUP_MONTH,
                'label' => 'Por mes',
                'icon' => 'bi-calendar-month'
            ],
            [
                'value' => self::GROUP_YEAR,
                'label' => 'Por año',
                'icon' => 'bi-calendar'
            ]

        ];
    }

    /**
     * Normalizes and validates a date range for SQL queries.
     *
     * Uses an exclusive upper limit to include
     * the entire selected final day.
     */
    public static function resolveDateRange(
        string $startDate,
        string $endDate
    ): array {

        foreach ([$startDate, $endDate] as $date) {

            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {

                throw new InvalidArgumentException(
                    'El formato de fecha debe ser YYYY-MM-DD.'
                );
            }

            [$year, $month, $day] = array_map(
                'intval',
                explode('-', $date)
            );

            if (!checkdate($month, $day, $year)) {

                throw new InvalidArgumentException(
                    'La fecha seleccionada no es válida.'
                );
            }
        }

        $start = Carbon::parse(
            $startDate,
            self::TIMEZONE
        )->startOfDay();

        $end = Carbon::parse(
            $endDate,
            self::TIMEZONE
        )->startOfDay();

        if ($start->gt($end)) {

            throw new InvalidArgumentException(
                'La fecha inicial no puede superar la fecha final.'
            );
        }

        if ($end->gt(Carbon::today(self::TIMEZONE))) {

            throw new InvalidArgumentException(
                'La fecha final no puede ser futura.'
            );
        }

        $endExclusive = $end->copy()->addDay();

        $totalDays = (int) $start->diffInDays(
            $endExclusive
        );

        return [

            'startDate' => $start->toDateString(),

            'endDate' => $end->toDateString(),

            'startAt' => $start->toDateTimeString(),

            'endAtExclusive' =>
                $endExclusive->toDateTimeString(),

            'totalDays' => $totalDays,

            'timezone' => self::TIMEZONE

        ];
    }

    /**
     * Returns the previous equivalent calendar period.
     */
    public static function getPreviousDateRange(
        string $startDate,
        string $endDate
    ): array {

        $range = self::resolveDateRange(
            $startDate,
            $endDate
        );

        $previousEnd = Carbon::parse(
            $startDate,
            self::TIMEZONE
        )->subDay();

        $previousStart = $previousEnd->copy()
            ->subDays($range['totalDays'] - 1);

        return self::resolveDateRange(
            $previousStart->toDateString(),
            $previousEnd->toDateString()
        );
    }

    /**
     * Returns the base query for all tracking reports.
     */
    public static function getBaseQuery()
    {
        return DB::table('tracking_events as te')
            ->join(
                'tracking_sessions as ts',
                'ts.id',
                '=',
                'te.session_id'
            );
    }
    /**
     * Applies the global report filters.
     */
    public static function applyReportFilters(
        $query,
        array $filters = [],
        array $scope = []
    ) {

        // ==========================================
        // BUSINESS AUTHORIZATION SCOPE
        // ==========================================

        if (array_key_exists('business_id', $scope)) {

            $query->where(
                'ts.business_id',
                (int) $scope['business_id']
            );
        }

        // ==========================================
        // TEMPORAL DIMENSION
        // ==========================================

        $temporal = $filters['temporal'] ?? [];

        $range = self::resolveDateRange(
            $temporal['startDate'],
            $temporal['endDate']
        );

        $query
            ->where(
                'te.created_at',
                '>=',
                $range['startAt']
            )
            ->where(
                'te.created_at',
                '<',
                $range['endAtExclusive']
            );

        self::applyBusinessFilters(
            $query,
            $filters
        );
        // ==========================================
        // FUTURE DIMENSIONS
        // ==========================================

        // BUSINESS
        // LANGUAGE
        // AUDIENCE
        // GEOGRAPHIC
        // TECHNOLOGY
        // ACQUISITION
        // PLACEMENT
        // BEHAVIOR
        // ENTITY

        return $query;
    }
    /**
     * Returns the SQL expression for unique visitor identity.
     */
    public static function getVisitorIdentityExpression(): string
    {
        return "
        CASE
            WHEN ts.is_guest = 1
                AND ts.token IS NOT NULL
                AND TRIM(ts.token) <> ''
            THEN CONCAT('guest:', TRIM(ts.token))

            WHEN ts.is_guest = 0
                AND ts.user_id > 0
            THEN CONCAT('user:', ts.user_id)

            ELSE NULL
        END
    ";
    }
    /**
     * Returns the common aggregate metrics for tracking reports.
     */
    public static function getMetricsExpression(): string
    {
        $visitorIdentity =
            self::getVisitorIdentityExpression();

        return "

        COUNT(DISTINCT ts.id)
            AS total_sessions,

        COUNT(te.id)
            AS total_events,

        COALESCE(SUM(te.count), 0)
            AS total_interactions,

        COUNT(DISTINCT {$visitorIdentity})
            AS unique_visitors,

        COUNT(DISTINCT
            CASE
                WHEN ts.is_guest = 1
                THEN NULLIF(TRIM(ts.token), '')
                ELSE NULL
            END
        ) AS unique_guests,

        COUNT(DISTINCT
            CASE
                WHEN ts.is_guest = 0
                    AND ts.user_id > 0
                THEN ts.user_id
                ELSE NULL
            END
        ) AS unique_users,

        COUNT(DISTINCT ts.business_id)
            AS total_businesses

    ";
    }
    /**
     * Returns the global report summary.
     */
    public static function getSummary(
        array $filters = [],
        array $scope = []
    ): array {

        $query = self::getBaseQuery();

        self::applyReportFilters(
            $query,
            $filters,
            $scope
        );

        $result = $query
            ->selectRaw(
                self::getMetricsExpression()
            )
            ->first();

        return self::mapMetrics($result);
    }
    /**
     * Maps SQL aggregate metrics into numeric values.
     */
    public static function mapMetrics(
        $item = null
    ): array {

        return [

            'totalSessions' =>
                (int) ($item->total_sessions ?? 0),

            'totalEvents' =>
                (int) ($item->total_events ?? 0),

            'totalInteractions' =>
                (int) ($item->total_interactions ?? 0),

            'uniqueVisitors' =>
                (int) ($item->unique_visitors ?? 0),

            'uniqueGuests' =>
                (int) ($item->unique_guests ?? 0),

            'uniqueUsers' =>
                (int) ($item->unique_users ?? 0),

            'totalBusinesses' =>
                (int) ($item->total_businesses ?? 0)

        ];
    }
    /**
     * Returns the SQL grouping expression and date format.
     */
    public static function getTemporalGrouping(
        string $groupBy
    ): array {

        $groupings = [

            self::GROUP_HOUR => [

                'expression' => "
                DATE_FORMAT(
                    te.created_at,
                    '%Y-%m-%d %H:00:00'
                )
            ",

                'labelFormat' => 'd/m H:i',

                'unit' => 'hour'
            ],

            self::GROUP_DAY => [

                'expression' => "
                DATE_FORMAT(
                    te.created_at,
                    '%Y-%m-%d 00:00:00'
                )
            ",

                'labelFormat' => 'd/m/Y',

                'unit' => 'day'
            ],

            self::GROUP_WEEK => [

                'expression' => "
                DATE_FORMAT(
                    DATE_SUB(
                        DATE(te.created_at),
                        INTERVAL WEEKDAY(te.created_at) DAY
                    ),
                    '%Y-%m-%d 00:00:00'
                )
            ",

                'labelFormat' => 'd/m/Y',

                'unit' => 'week'
            ],

            self::GROUP_MONTH => [

                'expression' => "
                DATE_FORMAT(
                    te.created_at,
                    '%Y-%m-01 00:00:00'
                )
            ",

                'labelFormat' => 'm/Y',

                'unit' => 'month'
            ],

            self::GROUP_YEAR => [

                'expression' => "
                DATE_FORMAT(
                    te.created_at,
                    '%Y-01-01 00:00:00'
                )
            ",

                'labelFormat' => 'Y',

                'unit' => 'year'
            ]

        ];

        if (!isset($groupings[$groupBy])) {

            throw new InvalidArgumentException(
                'La agrupación temporal no es válida.'
            );
        }

        return $groupings[$groupBy];
    }
    /**
     * Returns the temporal activity report.
     *
     * Groups visitors and interactions by the
     * selected temporal interval.
     */
    public static function getTemporalReport(
        array $filters = [],
        array $scope = []
    ): array {

        $temporal = $filters['temporal'] ?? [];

        $groupBy = $temporal['groupBy']
            ?? self::GROUP_DAY;

        $grouping = self::getTemporalGrouping(
            $groupBy
        );

        $range = self::resolveDateRange(
            $temporal['startDate'],
            $temporal['endDate']
        );

        // Prevent excessive chart points.

        if (
            $groupBy === self::GROUP_HOUR
            && $range['totalDays'] > 31
        ) {

            throw new InvalidArgumentException(
                'La agrupación por hora permite un máximo de 31 días.'
            );
        }

        if (
            $groupBy === self::GROUP_DAY
            && $range['totalDays'] > 3660
        ) {

            throw new InvalidArgumentException(
                'Selecciona una agrupación semanal, mensual o anual.'
            );
        }

        $query = self::getBaseQuery();

        self::applyReportFilters(
            $query,
            $filters,
            $scope
        );

        $expression = $grouping['expression'];

        $data = $query

            ->selectRaw("
            {$expression} AS period_key
        ")

            ->selectRaw(
                self::getMetricsExpression()
            )

            ->groupBy('period_key')

            ->orderBy('period_key', 'asc')

            ->get();

        return [

            'key' => 'temporal_activity',

            'title' => 'Evolución de actividad',

            'description' =>
                'Visitantes e interacciones durante el período seleccionado.',

            'groupBy' => $groupBy,

            'range' => $range,

            'chart' => self::mapTemporalSeries(
                $data,
                $range,
                $groupBy
            )

        ];
    }
    /**
     * Aligns a date to the selected temporal grouping.
     */
    public static function getGroupingStart(//
        Carbon $date,
        string $groupBy
    ): Carbon {

        $date = $date->copy();

        return match ($groupBy) {

            self::GROUP_HOUR =>
            $date->startOfHour(),

            self::GROUP_DAY =>
            $date->startOfDay(),

            self::GROUP_WEEK =>
            $date->startOfWeek(Carbon::MONDAY),

            self::GROUP_MONTH =>
            $date->startOfMonth(),

            self::GROUP_YEAR =>
            $date->startOfYear(),

            default =>
            throw new InvalidArgumentException(
                'Agrupación no válida.'
            )

        };
    }
    /**
     * Aligns a date to the selected temporal grouping.
     */
    public static function getGroupingStart2(
        Carbon $date,
        string $groupBy
    ): Carbon {

        $date = $date->copy();

        return match ($groupBy) {

            self::GROUP_HOUR =>
            $date->startOfHour(),

            self::GROUP_DAY =>
            $date->startOfDay(),

            self::GROUP_WEEK =>
            $date->startOfWeek(Carbon::MONDAY),

            self::GROUP_MONTH =>
            $date->startOfMonth(),

            self::GROUP_YEAR =>
            $date->startOfYear(),

            default =>
            throw new InvalidArgumentException(
                'Agrupación no válida.'
            )

        };
    }
    /**
     * Moves a date to the next temporal interval.
     */
    public static function getNextGroupingDate(
        Carbon $date,
        string $groupBy
    ): Carbon {

        $date = $date->copy();

        return match ($groupBy) {

            self::GROUP_HOUR =>
            $date->addHour(),

            self::GROUP_DAY =>
            $date->addDay(),

            self::GROUP_WEEK =>
            $date->addWeek(),

            self::GROUP_MONTH =>
            $date->addMonth(),

            self::GROUP_YEAR =>
            $date->addYear(),

            default =>
            throw new InvalidArgumentException(
                'Agrupación no válida.'
            )

        };
    }
    /**
     * Maps temporal report data into Highcharts series.
     *
     * Includes empty periods with zero values.
     */
    public static function mapTemporalSeries(
        $data,
        array $range,
        string $groupBy
    ): array {

        $grouping = self::getTemporalGrouping(
            $groupBy
        );

        $records = collect($data)
            ->keyBy('period_key');

        $start = Carbon::parse(
            $range['startAt'],
            self::TIMEZONE
        );

        $end = Carbon::parse(
            $range['endAtExclusive'],
            self::TIMEZONE
        );

        $current = self::getGroupingStart(
            $start,
            $groupBy
        );

        $categories = [];

        $rows = [];

        $visitors = [];

        $interactions = [];

        $guests = [];

        $users = [];

        $totalEvents = [];

        $totalSessions = [];

        while ($current->lt($end)) {

            if (count($categories) >= 5000) {

                throw new InvalidArgumentException(
                    'El reporte contiene demasiados períodos. Cambia la agrupación.'
                );
            }

            $key = $current->format(
                'Y-m-d H:i:s'
            );

            $record = $records->get($key);

            $metrics = self::mapMetrics($record);

            $label = $current->format(
                $grouping['labelFormat']
            );

            if ($groupBy === self::GROUP_WEEK) {

                $label = 'Sem. '
                    . $current->isoWeek()
                    . ' - '
                    . $current->isoWeekYear();
            }

            $categories[] = $label;

            $rows[] = array_merge(

                [
                    'periodKey' => $key,
                    'label' => $label
                ],

                $metrics

            );

            $visitors[] =
                $metrics['uniqueVisitors'];

            $interactions[] =
                $metrics['totalInteractions'];

            $guests[] =
                $metrics['uniqueGuests'];

            $users[] =
                $metrics['uniqueUsers'];

            $totalEvents[] =
                $metrics['totalEvents'];

            $totalSessions[] =
                $metrics['totalSessions'];

            $current = self::getNextGroupingDate(
                $current,
                $groupBy
            );
        }

        return [

            'type' => 'line',

            'categories' => $categories,

            'series' => [

                [
                    'key' => 'uniqueVisitors',
                    'name' => 'Visitantes únicos',
                    'data' => $visitors,
                    'visible' => true
                ],

                [
                    'key' => 'totalInteractions',
                    'name' => 'Interacciones',
                    'data' => $interactions,
                    'visible' => true
                ],

                [
                    'key' => 'uniqueGuests',
                    'name' => 'Invitados únicos',
                    'data' => $guests,
                    'visible' => false
                ],

                [
                    'key' => 'uniqueUsers',
                    'name' => 'Usuarios únicos',
                    'data' => $users,
                    'visible' => false
                ],

                [
                    'key' => 'totalEvents',
                    'name' => 'Eventos registrados',
                    'data' => $totalEvents,
                    'visible' => false
                ],

                [
                    'key' => 'totalSessions',
                    'name' => 'Sesiones registradas',
                    'data' => $totalSessions,
                    'visible' => false
                ]

            ],

            'rows' => $rows

        ];
    }
    /**
     * Returns the complete report data.
     *
     * Centralizes indicators, report dimensions
     * and previous period comparisons.
     */
    public static function getReportData(
        array $filters = [],
        array $scope = []
    ): array {

        $temporal = $filters['temporal'] ?? [];

        $summary = self::getSummary(
            $filters,
            $scope
        );

        $temporalReport = self::getTemporalReport(
            $filters,
            $scope
        );

        $comparison = null;

        // ==========================================
        // PREVIOUS PERIOD COMPARISON
        // ==========================================

        if (!empty($temporal['comparePrevious'])) {

            $previousRange = self::getPreviousDateRange(
                $temporal['startDate'],
                $temporal['endDate']
            );

            $previousFilters = $filters;

            $previousFilters['temporal']['period'] =
                self::PERIOD_CUSTOM;

            $previousFilters['temporal']['startDate'] =
                $previousRange['startDate'];

            $previousFilters['temporal']['endDate'] =
                $previousRange['endDate'];

            $previousFilters['temporal']['comparePrevious'] =
                false;

            $previousSummary = self::getSummary(
                $previousFilters,
                $scope
            );

            $comparison = [

                'range' => $previousRange,

                'summary' => $previousSummary,

                'variation' => self::mapComparison(
                    $summary,
                    $previousSummary
                ),

                'reports' => [

                    'temporal' => self::getTemporalReport(
                        $previousFilters,
                        $scope
                    )

                ]

            ];
        }
        $languageReport = self::getLanguageReport(
            $filters,
            $scope
        );
        $technologyReport = self::getTechnologyReport(
            $filters,
            $scope
        );
        $placementReport = self::getPlacementReport(
            $filters,
            $scope
        );
        $geographicReport = self::getGeographicReport(
            $filters,
            $scope
        );
        $businessReport = self::getBusinessReport(
            $filters,
            $scope
        );
        $behaviorReport = self::getBehaviorReport(
            $filters,
            $scope
        );
        return [

            'filters' => $filters,

            'timezone' => self::TIMEZONE,

            'generatedAt' => Carbon::now(
                self::TIMEZONE
            )->toIso8601String(),

            'summary' => $summary,

            'reports' => [

                'temporal' => $temporalReport,
 'language' => $languageReport,
                'technology' => $technologyReport,
                'placement' => $placementReport,
                // FUTURE REPORTS

                 'business' => $businessReport,
                // 'audience' => ...
        'geographic' => $geographicReport,
                // 'acquisition' => ...
                'behavior' => $behaviorReport,
                // 'entity' => ...

            ],

            'comparison' => $comparison

        ];
    }
    /**
     * Calculates absolute and percentage variations.
     */
    public static function mapComparison(
        array $current,
        array $previous
    ): array {

        $result = [];

        foreach ($current as $key => $value) {

            $previousValue = $previous[$key] ?? 0;

            $difference = $value - $previousValue;

            $percentage = $previousValue > 0

                ? round(
                    ($difference / $previousValue) * 100,
                    2
                )

                : ($value === 0 ? 0 : null);

            $result[$key] = [

                'current' => $value,

                'previous' => $previousValue,

                'difference' => $difference,

                'percentage' => $percentage,

                'direction' => $difference > 0

                    ? 'up'

                    : ($difference < 0 ? 'down' : 'equal')

            ];
        }

        return $result;
    }

    public static function getBusinessMetricCatalog(): array
    {
        return [
            'totalInteractions' => [
                'name' => 'Interacciones',
                'icon' => 'bi-cursor',
                'color' => '#2454d6'
            ],
            'uniqueVisitors' => [
                'name' => 'Visitantes únicos',
                'icon' => 'bi-people',
                'color' => '#16a34a'
            ],
            'qrInteractions' => [
                'name' => 'Actividad QR',
                'icon' => 'bi-qr-code',
                'color' => '#8b5cf6'
            ],
            'uniqueGuests' => [
                'name' => 'Invitados',
                'icon' => 'bi-person',
                'color' => '#0891b2'
            ],
            'uniqueUsers' => [
                'name' => 'Usuarios registrados',
                'icon' => 'bi-person-check',
                'color' => '#f59e0b'
            ]
        ];
    }
    public static function getBusinessTypeCatalog(): array
    {
        return [
            0 => [
                'name' => 'Productos',
                'icon' => 'bi-box-seam'
            ],
            1 => [
                'name' => 'Servicios',
                'icon' => 'bi-tools'
            ],
            2 => [
                'name' => 'Productos y servicios',
                'icon' => 'bi-shop'
            ]
        ];
    }
    public static function getBusinessReport(
        array $filters = [],
        array $scope = []
    ): array
    {
        $query = self::getBaseQuery();

        self::applyReportFilters(
            $query,
            $filters,
            $scope
        );

        $qrCodes = array_keys(
            self::getPlacementCatalog()
        );

        $placeholders = implode(
            ',',
            array_fill(0, count($qrCodes), '?')
        );

        $query
            ->leftJoin(
                'business as b',
                'b.id',
                '=',
                'ts.business_id'
            )
            ->leftJoin(
                'tracking_sources as src',
                'src.id',
                '=',
                'ts.source_id'
            );

        // ==========================================
        // BUSINESS INFORMATION
        // ==========================================

        $query->select([
            'ts.business_id',
            'b.title as business_title',
            'b.source as business_source',
            'b.status as business_status',
            'b.type_business',
            'b.business_subcategories_id'
        ]);

        // ==========================================
        // GENERAL METRICS
        // ==========================================

        $query->selectRaw(
            self::getMetricsExpression()
        );

        // ==========================================
        // QR INTERACTIONS
        // ==========================================

        $query->selectRaw("
        COALESCE(
            SUM(
                CASE
                    WHEN src.code IN ({$placeholders})
                    THEN te.count
                    ELSE 0
                END
            ),
            0
        ) AS qr_interactions
    ", $qrCodes);

        // ==========================================
        // PHYSICAL PLACEMENTS
        // ==========================================

        $query->selectRaw("
        COUNT(DISTINCT
            CASE
                WHEN src.code IN ({$placeholders})
                    AND te.placement_code IS NOT NULL
                    AND TRIM(te.placement_code) <> ''
                THEN CONCAT(
                    src.code,
                    '|',
                    TRIM(te.placement_code)
                )
            END
        ) AS total_placements
    ", $qrCodes);

        // ==========================================
        // ACTIVE LANGUAGES
        // ==========================================

        $query->selectRaw("
        COUNT(DISTINCT
            NULLIF(
                LOWER(TRIM(ts.language_code)),
                ''
            )
        ) AS total_languages
    ");

        // ==========================================
        // ACTIVE DAYS
        // ==========================================

        $query->selectRaw("
        COUNT(DISTINCT DATE(te.created_at))
            AS active_days
    ");

        // ==========================================
        // GROUPING
        // ==========================================

        $data = $query
            ->groupBy([
                'ts.business_id',
                'b.title',
                'b.source',
                'b.status',
                'b.type_business',
                'b.business_subcategories_id'
            ])
            ->orderByDesc('total_interactions')
            ->get();

        return self::mapBusinessReport($data);
    }
    public static function mapBusinessRows(
        $data
    ): array
    {
        $typeCatalog =
            self::getBusinessTypeCatalog();

        $rows = [];

        foreach ($data as $item) {

            $businessId =
                (int) $item->business_id;

            $metrics =
                self::mapMetrics($item);

            $typeBusiness =
                $item->type_business !== null
                    ? (int) $item->type_business
                    : null;

            $typeInformation =
                $typeCatalog[$typeBusiness] ?? [
                'name' => 'Sin identificar',
                'icon' => 'bi-shop'
            ];

            $totalInteractions =
                $metrics['totalInteractions'];

            $qrInteractions =
                (int) $item->qr_interactions;

            $uniqueVisitors =
                $metrics['uniqueVisitors'];

            $activeDays =
                (int) $item->active_days;

            $rows[] = array_merge([

                'businessId' => $businessId,

                'name' =>
                    $item->business_title
                        ?: 'Empresa #' . $businessId,

                'source' =>
                    $item->business_source,

                'status' =>
                    $item->business_status
                    ?? 'UNKNOWN',

                'typeBusiness' =>
                    $typeBusiness,

                'typeName' =>
                    $typeInformation['name'],

                'typeIcon' =>
                    $typeInformation['icon'],

                'subcategoryId' =>
                    $item->business_subcategories_id !== null
                        ? (int) $item->business_subcategories_id
                        : null,

                'isPlatform' =>
                    $businessId === 1,

                'qrInteractions' =>
                    $qrInteractions,

                'totalPlacements' =>
                    (int) $item->total_placements,

                'totalLanguages' =>
                    (int) $item->total_languages,

                'activeDays' =>
                    $activeDays,

                'qrPercentage' =>
                    $totalInteractions > 0
                        ? round(
                        ($qrInteractions /
                            $totalInteractions) * 100,
                        2
                    )
                        : 0,

                'interactionsPerVisitor' =>
                    $uniqueVisitors > 0
                        ? round(
                        $totalInteractions /
                        $uniqueVisitors,
                        2
                    )
                        : 0,

                'interactionsPerDay' =>
                    $activeDays > 0
                        ? round(
                        $totalInteractions /
                        $activeDays,
                        2
                    )
                        : 0

            ], $metrics);
        }

        return $rows;
    }
    public static function mapBusinessReport(
        $data
    ): array
    {
        $rows = collect(
            self::mapBusinessRows($data)
        );

        $platformRows = $rows
            ->where('isPlatform', true)
            ->values();

        $businessRows = $rows
            ->where('isPlatform', false)
            ->values();

        $totalInteractions = (int) $businessRows
            ->sum('totalInteractions');

        $totalQrInteractions = (int) $businessRows
            ->sum('qrInteractions');

        $totalBusinesses =
            $businessRows->count();

        $totalPlacements = (int) $businessRows
            ->sum('totalPlacements');

        $businessRows = $businessRows->map(
            function ($item) use ($totalInteractions) {

                $item['percentage'] =
                    $totalInteractions > 0
                        ? round(
                        (
                            $item['totalInteractions'] /
                            $totalInteractions
                        ) * 100,
                        2
                    )
                        : 0;

                return $item;
            }
        );

        return [

            'key' => 'business_activity',

            'title' => 'Rendimiento empresarial',

            'description' =>
                'Actividad comercial por establecimiento.',

            'metric' => 'totalInteractions',

            'defaultMetric' => 'totalInteractions',

            'catalog' =>
                self::getBusinessMetricCatalog(),

            'summary' => [

                'totalBusinesses' =>
                    $totalBusinesses,

                'totalInteractions' =>
                    $totalInteractions,

                'totalQrInteractions' =>
                    $totalQrInteractions,

                'totalPlacements' =>
                    $totalPlacements,

                'averageInteractions' =>
                    $totalBusinesses > 0
                        ? round(
                        $totalInteractions /
                        $totalBusinesses,
                        2
                    )
                        : 0,

                'qrPercentage' =>
                    $totalInteractions > 0
                        ? round(
                        (
                            $totalQrInteractions /
                            $totalInteractions
                        ) * 100,
                        2
                    )
                        : 0
            ],

            'platform' => [

                'totalInteractions' =>
                    (int) $platformRows
                        ->sum('totalInteractions'),

                'rows' =>
                    $platformRows->all()
            ],

            'chart' => [

                'type' => 'bar',

                'rows' =>
                    $businessRows->all()
            ]
        ];
    }
    /**
     * Retrieves activity metrics grouped by language,
     * using the same global report filters.
     */
    public static function getLanguageReport(
        array $filters = [],
        array $scope = []
    ): array {

        $query = self::getBaseQuery();

        self::applyReportFilters(
            $query,
            $filters,
            $scope
        );

        $languageExpression = "
        COALESCE(
            NULLIF(LOWER(TRIM(ts.language_code)), ''),
            'unknown'
        )
    ";

        $data = $query
            ->selectRaw("
            {$languageExpression} AS language_code
        ")
            ->selectRaw(
                self::getMetricsExpression()
            )
            ->groupBy('language_code')
            ->orderByDesc('total_interactions')
            ->get();

        return self::mapLanguageReport($data);
    }
    /**
     * Maps language metrics into chart series and
     * calculates the percentage of total interactions.
     */
    public static function mapLanguageReport($data): array
    {
        $catalog = [
            'es' => [
                'name' => 'Español',
                'color' => '#2454d6'
            ],
            'ki' => [
                'name' => 'Kichwa',
                'color' => '#16a34a'
            ],
            'en' => [
                'name' => 'Inglés',
                'color' => '#f59e0b'
            ],
            'unknown' => [
                'name' => 'Sin identificar',
                'color' => '#94a3b8'
            ]
        ];

        $totalInteractions = (int) $data->sum(
            'total_interactions'
        );

        $rows = [];

        $series = [];

        foreach ($data as $item) {

            $code = $item->language_code;

            $language = $catalog[$code] ?? [
                'name' => strtoupper($code),
                'color' => '#64748b'
            ];

            $metrics = self::mapMetrics($item);

            $value = $metrics['totalInteractions'];

            $percentage = $totalInteractions > 0
                ? round(
                    ($value / $totalInteractions) * 100,
                    2
                )
                : 0;

            $rows[] = array_merge(
                [
                    'code' => $code,
                    'name' => $language['name'],
                    'color' => $language['color'],
                    'percentage' => $percentage
                ],
                $metrics
            );

            $series[] = [
                'code' => $code,
                'name' => $language['name'],
                'y' => $value,
                'color' => $language['color'],
                'percentage' => $percentage
            ];
        }

        return [
            'key' => 'language_activity',

            'title' => 'Actividad por idioma',

            'description' =>
                'Distribución de interacciones según el idioma utilizado.',

            'metric' => 'totalInteractions',

            'total' => $totalInteractions,

            'chart' => [
                'type' => 'pie',

                'series' => [
                    [
                        'name' => 'Interacciones',
                        'data' => $series
                    ]
                ],

                'rows' => $rows
            ]
        ];
    }
    /**
     * Retrieves technological activity grouped by user agent,
     * applying the global report filters.
     */
    public static function getTechnologyReport(
        array $filters = [],
        array $scope = []
    ): array {

        $query = self::getBaseQuery();

        self::applyReportFilters(
            $query,
            $filters,
            $scope
        );

        $data = $query
            ->selectRaw("
            ts.device_agent AS user_agent,
            COUNT(te.id) AS total_events,
            COALESCE(SUM(te.count), 0) AS total_interactions
        ")
            ->groupBy('ts.device_agent')
            ->get();

        return self::mapTechnologyReport($data);
    }
    /**
     * Aggregates technology classifications and prepares
     * percentages and Highcharts series.
     */
    public static function mapTechnologyReport($data): array
    {
        $catalog = self::getTechnologyCatalog();

        $totalInteractions = 0;
        $totalEvents = 0;
        $botInteractions = 0;

        $groups = [];

        foreach ($catalog as $key => $config) {

            $groups[$key] = [];
        }

        // ==========================================
        // AGGREGATE USER AGENTS
        // ==========================================

        foreach ($data as $item) {

            $technology = self::parseUserAgent(
                $item->user_agent
            );

            $interactions = (int) $item->total_interactions;

            $events = (int) $item->total_events;

            $totalInteractions += $interactions;

            $totalEvents += $events;

            if ($technology['device'] === 'bot') {

                $botInteractions += $interactions;
            }

            foreach ($technology as $dimension => $code) {

                if (!isset($groups[$dimension][$code])) {

                    $groups[$dimension][$code] = [
                        'totalInteractions' => 0,
                        'totalEvents' => 0
                    ];
                }

                $groups[$dimension][$code]['totalInteractions']
                    += $interactions;

                $groups[$dimension][$code]['totalEvents']
                    += $events;
            }
        }

        // ==========================================
        // MAP REPORT DIMENSIONS
        // ==========================================

        $dimensions = [];

        foreach ($catalog as $key => $config) {

            $rows = [];

            foreach ($groups[$key] as $code => $metrics) {

                $item = $config['items'][$code] ?? [
                    'name' => 'Sin identificar',
                    'color' => '#94a3b8'
                ];

                $value = $metrics['totalInteractions'];

                $percentage = $totalInteractions > 0
                    ? round(
                        ($value / $totalInteractions) * 100,
                        2
                    )
                    : 0;

                $rows[] = [
                    'code' => $code,
                    'name' => $item['name'],
                    'color' => $item['color'],
                    'percentage' => $percentage,
                    'totalInteractions' => $value,
                    'totalEvents' => $metrics['totalEvents']
                ];
            }

            usort($rows, function ($a, $b) {

                return $b['totalInteractions']
                    <=> $a['totalInteractions'];
            });

            $series = array_map(function ($item) {

                return [
                    'name' => $item['name'],
                    'y' => $item['totalInteractions'],
                    'color' => $item['color'],
                    'percentage' => $item['percentage']
                ];

            }, $rows);

            $dimensions[$key] = [

                'key' => $key,

                'title' => $config['title'],

                'icon' => $config['icon'],

                'total' => $totalInteractions,

                'chart' => [
                    'type' => $key === 'device'
                        ? 'pie'
                        : 'bar',

                    'series' => [
                        [
                            'name' => 'Interacciones',
                            'data' => $series
                        ]
                    ],

                    'rows' => $rows
                ]
            ];
        }

        return [

            'key' => 'technology_activity',

            'title' => 'Actividad tecnológica',

            'metric' => 'totalInteractions',

            'total' => $totalInteractions,

            'summary' => [

                'totalInteractions' => $totalInteractions,

                'totalEvents' => $totalEvents,

                'botInteractions' => $botInteractions,

                'nonBotInteractions' =>
                    $totalInteractions - $botInteractions,

                'botPercentage' => $totalInteractions > 0
                    ? round(
                        ($botInteractions / $totalInteractions) * 100,
                        2
                    )
                    : 0
            ],

            'dimensions' => $dimensions
        ];
    }
    public static function getTechnologyCatalog(): array
    {
        return [

            'device' => [
                'title' => 'Dispositivos',
                'icon' => 'bi-phone',
                'items' => [
                    'mobile' => [
                        'name' => 'Móvil',
                        'color' => '#2454d6'
                    ],
                    'desktop' => [
                        'name' => 'Computador',
                        'color' => '#16a34a'
                    ],
                    'tablet' => [
                        'name' => 'Tablet',
                        'color' => '#f59e0b'
                    ],
                    'tv' => [
                        'name' => 'Smart TV',
                        'color' => '#8b5cf6'
                    ],
                    'bot' => [
                        'name' => 'Bot / Rastreador',
                        'color' => '#dc2626'
                    ]
                ]
            ],

            'operatingSystem' => [
                'title' => 'Sistemas operativos',
                'icon' => 'bi-pc-display',
                'items' => [
                    'android' => [
                        'name' => 'Android',
                        'color' => '#16a34a'
                    ],
                    'ios' => [
                        'name' => 'iOS / iPadOS',
                        'color' => '#64748b'
                    ],
                    'windows' => [
                        'name' => 'Windows',
                        'color' => '#2454d6'
                    ],
                    'macos' => [
                        'name' => 'macOS',
                        'color' => '#8b5cf6'
                    ],
                    'linux' => [
                        'name' => 'Linux',
                        'color' => '#f59e0b'
                    ],
                    'chromeos' => [
                        'name' => 'Chrome OS',
                        'color' => '#0891b2'
                    ],
                    'windows_phone' => [
                        'name' => 'Windows Phone',
                        'color' => '#2563eb'
                    ]
                ]
            ],

            'browser' => [
                'title' => 'Navegadores',
                'icon' => 'bi-globe',
                'items' => [
                    'chrome' => [
                        'name' => 'Chrome / Chromium',
                        'color' => '#2454d6'
                    ],
                    'safari' => [
                        'name' => 'Safari',
                        'color' => '#0ea5e9'
                    ],
                    'edge' => [
                        'name' => 'Microsoft Edge',
                        'color' => '#16a34a'
                    ],
                    'firefox' => [
                        'name' => 'Firefox',
                        'color' => '#f97316'
                    ],
                    'opera' => [
                        'name' => 'Opera',
                        'color' => '#dc2626'
                    ],
                    'samsung' => [
                        'name' => 'Samsung Internet',
                        'color' => '#8b5cf6'
                    ],
                    'huawei' => [
                        'name' => 'Huawei Browser',
                        'color' => '#be123c'
                    ],
                    'internet_explorer' => [
                        'name' => 'Internet Explorer',
                        'color' => '#0891b2'
                    ]
                ]
            ],

            'environment' => [
                'title' => 'Entorno de navegación',
                'icon' => 'bi-window-stack',
                'items' => [
                    'browser' => [
                        'name' => 'Navegador convencional',
                        'color' => '#2454d6'
                    ],
                    'facebook' => [
                        'name' => 'Facebook',
                        'color' => '#1877f2'
                    ],
                    'instagram' => [
                        'name' => 'Instagram',
                        'color' => '#e1306c'
                    ],
                    'whatsapp' => [
                        'name' => 'WhatsApp',
                        'color' => '#25d366'
                    ],
                    'tiktok' => [
                        'name' => 'TikTok',
                        'color' => '#111827'
                    ],
                    'telegram' => [
                        'name' => 'Telegram',
                        'color' => '#229ed9'
                    ],
                    'webview' => [
                        'name' => 'WebView',
                        'color' => '#8b5cf6'
                    ],
                    'bot' => [
                        'name' => 'Bot / Rastreador',
                        'color' => '#dc2626'
                    ]
                ]
            ]
        ];
    }
    /**
     * Classifies a user agent by device, operating system,
     * browser and navigation environment.
     */
    public static function parseUserAgent(
        ?string $userAgent
    ): array {

        $agent = strtolower(trim($userAgent ?? ''));

        $result = [
            'device' => 'unknown',
            'operatingSystem' => 'unknown',
            'browser' => 'unknown',
            'environment' => 'unknown'
        ];

        if (
            empty($agent) ||
            in_array($agent, [
                'unknown',
                'device_agent',
                'undefined',
                'null'
            ], true)
        ) {
            return $result;
        }

        // ==========================================
        // AUTOMATED TRAFFIC
        // ==========================================

        if (preg_match(
            '/bot|crawler|spider|slurp|headlesschrome|'
            . 'facebookexternalhit|preview|curl\/|'
            . 'wget\/|python-requests|'
            . 'googleother|mediapartners-google/i',
            $agent
        )) {

            return [
                'device' => 'bot',
                'operatingSystem' => 'unknown',
                'browser' => 'unknown',
                'environment' => 'bot'
            ];
        }

        // ==========================================
        // DEVICE TYPE
        // ==========================================

        if (
            str_contains($agent, 'ipad') ||
            str_contains($agent, 'tablet') ||
            str_contains($agent, 'kindle') ||
            str_contains($agent, 'silk/') ||
            (
                str_contains($agent, 'android') &&
                !str_contains($agent, 'mobile')
            )
        ) {

            $result['device'] = 'tablet';

        } elseif (preg_match(
            '/smart-tv|smarttv|hbbtv|googletv|tizen.+tv/',
            $agent
        )) {

            $result['device'] = 'tv';

        } elseif (preg_match(
            '/mobile|iphone|ipod|android|windows phone/',
            $agent
        )) {

            $result['device'] = 'mobile';

        } elseif (preg_match(
            '/windows nt|macintosh|linux|cros/',
            $agent
        )) {

            $result['device'] = 'desktop';
        }

        // ==========================================
        // OPERATING SYSTEM
        // ==========================================

        if (str_contains($agent, 'windows phone')) {

            $result['operatingSystem'] = 'windows_phone';

        } elseif (str_contains($agent, 'android')) {

            $result['operatingSystem'] = 'android';

        } elseif (preg_match('/iphone|ipad|ipod/', $agent)) {

            $result['operatingSystem'] = 'ios';

        } elseif (str_contains($agent, 'windows')) {

            $result['operatingSystem'] = 'windows';

        } elseif (str_contains($agent, 'cros')) {

            $result['operatingSystem'] = 'chromeos';

        } elseif (preg_match('/macintosh|mac os x/', $agent)) {

            $result['operatingSystem'] = 'macos';

        } elseif (str_contains($agent, 'linux')) {

            $result['operatingSystem'] = 'linux';
        }

        // ==========================================
        // BROWSER
        // ==========================================

        if (preg_match('/edg\/|edga\/|edgios\/|edge\//', $agent)) {

            $result['browser'] = 'edge';

        } elseif (preg_match('/opr\/|opera|opios/', $agent)) {

            $result['browser'] = 'opera';

        } elseif (str_contains($agent, 'samsungbrowser')) {

            $result['browser'] = 'samsung';

        } elseif (str_contains($agent, 'huaweiBrowser'.'')) {

            $result['browser'] = 'huawei';

        } elseif (preg_match('/firefox|fxios/', $agent)) {

            $result['browser'] = 'firefox';

        } elseif (preg_match('/msie|trident/', $agent)) {

            $result['browser'] = 'internet_explorer';

        } elseif (preg_match('/chrome|crios|chromium/', $agent)) {

            $result['browser'] = 'chrome';

        } elseif (str_contains($agent, 'safari')) {

            $result['browser'] = 'safari';
        }

        // ==========================================
        // NAVIGATION ENVIRONMENT
        // ==========================================

        if (str_contains($agent, 'instagram')) {

            $result['environment'] = 'instagram';

        } elseif (preg_match('/fban|fbav|fb_iab|fb4a/', $agent)) {

            $result['environment'] = 'facebook';

        } elseif (str_contains($agent, 'whatsapp')) {

            $result['environment'] = 'whatsapp';

        } elseif (preg_match('/tiktok|musical_ly|bytedance/', $agent)) {

            $result['environment'] = 'tiktok';

        } elseif (str_contains($agent, 'telegram')) {

            $result['environment'] = 'telegram';

        } elseif (preg_match('/; wv\)|webview/', $agent)) {

            $result['environment'] = 'webview';

        } elseif ($result['browser'] !== 'unknown') {

            $result['environment'] = 'browser';
        }

        return $result;
    }
    public static function getGeographicCatalog(): array
    {
        return [
            'country' => [
                'column' => 'ts.country',
                'name' => 'Países',
                'icon' => 'bi-globe',
                'color' => '#2454d6'
            ],
            'region' => [
                'column' => 'ts.region',
                'name' => 'Provincias / regiones',
                'icon' => 'bi-map',
                'color' => '#16a34a'
            ],
            'city' => [
                'column' => 'ts.city',
                'name' => 'Ciudades',
                'icon' => 'bi-buildings',
                'color' => '#8b5cf6'
            ]
        ];
    }
    public static function getGeographicExpression(
        string $column
    ): string
    {
        $allowedColumns = [
            'ts.country',
            'ts.region',
            'ts.city'
        ];

        if (!in_array($column, $allowedColumns, true)) {
            throw new \InvalidArgumentException(
                'Invalid geographic column.'
            );
        }

        return "
        CASE
            WHEN {$column} IS NULL
                OR UPPER(TRIM({$column})) IN (
                    '',
                    'NONE',
                    'NULL',
                    'UNKNOWN',
                    'N/A'
                )
            THEN 'unknown'
            ELSE TRIM({$column})
        END
    ";
    }
    public static function getGeographicReport(
        array $filters = [],
        array $scope = []
    ): array
    {
        $query = self::getBaseQuery();

        self::applyReportFilters(
            $query,
            $filters,
            $scope
        );

        $countryExpression =
            self::getGeographicExpression('ts.country');

        $regionExpression =
            self::getGeographicExpression('ts.region');

        $cityExpression =
            self::getGeographicExpression('ts.city');

        // ==========================================
        // SUMMARY
        // ==========================================

        $summary = (clone $query)
            ->selectRaw("
            COUNT(DISTINCT
                NULLIF({$countryExpression}, 'unknown')
            ) AS total_countries,

            COUNT(DISTINCT
                CASE
                    WHEN {$regionExpression} <> 'unknown'
                    THEN CONCAT(
                        {$countryExpression},
                        '|',
                        {$regionExpression}
                    )
                END
            ) AS total_regions,

            COUNT(DISTINCT
                CASE
                    WHEN {$cityExpression} <> 'unknown'
                    THEN CONCAT(
                        {$countryExpression},
                        '|',
                        {$regionExpression},
                        '|',
                        {$cityExpression}
                    )
                END
            ) AS total_cities,

            COALESCE(SUM(te.count), 0)
                AS total_interactions,

            COALESCE(SUM(
                CASE
                    WHEN {$countryExpression} <> 'unknown'
                    THEN te.count
                    ELSE 0
                END
            ), 0) AS located_interactions,

            COALESCE(SUM(
                CASE
                    WHEN ts.latitude IS NOT NULL
                        AND ts.longitude IS NOT NULL
                        AND ts.latitude BETWEEN -90 AND 90
                        AND ts.longitude BETWEEN -180 AND 180
                        AND NOT (
                            ts.latitude = 0
                            AND ts.longitude = 0
                        )
                    THEN te.count
                    ELSE 0
                END
            ), 0) AS coordinate_interactions
        ")
            ->first();

        // ==========================================
        // COUNTRIES
        // ==========================================

        // ==========================================
// COUNTRIES
// ==========================================

        $countries = (clone $query)
            ->selectRaw("
        {$countryExpression} AS country_name
    ")
            ->selectRaw(
                self::getMetricsExpression()
            )
            ->groupByRaw('1')
            ->orderByDesc('total_interactions')
            ->get();

// ==========================================
// REGIONS
// ==========================================

        $regions = (clone $query)
            ->selectRaw("
        {$countryExpression} AS country_name,
        {$regionExpression} AS region_name
    ")
            ->selectRaw(
                self::getMetricsExpression()
            )
            ->groupByRaw('1, 2')
            ->orderByDesc('total_interactions')
            ->get();

// ==========================================
// CITIES
// ==========================================

        $cities = (clone $query)
            ->selectRaw("
        {$countryExpression} AS country_name,
        {$regionExpression} AS region_name,
        {$cityExpression} AS city_name
    ")
            ->selectRaw(
                self::getMetricsExpression()
            )
            ->groupByRaw('1, 2, 3')
            ->orderByDesc('total_interactions')
            ->get();

        return self::mapGeographicReport([
            'summary' => $summary,
            'countries' => $countries,
            'regions' => $regions,
            'cities' => $cities
        ]);
    }
    public static function mapGeographicRows(
        $data,
        string $level,
        int $totalInteractions
    ): array
    {
        $rows = [];

        foreach ($data as $item) {

            $country = $item->country_name ?? null;
            $region = $item->region_name ?? null;
            $city = $item->city_name ?? null;

            $value = match ($level) {
                'country' => $country,
                'region' => $region,
                'city' => $city,
                default => 'unknown'
            };

            $isUnknown =
                !$value || $value === 'unknown';

            $name = $isUnknown
                ? 'Sin identificar'
                : $value;

            $parts = match ($level) {
                'country' => [$country],
                'region' => [$region, $country],
                'city' => [$city, $region, $country],
                default => []
            };

            $parts = array_filter(
                $parts,
                fn ($part) =>
                    $part && $part !== 'unknown'
            );

            $label = $isUnknown
                ? 'Sin identificar' . (
                count($parts)
                    ? ' · ' . implode(', ', $parts)
                    : ''
                )
                : implode(', ', $parts);

            $metrics = self::mapMetrics($item);

            $interactions =
                $metrics['totalInteractions'];

            $percentage = $totalInteractions > 0
                ? round(
                    ($interactions / $totalInteractions) * 100,
                    2
                )
                : 0;

            $rows[] = array_merge([
                'key' => json_encode([
                    $country,
                    $region,
                    $city
                ]),
                'name' => $name,
                'label' => $label,
                'country' => $country,
                'region' => $region,
                'city' => $city,
                'isUnknown' => $isUnknown,
                'percentage' => $percentage
            ], $metrics);
        }

        return $rows;
    }
    public static function mapGeographicReport(
        array $data
    ): array
    {
        $summary = $data['summary'];

        $totalInteractions =
            (int) ($summary->total_interactions ?? 0);

        $locatedInteractions =
            (int) ($summary->located_interactions ?? 0);

        $coordinateInteractions =
            (int) ($summary->coordinate_interactions ?? 0);

        $countries = self::mapGeographicRows(
            $data['countries'],
            'country',
            $totalInteractions
        );

        $regions = self::mapGeographicRows(
            $data['regions'],
            'region',
            $totalInteractions
        );

        $cities = self::mapGeographicRows(
            $data['cities'],
            'city',
            $totalInteractions
        );

        return [
            'key' => 'geographic_activity',

            'title' => 'Distribución geográfica',

            'description' =>
                'Procedencia geográfica de las interacciones.',

            'metric' => 'totalInteractions',

            'total' => $totalInteractions,

            'summary' => [
                'totalCountries' =>
                    (int) ($summary->total_countries ?? 0),

                'totalRegions' =>
                    (int) ($summary->total_regions ?? 0),

                'totalCities' =>
                    (int) ($summary->total_cities ?? 0),

                'totalInteractions' =>
                    $totalInteractions,

                'locatedInteractions' =>
                    $locatedInteractions,

                'unknownInteractions' =>
                    $totalInteractions - $locatedInteractions,

                'coordinateInteractions' =>
                    $coordinateInteractions,

                'coveragePercentage' =>
                    $totalInteractions > 0
                        ? round(
                        ($locatedInteractions /
                            $totalInteractions) * 100,
                        2
                    )
                        : 0
            ],

            'catalog' => self::getGeographicCatalog(),

            'defaultLevel' => 'country',

            'levels' => [
                'country' => [
                    'rows' => $countries
                ],
                'region' => [
                    'rows' => $regions
                ],
                'city' => [
                    'rows' => $cities
                ]
            ]
        ];
    }
    public static function getBehaviorCatalog(): array
    {
        return [
            'actions' => [
                'column' => 'te.action_name',
                'name' => 'Acciones realizadas',
                'icon' => 'bi-cursor',
                'color' => '#2454d6'
            ],
            'pages' => [
                'column' => 'te.url',
                'name' => 'URLs de eventos',
                'icon' => 'bi-file-earmark',
                'color' => '#16a34a'
            ],
            'referrers' => [
                'column' => 'ts.referer_url',
                'name' => 'URLs de procedencia',
                'icon' => 'bi-box-arrow-in-right',
                'color' => '#8b5cf6'
            ],
            'sections' => [
                'column' => 'te.section',
                'name' => 'Secciones visitadas',
                'icon' => 'bi-grid',
                'color' => '#0891b2'
            ],
            'types' => [
                'column' => 'ct.code',
                'name' => 'Tipos de interacción',
                'icon' => 'bi-lightning',
                'color' => '#f59e0b'
            ]
        ];
    }
    public static function getBehaviorReport(
        array $filters = [],
        array $scope = []
    ): array
    {
        $query = self::getBaseQuery();

        self::applyReportFilters(
            $query,
            $filters,
            $scope
        );

        $query->leftJoin(
            'tracking_click_types as ct',
            'ct.id',
            '=',
            'te.click_type_id'
        );

        $catalog = self::getBehaviorCatalog();

        $totalInteractions = (int) (clone $query)
            ->sum('te.count');

        $levels = [];

        foreach ($catalog as $key => $config) {

            $column = $config['column'];

            $expression = "
            CASE
                WHEN {$column} IS NULL
                    OR LOWER(TRIM({$column})) IN (
                        '',
                        'none',
                        'null',
                        'unknown',
                        'not-referral',
                        'internal'
                    )
                THEN 'unknown'
                ELSE TRIM({$column})
            END
        ";

            $data = (clone $query)
                ->selectRaw(
                    "{$expression} AS behavior_value"
                )
                ->selectRaw(
                    self::getMetricsExpression()
                )
                ->groupByRaw('1')
                ->orderByDesc('total_interactions')
                ->get();

            $levels[$key] = self::mapBehaviorRows(
                $data,
                $config,
                $totalInteractions
            );
        }

        return [
            'key' => 'behavior_activity',

            'title' => 'Comportamiento y navegación',

            'description' =>
                'Acciones, páginas y procedencia del tráfico.',

            'metric' => 'totalInteractions',

            'total' => $totalInteractions,

            'defaultLevel' => 'actions',

            'catalog' => $catalog,

            'levels' => $levels
        ];
    }
    public static function mapBehaviorRows(
        $data,
        array $config,
        int $totalInteractions
    ): array
    {
        $rows = [];

        foreach ($data as $item) {

            $metrics = self::mapMetrics($item);

            $value = $item->behavior_value;

            $isUnknown = $value === 'unknown';

            $interactions =
                $metrics['totalInteractions'];

            $percentage = $totalInteractions > 0
                ? round(
                    ($interactions / $totalInteractions) * 100,
                    2
                )
                : 0;

            $rows[] = array_merge([

                'key' => $value,

                'name' => $isUnknown
                    ? 'Sin identificar'
                    : $value,

                'label' => $isUnknown
                    ? 'Sin identificar'
                    : $value,

                'isUnknown' => $isUnknown,

                'color' => $isUnknown
                    ? '#94a3b8'
                    : $config['color'],

                'percentage' => $percentage

            ], $metrics);
        }

        return [
            'totalItems' => count($rows),

            'totalIdentified' => count(
                array_filter(
                    $rows,
                    fn ($item) => !$item['isUnknown']
                )
            ),

            'rows' => $rows
        ];
    }
    /**
     * Returns the business filter configuration.
     *
     * Supports global administration and
     * business-specific authorization scopes.
     */
    public static function getBusinessFilters(
        array $scope = []
    ): array {

        $hasBusinessScope = array_key_exists(
            'business_id',
            $scope
        );

        $businessId = $hasBusinessScope
            ? (int) $scope['business_id']
            : null;

        $query = DB::table('business as b')
            ->select([
                'b.id',
                'b.title',
                'b.source',
                'b.status'
            ]);

        // ==========================================
        // BUSINESS AUTHORIZATION SCOPE
        // ==========================================

        if ($hasBusinessScope) {

            $query->where(
                'b.id',
                $businessId
            );
        }

        // ==========================================
        // AVAILABLE BUSINESSES
        // ==========================================

        $businesses = $query
            ->orderBy('b.title', 'asc')
            ->get()
            ->map(function ($item) {

                return [

                    'value' => (string) $item->id,

                    'label' => $item->title
                        ?: 'Empresa #' . $item->id,

                    'source' => $item->source,

                    'status' => $item->status,

                    'isPlatform' =>
                        (int) $item->id === 1

                ];

            })
            ->values()
            ->all();

        // ==========================================
        // FILTER CONFIGURATION
        // ==========================================

        return [

            'key' => self::DIMENSION_BUSINESS,

            'enabled' => true,

            'label' => 'Empresa o establecimiento',

            'icon' => 'bi-shop',

            'placeholder' => 'Buscar empresa...',

            'description' =>
                'Consulta las estadísticas de una empresa específica.',

            'allowAll' => !$hasBusinessScope,

            'allowClear' => !$hasBusinessScope,

            'locked' => $hasBusinessScope,

            'defaults' => [

                'businessId' => $businessId

            ],

            'options' => $businesses

        ];
    }
}
?>
