<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'facturas';

    protected $primaryKey = 'id';

    protected $fillable = [
        'cliente_id',
        'modo_pago',
        'estado',
        'fecha',
        'impuestos',
        'total',
    ];

    protected $casts = [
        'fecha' => 'date',
        'impuestos' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleFactura::class, 'factura_id', 'id');
    }
}
