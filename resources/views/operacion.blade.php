<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Operacion</title>
</head>
@extends('Layouts.app')
@section('content')
<body>
    <form method="POST" action="/operacion">
        @csrf
        <div>
            <label for="a">Número 1</label>
            <input type="number" name="a" id="a" step="any" required value="{{ old('a') }}">
        </div>

        <div>
            <label for="b">Número 2</label>
            <input type="number" name="b" id="b" step="any" required value="{{ old('b') }}">
        </div>

        <div>
            <label for="operation">Operación</label>
            <select name="operacion" id="operacion" required>
                <option value="add" > Suma (+)</option>
                <option value="subtract" > Resta (−)</option>
                <option value="multiply"> Multiplicación (×)</option>
                <option value="divide" > División (÷)</option>
            </select>
        </div>

        <div>
            <button type="submit">Calcular</button>
        </div>
    </form>    <form action="ope"></form>
    <br>
    @if(isset($resultado))
        <div>
            <b>Resultado:  {{ $resultado }} </b>
        </div>
    @endif    
</body>
@endsection
</html>
