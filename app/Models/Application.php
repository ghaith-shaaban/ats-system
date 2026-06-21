<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable=['status','notes'];

    public function interviews()
    {
        return $this->hasMany(Interview::class,'application_id','id');
    }

    public function candidate()
    {
        return $this->belongsTo(CandidateProfile::class,'candidate_id','id');
    }

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class,'vacancy_id','id');
    }
}
