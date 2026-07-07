<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaProducto extends Model
{
    protected $table = 'categoria_productos';
    public $timestamps = false;

    public function productos() {
        return $this->hasMany(Producto::class, 'id_categoriaProducto');
    }
}
