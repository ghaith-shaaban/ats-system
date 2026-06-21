<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    protected $fillable=['scheduled_at','type','notes','result'];

    public function application()
    {
        return $this->belongsTo(Application::class,'application_id','id');
    }
}
