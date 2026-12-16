<?php

namespace App\Models\Rondin;

use App\Models\ModelManager;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class RondinScore extends ModelManager
{
    use SoftDeletes;

    const VISIBILITY_PUBLIC = 'PUBLIC';
    const VISIBILITY_PRIVATE = 'PRIVATE';
    const VISIBILITY_UNLISTED = 'UNLISTED';
    const STATE_DRAFT = 'DRAFT';
    const STATE_PUBLISHED = 'PUBLISHED';
    const STATE_INACTIVE = 'INACTIVE';

    const STEP_VALIDATE_AUTH = 1;
    const STEP_VALIDATE_REQUEST = 2;
    const STEP_VALIDATE_CATALOGS = 3;
    const STEP_VALIDATE_RELATIONS = 4;
    const STEP_BEGIN_TRANSACTION = 5;
    const STEP_SAVE_SCORE = 6;
    const STEP_PREPARE_UPDATE = 7;
    const STEP_SAVE_ACTIONS = 8;
    const STEP_SAVE_REPEATS = 9;
    const STEP_SAVE_IMAGES = 10;
    const STEP_SAVE_MEDIA = 11;
    const STEP_COMMIT_TRANSACTION = 12;
    const STEP_SUCCESS = 13;

    const SCHEMA_VERSION = 1;

    const MAX_IMAGE_SIZE = 2097152;
    const MAX_ACTIONS = 2000;
    const MAX_IMAGES = 20;
    protected $table = 'rondin_score';
    protected $fillable = [
        'uuid',
        'user_id',
        'rondin_instrument_id',
        'rondin_tuning_id',
        'rondin_grouping_id',
        'title',
        'slug',
        'author',
        'description',
        'cover_image',
        'bpm',
        'visibility',
        'status',
        'configuration',
        'schema_version',
        'revision',
        'published_at',
    ];

    public static function getRulesModel(?int $id = null): array
    {
        return [
            'uuid' => ['required', 'uuid', Rule::unique('rondin_score', 'uuid')->ignore($id)],
            'user_id' => ['required', 'integer', 'min:1'],
            'rondin_instrument_id' => ['required', 'integer', 'min:1', 'exists:rondin_instrument,id'],
            'rondin_tuning_id' => ['required', 'integer', 'min:1', 'exists:rondin_tuning,id'],
            'rondin_grouping_id' => ['required', 'integer', 'min:1', 'exists:rondin_grouping,id'],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220'],
            'author' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'bpm' => ['required', 'integer', 'between:30,240'],
            'visibility' => ['required', 'in:PUBLIC,PRIVATE,UNLISTED'],
            'status' => ['required', 'in:DRAFT,PUBLISHED,INACTIVE'],
            'configuration' => ['nullable', 'array'],
            'schema_version' => ['required', 'integer', 'min:1'],
            'revision' => ['required', 'integer', 'min:1'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    protected $attributesData = [
        ['column' => 'uuid', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'user_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'rondin_instrument_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'rondin_tuning_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'rondin_grouping_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'title', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'slug', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'author', 'type' => 'string', 'defaultValue' => null, 'required' => 'false'],
        ['column' => 'description', 'type' => 'string', 'defaultValue' => null, 'required' => 'false'],
        ['column' => 'cover_image', 'type' => 'string', 'defaultValue' => null, 'required' => 'false'],
        ['column' => 'bpm', 'type' => 'integer', 'defaultValue' => '90', 'required' => 'true'],
        ['column' => 'visibility', 'type' => 'string', 'defaultValue' => 'PRIVATE', 'required' => 'true'],
        ['column' => 'status', 'type' => 'string', 'defaultValue' => 'DRAFT', 'required' => 'true'],
        ['column' => 'configuration', 'type' => 'array', 'defaultValue' => null, 'required' => 'false'],
        ['column' => 'schema_version', 'type' => 'integer', 'defaultValue' => '1', 'required' => 'true'],
        ['column' => 'revision', 'type' => 'integer', 'defaultValue' => '1', 'required' => 'true'],
        ['column' => 'published_at', 'type' => 'string', 'defaultValue' => null, 'required' => 'false'],
    ];

    protected $casts = [
        'user_id' => 'integer',
        'rondin_instrument_id' => 'integer',
        'rondin_tuning_id' => 'integer',
        'rondin_grouping_id' => 'integer',
        'bpm' => 'integer',
        'configuration' => 'array',
        'schema_version' => 'integer',
        'revision' => 'integer',
        'published_at' => 'datetime',
    ];

    public $timestamps = true;
    protected $field_main = 'title';

    public function instrument()
    {
        return $this->belongsTo(RondinInstrument::class, 'rondin_instrument_id');
    }

    public function tuning()
    {
        return $this->belongsTo(RondinTuning::class, 'rondin_tuning_id');
    }

    public function grouping()
    {
        return $this->belongsTo(RondinGrouping::class, 'rondin_grouping_id');
    }

    public function actions()
    {
        return $this->hasMany(RondinScoreAction::class, 'rondin_score_id')->orderBy('sort_order')->orderBy('id');
    }

    public function repeats()
    {
        return $this->hasMany(RondinScoreRepeat::class, 'rondin_score_id')->orderBy('sort_order')->orderBy('id');
    }

    public function images()
    {
        return $this->hasMany(RondinScoreImage::class, 'rondin_score_id')->orderBy('z_index')->orderBy('id');
    }

    public function media()
    {
        return $this->hasMany(RondinScoreMedia::class, 'rondin_score_id')->orderBy('sort_order')->orderBy('id');
    }

    // Internal query: authorize the caller before exposing results.
    public static function getData(array $params = [])
    {
        $query = self::query();
        foreach (['user_id', 'status', 'visibility', 'rondin_instrument_id', 'rondin_tuning_id', 'rondin_grouping_id'] as $field) {
            if (isset($params[$field])) $query->where($field, $params[$field]);
        }
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')->orWhere('author', 'like', '%' . $search . '%');
            });
        }
        return $query->orderByDesc('updated_at')->orderByDesc('id')->get();
    }

    public static function getDataById(int $id)
    {
        return self::query()->find($id);
    }

    public static function getDataByUuid(string $uuid)
    {
        return self::query()->where('uuid', $uuid)->first();
    }

    // Call only after authorizing access to this score.
    // $imageUrl receives a RondinScoreImage and returns an authorized URL.
    /**
     * Recupera la configuración completa de una partitura
     * para reconstruir RondinEditor.
     *
     * Incluye:
     * - Configuración del instrumento.
     * - Tonalidad y agrupación.
     * - Acciones musicales.
     * - Repeticiones.
     * - Imágenes.
     * - Recursos multimedia.
     * - Control de errores por steps.
     *
     * @param int $id
     * @param callable $imageUrl
     * @param bool $youtubeAvailable
     * @return array
     */
    public static function getDataConfig(
        int      $id,
        callable $imageUrl,
        bool     $youtubeAvailable = true
    ): array
    {

        $success = false;
        $msj = '';
        $data = [];
        $errors = [];
        $steps = [];

        $step = 0;
        $stepName = 'INITIALIZE';

        $currentTable = null;
        $currentIndex = null;
        $currentId = null;

        $traceId = (string)Str::uuid();

        // ==========================================
        // STEP MANAGER
        // ==========================================

        $setStep = function (
            $value,
            $name,
            $table = null
        ) use (
            &$step,
            &$stepName,
            &$currentTable,
            &$currentIndex,
            &$currentId,
            &$steps
        ) {

            $step = $value;
            $stepName = $name;
            $currentTable = $table;
            $currentIndex = null;
            $currentId = null;

            $steps[] = [
                'step' => $value,
                'name' => $name,
                'table' => $table
            ];
        };

        try {

            // ==========================================
            // STEP 1 - VALIDATE ID
            // ==========================================

            $setStep(
                1,
                'VALIDATE_ID',
                'rondin_score'
            );

            if ($id <= 0) {

                throw new RuntimeException(
                    'El ID de la partitura es inválido.'
                );
            }

            // ==========================================
            // STEP 2 - GET SCORE
            // ==========================================

            $setStep(
                2,
                'GET_SCORE',
                'rondin_score'
            );

            $score = self::query()->find($id);

            if (!$score) {

                throw new RuntimeException(
                    "No existe la partitura con ID {$id}."
                );
            }

            // ==========================================
            // STEP 3 - GET INSTRUMENT
            // ==========================================

            $setStep(
                3,
                'GET_INSTRUMENT',
                'rondin_instrument'
            );

            $score->load('instrument');

            if (!$score->instrument) {

                throw new RuntimeException(
                    'No existe el instrumento relacionado.'
                );
            }

            // ==========================================
            // STEP 4 - GET TUNING
            // ==========================================

            $setStep(
                4,
                'GET_TUNING',
                'rondin_tuning'
            );

            $score->load('tuning');

            if (!$score->tuning) {

                throw new RuntimeException(
                    'No existe la tonalidad relacionada.'
                );
            }

            // ==========================================
            // STEP 5 - GET GROUPING
            // ==========================================

            $setStep(
                5,
                'GET_GROUPING',
                'rondin_grouping'
            );

            $score->load('grouping');

            if (!$score->grouping) {

                throw new RuntimeException(
                    'No existe la agrupación relacionada.'
                );
            }

            // ==========================================
            // STEP 6 - PREPARE CONFIGURATION
            // ==========================================

            $setStep(
                6,
                'PREPARE_CONFIGURATION',
                'rondin_score'
            );

            $snapshot = $score->configuration ?? [];

            if (is_string($snapshot)) {

                $snapshot = json_decode(
                    $snapshot,
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );
            }

            if (!is_array($snapshot)) {

                throw new RuntimeException(
                    'El campo configuration no contiene un objeto válido.'
                );
            }

            // ==========================================
            // STEP 7 - GET ACTIONS
            // ==========================================

            $setStep(
                7,
                'GET_ACTIONS',
                'rondin_score_action'
            );

            $score->load('actions');

            $rows = $score->actions->values();

            $rowsData = [];

            $indices = [];

            foreach ($rows as $index => $row) {

                $currentIndex = $index;
                $currentId = $row->id;

                $indices[$row->id] = $index;

                $rowsData[] = $row->toEditorData();
            }

            // ==========================================
            // STEP 8 - GET REPEATS
            // ==========================================

            $setStep(
                8,
                'GET_REPEATS',
                'rondin_score_repeat'
            );

            $score->load('repeats');

            $repeatsData = [];

            foreach ($score->repeats as $index => $repeat) {

                $currentIndex = $index;
                $currentId = $repeat->id;

                $repeatsData[] = $repeat->toEditorData(
                    $indices
                );
            }

            // ==========================================
            // STEP 9 - GET IMAGES
            // ==========================================

            $setStep(
                9,
                'GET_IMAGES',
                'rondin_score_image'
            );

            $score->load('images');

            $imagesData = [];

            foreach ($score->images as $index => $image) {

                $currentIndex = $index;
                $currentId = $image->id;

                $imagesData[] = $image->toEditorData(
                    $imageUrl
                );
            }

            // ==========================================
            // STEP 10 - GET MEDIA
            // ==========================================

            $setStep(
                10,
                'GET_MEDIA',
                'rondin_score_media'
            );

            $score->load('media');

            $video = $score->media->first(
                fn($item) => $item->provider === 'YOUTUBE' &&
                    $item->type === 'VIDEO'
            );

            $currentId = $video?->id;

            $mediaData = [

                'youtube' => [

                    'available' => $youtubeAvailable,

                    'enabled' =>
                        $video ? (bool)$video->enabled : false,

                    'url' =>
                        $video->url ?? '',

                    'position' =>
                        $video->position ?? 'bottom',

                    'autoplay' =>
                        $video ? (bool)$video->autoplay : false,

                    'allowFullscreen' =>
                        $video
                            ? (bool)$video->allow_fullscreen
                            : true
                ]
            ];

            // ==========================================
            // STEP 11 - BUILD RESPONSE DATA
            // ==========================================

            $setStep(
                11,
                'BUILD_RESPONSE_DATA'
            );

            $data = [

                'id' => (int)$score->id,

                'uuid' => $score->uuid,

                'title' => $score->title,

                'author' => $score->author ?? '',

                'bpm' => (int)$score->bpm,

                'visibility' => $score->visibility,

                'status' => $score->status,

                'revision' => (int)$score->revision,

                'schema_version' =>
                    (int)$score->schema_version,

                // ======================================
                // INSTRUMENT CONFIGURATION
                // ======================================

                'instrumentKey' =>
                    $snapshot['instrumentKey']
                    ?? $score->instrument->key,

                'tuningKey' =>
                    $snapshot['tuningKey']
                    ?? $score->tuning->key,

                'groupingKey' =>
                    $snapshot['groupingKey']
                    ?? $score->grouping->key,

                'totalCells' => (int)(
                    $snapshot['totalCells']
                    ?? $score->instrument->total_cells
                ),

                'cellsPerGroup' => (int)(
                    $snapshot['cellsPerGroup']
                    ?? $score->grouping->cells_per_group
                ),

                'noteMap' => (object)(
                    $snapshot['noteMap'] ?? []
                ),

                // ======================================
                // SCORE CONFIGURATION
                // ======================================

                'rows' => $rowsData,

                'repeats' => $repeatsData,

                'images' => $imagesData,

                'media' => $mediaData
            ];

            // ==========================================
            // STEP 12 - SUCCESS
            // ==========================================

            $setStep(
                12,
                'SUCCESS'
            );

            $success = true;

            $msj = 'Configuración recuperada correctamente.';

        } catch (Throwable $e) {

            // ==========================================
            // ERROR MANAGEMENT
            // ==========================================

            $success = false;

            $data = [];

            $msj = "Error al recuperar la configuración "
                . "en el step {$step}: {$stepName}.";

            $isDatabaseError =
                $e instanceof \Illuminate\Database\QueryException;

            $errorMessage = $isDatabaseError
                ? 'Error ejecutando la consulta a MySQL.'
                : $e->getMessage();

            $errors = [

                'configuration' => [
                    $errorMessage
                ]
            ];


            // ==========================================
            // DEBUG INFORMATION
            // ==========================================

            if (config('app.debug')) {

                $errors['exception'] = [
                    get_class($e)
                ];

                $errors['message'] = [
                    $e->getMessage()
                ];

                $errors['file'] = [
                    $e->getFile()
                ];

                $errors['line'] = [
                    $e->getLine()
                ];

                $errors['code'] = [
                    $e->getCode()
                ];
            }
        }

        // ==========================================
        // FINAL RESPONSE
        // ==========================================
        return [

            'success' => $success,

            'msj' => $msj,

            'data' => $data,

            'errors' => $errors,

            'step' => $step,

            'stepName' => $stepName,

            'currentTable' => $currentTable,

            'currentIndex' => $currentIndex,

            'currentId' => $currentId,

            'steps' => $steps,

            'traceId' => $traceId
        ];
    }

    protected function validatePersistenceCatalogs(
        array $data
    ): array
    {

        $errors = [];

        $instrument = RondinInstrument::query()
            ->where('id', $data['rondin_instrument_id'])
            ->where('status', 'ACTIVE')
            ->first();

        $tuning = RondinTuning::query()
            ->where('id', $data['rondin_tuning_id'])
            ->where('status', 'ACTIVE')
            ->first();

        $grouping = RondinGrouping::query()
            ->where('id', $data['rondin_grouping_id'])
            ->where('status', 'ACTIVE')
            ->first();

        if (!$instrument) {

            $errors['rondin_score.rondin_instrument_id'][] =
                'El instrumento no existe o está inactivo.';
        }

        if (!$tuning) {

            $errors['rondin_score.rondin_tuning_id'][] =
                'La tonalidad no existe o está inactiva.';
        }

        if (!$grouping) {

            $errors['rondin_score.rondin_grouping_id'][] =
                'La agrupación no existe o está inactiva.';
        }

        if (!empty($errors)) {

            throw ValidationException::withMessages(
                $errors
            );
        }

        return [
            'instrument' => $instrument,
            'tuning' => $tuning,
            'grouping' => $grouping
        ];
    }

    protected function validatePersistenceRelations(
        array $actions,
        array $repeats,
        array $catalogs
    ): void
    {

        $errors = [];

        $totalCells = (int)
        $catalogs['instrument']->total_cells;

        $totalActions = count($actions);

        $musicalActions = 0;

        $musicalTypes = [
            'blow',
            'draw',
            'blow-slide',
            'draw-slide'
        ];

        // ==========================================
        // VALIDATE ACTIONS
        // ==========================================

        foreach ($actions as $index => $action) {

            $field = 'rondin_score_action.' . $index;

            $type = $action['type'];

            $cell = (int)$action['cell'];

            $target = $action['target_cell'] ?? null;

            if ((int)$action['sort_order'] !== $index) {

                $errors[$field . '.sort_order'][] =
                    'El orden no coincide con el índice.';
            }

            if (in_array($type, $musicalTypes, true)) {

                $musicalActions++;
            }

            if (
                $cell < 1 ||
                $cell > $totalCells
            ) {

                $errors[$field . '.cell'][] =
                    "La celda debe estar entre 1 y {$totalCells}.";
            }

            // Validar desplazamientos.

            if (in_array($type, [
                'blow-slide',
                'draw-slide'
            ], true)) {

                if (
                    $target === null ||
                    $target < 1 ||
                    $target > $totalCells
                ) {

                    $errors[$field . '.target_cell'][] =
                        'La celda de destino es inválida.';
                }
            }

            // Compatibilidad con repeticiones antiguas.

            if ($type === 'repeat') {

                $start =
                    $action['configuration']['start'] ?? 0;

                $end =
                    $action['configuration']['end'] ?? 0;

                if (
                    $start < 1 ||
                    $end < $start ||
                    $end > $index
                ) {

                    $errors[$field . '.configuration'][] =
                        'El rango de repetición antiguo es inválido.';
                }
            }
        }

        // ==========================================
        // MINIMUM MUSICAL ACTIONS
        // ==========================================

        if ($musicalActions === 0) {

            $errors['rondin_score_action'][] =
                'Debes registrar al menos una acción musical.';
        }

        // ==========================================
        // VALIDATE REPEATS
        // ==========================================

        foreach ($repeats as $index => $repeat) {

            $field = 'rondin_score_repeat.' . $index;

            $start = (int)$repeat['start_action_index'];

            $end = (int)$repeat['end_action_index'];

            if (
                $start < 0 ||
                $start >= $totalActions
            ) {

                $errors[$field . '.start_action_index'][] =
                    'La acción inicial no existe.';
            }

            if (
                $end < 0 ||
                $end >= $totalActions
            ) {

                $errors[$field . '.end_action_index'][] =
                    'La acción final no existe.';
            }

            if ($start > $end) {

                $errors[$field . '.end_action_index'][] =
                    'La acción final no puede ser anterior '
                    . 'a la inicial.';
            }
        }

        if (!empty($errors)) {

            throw ValidationException::withMessages(
                $errors
            );
        }
    }

    protected function decodePersistenceImage(
        string $src,
        string $field
    ): array
    {

        $pattern =
            '/^data:image\/(png|jpeg|webp);base64,'
            . '([A-Za-z0-9+\/=]+)$/D';

        if (!preg_match($pattern, $src, $matches)) {

            throw ValidationException::withMessages([
                $field => [
                    'Formato de imagen no permitido.'
                ]
            ]);
        }

        $binary = base64_decode(
            $matches[2],
            true
        );

        if ($binary === false) {

            throw ValidationException::withMessages([
                $field => [
                    'La imagen Base64 es inválida.'
                ]
            ]);
        }

        $size = strlen($binary);

        if (
            $size === 0 ||
            $size > self::MAX_IMAGE_SIZE
        ) {

            throw ValidationException::withMessages([
                $field => [
                    'La imagen debe pesar máximo 2 MB.'
                ]
            ]);
        }

        $imageInfo = @getimagesizefromstring(
            $binary
        );

        if (!$imageInfo) {

            throw ValidationException::withMessages([
                $field => [
                    'El archivo no contiene una imagen válida.'
                ]
            ]);
        }

        $mime = $imageInfo['mime'] ?? '';

        $allowedTypes = [
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp'
        ];

        if (
            !isset($allowedTypes[$mime]) ||
            $mime !== 'image/' . $matches[1]
        ) {

            throw ValidationException::withMessages([
                $field => [
                    'El tipo real de imagen no está permitido.'
                ]
            ]);
        }

        if (
            $imageInfo[0] > 4096 ||
            $imageInfo[1] > 4096
        ) {

            throw ValidationException::withMessages([
                $field => [
                    'La imagen supera las dimensiones permitidas.'
                ]
            ]);
        }

        return [
            'binary' => $binary,
            'size' => $size,
            'mime' => $mime,
            'extension' => $allowedTypes[$mime]
        ];
    }

    protected function getPersistenceYoutubeId(
        string $url
    ): string
    {

        $parts = parse_url($url);

        $host = strtolower(
            $parts['host'] ?? ''
        );

        $scheme = strtolower(
            $parts['scheme'] ?? ''
        );

        $path = trim(
            $parts['path'] ?? '',
            '/'
        );

        $allowedHosts = [
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtu.be',
            'youtube-nocookie.com',
            'www.youtube-nocookie.com'
        ];

        $videoId = null;

        if (
            $scheme === 'https' &&
            in_array($host, $allowedHosts, true)
        ) {

            if ($host === 'youtu.be') {

                $videoId = explode('/', $path)[0];

            } elseif ($path === 'watch') {

                parse_str(
                    $parts['query'] ?? '',
                    $query
                );

                $videoId = $query['v'] ?? null;

            } elseif (
                preg_match(
                    '/^(embed|shorts|live)\/([^\/]+)$/',
                    $path,
                    $matches
                )
            ) {

                $videoId = $matches[2];
            }
        }

        if (
            !is_string($videoId) ||
            !preg_match(
                '/^[A-Za-z0-9_-]{11}$/D',
                $videoId
            )
        ) {

            throw ValidationException::withMessages([
                'rondin_score_media.url' => [
                    'El enlace de YouTube es inválido.'
                ]
            ]);
        }

        return $videoId;
    }

    protected function cleanPersistenceFiles(
        array  $files,
        string $traceId
    ): void
    {

        foreach ($files as $file) {

            try {

                if (
                    empty($file['disk']) ||
                    empty($file['path'])
                ) {
                    continue;
                }

                $deleted = Storage::disk(
                    $file['disk']
                )->delete(
                    $file['path']
                );

                if (!$deleted) {

                    throw new RuntimeException(
                        'No se pudo eliminar el archivo.'
                    );
                }

            } catch (Throwable $e) {

                Log::warning(
                    '[RondinScore] File cleanup error',
                    [
                        'trace_id' => $traceId,
                        'disk' => $file['disk'] ?? null,
                        'path' => $file['path'] ?? null,
                        'message' => $e->getMessage()
                    ]
                );
            }
        }
    }

    public function getRulesPersistence(): array
    {
        return [

            // ==========================================
            // RONDIN SCORE
            // ==========================================

            'rondin_score' => [
                'required',
                'array'
            ],

            'rondin_score.id' =>
                'nullable|integer|min:1',

            'rondin_score.revision' =>
                'nullable|integer|min:1',

            'rondin_score.title' =>
                'required|string|max:200',

            'rondin_score.author' =>
                'nullable|string|max:200',

            'rondin_score.bpm' =>
                'required|integer|between:30,240',

            'rondin_score.rondin_instrument_id' =>
                'required|integer|min:1',

            'rondin_score.rondin_tuning_id' =>
                'required|integer|min:1',

            'rondin_score.rondin_grouping_id' =>
                'required|integer|min:1',

            'rondin_score.schema_version' =>
                'sometimes|integer|in:1',

            'rondin_score.configuration' =>
                'sometimes|array',

            'rondin_score.configuration.instrumentKey' =>
                'sometimes|string|max:80',

            'rondin_score.configuration.tuningKey' =>
                'sometimes|string|max:30',

            'rondin_score.configuration.groupingKey' =>
                'sometimes|string|max:50',

            'rondin_score.configuration.totalCells' =>
                'sometimes|integer|min:1',

            'rondin_score.configuration.cellsPerGroup' =>
                'sometimes|integer|min:1',

            'rondin_score.configuration.noteMap' =>
                'sometimes|array|max:200',

            // ==========================================
            // RONDIN SCORE ACTION
            // ==========================================

            'rondin_score_action' => [
                'required',
                'array',
                'list',
                'min:1',
                'max:' . self::MAX_ACTIONS
            ],

            'rondin_score_action.*' =>
                'required|array',

            'rondin_score_action.*.sort_order' =>
                'required|integer|min:0|distinct',

            'rondin_score_action.*.type' => [
                'required',
                Rule::in([
                    'rest',
                    'blow',
                    'draw',
                    'blow-slide',
                    'draw-slide',
                    'repeat'
                ])
            ],

            'rondin_score_action.*.cell' =>
                'required|integer|min:1',

            'rondin_score_action.*.target_cell' =>
                'nullable|integer|min:1',

            'rondin_score_action.*.count' =>
                'required|integer|between:1,16',

            'rondin_score_action.*.register' =>
                'required|in:normal,low,high',

            'rondin_score_action.*.beats' =>
                'required|numeric|between:0.25,16',

            'rondin_score_action.*.configuration' =>
                'nullable|array',

            'rondin_score_action.*.configuration.start' =>
                'sometimes|integer|min:1',

            'rondin_score_action.*.configuration.end' =>
                'sometimes|integer|min:1',

            'rondin_score_action.*.configuration.target' =>
                'sometimes|integer|min:1',

            // ==========================================
            // RONDIN SCORE REPEAT - OPTIONAL
            // ==========================================

            'rondin_score_repeat' =>
                'sometimes|array|list|max:500',

            'rondin_score_repeat.*' =>
                'required|array',

            'rondin_score_repeat.*.sort_order' =>
                'required|integer|min:0|distinct',

            'rondin_score_repeat.*.start_action_index' =>
                'required|integer|min:0',

            'rondin_score_repeat.*.end_action_index' =>
                'required|integer|min:0',

            'rondin_score_repeat.*.repeat_count' =>
                'required|integer|between:2,16',

            'rondin_score_repeat.*.position_x' =>
                'required|numeric|between:0,100',

            // ==========================================
            // RONDIN SCORE IMAGE - OPTIONAL
            // ==========================================

            'rondin_score_image' => [
                'sometimes',
                'array',
                'list',
                'max:' . self::MAX_IMAGES
            ],

            'rondin_score_image.*' =>
                'required|array',

            'rondin_score_image.*.id' =>
                'nullable|integer|min:1',

            'rondin_score_image.*.type' =>
                'required|in:IMAGE,QR,LOGO',

            'rondin_score_image.*.src' =>
                'nullable|string|max:2800000',

            'rondin_score_image.*.position_x' =>
                'required|numeric|between:0,100',

            'rondin_score_image.*.position_y' =>
                'required|numeric|between:0,100',

            'rondin_score_image.*.width' =>
                'required|numeric|between:5,80',

            'rondin_score_image.*.height' =>
                'nullable|numeric|between:0,100',

            'rondin_score_image.*.z_index' =>
                'required|integer|min:0',

            // ==========================================
            // RONDIN SCORE MEDIA - OPTIONAL
            // ==========================================

            'rondin_score_media' =>
                'sometimes|array|list|max:1',

            'rondin_score_media.*' =>
                'required|array',

            'rondin_score_media.*.type' =>
                'required|in:VIDEO',

            'rondin_score_media.*.provider' =>
                'required|in:YOUTUBE',

            'rondin_score_media.*.external_id' =>
                'nullable|string|max:150',

            'rondin_score_media.*.url' =>
                'required|url|max:1000',

            'rondin_score_media.*.position' =>
                'required|in:top,bottom,side',

            'rondin_score_media.*.enabled' =>
                'required|boolean',

            'rondin_score_media.*.autoplay' =>
                'required|boolean',

            'rondin_score_media.*.allow_fullscreen' =>
                'required|boolean',

            'rondin_score_media.*.sort_order' =>
                'required|integer|min:0'
        ];
    }

    protected function savePersistenceImages(
        RondinScore $score,
        array       $images,
        array       &$createdFiles,
        array       &$obsoleteFiles,
                    &$currentIndex
    ): void
    {

        $scoreId = $score->id;

        $existingImages = RondinScoreImage::query()
            ->where('rondin_score_id', $scoreId)
            ->get()
            ->keyBy('id');

        $savedIds = [];

        foreach ($images as $index => $imageData) {

            $currentIndex = $index;

            $imageId = $imageData['id'] ?? null;

            $src = $imageData['src'] ?? '';

            $field = 'rondin_score_image.' . $index;

            // ==========================================
            // CREATE OR UPDATE
            // ==========================================

            if ($imageId) {

                $image = $existingImages->get($imageId);

                if (!$image) {

                    throw ValidationException::withMessages([
                        $field . '.id' => [
                            'La imagen no pertenece a la partitura.'
                        ]
                    ]);
                }

                if (in_array($image->id, $savedIds, true)) {

                    throw ValidationException::withMessages([
                        $field . '.id' => [
                            'La imagen está duplicada.'
                        ]
                    ]);
                }

            } else {

                $image = new RondinScoreImage();
            }

            // ==========================================
            // PROCESS BASE64
            // ==========================================

            if (Str::startsWith($src, 'data:')) {

                $fileData = $this->decodePersistenceImage(
                    $src,
                    $field . '.src'
                );

                $disk = 'local';

                $filename =
                    Str::uuid()
                    . '.'
                    . $fileData['extension'];

                $filePath =
                    'rondin/scores/'
                    . $score->uuid
                    . '/images/'
                    . $filename;

                // Registrar antes de escribir para permitir
                // limpiar incluso una escritura parcial.

                $createdFiles[] = [
                    'disk' => $disk,
                    'path' => $filePath
                ];

                $saved = Storage::disk($disk)->put(
                    $filePath,
                    $fileData['binary']
                );

                if (!$saved) {

                    throw new RuntimeException(
                        'No se pudo almacenar la imagen.'
                    );
                }

                // Si reemplazamos una imagen existente,
                // eliminar la anterior después del commit.

                if ($image->exists && $image->file_path) {

                    $obsoleteFiles[] = [
                        'disk' => $image->disk,
                        'path' => $image->file_path
                    ];
                }

                $image->disk = $disk;

                $image->file_path = $filePath;

                $image->original_name = $filename;

                $image->mime_type = $fileData['mime'];

                $image->file_size = $fileData['size'];

            } elseif (!$image->exists) {

                throw ValidationException::withMessages([
                    $field . '.src' => [
                        'Debes enviar una imagen Base64 válida.'
                    ]
                ]);
            }

            // Si la imagen ya existe y src contiene una URL,
            // conservamos el archivo físico registrado.
            // No descargamos archivos desde URLs externas.

            // ==========================================
            // SAVE IMAGE METADATA
            // ==========================================

            $image->rondin_score_id = $scoreId;

            $image->type = $imageData['type'];

            $image->position_x =
                $imageData['position_x'];

            $image->position_y =
                $imageData['position_y'];

            $image->width =
                $imageData['width'];

            $image->height =
                $imageData['height'] ?? null;

            $image->z_index =
                $imageData['z_index'];

            if (!$image->save()) {

                throw new RuntimeException(
                    'No se pudo guardar la información de la imagen.'
                );
            }

            $savedIds[] = $image->id;
        }

        // ==========================================
        // DELETE REMOVED IMAGES
        // ==========================================

        foreach ($existingImages as $image) {

            if (!in_array($image->id, $savedIds, true)) {

                $obsoleteFiles[] = [
                    'disk' => $image->disk,
                    'path' => $image->file_path
                ];

                if (!$image->delete()) {

                    throw new RuntimeException(
                        'No se pudo eliminar la imagen anterior.'
                    );
                }
            }
        }
    }

    /**
     * Guarda la configuración completa de una partitura Rondín.
     *
     * Procesos:
     *
     * 1. Validar autenticación.
     * 2. Validar estructura de datos.
     * 3. Validar catálogos.
     * 4. Validar relaciones entre registros.
     * 5. Iniciar transacción.
     * 6. Guardar cabecera.
     * 7. Preparar actualización.
     * 8. Guardar acciones musicales.
     * 9. Guardar repeticiones.
     * 10. Guardar imágenes.
     * 11. Guardar recursos multimedia.
     * 12. Confirmar transacción.
     *
     * En caso de error:
     *
     * - Rollback de la transacción.
     * - Limpieza de archivos nuevos.
     * - Registro del error.
     * - Retorno del step donde ocurrió.
     *
     * @param array $params
     * @return array
     */
    public function saveDataByParent($params)
    {
        $success = false;
        $msj = '';
        $errors = [];
        $data = null;

        $step = self::STEP_VALIDATE_AUTH;
        $stepName = 'VALIDATE_AUTH';

        $currentTable = null;
        $currentIndex = null;

        $transactionStarted = false;

        $createdFiles = [];
        $obsoleteFiles = [];

        $steps = [];

        $traceId = (string)Str::uuid();

        $setStep = function (
            $value,
            $name,
            $table = null
        ) use (
            &$step,
            &$stepName,
            &$currentTable,
            &$currentIndex,
            &$steps
        ) {
            $step = $value;
            $stepName = $name;
            $currentTable = $table;
            $currentIndex = null;

            $steps[] = [
                'step' => $value,
                'name' => $name,
                'table' => $table
            ];
        };

        try {

            // ==========================================
            // STEP 1 - VALIDATE AUTH
            // ==========================================

            $setStep(
                self::STEP_VALIDATE_AUTH,
                'VALIDATE_AUTH'
            );

            $userId = 1;


            // ==========================================
            // STEP 2 - VALIDATE REQUEST
            // ==========================================

            $setStep(
                self::STEP_VALIDATE_REQUEST,
                'VALIDATE_REQUEST'
            );

            $attributesPost =
                $params['attributesPost'] ?? $params;

            if (is_string($attributesPost)) {

                try {

                    $attributesPost = json_decode(
                        $attributesPost,
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    );

                } catch (\JsonException $e) {

                    throw ValidationException::withMessages([
                        'attributesPost' => [
                            'La estructura JSON es inválida.'
                        ]
                    ]);
                }
            }

            if (!is_array($attributesPost)) {

                throw ValidationException::withMessages([
                    'attributesPost' => [
                        'La información recibida es inválida.'
                    ]
                ]);
            }

            $validated = Validator::make(
                $attributesPost,
                $this->getRulesPersistence()
            )->validate();

            $scoreData =
                $validated['rondin_score'];

            $actionsData =
                $validated['rondin_score_action'];

            $hasRepeats = array_key_exists(
                'rondin_score_repeat',
                $validated
            );

            $hasImages = array_key_exists(
                'rondin_score_image',
                $validated
            );

            $hasMedia = array_key_exists(
                'rondin_score_media',
                $validated
            );

            $repeatsData =
                $validated['rondin_score_repeat'] ?? [];

            $imagesData =
                $validated['rondin_score_image'] ?? [];

            $mediaData =
                $validated['rondin_score_media'] ?? [];

            // ==========================================
            // STEP 3 - VALIDATE CATALOGS
            // ==========================================

            $setStep(
                self::STEP_VALIDATE_CATALOGS,
                'VALIDATE_CATALOGS'
            );

            $catalogs = $this->validatePersistenceCatalogs(
                $scoreData
            );

            // ==========================================
            // STEP 4 - VALIDATE RELATIONS
            // ==========================================

            $setStep(
                self::STEP_VALIDATE_RELATIONS,
                'VALIDATE_RELATIONS'
            );

            $this->validatePersistenceRelations(
                $actionsData,
                $repeatsData,
                $catalogs
            );

            // ==========================================
            // STEP 5 - BEGIN TRANSACTION
            // ==========================================

            $setStep(
                self::STEP_BEGIN_TRANSACTION,
                'BEGIN_TRANSACTION'
            );

            DB::beginTransaction();

            $transactionStarted = true;

            // ==========================================
            // STEP 6 - SAVE SCORE
            // ==========================================

            $setStep(
                self::STEP_SAVE_SCORE,
                'SAVE_SCORE',
                'rondin_score'
            );

            $scoreId = $scoreData['id'] ?? null;

            $isUpdate = !empty($scoreId);

            if ($isUpdate) {

                $model = self::query()
                    ->where('id', $scoreId)
                    ->where('user_id', $userId)
                    ->lockForUpdate()
                    ->first();

                if (!$model) {

                    throw new AuthorizationException(
                        'No tienes acceso a esta partitura.'
                    );
                }

                // Control de edición concurrente.

                if (
                    !isset($scoreData['revision']) ||
                    (int)$scoreData['revision'] !==
                    (int)$model->revision
                ) {

                    throw ValidationException::withMessages([
                        'rondin_score.revision' => [
                            'La partitura fue modificada. '
                            . 'Actualiza la información.'
                        ]
                    ]);
                }

                $model->revision =
                    (int)$model->revision + 1;

            } else {

                $model = new self();

                $model->uuid = (string)Str::uuid();

                $model->user_id = $userId;

                $model->revision = 1;

                $model->visibility = 'PRIVATE';

                $model->status = 'DRAFT';

                $model->slug =
                    (Str::slug($scoreData['title']) ?: 'rondin')
                    . '-'
                    . Str::lower(Str::random(12));
            }

            $model->title = $scoreData['title'];

            $model->author =
                $scoreData['author'] ?? null;

            $model->bpm =
                (int)$scoreData['bpm'];

            $model->rondin_instrument_id =
                $catalogs['instrument']->id;

            $model->rondin_tuning_id =
                $catalogs['tuning']->id;

            $model->rondin_grouping_id =
                $catalogs['grouping']->id;

            $model->schema_version =
                self::SCHEMA_VERSION;

            // Los valores principales se reconstruyen
            // desde los catálogos reales de MySQL.

            $model->configuration = [
                'instrumentKey' =>
                    $catalogs['instrument']->key,

                'tuningKey' =>
                    $catalogs['tuning']->key,

                'groupingKey' =>
                    $catalogs['grouping']->key,

                'totalCells' =>
                    (int)$catalogs['instrument']->total_cells,

                'cellsPerGroup' =>
                    (int)$catalogs['grouping']->cells_per_group,

                'noteMap' =>
                    $scoreData['configuration']['noteMap']
                    ?? new \stdClass()
            ];

            if (!$model->save()) {

                throw new RuntimeException(
                    'No se pudo guardar la partitura.'
                );
            }

            $scoreId = $model->id;

            // ==========================================
            // STEP 7 - PREPARE UPDATE
            // ==========================================

            $setStep(
                self::STEP_PREPARE_UPDATE,
                'PREPARE_UPDATE'
            );

            if ($isUpdate) {

                /*
                 * Si no se enviaron repeticiones,
                 * recuperamos las existentes antes
                 * de reconstruir las acciones.
                 */

                if (!$hasRepeats) {

                    $oldActions = RondinScoreAction::query()
                        ->where('rondin_score_id', $scoreId)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();

                    $oldRepeats = RondinScoreRepeat::query()
                        ->where('rondin_score_id', $scoreId)
                        ->orderBy('sort_order')
                        ->get();

                    $oldActionMap = [];

                    foreach ($oldActions as $index => $action) {

                        $oldActionMap[$action->id] = $index;
                    }

                    /*
                     * Sin índices persistentes de fila,
                     * no podemos garantizar que una edición
                     * estructural conserve los corchetes.
                     */

                    if (
                        $oldRepeats->isNotEmpty() &&
                        $oldActions->count() !== count($actionsData)
                    ) {

                        throw ValidationException::withMessages([
                            'rondin_score_repeat' => [
                                'Envía las repeticiones al '
                                . 'modificar la cantidad de filas.'
                            ]
                        ]);
                    }

                    foreach ($oldRepeats as $repeat) {

                        $repeatsData[] = [
                            'sort_order' =>
                                $repeat->sort_order,

                            'start_action_index' =>
                                $oldActionMap[$repeat->start_action_id]
                                ?? -1,

                            'end_action_index' =>
                                $oldActionMap[$repeat->end_action_id]
                                ?? -1,

                            'repeat_count' =>
                                $repeat->repeat_count,

                            'position_x' =>
                                $repeat->position_x
                        ];
                    }

                    $this->validatePersistenceRelations(
                        $actionsData,
                        $repeatsData,
                        $catalogs
                    );
                }

                // Primero eliminar los registros dependientes.

                RondinScoreRepeat::query()
                    ->where('rondin_score_id', $scoreId)
                    ->delete();

                // Después eliminar las acciones.

                RondinScoreAction::query()
                    ->where('rondin_score_id', $scoreId)
                    ->delete();
            }

            // ==========================================
            // STEP 8 - SAVE ACTIONS
            // ==========================================

            $setStep(
                self::STEP_SAVE_ACTIONS,
                'SAVE_ACTIONS',
                'rondin_score_action'
            );

            $actionMap = [];

            foreach ($actionsData as $index => $actionData) {

                $currentIndex = $index;

                $action = new RondinScoreAction();

                $action->fill([
                    'rondin_score_id' => $scoreId,

                    'sort_order' => $index,

                    'type' => $actionData['type'],

                    'cell' => $actionData['cell'],

                    'target_cell' =>
                        $actionData['target_cell'] ?? null,

                    'count' => $actionData['count'],

                    'register' => $actionData['register'],

                    'beats' => $actionData['beats'],

                    'configuration' =>
                        $actionData['configuration'] ?? null
                ]);

                if (!$action->save()) {

                    throw new RuntimeException(
                        'No se pudo guardar la acción musical.'
                    );
                }

                $actionMap[$index] = $action->id;
            }

            // ==========================================
            // STEP 9 - SAVE REPEATS
            // ==========================================

            $setStep(
                self::STEP_SAVE_REPEATS,
                'SAVE_REPEATS',
                'rondin_score_repeat'
            );

            foreach ($repeatsData as $index => $repeatData) {

                $currentIndex = $index;

                $startIndex =
                    $repeatData['start_action_index'];

                $endIndex =
                    $repeatData['end_action_index'];

                $repeat = new RondinScoreRepeat();

                $repeat->fill([
                    'rondin_score_id' => $scoreId,

                    'start_action_id' =>
                        $actionMap[$startIndex],

                    'end_action_id' =>
                        $actionMap[$endIndex],

                    'repeat_count' =>
                        $repeatData['repeat_count'],

                    'position_x' =>
                        $repeatData['position_x'],

                    'sort_order' => $index
                ]);

                if (!$repeat->save()) {

                    throw new RuntimeException(
                        'No se pudo guardar la repetición.'
                    );
                }
            }

            // ==========================================
            // STEP 10 - SAVE IMAGES
            // ==========================================

            $setStep(
                self::STEP_SAVE_IMAGES,
                'SAVE_IMAGES',
                'rondin_score_image'
            );

            if ($hasImages) {

                $this->savePersistenceImages(
                    $model,
                    $imagesData,
                    $createdFiles,
                    $obsoleteFiles,
                    $currentIndex
                );
            }

            // ==========================================
            // STEP 11 - SAVE MEDIA
            // ==========================================

            $setStep(
                self::STEP_SAVE_MEDIA,
                'SAVE_MEDIA',
                'rondin_score_media'
            );

            if ($hasMedia) {

                RondinScoreMedia::query()
                    ->where('rondin_score_id', $scoreId)
                    ->delete();

                foreach ($mediaData as $index => $mediaItem) {

                    $currentIndex = $index;

                    $media = new RondinScoreMedia();

                    $media->fill([
                        'rondin_score_id' => $scoreId,

                        'type' => $mediaItem['type'],

                        'provider' => $mediaItem['provider'],

                        'external_id' =>
                            $this->getPersistenceYoutubeId(
                                $mediaItem['url']
                            ),

                        'url' => $mediaItem['url'],

                        'position' => $mediaItem['position'],

                        'enabled' =>
                            (bool)$mediaItem['enabled'],

                        'autoplay' =>
                            (bool)$mediaItem['autoplay'],

                        'allow_fullscreen' =>
                            (bool)$mediaItem['allow_fullscreen'],

                        'sort_order' => $index
                    ]);

                    if (!$media->save()) {

                        throw new RuntimeException(
                            'No se pudo guardar el recurso multimedia.'
                        );
                    }
                }
            }

            // ==========================================
            // PREPARE RESPONSE
            // ==========================================

            $data = [
                'id' => $model->id,
                'uuid' => $model->uuid,
                'slug' => $model->slug,
                'revision' => $model->revision,

                'totals' => [
                    'actions' => count($actionMap),

                    'repeats' => count($repeatsData),

                    'images' => RondinScoreImage::query()
                        ->where('rondin_score_id', $scoreId)
                        ->count(),

                    'media' => RondinScoreMedia::query()
                        ->where('rondin_score_id', $scoreId)
                        ->count()
                ],

                'actionMap' => $actionMap
            ];

            // ==========================================
            // STEP 12 - COMMIT TRANSACTION
            // ==========================================

            $setStep(
                self::STEP_COMMIT_TRANSACTION,
                'COMMIT_TRANSACTION'
            );

            DB::commit();

            $transactionStarted = false;

            // Eliminar archivos anteriores únicamente
            // después de confirmar la transacción.

            $this->cleanPersistenceFiles(
                $obsoleteFiles,
                $traceId
            );

            // ==========================================
            // STEP 13 - SUCCESS
            // ==========================================

            $setStep(
                self::STEP_SUCCESS,
                'SUCCESS'
            );

            $success = true;

            $msj = $isUpdate
                ? 'Partitura actualizada correctamente.'
                : 'Partitura registrada correctamente.';

        } catch (Throwable $e) {

            // ==========================================
            // ROLLBACK
            // ==========================================

            if ($transactionStarted) {

                DB::rollBack();

                $transactionStarted = false;
            }

            // Los archivos físicos no participan
            // en las transacciones de MySQL.

            $this->cleanPersistenceFiles(
                $createdFiles,
                $traceId
            );

            $success = false;
            $data = null;

            if ($e instanceof ValidationException) {

                $errors = $e->errors();

                $msj = 'Existen errores de validación.';

            } elseif ($e instanceof AuthorizationException) {

                $msj = $e->getMessage();

                $errors = [
                    'authorization' => [$msj]
                ];

            } else {

                $msj = 'No se pudo guardar la partitura.';

                $errors = [
                    'persistence' => [
                        'Ocurrió un error durante el proceso.'
                    ]
                ];
            }

            // ==========================================
            // LOG ERROR
            // ==========================================

            Log::error('[RondinScore] Persistence error', [
                'trace_id' => $traceId,
                'step' => $step,
                'step_name' => $stepName,
                'table' => $currentTable,
                'index' => $currentIndex,
                'user_id' => Auth::id(),
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),

                // Evitar registrar SQL o Base64 completos.

                'message' => $e instanceof \Illuminate\Database\QueryException
                    ? 'Database query error: ' . $e->getCode()
                    : $e->getMessage()
            ]);
        }

        // ==========================================
        // RESPONSE
        // ==========================================

        return [
            'success' => $success,
            'msj' => $msj,
            'errors' => $errors,
            'data' => $data,

            'step' => $step,
            'stepName' => $stepName,

            'currentTable' => $currentTable,
            'currentIndex' => $currentIndex,

            'steps' => $steps,

            'traceId' => $traceId
        ];
    }

    //DATA BY SOCRE

    /**
     * Recupera una partitura guardada y transforma
     * sus relaciones al formato de RondinEditor.
     *
     * @param array $params
     * @return array
     */
    public function getDataByParent(array $params): array
    {
        $success = false;
        $msj = '';
        $data = null;
        $errors = [];

        $step = 1;
        $stepName = 'VALIDATE_AUTH';

        $traceId = (string)Str::uuid();

        try {

            // ==========================================
            // STEP 1 - VALIDATE AUTH
            // ==========================================

            $userId = 1;


            // ==========================================
            // STEP 2 - VALIDATE PARAMS
            // ==========================================

            $step = 2;
            $stepName = 'VALIDATE_PARAMS';

            $validated = Validator::make($params, [

                'id' => 'required|integer|min:1'

            ])->validate();

            $scoreId = (int)$validated['id'];

            // ==========================================
            // STEP 3 - GET SCORE
            // ==========================================

            $step = 3;
            $stepName = 'GET_SCORE';

            $score = self::query()
                ->where('id', $scoreId)
                ->where('user_id', $userId)
                ->first();
            if (!$score) {

                throw new AuthorizationException(
                    'La partitura no existe o no tienes acceso.'
                );
            }

            // ==========================================
            // STEP 4 - GET CONFIGURATION
            // ==========================================

            $step = 4;
            $stepName = 'GET_CONFIGURATION';

            $resultConfig = self::getDataConfig(

                $score->id,

                function ($image) {

                    return route(
                        'rondin.score.image',
                        ['id' => $image->id]
                    );
                },

                true
            );

// Propagar el error original sin perder
// los steps ni los detalles de la excepción.

            if (!$resultConfig['success']) {

                return $resultConfig;
            }

            $data = $resultConfig['data'];
            if (!$data) {

                throw new RuntimeException(
                    'No se pudo recuperar la configuración.'
                );
            }

            // Recuperar configuración adicional.

            $data['noteMap'] =
                $score->configuration['noteMap']
                ?? new \stdClass();

            // ==========================================
            // STEP 5 - SUCCESS
            // ==========================================

            $step = 5;
            $stepName = 'SUCCESS';

            $success = true;

            $msj = 'Partitura recuperada correctamente.';

        } catch (Throwable $e) {

            $data = null;

            if ($e instanceof ValidationException) {

                $errors = $e->errors();

                $msj = 'Existen errores de validación.';

            } elseif ($e instanceof AuthorizationException) {

                $msj = $e->getMessage();

                $errors['authorization'][] = $msj;

            } else {

                $msj = 'No se pudo recuperar la partitura.';

                $errors['persistence'][] = $msj;
            }


        }

        return [

            'success' => $success,

            'msj' => $msj,

            'data' => $data,

            'errors' => $errors,

            'step' => $step,

            'stepName' => $stepName,

            'traceId' => $traceId

        ];
    }

    public function getRondinConfiguration(): array
    {
        return [

            // GENERAL CONFIGURATION
            'bpm' => 90,
            'initialRows' => 4,
            'storageKey' => 'rondin-v2',
            'mode' => 'edit',
            'noteMap' => (object)[],

            // DEFAULT CONFIGURATION
            'instrumentKey' => 'rondin_24',
            'tuningKey' => 'Em',
            'groupingKey' => 'group_3',

            // DATABASE CATALOGS
            'instruments' => RondinInstrument::getDataConfig(),
            'tunings' => RondinTuning::getDataConfig(),
            'groupings' => RondinGrouping::getDataConfig(),

            // MULTIMEDIA CONFIGURATION
            'media' => [
                'youtube' => [
                    'available' => true,
                    'enabled' => false,
                    'url' => '',
                    'position' => 'bottom',
                    'autoplay' => false,
                    'allowFullscreen' => true
                ]
            ]

        ];
    }
    /**
     * COMPONENT: RondinScoreAdmin
     *
     * Get paginated scores for the administration grid.
     *
     * Features:
     * - Dynamic filters.
     * - Search by score and catalog information.
     * - Secure sorting.
     * - Pagination / all records.
     * - Related entity counters.
     * - Soft delete support.
     * - ONLY_FULL_GROUP_BY compatibility.
     *
     * @param array $params
     * @return array
     */
    /**
     * COMPONENT: RondinScoreAdmin
     *
     * Get paginated scores with direct catalog relationships.
     *
     * - Score information.
     * - Instrument information.
     * - Tuning information.
     * - Grouping information.
     * - Dynamic filters.
     * - Search and sorting.
     * - Pagination.
     * - Soft delete support.
     *
     * @param array $params
     * @return array
     */
    public function getRondinScoreAdmin($params)
    {
        $table = $this->table;

        // ==========================================
        // DEFAULT CONFIGURATION
        // ==========================================

        $sort = 'desc';
        $field = 'created_at';

        $filters = $params['filters'] ?? [];

        $page = max(1, (int)($params['current'] ?? 1));

        $perpage = max(0, (int)($params['rowCount'] ?? 10));

        $searchPhrase = trim(
            (string)($params['searchPhrase'] ?? '')
        );

        // ==========================================
        // FILTER CONFIGURATION
        // ==========================================

        $userId = $filters['user_id']
            ?? $filters['entity_manager_id']
            ?? null;

        // ==========================================
        // BASE QUERY
        // ==========================================

        $baseQuery = DB::table($table);

        $baseQuery->whereNull("{$table}.deleted_at");

        // ==========================================
        // INSTRUMENT RELATIONSHIP
        // ==========================================

        $baseQuery->join(
            'rondin_instrument',
            'rondin_instrument.id',
            '=',
            "{$table}.rondin_instrument_id"
        );

        // ==========================================
        // TUNING RELATIONSHIP
        // ==========================================

        $baseQuery->join(
            'rondin_tuning',
            'rondin_tuning.id',
            '=',
            "{$table}.rondin_tuning_id"
        );

        // ==========================================
        // GROUPING RELATIONSHIP
        // ==========================================

        $baseQuery->join(
            'rondin_grouping',
            'rondin_grouping.id',
            '=',
            "{$table}.rondin_grouping_id"
        );

        // ==========================================
        // USER FILTER
        // ==========================================

        if ($userId !== null && $userId !== '') {

            $baseQuery->where(
                "{$table}.user_id",
                '=',
                $userId
            );

        }

        // ==========================================
        // CATALOG FILTERS
        // ==========================================

        $catalogFilters = [
            'rondin_instrument_id',
            'rondin_tuning_id',
            'rondin_grouping_id'
        ];

        foreach ($catalogFilters as $catalogField) {

            $value = $filters[$catalogField] ?? null;

            if ($value !== null && $value !== '') {

                $baseQuery->where(
                    "{$table}.{$catalogField}",
                    '=',
                    $value
                );

            }

        }

        // ==========================================
        // STATUS FILTER
        // ==========================================

        $status = $filters['status'] ?? null;

        if (in_array($status, [
            self::STATE_DRAFT,
            self::STATE_PUBLISHED,
            self::STATE_INACTIVE
        ], true)) {

            $baseQuery->where(
                "{$table}.status",
                '=',
                $status
            );

        }

        // ==========================================
        // VISIBILITY FILTER
        // ==========================================

        $visibility = $filters['visibility'] ?? null;

        if (in_array($visibility, [
            self::VISIBILITY_PUBLIC,
            self::VISIBILITY_PRIVATE,
            self::VISIBILITY_UNLISTED
        ], true)) {

            $baseQuery->where(
                "{$table}.visibility",
                '=',
                $visibility
            );

        }

        // ==========================================
        // SEARCH ENGINE
        // ==========================================

        if ($searchPhrase !== '') {

            $likeSet = '%' . $searchPhrase . '%';

            $searchFields = [

                "{$table}.title",
                "{$table}.author",
                "{$table}.description",
                "{$table}.slug",
                "{$table}.uuid",

                'rondin_instrument.name',
                'rondin_instrument.key',

                'rondin_tuning.name',
                'rondin_tuning.key',
                'rondin_tuning.musical_note',

                'rondin_grouping.name',
                'rondin_grouping.key'

            ];

            $baseQuery->where(function ($query) use (
                $searchFields,
                $likeSet
            ) {

                foreach ($searchFields as $searchField) {

                    $query->orWhere(
                        $searchField,
                        'like',
                        $likeSet
                    );

                }

            });

        }

        // ==========================================
        // TOTAL RECORDS
        // ==========================================

        $total = (int)(clone $baseQuery)
            ->count("{$table}.id");

        // ==========================================
        // DATA QUERY
        // ==========================================

        $query = clone $baseQuery;

        $query->select([

            // ======================================
            // SCORE INFORMATION
            // ======================================

            "{$table}.id",
            "{$table}.uuid",
            "{$table}.user_id",

            "{$table}.title",
            "{$table}.slug",
            "{$table}.author",
            "{$table}.description",
            "{$table}.cover_image",

            "{$table}.bpm",
            "{$table}.visibility",
            "{$table}.status",
            "{$table}.configuration",

            "{$table}.schema_version",
            "{$table}.revision",

            "{$table}.published_at",
            "{$table}.created_at",
            "{$table}.updated_at",
            "{$table}.deleted_at",

            // ======================================
            // INSTRUMENT INFORMATION
            // ======================================

            "{$table}.rondin_instrument_id",

            'rondin_instrument.key as instrument_key',
            'rondin_instrument.name as instrument_name',
            'rondin_instrument.total_cells as total_cells',

            // ======================================
            // TUNING INFORMATION
            // ======================================

            "{$table}.rondin_tuning_id",

            'rondin_tuning.key as tuning_key',
            'rondin_tuning.name as tuning_name',
            'rondin_tuning.musical_note as musical_note',
            'rondin_tuning.mode as tuning_mode',

            // ======================================
            // GROUPING INFORMATION
            // ======================================

            "{$table}.rondin_grouping_id",

            'rondin_grouping.key as grouping_key',
            'rondin_grouping.name as grouping_name',
            'rondin_grouping.cells_per_group as cells_per_group'

        ]);

        // ==========================================
        // ALLOWED SORT FIELDS
        // ==========================================

        $allowedSortFields = [

            'id' => "{$table}.id",
            'uuid' => "{$table}.uuid",
            'user_id' => "{$table}.user_id",

            'title' => "{$table}.title",
            'slug' => "{$table}.slug",
            'author' => "{$table}.author",
            'bpm' => "{$table}.bpm",

            'status' => "{$table}.status",
            'visibility' => "{$table}.visibility",

            'revision' => "{$table}.revision",
            'schema_version' => "{$table}.schema_version",

            'created_at' => "{$table}.created_at",
            'updated_at' => "{$table}.updated_at",
            'published_at' => "{$table}.published_at",

            'rondin_instrument_id' =>
                "{$table}.rondin_instrument_id",

            'rondin_tuning_id' =>
                "{$table}.rondin_tuning_id",

            'rondin_grouping_id' =>
                "{$table}.rondin_grouping_id",

            'instrument_key' => 'rondin_instrument.key',
            'instrument_name' => 'rondin_instrument.name',
            'total_cells' => 'rondin_instrument.total_cells',

            'tuning_key' => 'rondin_tuning.key',
            'tuning_name' => 'rondin_tuning.name',
            'musical_note' => 'rondin_tuning.musical_note',
            'tuning_mode' => 'rondin_tuning.mode',

            'grouping_key' => 'rondin_grouping.key',
            'grouping_name' => 'rondin_grouping.name',
            'cells_per_group' => 'rondin_grouping.cells_per_group'

        ];

        // ==========================================
        // REQUEST SORT
        // ==========================================

        if (
            isset($params['sort']) &&
            is_array($params['sort']) &&
            !empty($params['sort'])
        ) {

            $requestedField = array_key_first(
                $params['sort']
            );

            $requestedSort = strtolower(
                (string)$params['sort'][$requestedField]
            );

            if (isset($allowedSortFields[$requestedField])) {

                $field = $requestedField;

            }

            if (in_array($requestedSort, ['asc', 'desc'], true)) {

                $sort = $requestedSort;

            }

        }

        $query->orderBy(
            $allowedSortFields[$field],
            $sort
        );

        // Stable pagination.

        if ($field !== 'id') {

            $query->orderBy("{$table}.id", 'desc');

        }

        // ==========================================
        // PAGINATION
        // ==========================================

        if ($perpage > 0) {

            $pages = max(
                1,
                (int)ceil($total / $perpage)
            );

            $page = min($page, $pages);

            $offset = ($page - 1) * $perpage;

            $query->offset($offset);

            $query->limit($perpage);

        } else {

            // rowCount = 0: Return all records.

            $page = 1;

        }

        // ==========================================
        // EXECUTE QUERY
        // ==========================================

        $data = $query->get()->toArray();

        // ==========================================
        // RESPONSE
        // ==========================================

        return [

            'total' => $total,

            'rows' => $data,

            'current' => $page,

            'rowCount' => $perpage

        ];
    }

    public function getRondinScoreData($params)
    {
        try {
            $paramsSendConfig = [];
            $paramsSendConfig["configProcessCurrent"] = $this->getRondinConfiguration();

            $resultData = $this->getRondinScoreAdmin($params);
            $data = $resultData['rows'];

            foreach ($data as $item => $value) {
                $scoreId = $value->id;
                $setPush = $value;

                $paramsSendConfig["dataGetSave"] = $this->getDataByParent(["id" => $scoreId]);
                $setPush->managerConfig=$paramsSendConfig;
                $resultData['rows'][$item] = $setPush;

            }

            return $resultData;

        } catch (\Exception $e) {

            // Puedes relanzar o devolver una estructura de error
            return [
                'total' => 0,
                'rows' => [],
                'current' => -1,
                'rowCount' => -10,
                'error' => [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]
            ];
        }
    }
}
