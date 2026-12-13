<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Alternatif extends Model { protected $table='alternatif'; protected $primaryKey='id'; protected $fillable=['kode','nama','varian','keterangan','is_default']; public function nilai(){return $this->hasMany(Nilai::class,'alternatif_id');} }
