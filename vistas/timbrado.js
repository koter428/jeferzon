let listaTimbrado = [];

function mostrarListaTimbrado() {
    let contenido = dameContenido("paginas/referenciales/timbrado/listar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar filtros
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    inicializarFiltrosTimbrado();
    cargarTablaTimbrado();
}

function mostrarAgregarTimbrado() {
    let contenido = dameContenido("paginas/referenciales/timbrado/agregar.php");
    $("#contenido-principal").html(contenido);
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Timbrado");
    $("#texto-boton").text("Guardar Timbrado");
    inicializarEstadoVisual();
}

function mostrarEditarTimbrado(id) {
    let contenido = dameContenido("paginas/referenciales/timbrado/agregar.php");
    $("#contenido-principal").html(contenido);
    let data = ejecutarAjax("controladores/timbrado.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_timbrado);
        $("#nro_timbrado").val(item.nro_timbrado);
        $("#nro_sucursal").val(item.nro_sucursal);
        $("#nro_expedicion").val(item.nro_expedicion);
        $("#nro_inicio").val(item.nro_inicio);
        $("#nro_fin").val(item.nro_fin);
        $("#nro_actual").val(item.nro_actual);
        $("#fecha_emision").val(item.fecha_emision);
        $("#fecha_vencimiento").val(item.fecha_vencimiento);
        $("#tipo").val(item.tipo);
        $("#titulo-formulario").text("Editar Timbrado");
        $("#texto-boton").text("Actualizar Timbrado");
        inicializarEstadoVisual(item.estado);
    }
}

function cargarTablaTimbrado() {
    try {
        let data = ejecutarAjax("controladores/timbrado.php", "leer=1");
        console.log("Respuesta del servidor:", data);

        if(data === "0") {
            listaTimbrado = [];
            mostrarTimbradosFiltrados([]);
        } else {
            // Verificar si es un error JSON
            if(data.startsWith('{') && data.includes('error')) {
                let errorData = JSON.parse(data);
                mensaje_dialogo_info_ERROR("Error del servidor: " + errorData.error, "ERROR");
                return;
            }

            listaTimbrado = JSON.parse(data);
            aplicarFiltrosTimbrado();
        }
    } catch (e) {
        console.error("Error al cargar timbrados:", e);
        mensaje_dialogo_info_ERROR("Error al cargar los timbrados: " + e.message, "ERROR");
    }
}

function mostrarTimbradosFiltrados(timbrados) {
    let html = "";
    timbrados.forEach(function(item) {
        let estadoClass = "";
        let estadoText = item.estado;

        switch(item.estado) {
            case "ACTIVO":
                estadoClass = "pc-status-activo";
                break;
            case "PENDIENTE":
                estadoClass = "pc-status-pendiente";
                break;
            case "BAJA":
                estadoClass = "pc-status-baja";
                break;
        }

        html += `
            <tr>
                <td>${item.nro_timbrado}</td>
                <td>${item.nro_sucursal}</td>
                <td>${item.nro_expedicion}</td>
                <td>${item.nro_inicio} - ${item.nro_fin}</td>
                <td>${item.nro_actual}</td>
                <td>${formatearFecha(item.fecha_emision)}</td>
                <td>${formatearFecha(item.fecha_vencimiento)}</td>
                <td><span class="pc-status ${estadoClass}">${estadoText}</span></td>
                <td>${item.tipo || 'N/A'}</td>
                <td>${item.usuario || 'N/A'}</td>
                <td>
                    <div class="pc-actions">
                        <button class="pc-action-btn" onclick="mostrarEditarTimbrado(${item.id_timbrado})" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="pc-action-btn pc-action-btn-danger" onclick="anularTimbrado(${item.id_timbrado})" title="Anular">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    $("#tabla-timbrado").html(html);
    $("#total-registros").text(timbrados.length + " registros encontrados");
}

function aplicarFiltrosTimbrado() {
    let filtroNroTimbrado = $("#filtro-nro-timbrado").val().toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status");
    let filtroTipo = $("#filtro-tipo").val();

    let filtrados = listaTimbrado.filter(function(item) {
        let cumpleNroTimbrado = filtroNroTimbrado === "" ||
            item.nro_timbrado.toString().toLowerCase().includes(filtroNroTimbrado);
        let cumpleEstado = filtroEstado === "" || item.estado === filtroEstado;
        let cumpleTipo = filtroTipo === "" || item.tipo === filtroTipo;

        return cumpleNroTimbrado && cumpleEstado && cumpleTipo;
    });

    mostrarTimbradosFiltrados(filtrados);
}

function inicializarFiltrosTimbrado() {
    $("#filtro-nro-timbrado").on("input", function() {
        aplicarFiltrosTimbrado();
    });

    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosTimbrado();
    });

    $("#filtro-tipo").on("change", function() {
        aplicarFiltrosTimbrado();
    });
}

function guardarTimbrado() {
    let id = $("#id_referencial").val();
    let data = {
        nro_timbrado: $("#nro_timbrado").val(),
        nro_sucursal: $("#nro_sucursal").val(),
        nro_expedicion: $("#nro_expedicion").val(),
        nro_inicio: $("#nro_inicio").val(),
        nro_fin: $("#nro_fin").val(),
        nro_actual: $("#nro_actual").val(),
        fecha_emision: $("#fecha_emision").val(),
        fecha_vencimiento: $("#fecha_vencimiento").val(),
        estado: $("#estado").val(),
        tipo: $("#tipo").val()
    };

    // Validaciones
    if(!data.nro_timbrado || data.nro_timbrado.trim() === "") {
        mensaje_dialogo_info_ERROR("Debe ingresar el número de timbrado", "ATENCION");
        $("#nro_timbrado").focus();
        return;
    }

    if(!data.nro_sucursal || data.nro_sucursal.trim() === "") {
        mensaje_dialogo_info_ERROR("Debe ingresar el número de sucursal", "ATENCION");
        $("#nro_sucursal").focus();
        return;
    }

    if(!data.nro_expedicion || data.nro_expedicion.trim() === "") {
        mensaje_dialogo_info_ERROR("Debe ingresar el número de expedición", "ATENCION");
        $("#nro_expedicion").focus();
        return;
    }

    if(!data.nro_inicio || data.nro_inicio <= 0) {
        mensaje_dialogo_info_ERROR("Debe ingresar un número de inicio válido", "ATENCION");
        $("#nro_inicio").focus();
        return;
    }

    if(!data.nro_fin || data.nro_fin <= 0) {
        mensaje_dialogo_info_ERROR("Debe ingresar un número de fin válido", "ATENCION");
        $("#nro_fin").focus();
        return;
    }

    if(parseInt(data.nro_inicio) >= parseInt(data.nro_fin)) {
        mensaje_dialogo_info_ERROR("El número de inicio debe ser menor al número de fin", "ATENCION");
        $("#nro_inicio").focus();
        return;
    }

    if(!data.nro_actual || data.nro_actual < data.nro_inicio || data.nro_actual > data.nro_fin) {
        mensaje_dialogo_info_ERROR("El número actual debe estar dentro del rango", "ATENCION");
        $("#nro_actual").focus();
        return;
    }

    if(!data.fecha_emision) {
        mensaje_dialogo_info_ERROR("Debe seleccionar la fecha de emisión", "ATENCION");
        $("#fecha_emision").focus();
        return;
    }

    if(!data.fecha_vencimiento) {
        mensaje_dialogo_info_ERROR("Debe seleccionar la fecha de vencimiento", "ATENCION");
        $("#fecha_vencimiento").focus();
        return;
    }

    if(new Date(data.fecha_emision) >= new Date(data.fecha_vencimiento)) {
        mensaje_dialogo_info_ERROR("La fecha de emisión debe ser anterior a la fecha de vencimiento", "ATENCION");
        $("#fecha_emision").focus();
        return;
    }

    let resultado;
    if(id === "0") {
        // Nuevo timbrado
        resultado = ejecutarAjax("controladores/timbrado.php", "guardar=" + JSON.stringify(data));
        if(resultado === "DUPLICADO") {
            mensaje_dialogo_info_ERROR("Ya existe un timbrado con ese número", "ATENCION");
            return;
        }
    } else {
        // Actualizar timbrado
        data.id_timbrado = id;
        resultado = ejecutarAjax("controladores/timbrado.php", "actualizar=" + JSON.stringify(data));
    }

    if(resultado === "1") {
        if(id === "0") {
            mensaje_dialogo_info("Timbrado guardado correctamente");
        } else {
            mensaje_dialogo_info("Timbrado actualizado correctamente");
        }
        mostrarListaTimbrado();
    } else {
        mensaje_dialogo_info_ERROR("Error al guardar el timbrado: " + resultado, "ERROR");
    }
}

function anularTimbrado(id) {
    Swal.fire({
        title: "Anular Timbrado",
        text: "¿Está seguro de que desea anular este timbrado?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            let resultado = ejecutarAjax("controladores/timbrado.php", "anular=" + id);
            if(resultado === "1") {
                mensaje_dialogo_info("Timbrado anulado correctamente");
                cargarTablaTimbrado();
            } else {
                mensaje_dialogo_info_ERROR("Error al anular el timbrado", "ERROR");
            }
        }
    });
}

function inicializarEstadoVisual(estadoSeleccionado = "ACTIVO") {
    $("#estado").val(estadoSeleccionado);
}

function formatearFecha(fecha) {
    if(!fecha) return 'N/A';
    let date = new Date(fecha);
    return date.toLocaleDateString('es-ES');
}