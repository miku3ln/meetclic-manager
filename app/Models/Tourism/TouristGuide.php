<?php

namespace App\Models\Tourism;

use App\Models\ModelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\Rule;
use DateTimeImmutable;

class TouristGuide extends ModelManager
{
    use SoftDeletes;

    // ==========================================
    // CONSTANTS
    // ==========================================

    const STATE_PENDING = 'PENDING';
    const STATE_ACTIVE = 'ACTIVE';
    const STATE_INACTIVE = 'INACTIVE';
    const STATE_SUSPENDED = 'SUSPENDED';

    const VALIDITY_FIXED = 'FIXED';
    const VALIDITY_NO_EXPIRY = 'NO_EXPIRY';
    const VALIDITY_UNKNOWN = 'UNKNOWN';

    const EXPIRATION_VALID = 'VALID';
    const EXPIRATION_EXPIRED = 'EXPIRED';
    const EXPIRATION_EXPIRING_SOON = 'EXPIRING_SOON';
    const EXPIRATION_NOT_YET_VALID = 'NOT_YET_VALID';

    // ==========================================
    // TABLE CONFIGURATION
    // ==========================================

    protected $table = 'tourist_guide';

    protected $fillable = [
        'customer_by_profile_id',
        'professional_description',
        'years_experience',
        'languages',
        'specialties',
        'service_city_ids',
        'can_travel',
        'show_phone',
        'show_whatsapp',
        'show_social_networks',
        'status'
    ];

    protected $casts = [
        'customer_by_profile_id' => 'integer',
        'years_experience' => 'integer',
        'languages' => 'array',
        'specialties' => 'array',
        'service_city_ids' => 'array',
        'can_travel' => 'boolean',
        'show_phone' => 'boolean',
        'show_whatsapp' => 'boolean',
        'show_social_networks' => 'boolean'
    ];

    public $timestamps = true;

    protected $field_main = 'id';

    // ==========================================
    // ATTRIBUTES DATA
    // ==========================================

    protected $attributesData = [

        [
            'column' => 'customer_by_profile_id',
            'type' => 'integer',
            'defaultValue' => '',
            'required' => 'true'
        ],

        [
            'column' => 'professional_description',
            'type' => 'string',
            'defaultValue' => '',
            'required' => 'false'
        ],

        [
            'column' => 'years_experience',
            'type' => 'integer',
            'defaultValue' => 0,
            'required' => 'true'
        ],

        [
            'column' => 'languages',
            'type' => 'array',
            'defaultValue' => [],
            'required' => 'false'
        ],

        [
            'column' => 'specialties',
            'type' => 'array',
            'defaultValue' => [],
            'required' => 'false'
        ],

        [
            'column' => 'service_city_ids',
            'type' => 'array',
            'defaultValue' => [],
            'required' => 'false'
        ],

        [
            'column' => 'can_travel',
            'type' => 'integer',
            'defaultValue' => 0,
            'required' => 'true'
        ],

        [
            'column' => 'show_phone',
            'type' => 'integer',
            'defaultValue' => 0,
            'required' => 'true'
        ],

        [
            'column' => 'show_whatsapp',
            'type' => 'integer',
            'defaultValue' => 0,
            'required' => 'true'
        ],

        [
            'column' => 'show_social_networks',
            'type' => 'integer',
            'defaultValue' => 0,
            'required' => 'true'
        ],

        [
            'column' => 'status',
            'type' => 'string',
            'defaultValue' => self::STATE_PENDING,
            'required' => 'true'
        ]
    ];

    // ==========================================
    // VALIDATION RULES
    // ==========================================

    public static function getRulesModel(
        ?int $id = null
    ): array {

        $unique = Rule::unique(
            'tourist_guide',
            'customer_by_profile_id'
        );

        if ($id !== null) {
            $unique->ignore($id, 'id');
        }

        return [

            'customer_by_profile_id' => [
                'required',
                'integer',
                'exists:customer_by_profile,id',
                $unique
            ],

            'professional_description' => [
                'nullable',
                'string',
                'max:5000'
            ],

            'years_experience' => [
                'required',
                'integer',
                'min:0',
                'max:65535'
            ],

            'languages' => [
                'nullable',
                'array'
            ],

            'languages.*' => [
                'string',
                'max:50'
            ],

            'specialties' => [
                'nullable',
                'array'
            ],

            'specialties.*' => [
                'string',
                'max:50'
            ],

            'service_city_ids' => [
                'nullable',
                'array'
            ],

            'service_city_ids.*' => [
                'integer',
                'distinct',
                'exists:cities,id'
            ],

            'can_travel' => [
                'required',
                'boolean'
            ],

            'show_phone' => [
                'required',
                'boolean'
            ],

            'show_whatsapp' => [
                'required',
                'boolean'
            ],

            'show_social_networks' => [
                'required',
                'boolean'
            ],

            'status' => [
                'required',
                Rule::in([
                    self::STATE_PENDING,
                    self::STATE_ACTIVE,
                    self::STATE_INACTIVE,
                    self::STATE_SUSPENDED
                ])
            ]

        ];
    }

