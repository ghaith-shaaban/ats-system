<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruiterProfile extends Model
{
    protected $fillable=['role_in_company'];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id');
    }

    public function vacancies()
    {
        return $this->hasMany(Vacancy::class,'recruiter_id','id');
    }
}
