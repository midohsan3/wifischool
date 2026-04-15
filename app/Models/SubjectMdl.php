<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class SubjectMdl extends Model
{
    use Notifiable,SoftDeletes;

    protected $table ='subjects';

    protected $primaryKey ='id';

    protected $fillable = [
        'name_en', 'name_ar', 'status'
    ];

    protected $date = ['deleted_at'];
}
