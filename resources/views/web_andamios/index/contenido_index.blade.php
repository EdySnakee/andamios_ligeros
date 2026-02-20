
<section  class="seccion bg-home" id="inicio">
	<div class="bg-figuras"></div>
	<div class="bg-letras"></div>
	<div class="bg-items"></div>
	<div class="grid12">
		<div class="col-item-b height100">
			<div class="text-info intro">
				<div class="img-fila1">
					<a href="{{route('web_sbt6')}}"><img src="{{url('web/img/banner/01-andamios-ligeros-plegable-sh.png')}}" alt="Andamio liegero plegable galvanizado SBT-6"></a>
					<a href="{{route('web_stp2')}}"><img src="{{url('web/img/banner/01-andamios-ligeros-estandar.png')}}" alt="Andamio ligero estandar STP-1"></a>
					<a href="{{url('/andamios-ligeros-galvanizados-baqueteros-SBT4')}}"><img src="{{url('web/img/banner/02-andamios-ligeros-banqueteros.png')}}" alt="Andamios ligeros banqueteros"></a>
					<a href="{{route('web_pasarela')}}"><img src="{{url('web/img/banner/04-andamios-ligeros-pasarelas.png')}}" alt="Andamios ligeros tipo pasarela"></a>
					<a href="{{route('web_longitudinal')}}"><img src="{{url('web/img/banner/05-andamios-ligeros-lonitudinal.png')}}" alt="Andamios ligeros longitudinales"></a>
				</div>
				<div class="img-fila2">
					<a href="{{route('web_sbt5')}}"><img src="{{url('web/img/banner/06-andamios-ligeros-Alto3m.png')}}" alt="andamios ligeros galvanizados baqueteros 3 metros SBT5"></a>
					<a href="{{route('web_pasilleros')}}"><img src="{{url('web/img/banner/07-andamios-ligeros-pasilleros.png')}}" alt="andamios ligeros galvanizados pasilleros"></a>
					<a href="{{route('web_dobles')}}"><img src="{{url('web/img/banner/08-andamios-ligeros-dobles2x.png')}}" alt="andamios ligeros galvanizados dobles"></a>
					<a href="{{route('web_plafoneros')}}"><img src="{{url('web/img/banner/09-andamios-ligeros-plafonero.png')}}" alt="andamios ligeros galvanizados plafoneros"></a>
				</div>
			</div>
		</div>
	</div>
	<a href="#thanks" class="scroll-down-a"><span></span></a>
</section>

{{-- SEPARADOR --}}
@include('web_andamios.productos.banqueteros.sbt6.components.separador_producto.separador')
<div style="margin-bottom: 50px;"></div>

{{-- GALERIA --}}
@include('web_andamios.productos.banqueteros.sbt6.components.galeria_producto.galeria')

{{-- DROP --}}
@include('web_andamios.productos.banqueteros.sbt6.components.drop_producto.drop')

<div class="banner beneficios">
	<div class="contenido">
		<div class="grid-flex grid-items-4">
			<div class="item-seguridad">
				<div class="icono">
					<img src="{{url('web/img/iconos/icono-galvanizado.svg')}}" alt="Andamios Ligeros totalmente galvanizados">
				</div>
				<div class="txt-beneficios">
					<p>Totalmente <br> Galvanizados</p>
				</div>
			</div>
			<div class="item-seguridad">
				<div class="icono">
					<img src="{{url('web/img/iconos/icono-porcent.svg')}}" alt="Andamios galvanizados 50% más ligeros, 50% más rápido.">
				</div>
				<div class="txt-beneficios">
					<p>más ligeros, <br> más rápidos</p>
				</div>
			</div>
			<div class="item-seguridad">
				<div class="icono">
					<img src="{{url('web/img/iconos/icono-seguridad.svg')}}" alt="Andamios ligeros los mas ligeros, mas rapidos, y los MAS SEGURO">
				</div>
				<div class="txt-beneficios">
					<p>Los más <br> seguros</p>
				</div>
			</div>
			<div class="item-seguridad">
				<div class="icono">
					<img src="{{url('web/img/iconos/icono-resguardo.svg')}}" alt="Andamios Galvanizados, no requieren mantenimiento ni resguardo.">
				</div>
				<div class="txt-beneficios">
					<p>Sin mantenimiento,<br> ni resguardo</p>
				</div>
			</div>
		</div>
	</div>
</div>

{{-- IMG INTERACTIVA --}}
@include('web_andamios.productos.banqueteros.sbt6.components.imagen_interactiva.sbt6-explainer')

<!-- Contenedor moderno para tu transmisión -->
<div style="
    max-width: 900px;
    margin: 35px auto;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    background: #111;
    border: 1px solid rgba(255,255,255,0.08);
