<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaEstilo extends Model
{
    protected $table = 'categoria_estilos';
    public $timestamps = false;

    public function productos() {
        return $this->hasMany(Producto::class, 'id_categoriaEstilo');
    }
}
