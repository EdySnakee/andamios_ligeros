<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Ventas;
use \Auth;
class VentasController extends Controller
{
    private $max_row;
    function __construct(){
        $this->max_row = 10;
        $this->middleware('auth');
    }

    public function verVentas(){
        $objVentas = new Ventas();
        $usuario_id = \Auth::User()->id;
        $tipo_usuario = \Auth::User()->tipo_usuario;

        if ($tipo_usuario == 'f1' || $tipo_usuario == 'n2') {
            //FILTRAR F1 Y N2
            $listado_ventas = $objVentas
                ->select("*")
                ->from("ventas AS vet")
                ->join("clientes AS cli", "cli.idcl", "=", "vet.id_cliente")
                ->leftjoin("users AS us", "us.id", "=", "vet.id_usuario_genera")
                ->where("vet.id_usuario_genera", $usuario_id)
                ->where("vet.giro_empresa", "al")
                ->orderBy('vet.id_venta', 'DESC')
                ->paginate($this->max_row);
        } else {
            $listado_ventas = $objVentas
                        ->select("*")
                        ->from("ventas AS vet")
                        ->join("clientes AS cli", "cli.idcl", "=", "vet.id_cliente")
                        ->leftjoin("users AS us", "us.id", "=", "vet.id_usuario_genera")
                        ->where("vet.giro_empresa", "al")
                        ->orderBy('vet.id_venta', 'DESC')
                        ->paginate($this->max_row);
        }

        return view('app_redes/modulos/ventas/listado_ventas', compact('listado_ventas'));
    }

    public function ajax_ventas(Request $request){
        if ($request->ajax()) {
            $data_post = new \stdClass();
            if(!empty($request->datos)){
                $data_post = json_decode(json_encode($request->datos));
            }
            if (!empty($request->accion)) {
            	switch ($request->accion) {
            		case 'getTablaVentas':
                        $objVentas = new Ventas();
                        $this->max_row = (!empty($data_post->max_row)) ? $data_post->max_row : $this->max_row;

                        $condicion_filtro = (!empty($data_post->filtro_status_ventas)) ? ' vet.status like \'%'.$data_post->filtro_status_ventas.'%\'' : 1;
                        $condicion_filtro .= (!empty($data_post->filtrar_busqueda)) ? ' AND cli.nombrecl like \'%'.$data_post->filtrar_busqueda.'%\'' : ' AND 1';

                        $condicion_filtro .= (!empty($data_post->filtrar_busqueda_usuario)) ? ' AND us.name like \'%'.$data_post->filtrar_busqueda_usuario.'%\'' : ' AND 1';

                        $condicion_filtro .= (!empty($data_post->filtrar_giro_empresa)) ? ' AND vet.giro_empresa like \'%'.$data_post->filtrar_giro_empresa.'%\'' : ' AND 1';

                        $condicion_filtro .= (!empty($data_post->filtrar_busqueda_venta)) ? ' AND vet.id_cotizacion like \'%'.$data_post->filtrar_busqueda_venta.'%\'' : ' AND 1';

                        // $condicion_filtro .= (!empty($data_post->filtrar_busqueda_fecha)) ? ' AND vet.fecha_venta like \'%'.$data_post->filtrar_busqueda_fecha.'%\'' : ' AND 1';

                        if (!empty($data_post->filtrar_busqueda_fecha_inicio) && !empty($data_post->filtrar_busqueda_fecha_final)) {
                            $condicion_filtro .= ' AND vet.fecha_venta BETWEEN \'' . $data_post->filtrar_busqueda_fecha_inicio . '\' AND \'' . $data_post->filtrar_busqueda_fecha_final . '\'';
                        }

                        $usuario_id = \Auth::User()->id;
                        $tipo_usuario = \Auth::User()->tipo_usuario;
                
                        if ($tipo_usuario == 'f1' || $tipo_usuario == 'n2') {
                            //FILTRO DEL LISTADO DE VENTAS DE ZOILA
                            $listado_ventas = $objVentas
                                ->select("*")
                                ->from("ventas AS vet")
                                ->join("clientes AS cli", "cli.idcl", "=", "vet.id_cliente")
                                ->leftjoin("users AS us", "us.id", "=", "vet.id_usuario_genera")
                                ->where("vet.id_usuario_genera", $usuario_id)
                                ->where("vet.giro_empresa", "al")
                                ->whereRaw($condicion_filtro)
                                ->orderBy('vet.id_venta', 'DESC')
                                ->paginate($this->max_row);
                        }
                        else{
                            $listado_ventas = $objVentas
                                 ->select("*")
                                 ->from("ventas AS vet")
                                 ->join("clientes AS cli", "cli.idcl", "=", "vet.id_cliente")
                                 ->leftjoin("users AS us", "us.id", "=", "vet.id_usuario_genera")
                                 ->where("vet.giro_empresa", "al")
                                 ->whereRaw($condicion_filtro)
                                 ->orderBy('vet.id_venta', 'DESC')
                                 ->paginate($this->max_row);
                        }

                        //dd($data_post);

                        return view('app_redes/modulos/ventas/tabla_listado_ventas', compact('listado_ventas'));
                    
                    break;
                    case 'confirmTerminaVta':
                        $datosVenta = new Ventas();
                        $cambia_estatus = $datosVenta->find($data_post->id_vta);
                        $cambia_estatus->status = 4;
                        $cambia_estatus->save();    
                    break;
                    case 'addEnvio':
                    $datosVenta = new Ventas(); 
                    $add_venta = $datosVenta->find($data_post->id_vta); 
                    $add_venta->envio = $data_post->envio; 
                    $add_venta->save(); 
                    break;
            		default:
            			# code...
            			break;
            	}
            }
        }
    }
}
