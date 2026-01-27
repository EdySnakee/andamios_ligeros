<section class="seccion bg-trad and-trad categorias-inicio-movil" id="inicio">
	<div class="grid6 gmovil6">
		<div class="col-item-b height100 h-movil bg-blue">
			<div class="text-info intro">
				<div class="text-white">
					<h1>
						<span class="tit1">ANDAMIOS LIGEROS </span>
					</h1>
				</div>
				<h1 class="border-title-secc2"><span class="tit2">TRADICIONALES</span></h1>
				<h1 class="text-white">
						<span class="tit1">STP-1 Y STP-2 </span>
					</h1>
				<div class="btn-masinfo">
					<a href="#modelos" class="btn-g btn-models">Ver modelos</a>
				</div>
			</div>
		</div>
		<div class="col-item-b height100 h-movil bg-rayas">
			<div class="img-cont-graph">
				<img class="img-responsive" src="{{url('web/img/andamios/portada-andamios-ligeros-estandar.webp')}}" alt="">
				<?php /*
							<div class="hot-spot" id="descript-tradicionales">
                    <div class="circle" id="descripcion"></div>
                    <div class="info-descript-trad globo-info polygon-top">
						<h3>Descripción</h3>
						<p>Andamio tradicional de cuatro peldaños en la escalerilla ideal para uso convencional, el más ligero en su tipo y permite trabajar en espacios cerrados.</p>
						<div class="cont-btn-lm">
							<a href="#" class="btn btn-leer-mas">Ver más</a>
						</div>
					</div>
                </div>
                <div class="hot-spot" id="materiales-tradicionales">
                    <div class="circle" id="descripcion"></div>
                    <div class="info-materiales-trad globo-info">
						<h3>Materiales</h3>
						<p>Tuberia galvanizada de 1, 1/2 pulgadas. Soldadura de microalambre de acero al bajo carbono con núcleo fundente.</p>
						<div class="cont-btn-lm">
							<a href="#" class="btn btn-leer-mas">Ver más</a>
						</div>
					</div>
                </div>
                <div class="hot-spot" id="medidas-tradicionales">
                    <div class="circle" id="descripcion"></div>
                </div>
				
				
				<div class="info-medidas-trad globo-info">
					<h3>Medidas</h3>
					<p>Altura: 2m</p>
					<p>Ancho: 1.5m</p>
					<p>Longitud: 2.08m</p>
					<p>Entrepaño: 0.49m</p>
					<p>Niple: 0.12m</p>
					<div class="cont-btn-lm">
						<a href="#" class="btn btn-leer-mas">Ver más</a>
					</div>
				</div>
				*/ ?>
			</div>
		</div>
	</div>
</section>
<section class="seccion-normal" id="modelos">
	<div class="contenido">
		<div class="stp2 grid-flex wrapper">
			<div class="col-in-6">
				<div class="img-categ">
					<img src="{{url('web/img/andamios/andamio-ligero-galvanizado-tradicional-STP-2.webp')}}" alt="">
				</div>
			</div>
			<div class="col-out-6 d-flex">
				<div class="texto-c">
	  				<h3 class="text-left text-yellow">ANDAMIO LIGERO TRADICIONAL</h3>
	  				<h2 class="border-title-secc">
	  					STP-2
	  				</h2>
			  		<p class="text-justify p-font-s">Andamio tradicional de cuatro peldaños en la escalerilla, es ideal para alcanzar gran altura y con su area de trabajo de 3 m2 crea un espacio cómodo en la plataforma. Además la distancia entre peldaños garantiza al trabajador la libertad de moverse y el acceder entre sus peldaños.</p>
			  		<div class="botonera-c">
			  			<a href="{{route('web_stp2')}}" class="btn-slide btn-vermas">Ver ficha técnica</a>
			  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros Tradicionales STP-2">Cotizar</a>
			  		</div>
	  			</div>
			</div>
		</div>
	</div>
</section>

<section class="seccion-normal bg-gray">
	<div class="contenido">
		<div class="stp1 grid-flex wrapper">
			<div class="col-in-6 d-flex">
				<div class="texto-c">
	  				<h3 class="text-left text-yellow">ANDAMIO LIGERO TRADICIONAL</h3>
	  				<h2 class="border-title-secc">
	  					STP-1
	  				</h2>
			  		<p class="text-justify p-font-s">Andamio Estándar de cinco peldaños en la escalerilla, ideal para obras de altura y manipular elementos pesados, con sus cinco peldaños en la cara permite trabajar con comodidad. Se recomienda el uso para trabajadores de mayor edad o complexión robusta.</p>
			  		<div class="botonera-c">
			  			<a href="{{route('web_stp1')}}" class="btn-slide btn-vermas">Ver ficha técnica</a>
			  			<a id="cotizar" href="#" class="btn-slide btn-cotizar-s" data-product="Andamios Ligeros Tradicionales STP-1">Cotizar</a>
			  		</div>
	  			</div>
			</div>
			<div class="col-out-6">
				<div class="img-categ">
					<img src="{{url('web/img/andamios/andamio-ligero-galvanizado-tradicional-STP-1.webp')}}" alt="">
				</div>
			</div>
		</div>
	</div>
</section>

@include('web_andamios.index.banner-financial')