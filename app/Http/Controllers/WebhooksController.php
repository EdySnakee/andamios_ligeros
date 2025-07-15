<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Cotizaciones;
use App\Ventas;
use App\TipoPago;
use App\Clientes;
use App\Utilidades;
use App\OrdenesWeb;
use App\OrdenesDetalle;
use App\FacebookApi;

class WebhooksController extends Controller
{
    public function notificaPago(Request $request)
    {
        //dd($request->all());
        $payment_id = $request->get('payment_id');
        $info_pago = $request->all();
        
        $ch = curl_init("https://api.mercadopago.com/v1/payments/{$payment_id}" . "?access_token=APP_USR-4889717567966924-101914-0d14476d62bb5e7c0158caa6589594a1-27900274");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $response = json_decode($response);

        $datosCotizacion = new Cotizaciones();
        $infoCotizacion = $datosCotizacion->find($request->id_coti);
        
        $fecha = Utilidades::fecha();
        $usuario = "MP";
        $metodo_pago = "Mercado Pago";
        
        if ($response->status == "approved") {
            $status = 3; // STATUS 3 ES VENTA
            //ACTUALIZA TABLA COTIZACIONES
            $return_formato_cod_vta =  Cotizaciones::confirmaVende($request, $infoCotizacion, $fecha, $status);
            //GUARDA DATOS EN TABLA VENTAS
            $return_datos_venta = Ventas::guardaVenta($request, $infoCotizacion, $fecha, $status,$return_formato_cod_vta, $usuario);
            //GUARDA DATOS EN TABLA TIPO PAGO
            $return_tipo_pago =  TipoPago::addTipoPago($info_pago, $return_datos_venta, $metodo_pago);
        }
        if ($response->status == "pending" OR $response->status == "in_process") {
            $status = 4; // STATUS 4 ES PENDIENTE
            //ACTUALIZA TABLA COTIZACIONES
            $return_formato_cod_vta =  Cotizaciones::cambiaStatus($request, $status);
        }
       
        if (!empty($infoCotizacion->giro_empresa) and $infoCotizacion->giro_empresa == "ra") {
            if ($response->status == "approved") {
                return redirect()->route('web_ventas_redes', $return_datos_venta->ruta_encrypt);
            }
            if ($response->status == "pending" OR $response->status == "in_process") {
                return redirect()->route('web_cotizaciones_redes', $infoCotizacion->ruta_encrypt);
            }
        }
        if (!empty($infoCotizacion->giro_empresa) and $infoCotizacion->giro_empresa == "rp") {
            if ($response->status == "approved") {
                return redirect()->route('web_ventas_redes_p', $return_datos_venta->ruta_encrypt);
            }
            if ($response->status == "pending" OR $response->status == "in_process") {
                return redirect()->route('web_cotizaciones_redes_p', $infoCotizacion->ruta_encrypt);
            }
        }
        if (!empty($infoCotizacion->giro_empresa) and $infoCotizacion->giro_empresa == "sg") {
            if ($response->status == "approved") {
                return redirect()->route('web_ventas_scoregol', $return_datos_venta->ruta_encrypt);
            }
            if ($response->status == "pending" OR $response->status == "in_process") {
                return redirect()->route('web_cotizaciones_scoregol', $infoCotizacion->ruta_encrypt);
            }
        }
        if (!empty($infoCotizacion->giro_empresa) and $infoCotizacion->giro_empresa == "al") {
            if ($response->status == "approved") {
                return redirect()->route('web_ventas_ligeros', $return_datos_venta->ruta_encrypt);
            }
            if ($response->status == "pending" OR $response->status == "in_process") {
                return redirect()->route('web_cotizaciones_ligeros', $infoCotizacion->ruta_encrypt);
            }
        }
    }

