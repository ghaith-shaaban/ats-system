<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable=['name','website','industry','location','description'];

    public function vacancies()
    {
        return $this->hasMany(Vacancy::class,'company_id','id');
    }

    public function recruiters()
    {
        return $this->hasMany(RecruiterProfile::class,'company_id','id');
    }
}
