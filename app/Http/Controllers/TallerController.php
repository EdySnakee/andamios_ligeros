<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cotizaciones;
use App\DetalleCotizaciones;
use App\Clientes;
use App\User;
use Auth;

class TallerController extends Controller
{
    /**
     * Muestra el listado de todas las ventas aceptadas (status = 3)
     * con filtros de fecha. Por defecto muestra desde el 01/01/2026.
     */
    public function listadoOrdenes(Request $request)
    {
        $fecha_inicio = $request->get('fecha_inicio', date('Y-m-d'));
        $fecha_fin = $request->get('fecha_fin', date('Y-m-d'));

        $ordenes = Cotizaciones::select(
            'cotizaciones.*',
            'clientes.nombrecl',
            'clientes.telefonocl',
            'clientes.celularcl',
            'users.name AS nombre_vendedor'
        )
            ->from('cotizaciones')
            ->join('clientes', 'clientes.idcl', '=', 'cotizaciones.id_cliente')
            ->leftJoin('users', 'users.id', '=', 'cotizaciones.id_usuario_genera')
            ->where('cotizaciones.status', 3)
            ->whereBetween('cotizaciones.fecha_venta', [$fecha_inicio, $fecha_fin])
            ->orderBy('cotizaciones.id_cotizacion', 'DESC')
            ->get();

        return view('app_redes/modulos/taller/listado_ordenes_taller', compact(
            'ordenes',
            'fecha_inicio',
            'fecha_fin'
        ));
    }

    /**
     * Muestra la Orden de Taller generada automáticamente a partir de la cotización.
     *
     * @param int $id_cotizacion
     */
    public function verOrden($id_cotizacion)
    {
        $cotizacion = Cotizaciones::find($id_cotizacion);

        if (empty($cotizacion) || $cotizacion->status != 3) {
            return redirect()->route('app_ordenes_taller')->with('error', 'Orden no encontrada o cotización no aceptada.');
        }

        $cliente = Clientes::find($cotizacion->id_cliente);
        $detalle = DetalleCotizaciones::where('id_cotizacion', $id_cotizacion)->get();
        $vendedor = User::find($cotizacion->id_usuario_genera);
        $fecha_impresion = date('d/m/Y H:i');

        return view('app_redes/modulos/taller/ver_orden_taller', compact(
            'cotizacion',
            'cliente',
            'detalle',
            'vendedor',
            'fecha_impresion'
        ));
    }

    /**
     * Redirige al listado (el agregar ahora es el mismo listado).
     */
    public function agregarOrden()
    {
        return redirect()->route('app_ordenes_taller');
    }
}