    // ==========================================
    // GET DATA
    // ==========================================

    public static function getData(
        array $params = []
    ): array {

        $userId = filter_var(
            $params['user_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($userId === false) {

            return self::getEmptyData();
        }

        return self::getDataByUserId($userId);
    }

    // ==========================================
    // GET DATA BY GUIDE ID
    // INTERNAL MODEL LOOKUP
    // ==========================================

    public static function getDataById(int $id)
    {
        return self::query()->find($id);
    }

    // ==========================================
    // PUBLIC TOURISM PROFILE
    // ==========================================

    public static function getDataByUserId(
        int $userId
    ): array {

        return self::buildUserTourismData(
            $userId,
            false
        );
    }

    // ==========================================
    // AUTHENTICATED USER TOURISM PROFILE
    // ==========================================

    public static function getMyData(): array
    {
        if (!Auth::check()) {

            throw new AuthenticationException();
        }

        return self::buildUserTourismData(
            (int) Auth::id(),
            true
        );
    }

    // ==========================================
    // EMPTY RESPONSE
    // ==========================================

    private static function getEmptyData(): array
    {
        return [

            'is_tourist_guide' => false,

            'profile' => null,

            'certifications' => [],

            'routes' => [],

            'summary' => [
                'total_certifications' => 0,
                'total_routes' => 0,
                'valid_certifications' => 0,
                'expired_certifications' => 0,
                'expiring_certifications' => 0
            ]

        ];
    }

    // ==========================================
    // USER TOURISM DATA
    // ==========================================

    private static function buildUserTourismData(
        int $userId,
        bool $management = false
    ): array {

        $query = DB::table('tourist_guide as tg')

            ->join(
                'customer_by_profile as cbp',
                'cbp.id',
                '=',
                'tg.customer_by_profile_id'
            )

            ->join(
                'users as u',
                'u.id',
                '=',
                'cbp.user_id'
            )

            ->where('cbp.user_id', $userId)

            ->whereNull('tg.deleted_at');

        // ======================================
        // PUBLIC PROFILE RESTRICTIONS
        // ======================================

        if (!$management) {

            $query
                ->where('tg.status', self::STATE_ACTIVE)
                ->where('u.status', self::STATE_ACTIVE);
        }

        $profiles = $query

            ->select([
                'tg.*',
                'cbp.user_id'
            ])

            ->limit(2)
            ->get();

        // AVOID AMBIGUOUS PROFESSIONAL PROFILES

        if ($profiles->count() !== 1) {

            return self::getEmptyData();
        }

        $guide = $profiles->first();

        $guideId = (int) $guide->id;
        // ======================================
        // PROFESSIONAL PROFILE
        // ======================================

        $profile = [

            'tourist_guide_id' => $guideId,

            'user_id' => (int) $guide->user_id,

            'professional_description' =>
                $guide->professional_description ?? '',

            'years_experience' =>
                (int) $guide->years_experience,

            'languages' =>
                self::normalizeArray($guide->languages),

            'specialties' =>
                self::normalizeArray($guide->specialties),

            'service_city_ids' =>
                self::normalizeArray($guide->service_city_ids),

            'can_travel' =>
                (bool) $guide->can_travel,

            'status' =>
                $guide->status

        ];

        if ($management) {

            $profile['customer_by_profile_id'] =
                (int) $guide->customer_by_profile_id;

            $profile['show_phone'] =
                (bool) $guide->show_phone;

            $profile['show_whatsapp'] =
                (bool) $guide->show_whatsapp;

            $profile['show_social_networks'] =
                (bool) $guide->show_social_networks;
        }

        // ======================================
        // CERTIFICATIONS
        // ======================================

        $certifications = self::getCertificationsByGuideId(
            $guideId,
            $management
        );

        // ======================================
        // ASSIGNED ROUTES
        // ======================================

        $routes = self::getRoutesByGuideId(
            $guideId,
            $management
        );

        // ======================================
        // SUMMARY
        // ======================================

        $valid = 0;
        $expired = 0;
        $expiring = 0;

        foreach ($certifications as $certification) {

            switch ($certification['expiration_status']) {

                case self::EXPIRATION_VALID:
                case self::VALIDITY_NO_EXPIRY:
                    $valid++;
                    break;

                case self::EXPIRATION_EXPIRED:
                    $expired++;
                    break;

                case self::EXPIRATION_EXPIRING_SOON:
                    $valid++;
                    $expiring++;
                    break;
            }
        }

        return [

            'is_tourist_guide' => true,

            'profile' => $profile,

            'certifications' => $certifications,

            'routes' => $routes,

            'summary' => [
                'total_certifications' =>
                    count($certifications),

                'total_routes' =>
                    count($routes),

                'valid_certifications' => $valid,

                'expired_certifications' => $expired,

                'expiring_certifications' => $expiring
            ]

        ];
    }

    // ==========================================
    // TOURIST GUIDE CERTIFICATIONS
    // ==========================================

    private static function getCertificationsByGuideId(
        int $guideId,
        bool $management = false
    ): array {

        $query = DB::table('tourist_guide_certification as tgc')

            ->join(
                'tourist_guide_certification_type as tgct',
                'tgct.id',
                '=',
                'tgc.tourist_guide_certification_type_id'
            )

            ->leftJoin(
                'tourist_guide_modality as tgm',
                'tgm.code',
                '=',
                'tgc.modality_code'
            )

            ->where('tgc.tourist_guide_id', $guideId)

            ->whereNull('tgc.deleted_at');

        // ======================================
        // PUBLIC CERTIFICATION RESTRICTIONS
        // ======================================

        if (!$management) {
            $query

                ->where('tgc.status', self::STATE_ACTIVE)

                ->where('tgct.state', self::STATE_ACTIVE)

                ->whereIn('tgc.verification_status', [
                    'PENDING',
                    'VERIFIED'
                ])

               // ->whereNotNull('tgc.document_src')

                ->where(function ($q) {

                    $q->whereNull('tgc.modality_code')

                        ->orWhere(
                            'tgm.state',
                            self::STATE_ACTIVE
                        );
                });
        }

        $rows = $query

            ->select([
                'tgc.*',

                'tgct.code as certification_type_code',

                'tgct.value as certification_type_name',

                'tgct.state as certification_type_state',

                'tgm.value as modality_name',

                'tgm.state as modality_state'
            ])

            ->orderBy('tgct.id', 'asc')
            ->orderBy('tgm.value', 'asc')
            ->orderBy('tgc.id', 'asc')

            ->get();
        $result = [];

        foreach ($rows as $row) {

            $expiration = self::getExpirationData(
                $row->validity_type,
                $row->valid_from,
                $row->expires_on
            );

            $scopeDetails = self::normalizeArray(
                $row->scope_details
            );

            $isDemo =

                str_starts_with(
                    (string) $row->certification_number,
                    'DEMO-U'
                )

                || str_starts_with(
                    (string) $row->name,
                    '[DEMO]'
                )

                || in_array(
                    $scopeDetails['demo'] ?? false,
                    [true, 1, '1', 'true'],
                    true
                );
            $documentSrc = trim(
                (string) ($row->document_src ?? '')
            );

            $hasDocument =

                $documentSrc !== ''

                && !in_array(
                    strtolower($documentSrc),
                    ['nothing', 'null', 'undefined'],
                    true
                );

            // ==================================
            // HIDE DEMO AND NONCURRENT DOCUMENTS
            // FROM PUBLIC PROFILE
            // ==================================

            if (!$management) {


                if (!in_array(
                    $expiration['expiration_status'],
                    [
                        self::EXPIRATION_VALID,
                        self::EXPIRATION_EXPIRING_SOON,
                        self::VALIDITY_NO_EXPIRY
                    ],
                    true
                )) {
                    continue;
                }
            }

            // ==================================
            // PUBLIC CERTIFICATION DATA
            // ==================================

            $item = [

                'id' => (int) $row->id,

                'certification_type_id' =>
                    (int) $row->tourist_guide_certification_type_id,

                'certification_type_code' =>
                    $row->certification_type_code,

                'certification_type_name' =>
                    $row->certification_type_name,

                'document_type' =>
                    $row->document_type,

                'classification_code' =>
                    $row->classification_code,

                'modality_code' =>
                    $row->modality_code,

                'modality_name' =>
                    $row->modality_name,

                'name' =>
                    $row->name,

                'issuer' =>
                    $row->issuer,

                'country_code' =>
                    $row->country_code,

                'scope_type' =>
                    $row->scope_type,

                'issued_on' =>
                    $row->issued_on,

                'valid_from' =>
                    $row->valid_from,

                'expires_on' =>
                    $row->expires_on,

                'validity_type' =>
                    $row->validity_type,

                'expiration_status' =>
                    $expiration['expiration_status'],

                'days_remaining' =>
                    $expiration['days_remaining'],

                'verification_status' =>
                    $row->verification_status,

                'status' =>
                    $row->status

            ];

            // ==================================
            // PRIVATE MANAGEMENT INFORMATION
            // ==================================

            if ($management) {

                $item['certification_number'] =
                    $row->certification_number;

                $item['has_document'] =
                    $hasDocument;

                $item['is_demo'] =
                    $isDemo;

                $item['scope_details'] =
                    $scopeDetails;

                $item['authorized_canton_code'] =
                    $row->authorized_canton_code;

                $item['certification_type_state'] =
                    $row->certification_type_state;

                $item['modality_state'] =
                    $row->modality_state;
            }

            $result[] = $item;
        }

        return $result;
    }

    // ==========================================
    // ROUTES ASSIGNED TO TOURIST GUIDE
    // ==========================================

    private static function getRoutesByGuideId(
        int $guideId,
        bool $management = false
    ): array {

        $query = DB::table(
            'routes_map_by_tourist_guide as rmg'
        )

            ->join(
                'routes_map as rm',
                'rm.id',
                '=',
                'rmg.routes_map_id'
            )

            ->where('rmg.tourist_guide_id', $guideId)

            ->whereNull('rm.deleted_at');

        if (!$management) {

            $query

                ->where('rmg.status', self::STATE_ACTIVE)

                ->where('rm.status', self::STATE_ACTIVE);
        }

        $rows = $query

            ->select([
                'rmg.id as assignment_id',
                'rmg.status as assignment_status',
                'rm.id as routes_map_id',
                'rm.name',
                'rm.src',
                'rm.status as route_status'
            ])

            ->orderBy('rm.name', 'asc')

            ->get();

        $resourcePathServer = env('APP_IS_SERVER')
            ? 'public/'
            : '';

        $result = [];

        foreach ($rows as $row) {

            $src = trim((string) ($row->src ?? ''));

            $srcUrl = null;

            if ($src !== '') {

                $path = ltrim($src, '/');

                $srcUrl = asset(
                    str_starts_with($path, 'public/')
                        ? $path
                        : $resourcePathServer . $path
                );
            }

            $item = [

                'id' => (int) $row->routes_map_id,

                'routes_map_id' =>
                    (int) $row->routes_map_id,

                'name' => $row->name,

                'src' => $srcUrl

            ];

            if ($management) {

                $item['assignment_id'] =
                    (int) $row->assignment_id;

                $item['assignment_status'] =
                    $row->assignment_status;

                $item['route_status'] =
                    $row->route_status;
            }

            $result[] = $item;
        }

        return $result;
    }

    // ==========================================
    // CERTIFICATION EXPIRATION
    // ==========================================

    private static function getExpirationData(
        ?string $validityType,
        ?string $validFrom,
        ?string $expiresOn
    ): array {

        $today = now('America/Guayaquil')->toDateString();

        if ($validFrom && $validFrom > $today) {

            return [
                'expiration_status' =>
                    self::EXPIRATION_NOT_YET_VALID,

                'days_remaining' => null
            ];
        }

        if ($validityType === self::VALIDITY_NO_EXPIRY) {

            return [
                'expiration_status' =>
                    self::VALIDITY_NO_EXPIRY,

                'days_remaining' => null
            ];
        }

        if (
            $validityType !== self::VALIDITY_FIXED ||
            !$expiresOn
        ) {

            return [
                'expiration_status' =>
                    self::VALIDITY_UNKNOWN,

                'days_remaining' => null
            ];
        }

        $currentDate = new DateTimeImmutable($today);

        $expirationDate = new DateTimeImmutable($expiresOn);

        $daysRemaining = (int) $currentDate

            ->diff($expirationDate)

            ->format('%r%a');

        if ($daysRemaining < 0) {

            $status = self::EXPIRATION_EXPIRED;

        } elseif ($daysRemaining <= 30) {

            $status = self::EXPIRATION_EXPIRING_SOON;

        } else {

            $status = self::EXPIRATION_VALID;
        }

        return [

            'expiration_status' => $status,

            'days_remaining' => $daysRemaining

        ];
    }

    // ==========================================
    // NORMALIZE JSON DATA
    // ==========================================

    private static function normalizeArray(
        $value
    ): array {

        if (is_array($value)) {

            return $value;
        }

        if (!is_string($value) || trim($value) === '') {

            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded)
            ? $decoded
            : [];
    }
}
