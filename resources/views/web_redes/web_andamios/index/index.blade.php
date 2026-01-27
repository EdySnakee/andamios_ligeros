
@extends('layouts.web_andamios')
@section('css')
	<title>Andamios Ligeros | Andamios Galvanizados | Andamios en México</title>
	<meta name="description" content="En Andamios Ligeros, nuestra meta es que puedas adquirir andamios seguros, resistentes y 50% más ligeros que cualquier otro. ¡Compra andamios galvanizados fácilmente con nosotros!" />
	<meta name="keywords" content="andamios ligeros, andamios galvanizados, andamios en mexico, andamios, material de construccion, mexico" />
	<meta property="og:image" content="{{url('web/img/AndamiosLigeros-Ft-Banner.webp')}}" />
	<meta property="og:image:secure_url" content="{{url('web/img/AndamiosLigeros-Ft-Banner.webp')}}" />
	<meta property="og:title" content="Andamios Ligeros | Andamios Galvanizados | Andamios en México" />
	<meta property="og:site_name" content="Andamios Ligeros | Andamios Galvanizados | Andamios en México" />
	<meta property="og:description" content="En Andamios Ligeros, nuestra meta es que puedas adquirir andamios seguros, resistentes y 50% más ligeros que cualquier otro. ¡Compra andamios galvanizados fácilmente con nosotros!" />
	
	<link rel="stylesheet" href="{{url('web/owl/owlcarousel/assets/owl.carousel.min.css')}}">
	
	<link rel="canonical" href="{{url('/')}}">
	<meta property="og:url" content="{{url('/')}}" />
@stop

@section('content')
	<main class="page-normal">
	    @include('web_andamios.index.contenido_index')
	</main>
    
@stop
@section('js')
    <script src="{{url('web/owl/owlcarousel/owl.carousel.min.js')}}"></script>
    @include('web_andamios.includes.scripts_funciones')
    <script>
    $(document).ready(function(){
      $("#carrousel-andamios").owlCarousel({
        items:1,
        loop:true,
        nav:true,
        navText: [
              "<i class='fa fa-angle-left'></i>",
              "<i class='fa fa-angle-right'></i>"
          ]
      });

      $('#brand-logos').owlCarousel({
        loop: true,
        autoplay: true,
        autoplayTimeout: 2500,
        responsiveClass: true,
        responsive: {
            0: {
                items: 3
            },
            
            600: {
                items: 4
            },
            1000: {
                items: 9
            }
        }
      });
    });
    </script>
@stop

