<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = 'perfis';
    public $timestamps = false;
    protected $fillable = ['nome', 'descricao'];

    public function usuario()
    {
        return $this->hasOne(Usuario::class, 'perfil_id');
    }
}
