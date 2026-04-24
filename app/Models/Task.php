<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //
    protected $fillable = ["company_id", "user_id", "title", "description", "status", "due_date"] ;
}