">
  <div style="position:relative;padding-bottom:56.25%;height:0;">
    <iframe 
        src="https://www.youtube.com/embed/aPFhPgrYbec?autoplay=1" 
        frameborder="0" 
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
        allowfullscreen
        style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;">
    </iframe>
  </div>
</div>


{{-- SEPARADOR --}}
@include('web_andamios.productos.banqueteros.sbt6.components.separador_producto.separador')

<section class="seccion-normal bienvenida">
	<div class="contenido">
		<div class="grid-flex wrapper">
		  <div class="col-8">
		  	<div class="texto text-justify">
		  		<h3>CONOCE</h3>
				<h1>Andamios Ligeros Galvanizados</h1>
				<p>En <b>andamios ligeros</b>, nuestro compromiso es lograr un andamio lo suficientemente seguro para el uso en obra, con una capacidad de carga óptima para trabajos en altura, y con un menor peso, facilitando así el trabajo para el personal de obra.</p>
				<p>Andamios ligeros galvanizados, Constituido en su totalidad con tubería de acero galvanizado. Haciéndolo 50% más ligero que los andamios convencionales, facilitando así el trabajo de montaje y desmontaje.</p>
		  	</div>
		  </div>
		  <div class="col-4">
		  	<div class="cont-img">
		  		<div class="cont-sombra">
		  			<img class="img-bienv" src="{{url('web/img/bienvenida_andamios_galvanizados_ligeros.webp')}}" alt="Andamios Galvanizados ligeros">
		  		</div>
		  	</div>
		  </div>
		</div>
	</div>
</section>

<div class="seccion-sp">
	<div class="contenido-fluid fondo-lineas">
  		<div class="cont-img-banner">
  			<img class="img-banner" src="{{url('web/img/img-banner-andamios-ligeros.webp')}}" alt="Andamios Galvanizados ligeros">
  		</div>
		<div class="cont-absolute">
			<div class="cont-float">
				<div class="texto text-white text-justify">
			  		<h3>ANDAMIOS LIGEROS</h3>
					<h1>TENDENCIA EN LA INDUSTRIA <br> DE LA CONSTRUCCIÓN</h1>
					<p>Gracias a los materiales utilizados, su modelo de fabricación y el uso como estructuras temporales en las zonas de construcciones, ha permitido ganar terreno rápidamente y convertirse en un elemento indispensable y favorito para los constructores, obreros e inversores.</p>
					<div class="cont-btn">
						<a id="cotizar" href="#" class="btn btn-cotizar btn-white" data-product="Andamios Ligeros Galvanizados">Cotizar</a>
					</div>
			  	</div>
			</div>
		</div>
	</div>
