<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        // INSERT
        // adicionar um novo cliente

        // $new_client = [
        //     'client_name' => 'Amanda Ferreira',
        //     'email' => 'amanda.ferreira@gmail.com'
        // ];
        // DB::table('clients')->insert($new_client);

        // DB::table('clients')
        //     ->insert([
        //         'client_name' => 'Amanda Ferreira 2',
        //         'email' => 'amanda.ferreira2@gmail.com'
        //     ]);

        // adicionar dois clientes
        // DB::table('clients')
        //     ->insert([
        //         [
        //             'client_name' => 'cliente 1',
        //             'email' => 'cliente1@gmail.com',
        //             'created_at' => Carbon::now()   // opcional, se não for informado, o Laravel coloca a data atual
        //         ],
        //         [
        //             'client_name' => 'cliente 2',
        //             'email' => 'cliente2@gmail.com',
        //             'created_at' => Carbon::now()
        //         ]
        //     ]);

        // update
        // DB::table('clients')
        //     ->where('id', 1)
        //     ->update([
        //         'client_name' => 'Cliente Atualizado',
        //         'email' => 'cliente.alterado@gmail.com'
        //     ]);


        // DB::table('clients')
        //     ->where('client_name', 'Catarina Melany Cunha')
        //     ->update([
        //         'email' => 'novo.catarina@gmail.com'
        //     ]);


        // // DELETE - hard
        // DB::table('clients')
        //     ->where('id', 10)
        //     ->delete();

        // DELETE - soft
        DB::table('clients')
            ->where('id', 11)
            ->update([
                'deleted_at' => Carbon::now()
            ]);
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
