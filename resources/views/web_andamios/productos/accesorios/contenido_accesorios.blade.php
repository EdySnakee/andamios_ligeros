<div class="container-md cont-princ-product shadow">
    <div class="row">
        <div class="col-md-12">
            <h1>Accesorios para andamios</h1>
        </div>
    </div>
    <div class="row">
        @if (!$catProductos->isEmpty())
            @foreach ($catProductos as $item_product)
                <div class="col-md-12" style="margin-bottom: 2em;">
                    <a class="" href=" {{ url('/') }}/tienda/{{$item_product->post_url}} ">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="img-item-product border-bottom">
                                    @if ($item_product->estrella == 1)
                                        <span class="badge badge-estrella">MAS VENDIDO</span>
                                    @endif
                                    <img class="img-fluid" src="{{$item_product->imagen_portada}}" alt="{{$item_product->imagen_alt}}">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="info-item-product">
                                    <h2>{{$item_product->post_titulo}}</h2>
                                    <p>{{$item_product->descripcion_corta}}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        @else
            <div class="col-md-12 text-center">
                <div class="noresult">
                    <img width="100px" src="{{url('/script/out-of-stock.png')}}" alt="">
                    <br>
                    <br>
                    <p>NO SE ENCONTRARON RESULTADOS</p>
                </div>
            </div>
        @endif
    </div>
</div>