</div>
<section class="seccion-normal bg-gradient text-justify" id="andamios">
	<div class="contenido cont-secc-andam">
		<div class="tit-seccion text-center">
			<h1>DESCUBRE NUESTROS MODELOS</h1>
		</div>
		<div class="owl-carousel" id="carrousel-andamios">
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					PLEGABLE SBT-6
			  				</h2>
					  		<p class="text-justify p-font-s">Nuestros andamios ligeros SBT-6 son fáciles de transportar, gracias a su diseño plegable y su peso reducido. Además, su diseño robusto y seguro garantiza la máxima estabilidad al trabajar en altura, proporcionando la seguridad que necesitas para realizar tu trabajo de manera efectiva.</p>
					  		<p class="text-justify p-font-s">Descubre más acerca de nuestro producto estrella:</p>
					  		<div class="botonera-c">
					  			<a href="{{ url('/andamios-plegables-multiusos-galvanizados') }}" class="btn-slide btn-vermas">Ver más</a>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamio Plegable SBT-6">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/andamios/andamios-plegables-multiusos-galvanizados.webp')}}" alt="Andamio Plegable SBT-6">
			  		</div>
				</div>
		  	</div>
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					TRADICIONALES
			  				</h2>
					  		<p class="text-justify p-font-s">Ideal para uso convencional desde el más ligero en su tipo y permite trabajar en espacios cerrados, por esto garantiza al trabajador la seguridad de moverse con libertad facilitando el acceso al andamio entre sus peldaños.</p>
					  		<p class="text-justify p-font-s">Descubre más acerca de nuestros modelos: <br> <b>STP-1</b> y <b>STP-2</b>.</p>
					  		<div class="botonera-c">
					  			<a href="{{route('web_tradicionales')}}" class="btn-slide btn-vermas">Ver más</a>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros Tradicionales">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/carrousel/Andamio-Ligero-Tradicional-Galvanizado.webp')}}" alt="Andamio Ligero Tradicional Galvanizado">
			  		</div>
				</div>
		  	</div>
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					BANQUETEROS
			  				</h2>
					  		<p class="text-justify p-font-s">El banquetero es para espacios pequeños y no se debe apilar más de 5 niveles; si vamos a trabajar en espacios cerrados como pasillos de casas , cubos de escalera o en interiores de inmuebles, el banquetero sería una buena opción.</p>
					  		<p class="text-justify p-font-s">Descubre más acerca de nuestros modelos: <br> <b>SBT-1</b>, <b>SBT-2</b> y <b>SBT-5</b>.</p>
					  		<div class="botonera-c">
					  			<?php /*<a href="#" class="btn-slide btn-vermas">Ver más</a>*/ ?>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros Banqueteros">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/carrousel/Andamio-Ligero-Banquetero-Galvanizado.webp')}}" alt="Andamio Ligero Galvanizado Banquero">
			  		</div>
				</div>
		  	</div>
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					PLAFONEROS
			  				</h2>
					  		<p class="text-justify p-font-s">Los barandales o andamios tipo plafoneros, son el complemento perfecto para los andamios , ya que te brinda la seguridad de trabajar sobre la plataforma en el nivel mas alto de la torre, esto gracias a los elementos horizontales que la conforman, como son los pasamanos y rodapies.</p>
					  		<p class="text-justify p-font-s">Descubre más acerca de nuestros modelos: <br> <b>SPL-1</b> y <b>SPL-2</b>.</p>
					  		<div class="botonera-c">
					  			<?php /*<a href="#" class="btn-slide btn-vermas">Ver más</a>*/ ?>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros Plafoneros">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/carrousel/andamio-ligero-galvanizado-barandal.webp')}}" alt="Andamio Ligero Galvanizado Plafonero">
			  		</div>
				</div>
		  	</div>
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					PASARELA
			  				</h2>
					  		<p class="text-justify p-font-s">Andamio Ligero tipo pasarela, constituido con 2 marcos que permiten el transito de peatones a travez de el, creando un puente lo suficientemente seguro y amplio para transitar, se adapta perfectamente con el andamio tradicional, medida estándar. y tiene una capacidad de carga de 500 kg por modulo.</p>
					  		
					  		<div class="botonera-c">
					  			<?php /*<a href="#" class="btn-slide btn-vermas">Ver más</a>*/ ?>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros PASARELA">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/carrousel/andamios-galvanizados-ligeros-tipo-pasarela.webp')}}" alt="Andamio Ligero Galvanizado Tipo Pasarela">
			  		</div>
				</div>
		  	</div>
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					DOBLES
			  				</h2>
					  		<p class="text-justify p-font-s">Andamio Doble Ancho , Andamio 2X. Ideal para cubrir la mayor cantidad de area y crear una plataforma de trabajo más amplia!  Con sus 5mt2 de area, permite trabajar más rápido sin necesidad de moverlo varias veces. SOPORTA 500 kg</p>
					  		
					  		<div class="botonera-c">
					  			<?php /*<a href="#" class="btn-slide btn-vermas">Ver más</a>*/ ?>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros DOBLES">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/carrousel/andamio-ligero-galvanizado-doble.webp')}}" alt="Andamio Ligero Tradicional Doble">
			  		</div>
				</div>
		  	</div>
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					ALTOS
			  				</h2>
					  		<p class="text-justify p-font-s">ANDAMIO DE 3MTS, Andamios ligero galvanizado de 3 metros de altura, alcanza mayor altura con una estructura más alta, y menor cantidad de piezas. con sus 7 peldaños permite trabajar en espacios abiertos sin necesidad de apilar varios niveles. Menos empates, mayor rigidez, y mayor altura.</p>
					  		
					  		<div class="botonera-c">
					  			<?php /*<a href="#" class="btn-slide btn-vermas">Ver más</a>*/ ?>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros Altos">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/carrousel/andamio-ligero-galvanizado-alto.webp')}}" alt="Andamio Ligero Tradicional Alto">
			  		</div>
				</div>
		  	</div>
		  	<?php /*
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					PASILLEROS
			  				</h2>
					  		<p class="text-justify p-font-s">Andamio pasillero , el más angosto en su tipo, se adapta perfectamente a los espacios más ajustados y con sus peldaños permite subir en el con comodidad y seguridad, sus dimensiones lo hace el más practico para trabajos en interiores.</p>
					  		<p class="text-justify p-font-s">Descubre más acerca de nuestros modelos: <br> <b>SBT-3</b> y <b>SBT-4</b>.</p>
					  		<div class="botonera-c">
					  			<a href="#" class="btn-slide btn-vermas">Ver más</a>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros Pasilleros">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/carrousel/andamio-ligero-pasillero.webp')}}" alt="Andamio Ligero Galvanizado Pasillero">
			  		</div>
				</div>
		  	</div>
		  	*/ ?>
		  	
		  	<div class="item-carrousel">
				<div class="grid-flex wrapper">
			  		<div class="col-7">
			  			<div class="texto-c">
			  				<h3 class="text-left text-yellow">ANDAMIOS LIGEROS</h3>
			  				<h2 class="border-title-secc">
			  					LONGITUDINALES
			  				</h2>
					  		<p class="text-justify p-font-s">Andamio Longitudinal, con sus 4 mts de ancho entre crucetas permite librar cualquier obstáculo en su interior. Constituido por 2 caras de 1.5 m de ancho, y sus crucetas con el doble de largo lo hace el MAS ESTABLE de los andamios. Con opción de manejarlo en 5 o 4 peldaños es ideal para trabajos en espectaculares, instalación de publicitarios y luminarias.</p>
					  		<p class="text-justify p-font-s">Descubre más acerca de nuestros modelos: <br> <b>SLT-1</b> y <b>SLT-2</b>.</p>
					  		<div class="botonera-c">
					  			<?php /*<a href="#" class="btn-slide btn-vermas">Ver más</a>*/ ?>
					  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros Longitudinales">Cotizar</a>
					  		</div>
			  			</div>
			  		</div>
			  		<div class="col-5 imagen-c">
			  			<img class="owl-img-and" src="{{url('web/img/carrousel/andamio-ligero-galvanizado-longitudinal.webp')}}" alt="Andamio Ligero Galvanizado Longitudinal">
			  		</div>
				</div>
		  	</div>
		</div>
	</div>
