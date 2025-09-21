<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug_name',
        'start_date',
        'end_date',
        'event_status',
        'ready_mail',
        'event_template_id',
    ];
    public function eventTemplate()
    {
        return $this->belongsTo(EventTemplate::class, 'event_template_id');
    }
    public function importData()
    {
        return $this->hasMany(ImportData::class);
    }
}
