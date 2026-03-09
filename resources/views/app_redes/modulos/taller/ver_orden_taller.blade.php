@extends('layouts.app_redes')

@section('css')
<style>
    /* =============================================
       ORDEN DE TALLER — Hoja de Producción
       Color principal: #0948AF solo como acento
    ============================================= */

    .orden-wrapper {
        max-width: 860px;
        margin: 0 auto;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 28px 32px;
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 0.9rem;
        color: #212529;
    }

    /* ---- ENCABEZADO ---- */
    .orden-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 16px;
        margin-bottom: 20px;
        border-bottom: 2px solid #0948AF;
    }

    .orden-header .titulo h1 {
        font-size: 1.4rem;
        font-weight: 700;
        color: #0948AF;
        margin: 0 0 2px 0;
    }

    .orden-header .titulo small {
        color: #6c757d;
        font-size: 0.78rem;
    }

    .orden-header .cod-venta {
        text-align: right;
    }

    .orden-header .cod-venta .num {
        font-size: 1.4rem;
        font-weight: 700;
        color: #212529;
        letter-spacing: 1px;
        display: block;
    }

    .orden-header .cod-venta small {
        color: #6c757d;
        font-size: 0.78rem;
    }

    /* ---- SECCIÓN INFO (cliente, venta) ---- */
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 22px;
    }

    .info-box {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 12px 16px;
        border-top: 3px solid #0948AF;
    }

    .info-box .box-title {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #0948AF;
        margin-bottom: 8px;
    }

    .info-line {
        display: flex;
        gap: 6px;
        margin-bottom: 3px;
        font-size: 0.84rem;
    }

    .info-line .lbl {
        color: #6c757d;
        min-width: 110px;
        font-weight: 500;
    }

    .info-line .val {
        font-weight: 600;
        color: #212529;
    }

    /* ---- SECCIÓN PRODUCTOS (tabla de producción) ---- */
    .seccion-titulo {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #1e5dc2d9;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 6px;
        margin-bottom: 10px;
    }

    .tabla-produccion {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
        margin-bottom: 20px;
    }

    .tabla-produccion thead th {
        background: #1977d4;
        color: #fff;
        padding: 9px 12px;
        font-size: 0.76rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .tabla-produccion thead th.center {
        text-align: center;
    }

    .tabla-produccion tbody tr {
        border-bottom: 1px solid #dee2e6;
    }

    .tabla-produccion tbody tr:nth-child(even) {
        background: #f8f9fa;
    }

    .tabla-produccion tbody td {
        padding: 10px 12px;
        vertical-align: middle;
    }

    .tabla-produccion tbody td.center {
        text-align: center;
    }

    .prod-nombre {
        font-weight: 600;
        color: #212529;
    }

    .prod-desc {
        color: #6c757d;
        font-size: 0.8rem;
        margin-top: 2px;
    }

    .badge-dim {
        background: #e8f0fb;
        color: #1061e462;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 4px;
        display: inline-block;
    }

    .cant-grande {
        font-size: 1.4rem;
        font-weight: 700;
        color: #0948AF;
        line-height: 1;
    }

    .cant-unidad {
        font-size: 0.7rem;
        color: #6c757d;
        display: block;
    }

    /* ---- OBSERVACIONES ---- */
    .obs-box {
        border: 1px dashed #adb5bd;
        border-radius: 6px;
        padding: 14px 16px;
        min-height: 70px;
        margin-top: 4px;
    }

    .obs-box p {
        margin: 0;
        color: #495057;
        font-size: 0.87rem;
    }

    /* ---- PIE ---- */
    .orden-pie {
        margin-top: 24px;
        padding-top: 12px;
        border-top: 1px solid #dee2e6;
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        color: #adb5bd;
    }

    /* ---- IMPRESIÓN ---- */
    @media print {
        body * {
            visibility: hidden;
        }

        #zona-impresion,
        #zona-impresion * {
            visibility: visible;
        }

        #zona-impresion {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .no-print {
            display: none !important;
        }

        .orden-wrapper {
            border: none;
            padding: 0;
        }
    }
</style>
@stop

