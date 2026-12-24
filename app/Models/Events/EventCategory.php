<?php

namespace App\Models\Events;

use App\Models\ModelManager;

class EventCategory extends ModelManager
{
    const STATE_ACTIVE = 'ACTIVE';
    const STATE_INACTIVE = 'INACTIVE';

    protected $table = 'event_category';

    protected $fillable = [
        'name',
        'icon',
        'state',
    ];

    public $timestamps = true;

    public function events()
    {
        return $this->hasMany(Event::class, 'event_category_id', 'id');
    }
}
