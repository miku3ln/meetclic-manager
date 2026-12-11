<?php

namespace App\Models\Rondin;

use App\Models\ModelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RondinScoreMedia extends ModelManager
{
    const TYPE_VIDEO = 'VIDEO';
    const TYPE_AUDIO = 'AUDIO';
    const PROVIDER_YOUTUBE = 'YOUTUBE';
    const POSITION_TOP = 'top';
    const POSITION_BOTTOM = 'bottom';
    const POSITION_SIDE = 'side';

    protected $table = 'rondin_score_media';
    protected $fillable = [
        'rondin_score_id',
        'type',
        'provider',
        'external_id',
        'url',
        'position',
        'enabled',
        'autoplay',
        'allow_fullscreen',
        'sort_order',
        'configuration',
    ];

    public static function getRulesModel(?int $id = null): array
    {
        return [
            'rondin_score_id' => ['required', 'integer', 'min:1', 'exists:rondin_score,id'],
            'type' => ['required', 'in:VIDEO,AUDIO'],
            'provider' => ['required', 'string', 'max:30'],
            'external_id' => ['nullable', 'string', 'max:150'],
            'url' => ['required', 'url', 'max:1000'],
            'position' => ['required', 'in:top,bottom,side'],
            'enabled' => ['required', 'boolean'],
            'autoplay' => ['required', 'boolean'],
            'allow_fullscreen' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'configuration' => ['nullable', 'array'],
        ];
    }

    protected $attributesData = [
        ['column' => 'rondin_score_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'type', 'type' => 'string', 'defaultValue' => 'VIDEO', 'required' => 'true'],
        ['column' => 'provider', 'type' => 'string', 'defaultValue' => 'YOUTUBE', 'required' => 'true'],
        ['column' => 'external_id', 'type' => 'string', 'defaultValue' => null, 'required' => 'false'],
        ['column' => 'url', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'position', 'type' => 'string', 'defaultValue' => 'bottom', 'required' => 'true'],
        ['column' => 'enabled', 'type' => 'boolean', 'defaultValue' => true, 'required' => 'true'],
        ['column' => 'autoplay', 'type' => 'boolean', 'defaultValue' => false, 'required' => 'true'],
        ['column' => 'allow_fullscreen', 'type' => 'boolean', 'defaultValue' => true, 'required' => 'true'],
        ['column' => 'sort_order', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'configuration', 'type' => 'array', 'defaultValue' => null, 'required' => 'false'],
    ];

    protected $casts = [
        'rondin_score_id' => 'integer',
        'enabled' => 'boolean',
        'autoplay' => 'boolean',
        'allow_fullscreen' => 'boolean',
        'sort_order' => 'integer',
        'configuration' => 'array',
    ];

    public $timestamps = true;
    protected $field_main = 'url';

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

    public static function getDataConfig(int $scoreId, bool $available = true): array
    {
        $video = self::getDataByScore($scoreId)->first(fn ($row) => $row->provider === self::PROVIDER_YOUTUBE && $row->type === self::TYPE_VIDEO);
        return ['youtube' => [
            'available' => $available, 'enabled' => $video ? (bool) $video->enabled : false,
            'url' => $video->url ?? '', 'position' => $video->position ?? 'bottom',
            'autoplay' => $video ? (bool) $video->autoplay : false,
            'allowFullscreen' => $video ? (bool) $video->allow_fullscreen : true,
        ]];
    }
}
