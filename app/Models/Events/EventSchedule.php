<?php

namespace App\Models\Events;

use App\Models\ModelManager;

class EventSchedule extends ModelManager
{
    const STATE_ACTIVE = 'ACTIVE';
    const STATE_INACTIVE = 'INACTIVE';

    protected $table = 'event_schedule';

    protected $fillable = [

        'event_id',
        'start_at',
        'end_at',
        'state'

    ];

    protected $casts = [

        'event_id' => 'integer',
        'start_at' => 'datetime',
        'end_at' => 'datetime'

    ];

    public $timestamps = true;

    public function event()
    {
        return $this->belongsTo(
            Event::class,
            'event_id',
            'id'
        );
    }
}
