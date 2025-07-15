@extends('layouts.web_andamios')
@section('css')
    <title>Andamios ligeros Banqueteros SBT-2| Andamios Galvanizados</title>
    <meta name="description" content="Andamio banquetero de cuatro peldaños, el mas práctico en su tipo, es ideal para obras ligeras, trabajos en interior y espacios reducidos, con sus cuatro peldaños permite el acceso a través de el" />
    <meta name="keywords" content="construccion, Andamios, galvanizados, ligeros, resistentes, constructor, proteccion" />
    <meta property="og:image" content="{{url('web/imgfacebook/redes-anticaidas-facebook-index-1.jpg')}}" />
    <?php /*
    <meta property="og:image" content="{{url('web/imgfacebook/redes-anticaidas-facebook-index-2.jpg')}}" />
    <meta property="og:image" content="{{url('web/imgfacebook/redes-anticaidas-facebook-index-3.jpg')}}" />
    */ ?>
    <meta property="og:image:secure_url" content="{{url('web/imgfacebook/redes-anticaidas-facebook-index-1.jpg')}}" />
    <?php /*
    <meta property="og:image:secure_url" content="{{url('web/imgfacebook/redes-anticaidas-facebook-index-2.jpg')}}" />
    <meta property="og:image:secure_url" content="{{url('web/imgfacebook/redes-anticaidas-facebook-index-3.jpg')}}" />
    */ ?>
    <meta property="og:title" content="Andamios ligeros Banqueteros SBT-2| Andamios Galvanizados" />
    <meta property="og:site_name" content="Andamios ligeros Banqueteros SBT-2| Andamios Galvanizados" />
    <meta property="og:description" content="Andamio banquetero de cuatro peldaños, el mas práctico en su tipo, es ideal para obras ligeras, trabajos en interior y espacios reducidos, con sus cuatro peldaños permite el acceso a través de el" />

    <link rel="canonical" href="{{route('web_sbt2')}}">
    <meta property="og:url" content="{{route('web_sbt2')}}" />
@stop

@section('content')
    <main class="page-normal">
         @include('web_andamios.productos.banqueteros.sbt2.contenido_sbt2')
        @include('web_andamios.includes.redes_sociales_web')
    </main>
@stop
@section('js')
    @include('web_andamios.includes.scripts_funciones')
    @include('web_andamios.includes.scripts_seleccion_medidas')
@stop

