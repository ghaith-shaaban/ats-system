<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable=['title','description','employment_type','salary_min','salary_max','status'];

    public function applications()
    {
        return $this->hasMany(Application::class,'vacancy_id','id');
    }

    public function recruiter()
    {
        return $this->belongsTo(RecruiterProfile::class,'recruiter_id','id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id');
    }
}
