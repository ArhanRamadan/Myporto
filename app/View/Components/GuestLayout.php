<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    public function render(): View
    {
        // Tetap ke layout guest, bukan langsung ke login
        return view('layouts.guest');
    }
}
