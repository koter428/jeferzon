let listaClienteEquipo = [];
let listaClientes = [];
let listaEquipos = [];

function mostrarListaClienteEquipo() {
    let contenido = dameContenido("paginas/referenciales/cliente_equipo/listar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar filtros
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    inicializarFiltrosClienteEquipo();
    cargarTablaClienteEquipo();
}

function mostrarAgregarClienteEquipo() {
    let contenido = dameContenido("paginas/referenciales/cliente_equipo/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaClientes();
    cargarListaEquipos();
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Cliente / Equipo");
    $("#texto-boton").text("Guardar Cliente / Equipo");
    inicializarEstadoVisual();
    inicializarValidaciones();
}

function mostrarEditarClienteEquipo(id) {
    let contenido = dameContenido("paginas/referenciales/cliente_equipo/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaClientes();
    cargarListaEquipos();
    let data = ejecutarAjax("controladores/cliente_equipo.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_cliente_equipo);
        $("#id_cliente").val(item.id_cliente);
        $("#id_equipo").val(item.id_equipo);
        $("#imei").val(item.imei);
        $("#tipo_pass").val(item.tipo_pass);
        $("#pass").val(item.pass);
        $("#titulo-formulario").text("Editar Cliente / Equipo");
        $("#texto-boton").text("Actualizar Cliente / Equipo");
        inicializarEstadoVisual(item.estado);
        inicializarValidaciones();
        
        // Actualizar campo identificador después de cargar datos
        setTimeout(function() {
            actualizarCampoIdentificador();
        }, 100);
    }
}

function cargarListaClientes() {
    let data = ejecutarAjax("controladores/cliente_equipo.php", "leer_clientes=1");
    if(data !== "0"){
        listaClientes = JSON.parse(data);
        let html = '<option value="">Seleccionar cliente</option>';
        listaClientes.forEach(function(item) {
            html += `<option value="${item.id_cliente}">${item.nombre}</option>`;
        });
        $("#id_cliente").html(html);
    }
}

function cargarListaEquipos() {
    let data = ejecutarAjax("controladores/cliente_equipo.php", "leer_equipos=1");
    if(data !== "0"){
        listaEquipos = JSON.parse(data);
        let html = '<option value="">Seleccionar equipo</option>';
        listaEquipos.forEach(function(item) {
            html += `<option value="${item.id_equipo}" data-descripcion="${item.descripcion}">${item.nombre}</option>`;
        });
        $("#id_equipo").html(html);
        
        // Agregar evento change
        $("#id_equipo").on("change", function() {
            actualizarCampoIdentificador();
        });
    }
}

function cargarTablaClienteEquipo() {
    let data = ejecutarAjax("controladores/cliente_equipo.php", "leer=1");
    if(data === "0") {
        listaClienteEquipo = [];
        mostrarClienteEquiposFiltrados([]);
    } else {
        listaClienteEquipo = JSON.parse(data);
        aplicarFiltrosClienteEquipo();
    }
}

function inicializarEstadoVisual(estadoActual = "ACTIVO") {
    $("#estado").val(estadoActual);
}

function inicializarFiltrosClienteEquipo() {
    $("#filtro-imei").on("input", function() {
        aplicarFiltrosClienteEquipo();
    });
    $("#filtro-cliente").on("input", function() {
        aplicarFiltrosClienteEquipo();
    });
    $("#filtro-equipo").on("input", function() {
        aplicarFiltrosClienteEquipo();
    });
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosClienteEquipo();
    });
}

function aplicarFiltrosClienteEquipo() {
    let filtroImei = ($("#filtro-imei").val() || "").toLowerCase();
    let filtroCliente = ($("#filtro-cliente").val() || "").toLowerCase();
    let filtroEquipo = ($("#filtro-equipo").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let clienteEquiposFiltrados = listaClienteEquipo.filter(function(item) {
        let coincideImei = filtroImei === "" || (item.imei || "").toLowerCase().includes(filtroImei);
        let coincideCliente = filtroCliente === "" || (item.cliente_nombre || "").toLowerCase().includes(filtroCliente);
        let coincideEquipo = filtroEquipo === "" || (item.equipo_nombre || "").toLowerCase().includes(filtroEquipo);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideImei && coincideCliente && coincideEquipo && coincideEstado;
    });

    mostrarClienteEquiposFiltrados(clienteEquiposFiltrados);
}

function mostrarClienteEquiposFiltrados(clienteEquipos) {
    $("#tabla_referencial tbody").html("");

    if(clienteEquipos.length === 0) {
        $("#tabla_referencial tbody").html(`
            <tr>
                <td colspan="7" class="pc-no-data">
                    <i class="bi bi-info-circle"></i>
                    No se encontraron registros
                </td>
            </tr>
        `);
        return;
    }

    clienteEquipos.forEach(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'pc-status-active' : 'pc-status-inactive';
        let estadoIcon = item.estado === 'ACTIVO' ? 'bi-check-circle' : 'bi-x-circle';

        $("#tabla_referencial tbody").append(`
            <tr>
                <td>${item.id_cliente_equipo}</td>
                <td>${item.cliente_nombre || ''}</td>
                <td>${item.equipo_nombre || ''}</td>
                <td>${item.imei}</td>
                <td>${item.tipo_pass.charAt(0).toUpperCase() + item.tipo_pass.slice(1)}</td>
                <td>
                    <span class="pc-status ${estadoClass}">
                        <i class="bi ${estadoIcon}"></i>
                        ${item.estado}
                    </span>
                </td>
                <td>
                    <div class="pc-actions">
                        <button class="pc-btn pc-btn-sm pc-btn-outline" onclick="mostrarEditarClienteEquipo(${item.id_cliente_equipo})" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="pc-btn pc-btn-sm pc-btn-danger" onclick="eliminarClienteEquipo(${item.id_cliente_equipo})" title="Eliminar">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `);
    });
}

function guardarClienteEquipo() {
    let id = $("#id_referencial").val();
    let data = {
        id_cliente: $("#id_cliente").val(),
        id_equipo: $("#id_equipo").val(),
        imei: $("#imei").val(),
        tipo_pass: $("#tipo_pass").val(),
        pass: $("#pass").val(),
        estado: $("#estado").val()
    };

    if(id != 0) {
        data.id = id;
        var ajaxData = "actualizar=" + JSON.stringify(data);
    } else {
        var ajaxData = "guardar=" + JSON.stringify(data);
    }

    let response = ejecutarAjax("controladores/cliente_equipo.php", ajaxData);

    if(response === "1") {
        mostrarListaClienteEquipo();
        mensaje_dialogo_info("Cliente / Equipo guardado correctamente", "ÉXITO");
    } else if(response === "DUPLICADO") {
        mensaje_dialogo_info_ERROR("El IMEI ya existe", "DUPLICADO");
    } else {
        mensaje_dialogo_info_ERROR("Error al guardar", "ERROR");
    }
}

function eliminarClienteEquipo(id) {
    console.log("Intentando eliminar registro con ID:", id);
    
    Swal.fire({
        title: '¿Está seguro?',
        text: 'Esta acción no se puede deshacer. ¿Desea eliminar este registro de cliente/equipo?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            console.log("Usuario confirmó eliminación, enviando petición AJAX...");
            let response = ejecutarAjax("controladores/cliente_equipo.php", "eliminar=" + id);
            console.log("Respuesta del servidor:", response);
            console.log("Tipo de respuesta:", typeof response);
            console.log("Respuesta === '1'?", response === "1");
            
            if(response === "1") {
                console.log("Eliminación exitosa, recargando tabla...");
                cargarTablaClienteEquipo();
                mensaje_dialogo_info("Registro eliminado correctamente", "ÉXITO");
            } else {
                console.log("Error en eliminación, respuesta no es '1'");
                mensaje_dialogo_info_ERROR("Error al eliminar", "ERROR");
            }
        } else {
            console.log("Usuario canceló la eliminación");
        }
    });
}

