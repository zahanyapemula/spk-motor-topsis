<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Nilai extends Model { protected $table='nilai'; protected $fillable=['alternatif_id','kriteria_id','nilai']; protected $casts=['nilai'=>'float']; public function alternatif(){return $this->belongsTo(Alternatif::class,'alternatif_id');} public function kriteria(){return $this->belongsTo(Kriteria::class,'kriteria_id');} }
