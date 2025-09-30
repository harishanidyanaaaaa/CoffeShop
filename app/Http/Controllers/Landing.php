<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class Landing extends Controller
{
    public function index()
    {
        $menu = Menu::all();
        return view('after',compact('menu'));
    }
}
