<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaServicio extends Model
{
    protected $table = 'categoria_servicios';
    public $timestamps = false;

    public function productos() {
        return $this->hasMany(Producto::class, 'id_categoriaServicio');
    }
}
