<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('lobby',function (User $user){
    return [
        'name'=>$user->name,
        'email'=>$user->email,
        'uuid'=>str($user->email)->replace('@test.com',''),
    ];
});
