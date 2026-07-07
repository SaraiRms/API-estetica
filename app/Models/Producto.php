<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    //
    protected $table = 'productos';

    public $timestamps = false;

    // Un producto puede estar en muchos pedidos (N:M)
    public function pedidos() {
        return $this->belongsToMany(Pedido::class, 'productos_pedido')
                    ->withPivot('cantidad','precio_unitario')
                    ->withTimestamps();
    }

    // (Opcional) Un producto puede pertenecer a un servicio
    public function servicio() {
        return $this->belongsTo(Servicio::class);
    }

    // Relación con CategoriaServicio
    public function categoria_servicios() {
        return $this->belongsTo(CategoriaServicio::class, 'id_categoriaServicio');
    }

    // Relación con CategoriaProducto
    public function categoria_productos() {
        return $this->belongsTo(CategoriaProducto::class, 'id_categoriaProducto');
    }

    // Relación con CategoriaEstilo
    public function categoria_estilos() {
        return $this->belongsTo(CategoriaEstilo::class, 'id_categoriaEstilo');
    }
}
