<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Hasil extends Model { public $timestamps=false; protected $table='hasil'; protected $fillable=['sesi_id','alternatif_id','d_plus','d_minus','nilai_v','peringkat']; protected $casts=['d_plus'=>'float','d_minus'=>'float','nilai_v'=>'float']; public function alternatif(){return $this->belongsTo(Alternatif::class,'alternatif_id');} }
