<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class operacionController extends Controller
{
    public function index(){
        return view('operacion');
    }
    
    public function operaciones(Request $request){
    $a = $request->input('a');
    $b = $request->input('b');

    $typeOperacion = $request->input('operacion');  
    $resultado = 3;

    switch ($typeOperacion) {
        case 'add':
            $resultado = $a + $b;
            break;
        case 'subtract':
            $resultado = $a - $b;
            break;
        case 'multiply':
            $resultado = $a * $b;
            break;
        case 'divide':
            if ($b != 0) {
                $resultado = $a / $b;
            } else {
                $resultado = 'Error: No se puede dividir entre cero';
            }
            break;
    }

    return view('operacion' , ['resultado' => $resultado]);
    }
}
