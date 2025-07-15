<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Clientes extends Model
{
    protected $table = "clientes";
    public $timestamps = false;
    protected $primaryKey = "idcl";
    protected $fillable = [
        'idcl',
        'nombrecl',
        'rfccl',
        'direccioncl',
        'cpcl',
        'lugarcl',
        'telefonocl',
        'celularcl',
        'emailcl',
        'comentarioscl'
    ];
    public static function postClienteWeb($data_post)
    {
        //dd($data_post->datos_factura);
        if (!empty($data_post->nombre_c)) {
            $objDataCliente = new Clientes();
            $objDataCliente->nombrecl = $data_post->nombre_c;
            $objDataCliente->direccioncl = $data_post->direccion_c;
            $objDataCliente->telefonocl = $data_post->numero_c;
            $objDataCliente->celularcl = $data_post->numero_c;
            $objDataCliente->emailcl = $data_post->email_c;
            $objDataCliente->comentarioscl = "CLIENTE REGISTRADO DESDE PÁGINA WEB";
            $objDataCliente->save();

            if ($data_post->iva == "si") {
                $objEmpresa = new Empresas();
                $objEmpresa->razon_social = $data_post->datos_factura->razon_social;
                $objEmpresa->rfc = $data_post->datos_factura->rfc;
                $objEmpresa->direccion_fiscal = $data_post->datos_factura->direccion_fiscal;
                $objEmpresa->estatus = 1;
                $objEmpresa->save();

                $datos_cliente_edit = $objDataCliente->find($objDataCliente->idcl);
                $datos_cliente_edit->id_empresa = $objEmpresa->id_empresa;
                $datos_cliente_edit->save();
            }

            return $objDataCliente;
        }
    }
    public static function validaCliente($data_post)
    {
        $datos_cliente = Clientes::where('celularcl', $data_post->numero_c)->first();
        if (!empty($datos_cliente)) {
            if ($data_post->iva == "si") {
                $objEmpresa = new Empresas();
                $objEmpresa->razon_social = $data_post->datos_factura->razon_social;
                $objEmpresa->rfc = $data_post->datos_factura->rfc;
                $objEmpresa->direccion_fiscal = $data_post->datos_factura->direccion_fiscal;
                $objEmpresa->estatus = 1;
                $objEmpresa->save();
    
                $datos_cliente_edit = $datos_cliente->find($datos_cliente->idcl);
                $datos_cliente_edit->id_empresa = $objEmpresa->id_empresa;
                $datos_cliente_edit->save();
            }
        }
        
        return $datos_cliente;
    }

    public static function postClienteTienda($data_post)
    {
        //dd($data_post->datos_factura);
        if (!empty($data_post->nombre_c)) {
            $objDataCliente = new Clientes();
            $objDataCliente->nombrecl = $data_post->nombre_c;
            $objDataCliente->direccioncl = $data_post->direccion_c;
            $objDataCliente->telefonocl = $data_post->telefonocl;
            $objDataCliente->celularcl = $data_post->telefonocl;
            $objDataCliente->emailcl = $data_post->email_c;
            $objDataCliente->comentarioscl = "CLIENTE REGISTRADO AL COMPRAR EN TIENDA EN LINEA";
            $objDataCliente->save();

            if ($data_post->iva == "si") {
                $objEmpresa = new Empresas();
                $objEmpresa->razon_social = $data_post->datos_factura->razon_social;
                $objEmpresa->rfc = $data_post->datos_factura->rfc;
                $objEmpresa->direccion_fiscal = $data_post->datos_factura->direccion_fiscal;
                $objEmpresa->estatus = 1;
                $objEmpresa->save();

                $datos_cliente_edit = $objDataCliente->find($objDataCliente->idcl);
                $datos_cliente_edit->id_empresa = $objEmpresa->id_empresa;
                $datos_cliente_edit->save();
            }

            return $objDataCliente;
        }
    }
}