@section('content')
<div class="container-fluid">

    {{-- Barra de acciones --}}
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h1 class="h4 mb-0 text-gray-800">
            <i class="fas fa-clipboard-list mr-2" style="color:#0948AF"></i>
            Orden de Taller
        </h1>
        <div style="display:flex;gap:8px;">
            <!-- <a href="{{ url('sb-admin/ordenes-taller') }}" class="btn btn-sm btn-danger">
                <i class="fas fa-arrow-left mr-1"></i> Volver
            </a> -->
            <button onclick="window.print()" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-print mr-1"></i> Imprimir
            </button>
        </div>
    </div>

    <div id="zona-impresion">
        <div class="orden-wrapper">

            {{-- ===== ENCABEZADO ===== --}}
            <div class="orden-header">
                <div class="titulo">
                    <h1><i class="fas fa-cube" style="font-size:1.1rem;"></i> ORDEN DE PRODUCCIÓN</h1>
                    <small>Andamios Ligeros &nbsp;·&nbsp; Taller de fabricación</small><br>
                    <small>{{ $fecha_impresion }}</small>
                </div>
                <div class="cod-venta">
                    <span class="num">{{ $cotizacion->cod_venta ?? 'SIN CÓDIGO' }}</span>
                    <small>Cotización: {{ $cotizacion->cod_cotizacion }}</small><br>
                    <small>Fecha de venta: {{ $cotizacion->fecha_venta_formato ?? $cotizacion->fecha_venta }}</small>
                </div>
            </div>

            {{-- ===== INFO CLIENTE / VENTA ===== --}}
            <div class="info-grid">
                <div class="info-box">
                    <div class="box-title"><i class="fas fa-user mr-1"></i> Cliente</div>
                    <div class="info-line">
                        <span class="lbl">Nombre</span>
                        <span class="val">{{ $cliente->nombrecl ?? '—' }}</span>
                    </div>
                    <div class="info-line">
                        <span class="lbl">Teléfono</span>
                        <span class="val">{{ $cliente->telefonocl ?? $cliente->celularcl ?? '—' }}</span>
                    </div>
                    @if(!empty($cliente->emailcl))
                    <div class="info-line">
                        <span class="lbl">Email</span>
                        <span class="val">{{ $cliente->emailcl }}</span>
                    </div>
                    @endif
                    @if(!empty($cliente->direccioncl))
                    <div class="info-line">
                        <span class="lbl">Dirección</span>
                        <span class="val">{{ $cliente->direccioncl }}</span>
                    </div>
                    @endif
                </div>
                <div class="info-box">
                    <div class="box-title"><i class="fas fa-info-circle mr-1"></i> Datos de la orden</div>
                    <div class="info-line">
                        <span class="lbl">Código venta</span>
                        <span class="val">{{ $cotizacion->cod_venta ?? '—' }}</span>
                    </div>
                    <div class="info-line">
                        <span class="lbl">Forma de pago</span>
                        <span class="val">{{ $cotizacion->forma_pago ?? '—' }}</span>
                    </div>
                    <div class="info-line">
                        <span class="lbl">Vendedor</span>
                        <span class="val">{{ $vendedor->name ?? '—' }}</span>
                    </div>
                    <div class="info-line">
                        <span class="lbl">Total piezas</span>
                        <span class="val">{{ $detalle->sum('cantidad') }} unidades</span>
                    </div>
                </div>
            </div>

            {{-- ===== LISTA DE PRODUCCIÓN ===== --}}
            <div class="seccion-titulo">
                <i class="fas fa-tools mr-1"></i> Especificación de productos a fabricar
            </div>

            <table class="tabla-produccion">
                <thead>
                    <tr>
                        <th class="center" style="width:5%">#</th>
                        <th style="width:45%">Producto / Descripción</th>
                        <th class="center" style="width:12%">Cantidad</th>
                        <th class="center" style="width:20%">Dimensiones</th>
                        <th class="center" style="width:18%">Tipo de pieza</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detalle as $index => $item)
                    <tr>
                        <td class="center text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="prod-nombre">{{ $item->nombre_producto }}</div>
                            @if(!empty($item->titulo_descripcion))
                            <div class="prod-desc">{{ $item->titulo_descripcion }}</div>
                            @endif
                            @if(!empty($item->clave_prod_serv))
                            <div class="prod-desc">Clave: {{ $item->clave_prod_serv }}</div>
                            @endif
                        </td>
                        <td class="center">
                            <span class="cant-grande">{{ $item->cantidad }}</span>
                            <span class="cant-unidad">
                                {{ $item->tipo_cobro == 'm2' ? 'm²' : ($item->unidad ?? 'pza') }}
                            </span>
                        </td>
                        <td class="center">
                            @if($item->tipo_cobro == 'm2' && $item->largo && $item->alto)
                            <span class="badge-dim">{{ $item->largo }}m × {{ $item->alto }}m</span>
                            <br><small class="text-muted">{{ $item->dimensiones }} m² c/u</small>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="center">
                            <span class="badge badge-secondary">{{ strtoupper($item->tipo_cobro) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Sin productos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- ===== OBSERVACIONES ===== --}}
            <!-- <div class="seccion-titulo">
                <i class="fas fa-sticky-note mr-1"></i> Observaciones e instrucciones especiales
            </div>
            <div class="obs-box">
                <p>
                    @if(!empty($cotizacion->configuracion))
                    {{ $cotizacion->configuracion }}
                    @else
                    Sin instrucciones adicionales.
                    @endif
                </p>
            </div> -->

            {{-- ===== PIE ===== --}}
            <div class="orden-pie">
                <span>Andamios Ligeros &nbsp;·&nbsp; Sistema interno</span>
                <span>Generado: {{ $fecha_impresion }}</span>
            </div>

        </div>{{-- /orden-wrapper --}}
    </div>{{-- /zona-impresion --}}

</div>
@stop

@section('js')
@stop