</section>




{{-- SEPARADOR CON PADRE--}}
<div style="margin-top: -40px; margin-bottom: 40px;">
	@include('web_andamios.productos.banqueteros.sbt6.components.separador_producto.separador')
</div>

{{-- PAQUETES --}}
@include('web_andamios.productos.banqueteros.sbt6.components.cards_paquetes.cards_paquetes')

{{-- COMPONENTES --}}
@include('web_andamios.productos.banqueteros.sbt6.components.componentes_producto.componentes')

@include('web_andamios.index.banner-financial')
<section class="seccion-normal bg-white" id="clientes">
	<div class="contenido">
		<div class="tit-clientes">
			<h1>NUESTROS CLIENTES</h1>
		</div>
		<div class="owl-carousel" id="brand-logos">
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-3M.png')}}" alt="Cliente 3M" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Abitat.png')}}" alt="Cliente Abitat" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-AKRA.png')}}" alt="Cliente AKRA" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Anahuac-Organizacion-Constructora.png')}}" alt="Cliente Anahuac Organizacion Constructora" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-AUDI.png')}}" alt="Cliente AUDI" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Autopistas-Michoacan.png')}}" alt="CCliente Autopistas Michoacan" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-CEMEX.png')}}" alt="Cliente CEMEX" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-CIMESA.png')}}" alt="Cliente CIMESA" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Constructora-Anglo.png')}}" alt="Cliente Constructora Anglo" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Constructora-CHUFANI.png')}}" alt="Cliente Constructora CHUFANI" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Freyssinet.png')}}" alt="Cliente Freyssinet" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-FUJITA.png')}}" alt="Cliente FUJITA" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/CLiente-GIM.png')}}" alt="CLiente GIM" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Grupo-Copri.png')}}" alt="Cliente Grupo Copri" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Grupo-DAGS.png')}}" alt="Cliente Grupo DAGS" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Grupo-R.png')}}" alt="Cliente Grupo R" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Hazama.png')}}" alt="Cliente Hazama" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-ICA.png')}}" alt="Cliente ICA" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Kepler.png')}}" alt="Cliente Kepler" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Lackma-Constructora.png')}}" alt="Cliente Lackma Constructora" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Metcon.png')}}" alt="Cliente Metcon" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Pladis-Proyectos-Integrales.png')}}" alt="Cliente Pladis Proyectos Integrales" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Postensa.png')}}" alt="Cliente Postensa" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Saipem.png')}}" alt="Cliente Saipem" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Vidrios-y-Cristales-Ontiveros.png')}}" alt="Cliente Vidrios y Cristales Ontiveros" /></div>
            <div class="item-cli"><img src="{{url('web/img/clientes/Cliente-Ximetria.png')}}" alt="Cliente Ximetria" /></div>
        </div>
	</div>
</section>
<a class="arriba-homepage" href="#">
	↑
</a>