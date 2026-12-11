<?php

namespace App\Models\Rondin;

use App\Models\ModelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RondinScoreImage extends ModelManager
{

    const TYPE_IMAGE = 'IMAGE';
    const TYPE_QR = 'QR';
    const TYPE_LOGO = 'LOGO';

    protected $table = 'rondin_score_image';
    protected $fillable = [
        'rondin_score_id',
        'type',
        'disk',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'position_x',
        'position_y',
        'width',
        'height',
        'z_index',
        'configuration',
    ];
    public function score()
    {
        return $this->belongsTo(
            RondinScore::class,
            'rondin_score_id',
            'id'
        );
    }
    public static function getRulesModel(?int $id = null): array
    {
        return [
            'rondin_score_id' => ['required', 'integer', 'min:1', 'exists:rondin_score,id'],
            'type' => ['required', 'in:IMAGE,QR,LOGO'],
            'disk' => ['required', 'string', 'max:50'],
            'file_path' => ['required', 'string', 'max:500'],
            'original_name' => ['nullable', 'string', 'max:255'],
            'mime_type' => ['required', 'in:image/png,image/jpeg,image/webp'],
            'file_size' => ['required', 'integer', 'between:0,2097152'],
            'position_x' => ['required', 'numeric', 'min:0', 'max:100'],
            'position_y' => ['required', 'numeric', 'min:0', 'max:100'],
            'width' => ['required', 'numeric', 'between:5,80'],
            'height' => ['nullable', 'numeric', 'gt:0', 'max:100'],
            'z_index' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'configuration' => ['nullable', 'array'],
        ];
    }

    protected $attributesData = [
        ['column' => 'rondin_score_id', 'type' => 'integer', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'type', 'type' => 'string', 'defaultValue' => 'IMAGE', 'required' => 'true'],
        ['column' => 'disk', 'type' => 'string', 'defaultValue' => 'local', 'required' => 'true'],
        ['column' => 'file_path', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'original_name', 'type' => 'string', 'defaultValue' => null, 'required' => 'false'],
        ['column' => 'mime_type', 'type' => 'string', 'defaultValue' => '', 'required' => 'true'],
        ['column' => 'file_size', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'position_x', 'type' => 'double', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'position_y', 'type' => 'double', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'width', 'type' => 'double', 'defaultValue' => '20', 'required' => 'true'],
        ['column' => 'height', 'type' => 'double', 'defaultValue' => null, 'required' => 'false'],
        ['column' => 'z_index', 'type' => 'integer', 'defaultValue' => '0', 'required' => 'true'],
        ['column' => 'configuration', 'type' => 'array', 'defaultValue' => null, 'required' => 'false'],
    ];

    protected $casts = [
        'rondin_score_id' => 'integer',
        'file_size' => 'integer',
        'position_x' => 'double',
        'position_y' => 'double',
        'width' => 'double',
        'height' => 'double',
        'z_index' => 'integer',
        'configuration' => 'array',
    ];

    public $timestamps = true;
    protected $field_main = 'original_name';



    public static function getDataById(int $id)
    {
        return self::query()->find($id);
    }

    // Internal query; the score must be authorized by the caller.
    public static function getDataByScore(int $scoreId)
    {
        return self::query()->where('rondin_score_id', $scoreId)
            ->orderBy('z_index')->orderBy('id')->get();
    }

    public function toEditorData(callable $imageUrl): array
    {
        return ['id' => (int) $this->id, 'src' => $imageUrl($this),
            'x' => (float) $this->position_x, 'y' => (float) $this->position_y,
            'width' => (float) $this->width];
    }

    public static function getDataConfig(int $scoreId, callable $imageUrl): array
    {
        return self::getDataByScore($scoreId)->map(fn ($row) => $row->toEditorData($imageUrl))->all();
    }
}
