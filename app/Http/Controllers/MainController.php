<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        // as queries são comandos no php que interagem com o bd, como se fossem comandos SQL


        // devolvendo todos os dados de uma tabela
        // $clients = DB::table('clients')->get(); // SELECT * FROM clients


        // apresentando num array associativo
        // $clients = DB::table('clients')->get()->toArray(); // converte o resultado para um array


        // apresentando num array de arrays associativo
        // $results = DB::table('products')->get()->map(function ($item) {
        //     return (array) $item; // converte cada item do resultado para um array associativo
        // });


        // apresentando os dados a partir dos resultados
        // $products = DB::table('products')->get();
        // foreach ($products as $product) {
        //     echo $product->product_name . '<br>';
        // }


        // obter apenas algumas colunas
        // $products = DB::table('products')->get(['product_name', 'price']);


        // pluck - obter de forma simples os dados de uma coluna específica
        // $results = DB::table('products')->pluck('product_name');


        // devolver apenas a primeira linha de um resultado
        // $results = DB::table('products')->get()->first();


        // devolver apenas a ultima linha de um resultado
        // $results = DB::table('products')->get()->last();


        // SELECT *FROM products WHERE id = 10
        // $results = DB::table('products')->find(10);


        // select com where
        // $products = DB::table('products')->where('id', ">=", 10)->get();

        // $products = DB::table('products')->select('product_name', 'price')->get();

        // $products = DB::table('products')->select('product_name')->get();

        // $products = DB::table('products')
        //     ->where('price', '>', 70)
        //     ->get();
        // SELECT * FROM products WHERE price > 70

        // $products = DB::table('products')
        //     ->where('price', '>', 50)
        //     ->where('product_name', 'like', 'A%') // produtos que começam com a letra A
        //     ->get();
        // SELECT * FROM products WHERE price > 50 AND product_name LIKE 'A%'

        // $products = DB::table('products')
        //     ->where('price', '>', 80)
        //     ->orWhere('product_name', 'like', 'A%') // produtos que começam com a letra A
        //     ->get();
        // SELECT * FROM products WHERE price > 80 OR product_name LIKE 'A%'

        // $products = DB::table('products')
        //     ->where([
        //         ['price', '>', 80],
        //         ['product_name', 'like', 'A%'], // produtos que começam com a letra A
        //     ])->get();

        // $products = DB::table('products')
        //     ->where('price', '>', 90)
        //     ->orWhere(function (Builder $query) {
        //         $query->where('product_name', 'Banana')
        //             ->orWhere('product_name', 'Cereja');
        //     })->get();


        // $products = DB::table('products')
        //     ->where('product_name', 'not like', 'M%')
        //     ->get();

        // mesma coisa que o código acima, mas com o método whereNotLike
        // $products = DB::table('products')
        //     ->whereNot('product_name', 'like', 'M%')
        //     ->get();


        // $results = DB::table('clients')
        //     ->whereAny(['client_name', 'email'], 'like', '%va%')
        //     ->get();


        // $products = DB::table('products')
        //     ->whereBetween('price', [25, 50]) // produtos com preço entre 25 e 50
        //     ->get();
        // SELECT * FROM products WHERE price BETWEEN 25 AND 50


        // $products = DB::table('products')
        //     ->whereNotBetween('price', [25, 50]) // produtos com preço entre 25 e 50
        //     ->get();
        // SELECT * FROM products WHERE price NOT BETWEEN 25 AND 50


        // $products = DB::table('products')
        //     ->whereIn('id', [1, 3, 5]) // produtos com id 1, 3 ou 5
        //     ->get();
        // SELECT * FROM products WHERE id = 1 OR id = 3 OR id = 5


        // $products = DB::table('products')
        //     ->whereNotIn('id', [1, 3, 5]) // produtos com id 1, 3 ou 5
        //     ->get();


        // $clients = DB::table('clients')
        //     ->whereNotNull('deleted_at') // produtos que foram deletados (soft delete)
        //     ->get();
        // SELECT * FROM clients WHERE deleted_at IS NOT NULL


        // $clients = DB::table('clients')
        //     ->whereDate('created_at', '2032-01-22')
        //     ->get();


        // $clients = DB::table('clients')
        //     ->whereDay('created_at', '10')
        //     ->get();



        // $this->showRawData($products);
        // $this->showRawTable($clients);

        // =========================================

        // queres ir buscar dados agregados
        // $count = DB::table('products')->count(); // conta o número de produtos
        // $max_prince = DB::table('products')->max('price'); // preço máximo dos produtos
        // $min_prince = DB::table('products')->min('price'); // preço mínimo
        // $avg_prince = DB::table('products')->avg('price'); // preço médio dos produtos
        // $sum_princes = DB::table('products')->sum('price'); // soma dos preços dos produtos    

        // echo "<pre>";
        // print_r([
        //     'count' => $count,
        //     'max_price' => $max_prince,
        //     'min_price' => $min_prince,
        //     'avg_price' => $avg_prince,
        //     'sum_prices' => $sum_prince,
        // ]);


        // ordernar os produtos por preço decrescente
        // $results = DB::table('products')
        //     ->orderBy('price', 'desc') // ordem decrescente
        //     ->get();
        // $this->showRawTable($results);

        // buscar apenas os produtos com os 3 preços mais altos
        // $results = DB::table('products')
        //     ->orderBy('price', 'desc') // ordem decrescente
        //     ->limit(3) // limita o resultado a 3 produtos
        //     ->get();
        // $this->showRawTable($results);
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
