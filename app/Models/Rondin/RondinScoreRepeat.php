<?php

namespace App\Models\Rondin;

use App\Models\ModelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RondinScoreRepeat extends ModelManager
{

    protected $table = 'rondin_score_repeat';
    protected $fillable = [
        'rondin_score_id',
        'start_action_id',
        'end_action_id',
        'repeat_count',
        'position_x',
        'sort_order',
        'configuration',
    ];

    public static function getRulesModel(?int $id = null): array
    {
        return [
            'rondin_score_id' => ['required', 'integer', 'min:1', 'exists:rondin_score,id'],
            'start_action_id' => ['required', 'integer', 'min:1', 'exists:rondin_score_action,id'],
            'end_action_id' => ['required', 'integer', 'min:1', 'exists:rondin_score_action,id'],
            'repeat_count' => ['required', 'integer', 'between:2,16'],
            'position_x' => ['required', 'numeric', 'min:0', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'configuration' => ['nullable', 'array'],
        ];
    }

    protected $attributesData = [
        ['column' => 'rondin_score_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'start_action_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'end_action_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'repeat_count', 'type' => 'integer', 'defaultValue' => '2', 'required' => 'true'],
        ['column' => 'position_x', 'type' => 'double', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'sort_order', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'configuration', 'type' => 'array', 'defaultValue' => null, 'required' => 'false'],
    ];

    protected $casts = [
        'rondin_score_id' => 'integer',
        'start_action_id' => 'integer',
        'end_action_id' => 'integer',
        'repeat_count' => 'integer',
        'position_x' => 'double',
        'sort_order' => 'integer',
        'configuration' => 'array',
    ];

    public $timestamps = true;
    protected $field_main = 'repeat_count';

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

    public function startAction()
    {
        return $this->belongsTo(RondinScoreAction::class, 'start_action_id');
    }

    public function endAction()
    {
        return $this->belongsTo(RondinScoreAction::class, 'end_action_id');
    }

    public function toEditorData(array $indices): array
    {
        $start = $indices[$this->start_action_id] ?? null;
        $end = $indices[$this->end_action_id] ?? null;
        if ($start === null || $end === null || $start > $end) {
            throw new \UnexpectedValueException('Invalid repeat range: '.$this->id);
        }
        return ['start' => $start, 'end' => $end, 'x' => (float) $this->position_x, 'count' => (int) $this->repeat_count];
    }

    public static function getDataConfig(int $scoreId): array
    {
        $indices = RondinScoreAction::getDataByScore($scoreId)->values()
            ->mapWithKeys(fn ($row, $index) => [$row->id => $index])->all();
        return self::getDataByScore($scoreId)->map(fn ($row) => $row->toEditorData($indices))->all();
    }
}