function limpiarFiltrosClienteEquipo() {
    $("#filtro-imei").val("");
    $("#filtro-cliente").val("");
    $("#filtro-equipo").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosClienteEquipo();
}

function actualizarCampoIdentificador() {
    let equipoSeleccionado = $("#id_equipo option:selected");
    let descripcion = equipoSeleccionado.data("descripcion") || "";
    let esCelular = descripcion.toUpperCase().includes("CELULAR");
    
    if(esCelular) {
        $("#label-imei").html('<i class="bi bi-phone"></i> IMEI <span class="pc-required">*</span>');
        $("#imei").attr("placeholder", "Ingrese el IMEI");
        $("#imei").attr("required", true);
    } else {
        $("#label-imei").html('<i class="bi bi-tag"></i> Número de Serie');
        $("#imei").attr("placeholder", "Ingrese el número de serie");
        $("#imei").removeAttr("required");
    }
}

function inicializarValidaciones() {
    // Validación en tiempo real del IMEI
    $("#imei").on("input", function() {
        validarImeiUnico();
    });
    
    // Limpiar mensaje de error cuando se cambia el IMEI
    $("#imei").on("change", function() {
        $("#imei-error").remove();
        $("#imei").removeClass("pc-input-error");
    });
}

function validarImeiUnico() {
    let imei = $("#imei").val().trim();
    let idActual = $("#id_referencial").val();
    
    // Si el IMEI está vacío, quitar mensaje de error
    if(imei === "") {
        $("#imei-error").remove();
        $("#imei").removeClass("pc-input-error");
        return;
    }
    
    // Verificar duplicado
    let data = ejecutarAjax("controladores/cliente_equipo.php", "validar_imei=" + encodeURIComponent(imei) + "&id_actual=" + idActual);
    
    $("#imei-error").remove();
    $("#imei").removeClass("pc-input-error");
    
    if(data === "DUPLICADO") {
        $("#imei").addClass("pc-input-error");
        $("#imei").after('<div id="imei-error" class="pc-error-message" style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;"><i class="bi bi-exclamation-triangle"></i> Este IMEI ya está registrado</div>');
    }
}