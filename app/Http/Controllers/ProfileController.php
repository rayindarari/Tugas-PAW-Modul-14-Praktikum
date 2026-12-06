<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller

{

 public function __invoke(Request $request): View
 {
 $userAktif = Auth::user();

 return view('profile', [
 'pageTitle' => 'My Profile',
 'userAktif' => $userAktif,
        ]);
    }
}


