<?php

namespace App\Models\Rondin;

use App\Models\ModelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RondinInstrument extends ModelManager
{
    const STATE_ACTIVE = 'ACTIVE';
    const STATE_INACTIVE = 'INACTIVE';

    protected $table = 'rondin_instrument';

    protected $fillable = array(
        'key',
        'name',
        'total_cells',
        'description',
        'sort_order',
        'status'
    );

    public static function getRulesModel(?int $id = null): array
    {
        $unique = Rule::unique('rondin_instrument', 'key');

        if ($id !== null) {
            $unique->ignore($id, 'id');
        }

        return [
            'key' => [
                'required',
                'string',
                'max:80',
                $unique
            ],
            'name' => [
                'required',
                'string',
                'max:150'
            ],
            'total_cells' => [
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
        ['column' => 'total_cells', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'description', 'type' => 'string', 'defaultValue' => '', 'required' => 'false'],
        ['column' => 'sort_order', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'status', 'type' => 'string', 'defaultValue' => 'ACTIVE', 'required' => 'true']
    ];

    protected $casts = [
        'total_cells' => 'integer',
        'sort_order' => 'integer'
    ];

    public $timestamps = true;

    protected $field_main = 'name';

    // ==========================================
    // MANAGEMENT DATA
    // ==========================================

    public static function getData(array $params = [])
    {
        $query = DB::table('rondin_instrument');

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
        return DB::table('rondin_instrument')
            ->where('id', $id)
            ->first();
    }

    public static function getDataByKey(string $key)
    {
        return DB::table('rondin_instrument')
            ->where('key', $key)
            ->first();
    }

    // ==========================================
    // RONDIN EDITOR CONFIGURATION
    // ==========================================

    public static function getDataConfig(): array
    {
        return DB::table('rondin_instrument')
            ->select(
                'id',
                'key',
                'name as label',
                'total_cells as totalCells'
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
                    'totalCells' => (int) $item->totalCells
                ];

            })
            ->all();
    }
}
