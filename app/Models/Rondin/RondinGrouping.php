<?php

namespace App\Models\Rondin;

use App\Models\ModelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RondinGrouping extends ModelManager
{
    const STATE_ACTIVE = 'ACTIVE';
    const STATE_INACTIVE = 'INACTIVE';

    protected $table = 'rondin_grouping';

    protected $fillable = array(
        'key',
        'name',
        'cells_per_group',
        'description',
        'sort_order',
        'status'
    );

    public static function getRulesModel(?int $id = null): array
    {
        $unique = Rule::unique('rondin_grouping', 'key');

        if ($id !== null) {
            $unique->ignore($id, 'id');
        }

        return [
            'key' => [
                'required',
                'string',
                'max:50',
                $unique
            ],
            'name' => [
                'required',
                'string',
                'max:100'
            ],
            'cells_per_group' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647'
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
        ['column' => 'cells_per_group', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'description', 'type' => 'string', 'defaultValue' => '', 'required' => 'false'],
        ['column' => 'sort_order', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'status', 'type' => 'string', 'defaultValue' => 'ACTIVE', 'required' => 'true']
    ];

    protected $casts = [
        'cells_per_group' => 'integer',
        'sort_order' => 'integer'
    ];

    public $timestamps = true;

    protected $field_main = 'name';

    // ==========================================
    // MANAGEMENT DATA
    // ==========================================

    public static function getData(array $params = [])
    {
        $query = DB::table('rondin_grouping');

        if (!empty($params['status'])) {
            $query->where('status', $params['status']);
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
        return DB::table('rondin_grouping')
            ->where('id', $id)
            ->first();
    }

    public static function getDataByKey(string $key)
    {
        return DB::table('rondin_grouping')
            ->where('key', $key)
            ->first();
    }

    // ==========================================
    // RONDIN EDITOR CONFIGURATION
    // ==========================================

    public static function getDataConfig(): array
    {
        return DB::table('rondin_grouping')
            ->select(
                'id',
                'key',
                'name as label',
                'cells_per_group as cellsPerGroup'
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
                    'cellsPerGroup' => (int) $item->cellsPerGroup
                ];

            })
            ->all();
    }
}
