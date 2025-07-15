<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ProductosTienda;
use App\ItemFiles;
use App\Http\Requests;
use App\FacebookApi;

class CartWebController extends Controller
{

    // comprar desde landing
    public function comprarAhora(Request $request)
    {
        // traemos el carrito de la session
        $cart = session()->get('cart');

        if (!$cart) {
            $cart = [];
            $product = [];
        }

        $existingProductKey = null;
        foreach ($cart as $key => $item) {
            if ($item['id_producto'] == $request->id_producto) {
                $existingProductKey = $key;
                break;
            }
        }

        if ($existingProductKey !== null) {
            // Actualizar la cantidad del producto existente
            $cart[$existingProductKey]['cantidad'] += $request->cantidad;
        } else {
            // Agregar el producto al carrito
            $cart[] = [
                "id_producto" => $request->id_producto,
                "titulo" => trim($request->post_titulo, " "),
                "cantidad" => $request->cantidad,
                "precio" => $request->precio_prodcuto,
                "envio" => $request->envio,
                "imagen" => $request->imagen,
            ];
        }

        $evento = "AddToCart";
        $host = $_SERVER["HTTP_HOST"];
        $url = $_SERVER["REQUEST_URI"];
        $url_actual = "https://" . $host . $url;
        $em = "";
        $ph = "";
        $content_name = trim($request->post_titulo, " ");
        $value = $request->precio_prodcuto;
        $envia_eventos = new FacebookApi();
        $respuesta_fb = $envia_eventos->FacebookApiModel($evento, $url_actual, $em, $ph, $content_name, $value);

        // Almacena en carrito en la session
        session()->put('cart', $cart);

        // Calcula el número total de elementos en el carrito
        $cart_count = count($cart);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Producto agregado al carrito.',
                'cart_count' => $cart_count,
            ]);
        }

        // Redirigir al usuario a la vista del carrito
        return redirect()->route('ver_carrito');
    }

    public function addToCart(Request $request)
    {
        // dd($request->all());
        $cart = session()->get('cart');

        if (!$cart) {
            $cart = [];
        }

        //dd($request->all());
        $existingProductKey = null;
        foreach ($cart as $key => $item) {
            if ($item['id_producto'] == $request->id_producto) {
                $existingProductKey = $key;
                break;
            }
        }

        if ($existingProductKey !== null) {
            // Actualizar la cantidad del producto existente
            $cart[$existingProductKey]['cantidad'] += $request->cantidad;
        } else {
            // Agregar el producto al carrito
            $cart[] = [
                "id_producto" => $request->id_producto,
                "titulo" => trim($request->post_titulo, " "),
                "cantidad" => $request->cantidad,
                "precio" => $request->precio_prodcuto,
                "envio" => $request->envio,
                "imagen" => $request->imagen
            ];
        }


        $evento = "AddToCart";
        $host = $_SERVER["HTTP_HOST"];
        $url = $_SERVER["REQUEST_URI"];
        $url_actual = "https://" . $host . $url;
        $em = "";
        $ph = "";
        $content_name = trim($request->post_titulo, " ");
        $value = $request->precio_prodcuto;
        $envia_eventos = new FacebookApi();
        $respuesta_fb = $envia_eventos->FacebookApiModel($evento, $url_actual, $em, $ph, $content_name, $value);

        // Almacena en carrito en la session
        session()->put('cart', $cart);

        // Calcula el número total de elementos en el carrito
        $cart_count = count($cart);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Producto agregado al carrito.',
                'cart_count' => $cart_count
            ]);
        }

        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }

    public function aumentarCantidadProducto(Request $request)
    {
        $cart = session()->get('cart');
        $id_producto = $request->id_producto;
        $accion = $request->accion;

        if ($accion == 'disminuir') {
            foreach ($cart as &$cart_item) {
                if ($cart_item['id_producto'] == $id_producto) {
                    if($cart_item['cantidad'] > 1) {
                        $cart_item['cantidad']--;
                    }
                    break;
                }
            }
        } elseif ($accion == 'aumentar') {
            foreach ($cart as &$cart_item) {
                if ($cart_item['id_producto'] == $id_producto) {
                    $cart_item['cantidad']++;
                    break;
                }
            }
        }

        session()->put('cart', $cart);

        $total = 0;
        $envio = 0;

        foreach ($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
            $envio += $item['envio'] * $item['cantidad'];
        }

        $gran_total = $total + $envio;

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cart' => $cart,
                'cart_item' => $cart_item,
                'total' => number_format($total, 2, '.', ','),
                'envio' => number_format($envio, 2, '.', ','),
                'gran_total' => number_format($gran_total, 2, '.', ',')
            ]);
        }

        return view('web_andamios.carrito.contenido_carrito', compact('cart'));
    }

    public function showCart()
    {
        $cart = session()->get('cart');

        if (!$cart) {
            $cart = [];
            $message = "Tu carrito está vacío.";
        } else {
            $productCount = count($cart);
            if ($productCount === 1) {
                $message = "Tu carrito contiene 1 producto.";
            } else {
                $message = "Tu carrito contiene " . $productCount . " productos.";
            }
        }

        return view('web_andamios.carrito.carrito', [
            'cart' => $cart,
            'message' => $message,
        ]);
    }

    public function miniCart()
    {
        $miniCart = session()->get('cart');

        return view('web_andamios.carrito.contenido_mini_cart', compact('miniCart'));
    }

    // public function removeMiniCart(Request $request) {
    //     $id = $request->id_producto;
    //     // obtener el carrito almacenado en la sesión
    //     $cart = session()->get('cart');

    //     // utilizar array_filter() para filtrar el producto que se eliminará
    //     $cart = array_filter($cart, function ($item) use ($id) {
    //         return $item['id_producto'] != $id;
    //     });

    //     // almacenar el carrito actualizado en la sesión
    //     session()->put('cart', $cart);
    // }

    public function removeCart(Request $request)
    {
        $id = $request->id_producto;
        // obtener el carrito almacenado en la sesión
        $cart = session()->get('cart');

        // utilizar array_filter() para filtrar el producto que se eliminará
        $cart = array_filter($cart, function ($item) use ($id) {
            return $item['id_producto'] != $id;
        });

        // almacenar el carrito actualizado en la sesión
        session()->put('cart', $cart);
        $cart_count = count($cart);


        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cart_count' => $cart_count
            ]);
        }

        // redirigir de vuelta al carrito de compras
        return redirect()->back()->with('message', 'Producto eliminado.');
    }

    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('message', 'Carrito vacio.');
    }

    public function checkout(Request $request)
    {
        //dd($request->all());
        $info_cliente = $request->all();
        $cart = session()->get('cart');

        $evento = "InitiateCheckout";
        $host = $_SERVER["HTTP_HOST"];
        $url = $_SERVER["REQUEST_URI"];
        $url_actual = "https://" . $host . $url;
        $em = "";
        $ph = "";
        $content_name = "";
        $value = "";
        $envia_eventos = new FacebookApi();
        $respuesta_fb = $envia_eventos->FacebookApiModel($evento, $url_actual, $em, $ph, $content_name, $value);

        return view('web_andamios.checkout.checkout', compact('info_cliente', 'cart'));
    }

    public function verDetalleProduct(Request $request)
    {
        $ObjProductTienda = ProductosTienda::where("post_url", $request->url_product)->first();
        if (!empty($ObjProductTienda->id_product)) {
            $urlProducto = $ObjProductTienda->post_url;
            if (!empty($urlProducto) == $request->url_product) {
                $productosTienda = new ProductosTienda();
                $info_productos_rel = $productosTienda
                    ->where("post_estatus", "=", 1)
                    ->orderBy('post_fecha', 'DESC')
                    ->limit(5)
                    ->get();
                $info_producto = $productosTienda
                    ->select("*")
                    ->from("productos_tienda as PT")
                    ->leftJoin("productos_tienda_detalle AS PTD", "PTD.id_product", "=", "PT.id_product")
                    ->leftJoin("productos_tienda_meta AS PTM", "PTM.id_product", "=", "PT.id_product")
                    ->where("PT.post_url", $urlProducto)
                    ->first();

                $galeria_productos = ItemFiles::where("id_product", $info_producto->id_product)->where("file_tipo", "galeria")->get();
                $img_social = ItemFiles::where("id_product", $info_producto->id_product)->where("file_tipo", "social")->first();

                $evento = "ViewContent";
                $host = $_SERVER["HTTP_HOST"];
                $url = $_SERVER["REQUEST_URI"];
                $url_actual = "https://" . $host . $url;
                $em = "";
                $ph = "";
                $content_name = $info_producto->post_titulo;
                if (!empty($info_producto->precio2)) {
                    $value = $info_producto->precio2;
                } else {
                    $value = $info_producto->precio;
                }
                $envia_eventos = new FacebookApi();
                $respuesta_fb = $envia_eventos->FacebookApiModel($evento, $url_actual, $em, $ph, $content_name, $value);

                return view('web_andamios/tienda/detalle_productos/detalle_productos', array(
                    "info_producto" => $info_producto,
                    "galeria_productos" => $galeria_productos,
                    "info_productos_rel" => $info_productos_rel,
                    "img_social" => $img_social
                ));
            } else {
                echo "No existen registros en base de datos";
            }
        } else {
            if ($request->url_product == "carrito") {
                return view('web_andamios.carrito.carrito');
            } else {
                return \Redirect::to('/');
            }
        }
    }

    public function ajax_tienda_web(Request $request)
    {
        $data_post = new \stdClass();
        $iva = 0;
        $fact_activa = "false";

        if (!empty($request->datos)) {
            $data_post = json_decode(json_encode($request->datos));
        }
        if (!empty($request->accion)) {
            switch ($request->accion) {
                case 'actualizaProductos':
                    //dd($data_post);
                    $condicion_filtro = (!empty($data_post->categoria_activa)) ? ' PT.categoria = \'' . $data_post->categoria_activa . '\'' : 1;
                    $condicion_filtro .= (!empty($data_post->modelo_activo)) ? ' AND PT.modelo = \'' . $data_post->modelo_activo . '\'' : '';

                    $objProductosTienda = new ProductosTienda();
                    $productosTienda = $objProductosTienda
                        ->select('*')
                        ->from('productos_tienda as PT')
                        ->Leftjoin('productos_tienda_detalle as PTD',  'PT.id_product', '=', 'PTD.id_product')
                        ->whereIn('PT.post_estatus', [1, 3])
                        ->whereRaw($condicion_filtro)
                        ->orderBy('PT.estrella', 'DESC')
                        ->orderBy('PT.categoria', 'ASC')
                        ->get();
                    //STATUS 3 ES DE PRODUCTO VENCIDO
                    return view('web_andamios.tienda.listado_productos', compact('productosTienda'));
                    break;

                case 'agregaImpuesto':
                    if ($data_post->activa_factura == "true") {
                        $vista = view("web_andamios.carrito.extra_factura")->render();
                        $iva = $data_post->subtotal * 0.16;
                        $total = $data_post->subtotal + $iva + $data_post->envio;
                    }
                    if ($data_post->activa_factura == "false") {
                        $iva = "";
                        $vista = "";
                        $total = $data_post->subtotal + $data_post->envio;
                    }
                    return response()->json([
                        'vista' => $vista,
                        'iva' => $iva,
                        'total' => $total
                    ]);
                    break;
                case 'agregaCupon':
                    $fact_activa = $data_post->activa_factura;
                    $codigo = "500OFF";
                    $cupon = 500;
                    $activo = 0;
                    $subtotal = $data_post->subtotal;
                    $subtotal_original = $data_post->subtotal_original;
                    $total = $subtotal + $data_post->envio;

                    if ($fact_activa == "true") {
                        $iva = $subtotal * 0.16;
                    } else {
                        $iva = 0;
                    }

                    // CUPON ACTIVO
                    if ($data_post->campo_cupon == $codigo) {
                        $activo = 1;
                        $subtotal = $data_post->subtotal - $cupon;

                        $total = $subtotal + $data_post->envio + $iva;
                    }
                    if ($data_post->campo_cupon == $codigo && $fact_activa == "true") {
                        $iva = $subtotal * 0.16;
                        $total = $subtotal + $data_post->envio + $iva;
                    }
                    // CUPON CANCELADO
                    if ($data_post->campo_cupon == "" || $data_post->checked == "false" || $data_post->campo_cupon !== $codigo) {
                        $activo = 0;
                        $cupon = 0;
                        $subtotal = $subtotal_original;
                        $total = $subtotal + $data_post->envio + $iva;
                    }


                    return response()->json([
                        'subtotal' => $subtotal,
                        'cupon' => $cupon,
                        'total' => $total,
                        'activo' => $activo,
                    ]);

                    break;
            }
        }
    }
}
