<?php

namespace App\Models\Rondin;

use App\Models\ModelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RondinScoreAction extends ModelManager
{
    const TYPE_REST = 'rest';
    const TYPE_BLOW = 'blow';
    const TYPE_DRAW = 'draw';
    const TYPE_BLOW_SLIDE = 'blow-slide';
    const TYPE_DRAW_SLIDE = 'draw-slide';
    const TYPE_REPEAT = 'repeat';
    const REGISTER_NORMAL = 'normal';
    const REGISTER_LOW = 'low';
    const REGISTER_HIGH = 'high';

    protected $table = 'rondin_score_action';
    protected $fillable = [
        'rondin_score_id',
        'sort_order',
        'type',
        'cell',
        'target_cell',
        'count',
        'register',
        'beats',
        'configuration',
    ];

    public static function getRulesModel(?int $id = null): array
    {
        return [
            'rondin_score_id' => ['required', 'integer', 'min:1', 'exists:rondin_score,id'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'type' => ['required', 'in:rest,blow,draw,blow-slide,draw-slide,repeat'],
            'cell' => ['required', 'integer', 'min:1'],
            'target_cell' => ['nullable', 'integer', 'min:1'],
            'count' => ['required', 'integer', 'between:1,16'],
            'register' => ['required', 'in:normal,low,high'],
            'beats' => ['required', 'numeric', 'between:0.25,16'],
            'configuration' => ['nullable', 'array'],
        ];
    }

    protected $attributesData = [
        ['column' => 'rondin_score_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'sort_order', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'type', 'type' => 'string', 'defaultValue' => 'rest', 'required' => 'true'],
        ['column' => 'cell', 'type' => 'integer', 'defaultValue' => '1', 'required' => 'true'],
        ['column' => 'target_cell', 'type' => 'integer', 'defaultValue' => null, 'required' => 'false'],
        ['column' => 'count', 'type' => 'integer', 'defaultValue' => '1', 'required' => 'true'],
        ['column' => 'register', 'type' => 'string', 'defaultValue' => 'normal', 'required' => 'true'],
        ['column' => 'beats', 'type' => 'double', 'defaultValue' => '1', 'required' => 'true'],
        ['column' => 'configuration', 'type' => 'array', 'defaultValue' => null, 'required' => 'false'],
    ];

    protected $casts = [
        'rondin_score_id' => 'integer',
        'sort_order' => 'integer',
        'cell' => 'integer',
        'target_cell' => 'integer',
        'count' => 'integer',
        'beats' => 'double',
        'configuration' => 'array',
    ];

    public $timestamps = true;
    protected $field_main = 'type';

    public function score()
    {
        return $this->belongsTo(RondinScore::class, 'rondin_score_id');
    }

    public static function getDataById(int $id)
    {
        return self::query()->find($id);
    }

    // Internal query; the score must be authorized by the caller.
    public static function getDataByScore(int $scoreId)
    {
        return self::query()->where('rondin_score_id', $scoreId)
            ->orderBy('sort_order')->orderBy('id')->get();
    }

    public function toEditorData(): array
    {
        return [
            'type' => $this->type, 'cell' => (int) $this->cell,
            'target' => (int) ($this->target_cell ?? $this->cell),
            'count' => (int) $this->count, 'register' => $this->register,
            'beats' => (float) $this->beats,
            'start' => (int) ($this->configuration['start'] ?? 1),
            'end' => (int) ($this->configuration['end'] ?? 1),
        ];
    }

    public static function getDataConfig(int $scoreId): array
    {
        return self::getDataByScore($scoreId)->map(fn ($row) => $row->toEditorData())->all();
    }
}
