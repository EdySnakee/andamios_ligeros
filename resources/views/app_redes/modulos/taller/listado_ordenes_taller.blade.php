@extends('layouts.app_redes')

@section('css')
<style>
    /* Acento principal — solo donde importa */
    .accent-border {
        border-left: 4px solid #0948AF;
    }

    .btn-ver-orden {
        background: #fac800;
        color: #1d1919ff;
        border: none;
        padding: 4px 12px;
        font-size: 0.8rem;
        border-radius: 4px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }

    .btn-ver-orden:hover {
        background: #073a8c;
        color: #fff;
        text-decoration: none;
    }

    .badge-cod {
        background: #042251ff;
        color: #fff;
        font-size: 0.76rem;
        padding: 3px 8px;
        border-radius: 10px;
    }

    .filter-bar {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 16px;
        border: 1px solid #dee2e6;
    }

    .filter-bar label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 2px;
    }

    #tabla-ordenes-taller thead tr {
        background: #195dcc;
        color: #fff;
    }

    #tabla-ordenes-taller tbody tr:hover {
        background: #f0f4ff;
    }
</style>
@stop

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cube mr-2" style="color:#0948AF"></i> Órdenes de Taller
        </h1>
    </div>

    {{-- FILTROS DE FECHA --}}
    <form method="GET" action="{{ url('sb-admin/ordenes-taller') }}" class="filter-bar">
        <div class="row align-items-end">
            <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                <label>Fecha inicio</label>
                <input type="date" name="fecha_inicio" class="form-control form-control-sm" value="{{ $fecha_inicio }}">
            </div>
            <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                <label>Fecha fin</label>
                <input type="date" name="fecha_fin" class="form-control form-control-sm" value="{{ $fecha_fin }}">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label>&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-filter mr-1"></i> Filtrar
                    </button>
                    <a href="{{ url('sb-admin/ordenes-taller') }}" class="btn btn-outline-secondary btn-sm ml-1">
                        <i class="fas fa-undo mr-1"></i> Reset
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <label>Buscar</label>
                <input type="text" id="buscar_orden" class="form-control form-control-sm"
                    placeholder="Cliente o código de venta...">
            </div>
        </div>
    </form>

    {{-- TARJETA PRINCIPAL --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center accent-border"
            style="background:#fff;">
            <h6 class="m-0 font-weight-bold text-dark">
                Taller
                {{ $ordenes->count() }} ordenes
            </h6>
            <span class="text-muted small">
                {{ $ordenes->count() }} orden(es)
                &nbsp;|&nbsp; {{ $fecha_inicio }} al {{ $fecha_fin }}
            </span>
        </div>

        <div class="card-body p-0">
            @if($ordenes->isEmpty())
            <div class="alert alert-info m-3">
                <i class="fas fa-info-circle mr-2"></i>
                No hay ordenes de taller en el rango de fechas seleccionado.
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="tabla-ordenes-taller">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Código Venta</th>
                            <th>Cotización</th>
                            <th>Cliente</th>
                            <th>Vendedor</th>
                            <th>Fecha Venta</th>
                            <th class="text-center">Orden</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ordenes as $orden)
                        <tr class="fila-orden"
                            data-buscar="{{ strtolower($orden->nombrecl) }} {{ strtolower($orden->cod_venta) }} {{ strtolower($orden->cod_cotizacion) }}">
                            <td class="text-center text-muted small">{{ $orden->id_cotizacion }}</td>
                            <td>
                                <span class="">{{ $orden->cod_venta ?? '—' }}</span>
                            </td>
                            <td><small class="text-muted">{{ $orden->cod_cotizacion }}</small></td>
                            <td><strong>{{ $orden->nombrecl }}</strong></td>
                            <td>{{ $orden->nombre_vendedor ?? '—' }}</td>
                            <td>{{ $orden->fecha_venta_formato ?? $orden->fecha_venta }}</td>
                            <td class="text-center">
                                <a target="_blank" href="{{ url('sb-admin/orden-taller/'.$orden->id_cotizacion) }}"
                                    class="btn-ver-orden">
                                    <i class="fas fa-clipboard-list"></i> Ver Orden
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-3 py-2 text-muted small" id="contador-visible">
                Mostrando {{ $ordenes->count() }} orden(es)
            </div>
            @endif
        </div>
    </div>

</div>
@stop

@section('js')
<script>
    document.getElementById('buscar_orden').addEventListener('keyup', function () {
        var filtro = this.value.toLowerCase().trim();
        var filas = document.querySelectorAll('.fila-orden');
        var visibles = 0;
        filas.forEach(function (fila) {
            var matched = fila.getAttribute('data-buscar').indexOf(filtro) !== -1;
            fila.style.display = matched ? '' : 'none';
            if (matched) visibles++;
        });
        var c = document.getElementById('contador-visible');
        if (c) c.textContent = 'Mostrando ' + visibles + ' orden(es)';
    });
</script>
@stop