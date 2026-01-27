@php
    use App\Productos;
@endphp

@foreach($idsproducts_unicos as $ids_productos)
    <?php 
    $objProductos = new Productos();
    $infoProducto = $objProductos
                    ->select("*")
                    ->from("productos AS pro")
                    ->join("detalle_producto AS dp", "dp.id_producto", "=", "pro.id_producto")
                    ->where("pro.id_producto", $ids_productos)
                    ->first();
    ?>
    
    <div id="{{$infoProducto->SKU}}" class="row cont-secciones-cotizaciones mt-20">
        <div class="row">
            <div class="col-md-6">
                <h2><b>ANEXO ({{$infoProducto->SKU}})</b> </h2>
                <h3>{{$infoProducto->nombre_p}}</h3>
            </div>
            <div class="col-md-6 text-center">
                <img width="200px" src="{{$ruta_logo}}" alt="">
                <p class="text-img">50% mas ligero, misma resistencia.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h5>DESCRIPCIÓN</h5>
                <?php 
                echo $infoProducto->descripcion_producto;
                    ?>
            </div>
        </div>
        @if($infoProducto->num_plantilla == 1)
            <div class="row cont-plantilla">
                <div style="z-index: 10;" class="col-md-6">
                    <h5>CARACTERISTICAS</h5>
                    <?php 
                    echo $infoProducto->caracteristicas_producto;
                        ?>
                </div>
                <div style="z-index: 10; text-align: center;" class="col-md-6">
                    <img width="400px" src="{{url('storage/productos')}}/{{$infoProducto->id_producto}}/{{$infoProducto->imagen}}" alt="">
                </div>
            </div>
        @elseif($infoProducto->num_plantilla == 2)
            <div class="row cont-plantilla">
                <div style="z-index: 10;" class="col-md-12">
                    <h5>CARACTERISTICAS</h5>
                    <?php 
                    echo $infoProducto->caracteristicas_producto;
                        ?>
                </div>
            </div>
            <div class="row cont-plantilla">
                <div style="z-index: 10; text-align: center;" class="col-md-12">
                    <img width="400px" src="{{url('storage/productos')}}/{{$infoProducto->id_producto}}/{{$infoProducto->imagen}}" alt="">
                </div>
            </div>
        @endif
        <div class="row">
            <div style="z-index: 10;" class="col-md-12">
                <?php 
                echo $infoProducto->extra_info_producto;
                    ?>
            </div>
        </div>
        <div class="row footer-content">
            <div class="col-md-6 footer-info">
                
            </div>
            <div class="col-md-6 text-center footer-info">
                <img width="150px" src="{{url('cotizaciones/img/logo-bbva.png')}}" alt="">
            	<p>LUIS ÁNGEL CORAL LÓPEZ</p>
				<p>CUENTA: 2943604209</p>
				<p>CLABE: 012910029436042092</p>
            </div>
        </div>
    </div>
@endforeach