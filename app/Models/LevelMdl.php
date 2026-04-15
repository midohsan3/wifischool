<?php

namespace App\Models;

use App\Models\StageMdl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class LevelMdl extends Model
{
    use Notifiable,SoftDeletes;

    protected $table='levels';

    protected $primaryKey ='id';

    protected $fillable = [
        'stage_id', 'name_en','name_ar', 'level_number'
    ];

    protected $date = ['deleted_at'];

    /*
    ===========================
    * RELATIONSHIPS
    ===========================
    */
    public function stageLevel(){
        return $this->belongsTo(StageMdl::class, 'stage_id');
    }
}
