<?php

namespace App\Livewire;

use App\Models\Follow;
use App\Models\User;
use Livewire\Component;

class Addfollow extends Component
{

    public $username;

    public function save() {
        if(!auth()->check()){
            abort(403, 'Unauthorized');
        }

        $user = User::where('username', $this->username)->first();

        if($user->id == auth()->user()->id){
            return back()->with('failure', 'Você não pode serguir você mesmo');
        }

        $existCheck = Follow::where([['user_id', '=', auth()->user()->id], ['followeduser', '=', $user->id]])->count();

        if($existCheck){
            return back()->with('failure', 'Você já está seguindo '. $user->username);
        }

        $newFollow = new Follow();
        $newFollow->user_id = auth()->user()->id;
        $newFollow->followeduser = $user->id;
        $newFollow->save();

        session()->flash('success', 'Seguindo Usuário');
        
        return $this->redirect("/profile/{$this->username}", navigate: true);
    }

    public function render()
    {
        return view('livewire.addfollow');
    }
}
