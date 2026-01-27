@extends('layouts.app_redes')
@section('css')
@stop
@section('content')
    @include('app_redes.modulos.ventas.contenido_listado_ventas')
@stop

@section('js')
    <script>
        /*trabjando con paginado*/
        $(window).on('hashchange', function() {
            if (window.location.hash) {
                var page = window.location.hash.replace('#', '');
                if (page == Number.NaN || page <= 0) {
                    return false;
                } else {
                    getTablaVentas(page);
                }
            }
        });

        $(document).ready(function() {
            $(document).on('click', '.pagination a', function(e) {
                getTablaVentas($(this).attr('href').split('page=')[1]);
                e.preventDefault();
            });
        });

        $(document).on("change", "#change-page-size", function() {
            //numero de datos
            getTablaVentas(1);
        });
        $(document).on("change", "#estatus_venta", function() {
            //numero de datos
            getTablaVentas(1);
        });

        $(document).on("keyup", "#filtrar_busqueda_venta", function(e) {
            //busqueda por venta
            getTablaVentas(1);
        });

        $(document).on("keyup", "#filtrar_busqueda", function(e) {
            //busqueda por nombre de cliente
            getTablaVentas(1);
        });

        $(document).on("keyup", "#filtrar_busqueda_usuario", function(e) {
            //busqueda por nombre de cliente
            getTablaVentas(1);
        });
        $(document).on("change", "#filtrar_busqueda_fecha_final", function(e) {
            // busqueda por fecha
            getTablaVentas(1);
        });

        $(document).on("change", "#giro_empresa", function(e) {
            // busqueda por giro empresarial
            getTablaVentas(1);
        });

        $(document).on("click", "#confirm_desactiva_cliente", openConfirmDelete);
        $(document).on("click", "#confirm_activa_cliente", openConfirmActiva);
        $(document).on("click", "#confirm_elimina_cliente", openConfirmElimina);
        $(document).on("click", "#open_finaliza_venta", OpenFinalizaVenta);
        $(document).on("click", "#open_add_envio", OpenAddEnvio);

        $(document).on("click", "#filtrar-total", function() {
            // Obtener el valor actual de los atributos
            let uso = $("#filtrar-total").attr("uso");
            let orden = $("#filtrar-total").attr("orden");

            // Cambiar los atributos de acuerdo con la cantidad de clics
            if (uso == "false") {
                // Primer clic: "uso" = true y "orden" = "desc"
                $("#filtrar-total").attr("uso", "true");
                $("#filtrar-total").attr("orden", "desc");
                $("#filtrar-total").text("Total ↓")
            } else if (orden === "desc") {
                // Segundo clic: "uso" = true y "orden" = "asc"
                $("#filtrar-total").attr("orden", "asc");
                $("#filtrar-total").text("Total ↑")
            } else if (orden === "asc") {
                // Tercer clic: "uso" = false y "orden" permanece en "asc"
                $("#filtrar-total").attr("uso", "false");
                $("#filtrar-total").text("Total ↑↓")
            }

            getTablaVentas(1)
        });

        function getTablaVentas(page) {
            if (page == undefined) {
                page = 1;
            }

            var max_row = $('#change-page-size').val();
            var filtro_status_ventas = $('#estatus_venta').val();
            var filtrar_busqueda = $('#filtrar_busqueda').val();
            var filtrar_busqueda_usuario = $('#filtrar_busqueda_usuario').val();
            var filtrar_busqueda_venta = $('#filtrar_busqueda_venta').val();
            var filtrar_busqueda_fecha_inicio = $('#filtrar_busqueda_fecha_inicio').val();
            var filtrar_busqueda_fecha_final = $('#filtrar_busqueda_fecha_final').val();
            var filtrar_giro_empresa = $('#giro_empresa').val();
            if( $('#filtrar-total').attr("uso") == "true") {
                var filtrar_por = 'vet.total';
                var orden_por_total = $('#filtrar-total').attr("orden")
            } else {
                var filtrar_por = null;
                var orden_por_total = null;
            }

            var data_json = {
                "accion": "getTablaVentas",
                "page": page,
                "datos": {
                    "max_row": max_row,
                    "filtro_status_ventas": filtro_status_ventas,
                    "filtrar_busqueda": filtrar_busqueda,
                    "filtrar_busqueda_usuario": filtrar_busqueda_usuario,
                    "filtrar_busqueda_venta": filtrar_busqueda_venta,
                    "filtrar_busqueda_fecha_inicio": filtrar_busqueda_fecha_inicio,
                    "filtrar_busqueda_fecha_final": filtrar_busqueda_fecha_final,
                    "filtrar_giro_empresa": filtrar_giro_empresa,
                    "columna_orden": filtrar_por,  
                    "orden": orden_por_total,
                }
            }

            ajaxSetup();
            console.log('object :>> ', data_json);
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                success: function(result) {
                    $("#tabla_cotizaciones").html(result);
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function OpenFinalizaVenta(e) {
            e.preventDefault();
            var id_vta = $(this).attr("data-id-vta");
            var cod_venta = $(this).attr("data-cod-venta");
            swal({
                    title: "¿Estas seguro?",
                    text: "Se finalizará la venta: " + cod_venta,
                    icon: "warning",
                    buttons: true,
                    successMode: true,
                    buttons: ["Cancelar", "Si, Terminar ahora"],
                })
                .then((willTermina) => {
                    if (willTermina) {
                        confirmTerminaVta(id_vta);
                    } else {}
                });
        }

        function confirmTerminaVta(id_vta) {
            var id_vta = id_vta;
            var data_json = {
                "accion": "confirmTerminaVta",
                "datos": {
                    "id_vta": id_vta
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    swal("Éxito!", "Se finalizó el proyecto correctamente!", "success");
                    getTablaVentas();
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function openConfirmDelete(e) {
            e.preventDefault();
            var id_coti = $(this).attr("data-id-coti");
            var data_json = {
                "accion": "openConfirmInfo",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    var id_coti = result.id_cotizacion;
                    var cod_cotizacion = result.cod_cotizacion;
                    swal({
                            title: "¿Estas seguro?",
                            text: "Si confirma se desactivará la cotización para el cliente: " +
                                cod_cotizacion,
                            icon: "warning",
                            buttons: true,
                            dangerMode: true,
                            buttons: ["Cancelar", "Si, Desactivar ahora"],
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                confirmDesactiva(id_coti);
                            } else {

                            }
                        });
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function confirmDesactiva(id_coti) {
            var id_coti = id_coti;
            var data_json = {
                "accion": "confirmDesactiva",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    swal("Éxito!", "Se ha desactivado correctamente!", "success");
                    getTablaVentas();
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function openConfirmActiva(e) {
            e.preventDefault();
            var id_coti = $(this).attr("data-id-coti");
            var data_json = {
                "accion": "openConfirmInfo",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    var id_coti = result.id_cotizacion;
                    var cod_cotizacion = result.cod_cotizacion;
                    swal({
                            title: "¿Estas seguro?",
                            text: "Si confirma se avtivará la cotización para el cliente: " +
                                cod_cotizacion,
                            icon: "warning",
                            buttons: true,
                            dangerMode: false,
                            buttons: ["Cancelar", "Si, Activar ahora"],
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                confirmActiva(id_coti);
                            } else {

                            }
                        });
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function confirmActiva(id_coti) {
            var id_coti = id_coti;
            var data_json = {
                "accion": "confirmActiva",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    swal("Éxito!", "Se ha Activado correctamente!", "success");
                    getTablaVentas();
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function openConfirmElimina(e) {
            e.preventDefault();
            var id_coti = $(this).attr("data-id-coti");
            var data_json = {
                "accion": "openConfirmInfo",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    var id_coti = result.id_cotizacion;
                    var cod_cotizacion = result.cod_cotizacion;
                    swal({
                            title: "¿Estas seguro?",
                            text: "Si confirma se ELIMINARÁ permantentemente la cotización: " +
                                cod_cotizacion,
                            icon: "warning",
                            buttons: true,
                            dangerMode: true,
                            buttons: ["Cancelar", "Si, ELIMINAR ahora"],
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                confirmElimina(id_coti);
                            } else {

                            }
                        });
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function confirmElimina(id_coti) {
            var id_coti = id_coti;
            var data_json = {
                "accion": "confirmElimina",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    swal("Éxito!", "Se ha Eliminado permantentemente!", "success");
                    getTablaVentas();
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        // Agregamos envio
        function OpenAddEnvio(e) {
            // e.preventDefault();
            var id_coti = $(this).attr("data-id-vent");
            swal({
                title: "Agregar costo de envío",
                text: "Ingresa el costo de envío de esta venta:",
                content: {
                    element: "input",
                    attributes: {
                        placeholder: "$$$",
                        type: "number",
                        min: "0",
                        className: "form-control",
                        id: "costoEnvioInput"
                    },
                },
                icon: "info",
                buttons: ["Cancelar", "Agregar"],
            }).then((value) => {
                if (value) {
                    var costoEnvio = document.getElementById("costoEnvioInput").value;
                    if (costoEnvio === "") {
                        swal("Error", "Debes ingresar un monto válido para el envío.", "error");
                        return;
                    }

                    // Preparar el data_json con el costo de envío
                    var data_json = {
                        "accion": "addEnvio",
                        "datos": {
                            "id_vta": id_coti,
                            "envio": parseFloat(costoEnvio)
                        }
                    };

                    ajaxSetup();
                    $.ajax({
                        data: data_json,
                        url: '{{ route('path_ajax_ventas') }}',
                        type: 'post',
                        datatype: 'json',
                        success: function(response) {
                            swal("¡Éxito!", "El costo de envío ha sido registrado correctamente.",
                                    "success")
                                .then(() => {
                                    location.reload(); 
                                });
                        },
                        error: function(error) {
                            console.log(error);
                            swal("Error", "Hubo un problema al registrar el costo de envío.", "error");
                        }
                    });
                }
            });
        }
    </script>
@stop
