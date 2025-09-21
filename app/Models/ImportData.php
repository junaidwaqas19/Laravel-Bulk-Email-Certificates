<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportData extends Model
{
    use HasFactory;

    protected $fillable=['name','email','user_id','event_detail_id','certificate_status'];
    public function eventDetail()
    {
        return $this->belongsTo(EventDetail::class);
    }
}
