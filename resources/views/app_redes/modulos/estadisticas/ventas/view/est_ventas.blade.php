@extends('layouts.app_redes')

@section('content')
    @include('app_redes.modulos.estadisticas.ventas.view.contenido_est_ventas');
@stop

@section('js')
    <script>
        function filtrarEstadisticas() {
            var fecha_inicio = $('#fecha_inicio').val();
            var fecha_fin = $('#fecha_fin').val();
            var data_json = {
                "accion": "estVentas",
                "datos": {
                    "fecha_inicio": fecha_inicio,
                    "fecha_fin": fecha_fin,
                }
            }

            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('ajax_est_ventas') }}',
                type: 'post',
                datatype: 'json',
                beforeSend: function() {},
                success: function(result) {
                    console.log('result :>> ', result);
                    //aui actualizamos la vista
                    if (result.success) {

                        $('#totalVentas').text('$' + result.totalVentas);
                        $('#numCotizaciones').text(result.numCotizaciones);
                        $('#totalCotizaciones').text('$' + result.totalCotizaciones);
                        $('#numeroVentas').text(result.numeroVentas);
                        $('#promedioVentas').text('$' + result.promedioVentas);

                        // NUEVOS 
                        $('#totalIVA').text('$' + result.totalIVA);
                        $('#totalEnvios').text('$' + result.totalEnvios);
                        $('#totalNeto').text('$' + result.totalNeto);

                        let vendedoresHtml = '';
                        console.log(result.vendedoresPrin);
                        result.vendedoresPrin.forEach(vendedor => {
                            vendedoresHtml += `
                                        <tr>
                                            <td>${vendedor.nombre}</td>
                                            <td>${vendedor.numero_cotizaciones }</td>
                                            <td>${vendedor.numero_ventas}</td>
                                            <td>$${vendedor.total_cotizado}</td>
                                            <td>$${vendedor.total_generado}</td>
                                            <td>${vendedor.promedio_exito}%</td>
                                            <td>${vendedor.cliente_estrella}</td>
                                        </tr>
                                    `;
                        });
                        $('#vendedoresPrincipales').html(vendedoresHtml);
                    } else {
                        alert('Error al procesar las estadísticas.');
                    }

                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        let ventasChart = null; // Variable global para el gráfico

        // Función para cargar usuarios
        function cargarUsuarios() {
            $.ajax({
                url: '/getUsuarios',
                method: 'GET',
                success: function(usuarios) {
                    const container = $('#usuarios_container');
                    container.empty();

                    usuarios.forEach(usuario => {
                        container.append(`
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input usuario-checkbox" 
                                    id="usuario_${usuario.id}" value="${usuario.id}">
                                <label class="custom-control-label" for="usuario_${usuario.id}">
                                    ${usuario.name}
                                </label>
                            </div>
                        `);
                    });

                    // Limitar selección a 3 usuarios
                    $('.usuario-checkbox').on('change', function() {
                        const checkedBoxes = $('.usuario-checkbox:checked');
                        if (checkedBoxes.length > 3) {
                            this.checked = false;
                            alert('Solo puedes seleccionar hasta 3 usuarios.');
                        }
                    });
                }
            });
        }

        // Función para actualizar el gráfico
        function actualizarGrafico() {
            const fecha_inicio = $('#chart_fecha_inicio').val();
            const fecha_fin = $('#chart_fecha_fin').val();
            const usuarios_seleccionados = $('.usuario-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            $.ajax({
                url: '{{ route('ajax_est_ventas') }}',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    accion: 'getVentasPorMes',
                    datos: {
                        fecha_inicio: fecha_inicio,
                        fecha_fin: fecha_fin,
                        usuarios: usuarios_seleccionados
                    }
                },
                success: function(response) {
                    console.log("Response:", response);

                    // Verifica si hay datos en la respuesta
                    if (!response.ventas || response.ventas.length === 0) {
                        alert('No hay datos disponibles para generar el gráfico.');
                        return;
                    }

                    if (ventasChart) {
                        ventasChart.destroy();
                    }

                    const ctx = document.getElementById('ventasChart').getContext('2d');
                    const datasets = [];
                    const colores = ['#0848af', '#ffbb00', '#F58702']; // Agregar más colores si es necesario
                    const labels = []; // Almacena los meses únicos para el eje X

                    // Construir una lista única de meses (labels)
                    response.ventas.forEach(serie => {
                        serie.datos.forEach(venta => {
                            if (!labels.includes(venta.mes)) {
                                labels.push(venta.mes);
                            }
                        });
                    });

                    // Ordenar los meses cronológicamente si es necesario
                    labels.sort((a, b) => new Date(a) - new Date(
                    b)); // Asume que los meses son fechas o strings en formato 'YYYY-MM'

                    // Crear datasets alineados con los meses (labels)
                    response.ventas.forEach((serie, index) => {
                        const data = new Array(labels.length).fill(0); // Rellenar con 0 por defecto

                        serie.datos.forEach(venta => {
                            const labelIndex = labels.indexOf(venta.mes);
                            if (labelIndex !== -1) {
                                data[labelIndex] = venta
                                .total; // Asignar el valor al mes correspondiente
                            }
                        });

                        datasets.push({
                            label: serie.nombre_usuario,
                            data: data,
                            backgroundColor: response.tipo_grafica === 'bar' ? colores[index %
                                colores.length] : 'transparent',
                            borderColor: colores[index % colores.length],
                            borderWidth: 2,
                            pointRadius: 3,
                            pointBackgroundColor: colores[index % colores.length],
                            pointBorderColor: '#fff',
                            pointHoverRadius: 5
                        });
                    });

                    // Crear el gráfico con datos alineados
                    ventasChart = new Chart(ctx, {
                        type: response.tipo_grafica,
                        data: {
                            labels: labels,
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'top'
                                }
                            }
                        }
                    });
                },
                error: function(error) {
                    console.error("Error al obtener los datos:", error);
                }
            });
        }

        // Event listeners
        $(document).ready(function() {
            cargarUsuarios();
            actualizarGrafico();

            $('#aplicar_filtro_fechas').click(function() {
                actualizarGrafico();
            });

            $('#limpiar_filtros').click(function() {
                $('#chart_fecha_inicio').val('');
                $('#chart_fecha_fin').val('');
                $('.usuario-checkbox').prop('checked', false);
                actualizarGrafico();
            });
        });
    </script>
@stop
<style>
    .estadisticas-titulos {
        background-color: #0848af;
        color: white;
    }

    .graficas-ventas-container {
        max-height: 600px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
