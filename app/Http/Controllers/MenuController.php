<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        // Untuk sementara kita return view kosong
        // Nanti bisa ditambahkan query untuk mengambil data menu dari database
        return view('menu.index');
    }
}
