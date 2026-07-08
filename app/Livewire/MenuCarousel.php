<?php

namespace App\Livewire;

use App\Models\Menu;
use Livewire\Component;

class MenuCarousel extends Component
{
    public $menus;
    public $currentIndex = 0;

    public function mount()
    {
        $this->menus = Menu::withCount('viandas')->orderBy('id', 'desc')->get();
    }

    public function next()
    {
        if ($this->currentIndex < $this->menus->count() - 1) {
            $this->currentIndex++;
        } else {
            $this->currentIndex = 0;
        }
    }

    public function prev()
    {
        if ($this->currentIndex > 0) {
            $this->currentIndex--;
        } else {
            $this->currentIndex = $this->menus->count() - 1;
        }
    }

    public function goTo($index)
    {
        $this->currentIndex = $index;
    }

    public function render()
    {
        return view('livewire.menu-carousel');
    }
}
