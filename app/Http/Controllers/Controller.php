<?php

namespace App\Http\Controllers;

use App\Models\Items;

abstract class Controller
{
    public function index()
    {
        $itemList = Items::all();
        return view('index', compact('itemList'));
    }
}
