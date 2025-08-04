<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        // as queries são comandos no php que interagem com o bd, como se fossem comandos SQL

        $clients = DB::table('clients')->get(); // SELECT * FROM clients

        // $this->showRawData($clients); 
        $this->showRawTable($clients);
    }

    private function showRawData($data)
    {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    private function showRawTable($data)
    {
        echo '<table border="1">';
        // header
        echo '<tr>';
        foreach ($data[0] as $key => $value) {
            echo '<th>' . $key . '</th>';
        }
        echo '<tr>';
        // data
        foreach ($data as $row) {
            echo '<tr>';
            foreach ($row as $key => $value) {
                echo '<td>' . $value . '</td>';
            }
            echo '</tr>';
        }
        echo '<table>';
    }
}
