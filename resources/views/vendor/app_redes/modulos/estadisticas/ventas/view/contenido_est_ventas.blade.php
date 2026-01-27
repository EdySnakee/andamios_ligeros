<div class="container-fluid">
    <!-- Título Principal -->
    <div class="row mb-4">
        <div class="col text-center">
            <h2 class="font-weight-bold text-primary">Estadísticas de Ventas</h2>
        </div>
    </div>

    <h6 class="text-primary font-weight-bold">Ventas por mes</h6>
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="form-group">
                <label for="chart_fecha_inicio">Fecha inicio:</label>
                <input type="date" id="chart_fecha_inicio" class="form-control">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="chart_fecha_fin">Fecha fin:</label>
                <input type="date" id="chart_fecha_fin" class="form-control">
            </div>
        </div>
        @if (\Auth::User()->id == 2 || \Auth::User()->id == 14)
        <div class="col-md-4">
            <div class="form-group">
                <label>Filtrar por usuarios (máx. 3):</label>
                <div id="usuarios_container" class="border p-2 rounded" style="max-height: 150px; overflow-y: auto;">
                    <!-- Los checkboxes se agregarán aquí dinámicamente -->
                </div>
            </div>
        </div>
        @endif
        <div class="col-md-2">
            <div class="form-group">
                <label>&nbsp;</label>
                <div class="d-flex flex-wrap">
                    <button id="aplicar_filtro_fechas" class="btn btn-primary rounded-pill px-4 py-2 font-weight-bold mb-2">
                        <i class="fas fa-filter mr-2"></i>Filtrar
                    </button>
                    <button id="limpiar_filtros" class="btn btn-secondary rounded-pill px-4 py-2 font-weight-bold mb-2">
                        <i class="fas fa-broom mr-2"></i>Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="graficas-ventas-container">
        <canvas id="ventasChart"></canvas>
    </div>

    <!-- Filtros -->
    <div class="row mb-4 mt-5">
        <div class="col-lg-3">
            <label for="fecha_inicio" class="form-label">Fecha Inicio:</label>
            <input type="date" id="fecha_inicio" class="form-control">
        </div>
        <div class="col-lg-3">
            <label for="fecha_fin" class="form-label">Fecha Fin:</label>
            <input type="date" id="fecha_fin" class="form-control">
        </div>
        <div class="col-lg-4 d-flex align-items-end">
            <button class="btn btn-primary ml-3 rounded-pill px-4 py-2 font-weight-bold"
                onclick="filtrarEstadisticas()">
                <i class="fas fa-filter mr-2"></i>Filtrar</button>
        </div>
    </div>
    <!-- Resumen de Estadísticas -->
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Número de Ventas</div>
                    <div id="numeroVentas" class="h5 mb-0 font-weight-bold text-gray-800">{{ $numeroVentas }}</div>
                </div>

            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Ventas</div>
                    <div id="totalVentas" class="h5 mb-0 font-weight-bold text-gray-800">${{ $totalVentas }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Promedio por Venta</div>
                    <div id="promedioVentas" class="h5 mb-0 font-weight-bold text-gray-800">${{ $promedioVentas }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vendedores Principales -->
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h5 class="text-uppercase text-primary font-weight-bold">Estadisticas Vendedores</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="estadisticas-titulos">Vendedor</th>
                                <th class="estadisticas-titulos"># Cotizaciones</th>
                                <th class="estadisticas-titulos"># Ventas</th>
                                <th class="estadisticas-titulos">Total Cotizado</th>
                                <th class="estadisticas-titulos">Total Vendido</th>
                                <th class="estadisticas-titulos">Promedio de exito</th>
                                <th class="estadisticas-titulos">Cliente estrella⭐</th>
                            </tr>
                        </thead>
                        <tbody id="vendedoresPrincipales">
                            @foreach ($vendedoresPrin as $vendedor)
                            <tr>
                                <td>{{ $vendedor->nombre }}</td>
                                <td>{{ $vendedor->numero_cotizaciones }}</td>
                                <td>{{ $vendedor->numero_ventas }}</td>
                                <td>${{ $vendedor->total_cotizado }}</td>
                                <td>${{ $vendedor->total_generado }}</td>
                                <td>{{ $vendedor->promedio_exito }}%</td>
                                <td>{{ $vendedor->cliente_estrella }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 5 Ventas -->
    {{-- <div class="row mb-4">
        <div class="col">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h5 class="text-uppercase text-primary font-weight-bold">Top 5 Ventas</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Monto</th>
                                <th>Vendedor</th>
                            </tr>
                        </thead>
                        <tbody id="top5Ventas">
                            <!-- Ejemplo -->
                            <tr>
                                <td>Empresa ABC</td>
                                <td>2024-11-25</td>
                                <td>$25,000.00</td>
                                <td>Edy basado</td>
                            </tr>
                            <tr>
                                <td>Empresa XYZ</td>
                                <td>2024-11-22</td>
                                <td>$20,000.00</td>
                                <td>Charlys</td>
                            </tr>
                            <tr>
                                <td>Cliente Juan Pérez</td>
                                <td>2024-11-21</td>
                                <td>$18,000.00</td>
                                <td>yo de nuevo</td>
                            </tr>
                            <tr>
                                <td>Empresa LMN</td>
                                <td>2024-11-20</td>
                                <td>$15,500.00</td>
                                <td>Julian</td>
                            </tr>
                            <tr>
                                <td>Cliente Ana López</td>
                                <td>2024-11-19</td>
                                <td>$12,000.00</td>
                                <td>Cesar</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> --}}

</div>