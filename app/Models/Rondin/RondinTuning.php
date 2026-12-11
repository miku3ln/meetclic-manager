<?php

namespace App\Models\Rondin;

use App\Models\ModelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RondinTuning extends ModelManager
{
    const STATE_ACTIVE = 'ACTIVE';
    const STATE_INACTIVE = 'INACTIVE';

    const MODE_MAJOR = 'MAJOR';
    const MODE_MINOR = 'MINOR';
    const MODE_OTHER = 'OTHER';

    protected $table = 'rondin_tuning';

    protected $fillable = array(
        'key',
        'name',
        'musical_note',
        'mode',
        'description',
        'sort_order',
        'status'
    );

    public static function getRulesModel(?int $id = null): array
    {
        $unique = Rule::unique('rondin_tuning', 'key');

        if ($id !== null) {
            $unique->ignore($id, 'id');
        }

        return [
            'key' => [
                'required',
                'string',
                'max:30',
                $unique
            ],
            'name' => [
                'required',
                'string',
                'max:150'
            ],
            'musical_note' => [
                'required',
                'string',
                'max:10'
            ],
            'mode' => [
                'required',
                'in:MAJOR,MINOR,OTHER'
            ],
            'description' => [
                'nullable',
                'string'
            ],
            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:2147483647'
            ],
            'status' => [
                'required',
                'in:ACTIVE,INACTIVE'
            ]
        ];
    }

    protected $attributesData = [
        ['column' => 'key', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'name', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'musical_note', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'mode', 'type' => 'string', 'defaultValue' => 'MAJOR', 'required' => 'true'],
        ['column' => 'description', 'type' => 'string', 'defaultValue' => '', 'required' => 'false'],
        ['column' => 'sort_order', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'status', 'type' => 'string', 'defaultValue' => 'ACTIVE', 'required' => 'true']
    ];

    protected $casts = [
        'sort_order' => 'integer'
    ];

    public $timestamps = true;

    protected $field_main = 'name';

    // ==========================================
    // MANAGEMENT DATA
    // ==========================================

    public static function getData(array $params = [])
    {
        $query = DB::table('rondin_tuning');

        if (!empty($params['status'])) {
            $query->where('status', $params['status']);
        }

        if (!empty($params['mode'])) {
            $query->where('mode', $params['mode']);
        }

        if (
            isset($params['search']) &&
            trim((string) $params['search']) !== ''
        ) {
            $search = trim((string) $params['search']);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('key', 'like', '%' . $search . '%');
            });
        }

        return $query
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public static function getDataById(int $id)
    {
        return DB::table('rondin_tuning')
            ->where('id', $id)
            ->first();
    }

    public static function getDataByKey(string $key)
    {
        return DB::table('rondin_tuning')
            ->where('key', $key)
            ->first();
    }

    // ==========================================
    // RONDIN EDITOR CONFIGURATION
    // ==========================================

    public static function getDataConfig(): array
    {
        return DB::table('rondin_tuning')
            ->select(
                'id',
                'key',
                DB::raw("CONCAT(name, ' (', `key`, ')') AS label"),
                'musical_note as musicalNote',
                'mode'
            )
            ->where('status', self::STATE_ACTIVE)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function ($item) {

                return [
                    'id' => (int) $item->id,
                    'key' => $item->key,
                    'label' => $item->label,
                    'musicalNote' => $item->musicalNote,
                    'mode' => $item->mode
                ];

            })
            ->all();
    }
}
