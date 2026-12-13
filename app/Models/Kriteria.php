<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kriteria extends Model { protected $table='kriteria'; protected $fillable=['kode','nama','atribut','tipe_input','bobot','bobot_desimal','is_default']; protected $casts=['bobot'=>'float','bobot_desimal'=>'float','is_default'=>'boolean']; public function nilai(){return $this->hasMany(Nilai::class,'kriteria_id');} }
