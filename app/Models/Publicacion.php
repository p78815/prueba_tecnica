<?php
use Illuminate\Database\Eloquent\SoftDeletes;
#namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['titulo', 'contenido', 'estado', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
