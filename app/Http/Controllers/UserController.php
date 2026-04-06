<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function registerUser(Request $request){
        $fillable = $request->validate([
            'registername' => 'required',
            'registeremail' => 'required',
            'registerpassword' => 'required'
        ]);

        $fillable['registerpassword'] = bcrypt($fillable['registerpassword']);

        $user = User::create([
            'name' => $fillable['registername'],
            'email' => $fillable['registeremail'],
            'password' => $fillable['registerpassword'],
            'role' => "user"
        ]);
        auth()->login($user);
        return redirect('/');
    }

    public function editUser(User $user){
        return view('useredit', compact('user'));
    }

    public function updateUser(User $user, Request $request){
        $fillable = $request->validate([
            'editname' => 'required',
            'editemail' => 'required',
            'editrole' => 'required'
        ]);

        $user->update([
            'name' => $fillable['editname'],
            'email' => $fillable['editemail'],
            'role' => $fillable['editrole']
        ]);
        return redirect('/users');
    }
    public function deleteUser(User $user){
        $user->delete();
        return redirect('/users');
    }

    public function loginUser(Request $request){
        $fillable = $request ->validate([
            'loginname' => 'required',
            'loginemail' => 'required',
            'loginpassword'=> 'required'
        ]);

        if(auth()->attempt(['email' => $fillable['loginemail'], 'password' => $fillable['loginpassword']])){
            $request->session()->regenerate();
        }
        return redirect('/');
    }
    public function logoutUser(){
        auth()->logout();
        return redirect('/');
    }
}
