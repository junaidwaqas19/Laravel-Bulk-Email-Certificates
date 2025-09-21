<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventTemplate extends Model
{
    use HasFactory;
    protected $fillable = ['name','slug_name','template_code'];

    public function importData()
    {
        return $this->hasMany(ImportData::class, 'event_detail_id');
    }


}
