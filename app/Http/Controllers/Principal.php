<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Principal extends Controller
{
    function index(){
       return view('pagina-principal');
    }

    
}
class Sobre extends Controller
{
    function sobre(){
       return view('pagina-sobre');
    }

    
}
class Contato extends Controller
{
    function contato(){
       return view('pagina-contato');
    }

    
}