    public function notificaPagoEnWeb(Request $request)
    {
        $payment_id = $request->get('payment_id');
        $info_pago = $request->all();
        
        $ch = curl_init("https://api.mercadopago.com/v1/payments/{$payment_id}" . "?access_token=APP_USR-4889717567966924-101914-0d14476d62bb5e7c0158caa6589594a1-27900274");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $response = json_decode($response);

        $objOrdenesWeb = new OrdenesWeb();
        $info_orden = $objOrdenesWeb::find($request->get('id_orden'));
        
        if (!empty($info_orden)) {
            if ($response->status == "approved") {
                $status_orden = 1; // STATUS 3 ES VENTA
                $titulo_orden = "🌟 GRACIAS POR TU COMPRA 🌟";
                $msj_orden = "Su compra se ha registrado con éxito con el número de órden: ";
                $color = "#14a44d"; 
                $cod_orden = sprintf('V%07d', $request->get('id_orden'));
            }
            if ($response->status == "pending" OR $response->status == "in_process" OR $response->status == "inmediation") {
                $status_orden = 2; // STATUS 2 ES PENDIENTE
                $titulo_orden = "⚠ COMPRA PENDIENTE ⚠";
                $msj_orden = "Podemos darle seguimiento con el número de órden: "; 
                $color = "#e4a11b"; 
                $cod_orden = sprintf('P%07d', $request->get('id_orden'));
            }
            if ($response->status == "rejected" OR $response->status == "cancelled" OR $response->status == "refunded" OR $response->status == "chargedback") {
                $status_orden = 3; // STATUS 3 ES ERROR
                $titulo_orden = "❌ HUBO UN PROBLEMA ❌";
                $msj_orden = "No temas, podemos darle seguimiento con el número de órden: "; 
                $color = "#dc4c64"; 
                $cod_orden = sprintf('E%07d', $request->get('id_orden'));
            }
            $info_orden->mp_payment_id = $request->get('payment_id');
            $info_orden->mp_payment_type = $request->get('payment_type');
            $info_orden->mp_status = $request->get('status');
            $info_orden->mp_fecha_post = date("Y-m-d H:i:s");
            $info_orden->status_orden = $status_orden;
            $info_orden->save();
            //dd($cod_orden);
            $array_orden = [
                'num_orden' => $cod_orden,
                'titulo_orden' => $titulo_orden,
                'msj_orden' => $msj_orden,
                'color' => $color
            ];
            //dd($array_orden);
            return redirect()->route('status_vta', $array_orden);
        }else{
            echo "Ups... No se encontró la orden solicitada";
        }
        
    }
    public function pagoTiendaOnline(Request $request)
    {
        $cart = session()->get('cart');
        //$num_articulos = count($cart);
        $payment_id = $request->get('payment_id');
        $data_post = json_decode(json_encode($request->all()));
        
        $ch = curl_init("https://api.mercadopago.com/v1/payments/{$payment_id}" . "?access_token=APP_USR-4889717567966924-101914-0d14476d62bb5e7c0158caa6589594a1-27900274");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $response = json_decode($response);
       
        
        $datos_cliente = Clientes::postClienteTienda($data_post);
        //dd($datos_cliente);
        $total = 0;
        $envio = 0;
        $num_articulos = 0;
        $articulo = 0;
        if (!empty($cart)) {
            foreach ($cart as $item) {
                $total += $item['precio'] * $item['cantidad'];
                $envio += $item['envio'] * $item['cantidad'];
                $num_articulos += $item['cantidad'];
                if($item['id_producto'] == 1) {
                    $articulo = $item;
                }
            }
        }
        
        if (!empty($data_post->iva) and $data_post->iva == "si") {
            $iva = $total * 0.16;
            $gran_total = $total + $iva + $envio;
        }else {
            $iva = 0.0;
            $gran_total = $total + $envio;
        }
        //print_r($response->status);
        
        if ($response->status == "approved") {
            $status_orden = 1; // STATUS 1 ES VENTA
            $status_accion = "confirma_pedido";
            $titulo_orden = "🌟 GRACIAS POR TU COMPRA 🌟";
            $msj_orden = "Su compra se ha registrado con éxito con el número de órden: ";
            $color = "#14a44d"; 
            
        }
        if ($response->status == "pending" OR $response->status == "in_process" OR $response->status == "inmediation") {
            $status_orden = 2; // STATUS 2 ES PENDIENTE
            $status_accion = "pendiente_pedido";
            $titulo_orden = "⚠ COMPRA PENDIENTE ⚠";
            $msj_orden = "Podemos darle seguimiento con el número de órden: "; 
            $color = "#e4a11b"; 
            
        }
        if ($response->status == "rejected" OR $response->status == "cancelled" OR $response->status == "refunded" OR $response->status == "chargedback" OR $response->status == 404) {
            $status_orden = 3; // STATUS 3 ES ERROR
            $status_accion = "error_pedido";
            $titulo_orden = "❌ HUBO UN PROBLEMA ❌";
            $msj_orden = "No temas, podemos darle seguimiento con el número de órden: "; 
            $color = "#dc4c64";
        }
        
        $datos_orden = OrdenesWeb::ordenesTienda($datos_cliente, $num_articulos, $total, $iva, $gran_total, $data_post, $status_orden, $status_accion);
        $cod_orden = sprintf('V%07d', $datos_orden->id_orden);
        $detalle_orde = OrdenesDetalle::postDetalleOrden($datos_orden, $cart);

        $enviaCorreo = OrdenesWeb::enviaOrdenMail($datos_cliente, $datos_orden, $cart);

        $array_orden = [
            'num_orden' => $cod_orden,
            'titulo_orden' => $titulo_orden,
            'msj_orden' => $msj_orden,
            'color' => $color,
            'articulo' => $articulo,
            'total_orden' => $gran_total
        ];
        //dd($array_orden);
        session()->forget('cart');
        return redirect()->route('status_vta', $array_orden);
    }
    public function statusVenta(Request $request)
    {
        //dd($request->all());
        $evento = "Purchase";
        $host = $_SERVER["HTTP_HOST"];
        $url = $_SERVER["REQUEST_URI"];
        $url_actual = "https://" . $host . $url;
        $em = "";
        $ph = "";
        $content_name = "";
        $value = "1.99";
        $envia_eventos = new FacebookApi();
        $respuesta_fb = $envia_eventos->FacebookApiModel($evento, $url_actual, $em, $ph, $content_name, $value);
        //echo "<pre>";
        //print_r($respuesta_fb);
        //echo "</pre>";
        $datos_sts_vta = $request->all();
        $json_datos_sts_vta = json_decode(json_encode($datos_sts_vta));
        return view('web_andamios/status_venta/status_venta', compact('json_datos_sts_vta'));
    }
}
