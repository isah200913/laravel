<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Produto extends Controller
{
    function listar(){
        $produtos = [
            "produto1" => ["id" => 1, "nome" => "computador", "preco" => 10000],
            "produto2" => ["id" => 2, "nome" => "notebook", "preco" => 5500],
            "produto3" => ["id" => 3, "nome" => "teclado", "preco" => 150],
            "produto4" => ["id" => 4, "nome" => "mouse", "preco" => 80],
            "produto5" => ["id" => 5, "nome" => "monitor", "preco" => 1200],
            "produto6" => ["id" => 6, "nome" => "impressora", "preco" => 900],
            "produto7" => ["id" => 7, "nome" => "scanner", "preco" => 700],
            "produto8" => ["id" => 8, "nome" => "cadeira gamer", "preco" => 1300],
            "produto9" => ["id" => 9, "nome" => "mesa de escritório", "preco" => 800],
            "produto10" => ["id" => 10, "nome" => "webcam", "preco" => 250],
            "produto11" => ["id" => 11, "nome" => "headset", "preco" => 300],
            "produto12" => ["id" => 12, "nome" => "caixa de som", "preco" => 400],
            "produto13" => ["id" => 13, "nome" => "HD externo", "preco" => 500],
            "produto14" => ["id" => 14, "nome" => "SSD", "preco" => 600],
            "produto15" => ["id" => 15, "nome" => "pen drive", "preco" => 50],
            "produto16" => ["id" => 16, "nome" => "roteador", "preco" => 350],
            "produto17" => ["id" => 17, "nome" => "switch", "preco" => 450],
            "produto18" => ["id" => 18, "nome" => "placa de vídeo", "preco" => 2500],
            "produto19" => ["id" => 19, "nome" => "memória RAM", "preco" => 300],
            "produto20" => ["id" => 20, "nome" => "processador", "preco" => 2000],
            "produto21" => ["id" => 21, "nome" => "placa-mãe", "preco" => 1200],
            "produto22" => ["id" => 22, "nome" => "fonte", "preco" => 500],
            "produto23" => ["id" => 23, "nome" => "gabinete", "preco" => 450],
            "produto24" => ["id" => 24, "nome" => "cooler", "preco" => 200],
            "produto25" => ["id" => 25, "nome" => "nobreak", "preco" => 700],
            "produto26" => ["id" => 26, "nome" => "projetor", "preco" => 1800],
        ];

        return view('estoque', ["produtos" =>$produtos]);
        
    }

    
}

