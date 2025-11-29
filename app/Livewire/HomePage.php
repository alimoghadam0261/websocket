<?php

namespace App\Livewire;

use App\Events\EmojiBroadcast;
use Livewire\Component;

class HomePage extends Component
{
    public function broadcast($emoji)
    {
       event(new EmojiBroadcast($emoji));
}
}
