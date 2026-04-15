<?php

namespace App\Models;

use App\Models\LevelMdl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class StageMdl extends Model
{
    use Notifiable,SoftDeletes;

    protected $table='stages';

    protected $primaryKey = 'id';

    protected $fillable   = [
        'name_en', 'name_ar'
    ];

    protected $date = ['deleted_at'];

    /*
    ===========================
    * RELATIONSHIPS
    ===========================
    */
    public function levelStage(){
        return $this->hasMany(LevelMdl::class, 'stage_id');
    }
}
