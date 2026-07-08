<?php

namespace App\Livewire;

use Livewire\Component;

class MetodoPagoForm extends Component
{
    public $metodoPago = '';

    public $banco = '';
    public $titular = '';
    public $cvv = '';
    public $fecha_vencimiento = '';

    public function seleccionar($metodo)
    {
        $this->metodoPago = $metodo;
    }

    public function render()
    {
        return view('livewire.metodo-pago-form');
    }
}
