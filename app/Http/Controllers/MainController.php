<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        DB::connection()->getPdo(); // Testando a conexão com o banco de dados
        echo "OK!";
    }
}
