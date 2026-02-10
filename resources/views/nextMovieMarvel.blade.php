<?php
#inicializar session de curl
const API = "https://www.whenisthenextmcufilm.com/api";
$ch = curl_init(API);
#RECIBIMOS EL RESULTADO DE LA PETICIÓN SIN MOSTRARLA EN PANTALLA
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

#si solo quieres realizar peticiones get
#$result = file_get_contents(API);   //PARA PETICIONES RÁPIDAS , SOLO PUEDES REALIZAR PETICIONES TIPO GET


#ejecutar peticion y guardamos el resultado en la variable result
$result = curl_exec($ch);
$data = json_decode($result, true);
?>
<head>
    <meta charset="UTF-8"/>
    <title>
        Next Marvel's movie
    </title>
    <meta name="descricion" content="the next marvel's movie">
    <link rel="stylesheet" href="css/pico.classless.min.css">
</head>
@extends('Layouts.app')
@section('content')
<main>

    <hgroup style="text-align: center">
        <h2> <?= $data["title"]?> </h2>
        <p> Se estrena en: <?=$data["release_date"]?></p>
        <p> Faltan <?=$data["days_until"]?> días para su estreno</p>
        <p> Tipo de producción: <?= $data["type"]?> </p>
        <p> la pelicula que se lanzará luego de esta es: <?= $data["following_production"]["title"]?></p>
    </hgroup>

    <section style="align-content: center">
        <img src="<?= $data["poster_url"] ?>" width="300px" alt="poster de <?= $data["title"] ?>" style= "border-radius : 16px"/>
    </section>

</main>
@endsection
<style>
    :root{
        color-scheme: light dark;
    }

    main{
        display: flex;
        align-items: center;
        flex-direction: column;
    }
</style>
