<?php

namespace App\Livewire;

use App\Models\Interesado;
use Livewire\Component;

class SolicitudBadge extends Component
{
    public $pendientes = 0;

    public function mount()
    {
        $this->pendientes = Interesado::where('estado', 'pendiente')->count();
    }

    public function actualizar()
    {
        $this->pendientes = Interesado::where('estado', 'pendiente')->count();
    }

    public function render()
    {
        return view('livewire.solicitud-badge');
    }
}
