<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nombre',
        'documento',
        'email',
        'telefono',
        'direccion',
    ];

    public function facturas()
    {
        return $this->hasMany(Factura::class, 'cliente_id', 'id');
    }
}
