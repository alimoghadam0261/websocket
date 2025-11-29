<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Rule;
use Livewire\Component;

class Login extends Component
{
    public $name;

    protected $rules = [
        'name' => 'required|min:3',
    ];

    /**
     * @throws \Exception
     */
    public function save()
    {
        $this->validate();
        $test = md5(Str::random(4).'-'.md5($this->name).time());

       $user =  User::create([
            'name'=>trim($this->name).random_int(1000,9999),
            'email'=>$test.'@test.com'
        ]);
auth()->login($user);
       $this->redirectRoute('home',navigate: true);
    }

    public function render()
    {
        return view('livewire.login');
    }
}
