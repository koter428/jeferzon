let listaEquipo = [];

function mostrarListaEquipo() {
    let contenido = dameContenido("paginas/referenciales/equipo/listar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar filtros
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    inicializarFiltrosEquipo();
    cargarTablaEquipo();
}

function mostrarAgregarEquipo() {
    let contenido = dameContenido("paginas/referenciales/equipo/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaMarcas();
    cargarListaModelos();
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Equipo");
    $("#texto-boton").text("Guardar Equipo");
    inicializarEstadoVisual();
}

function mostrarEditarEquipo(id) {
    let contenido = dameContenido("paginas/referenciales/equipo/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaMarcas();
    cargarListaModelos();
    let data = ejecutarAjax("controladores/equipo.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_equipo);
        $("#descripcion").val(item.descripcion);
        $("#id_marca").val(item.id_marca);
        $("#id_modelo").val(item.id_modelo);
        $("#titulo-formulario").text("Editar Equipo");
        $("#texto-boton").text("Actualizar Equipo");
        inicializarEstadoVisual(item.estado);
    }
}

function cargarTablaEquipo() {
    let data = ejecutarAjax("controladores/equipo.php", "leer=1");
    if(data === "0") {
        listaEquipo = [];
        mostrarEquiposFiltrados([]);
    } else {
        listaEquipo = JSON.parse(data);
        aplicarFiltrosEquipo();
    }
}

function guardarEquipo() {
    let id = $("#id_referencial").val();
    let estadoSeleccionado = $("#estado").val() || "ACTIVO";

    let datos = {
        descripcion: $("#descripcion").val(),
        id_marca: $("#id_marca").val(),
        id_modelo: $("#id_modelo").val(),
        estado: estadoSeleccionado
    };

    if(!datos.descripcion){
        mensaje_dialogo_info_ERROR("Campo requerido", "Ingrese la descripción del equipo");
        return;
    }

    if(!datos.id_marca){
        mensaje_dialogo_info_ERROR("Campo requerido", "Seleccione la marca del equipo");
        return;
    }

    if(!datos.id_modelo){
        mensaje_dialogo_info_ERROR("Campo requerido", "Seleccione el modelo del equipo");
        return;
    }

    if(id == "0"){
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/equipo.php", "guardar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Equipo registrado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaEquipo();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe un equipo con esta descripción',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el equipo',
                confirmButtonColor: '#dc2626'
            });
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/equipo.php", "actualizar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Equipo actualizado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaEquipo();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe otro equipo con esta descripción',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar el equipo',
                confirmButtonColor: '#dc2626'
            });
        }
    }
}

function eliminarEquipo(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let response = ejecutarAjax('controladores/equipo.php', 'eliminar=' + id);
            if(response === '1' || response === '') {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'El equipo ha sido eliminado',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaEquipo();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar el equipo',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}

function inicializarEstadoVisual(estadoActual = "ACTIVO") {
    // Remover clase active de todos los botones
    $(".pc-status-btn").removeClass("active");

    // Agregar clase active al botón correspondiente al estado actual
    $(`.pc-status-btn[data-status="${estadoActual}"]`).addClass("active");

    // Event listeners para los botones de estado
    $(".pc-status-btn").off("click").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
    });
}

function inicializarFiltrosEquipo() {
    // Event listener para filtro de descripción
    $("#filtro-descripcion").on("input", function() {
        aplicarFiltrosEquipo();
    });

    // Event listeners para botones de estado
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosEquipo();
    });
}

function aplicarFiltrosEquipo() {
    let filtroDescripcion = ($("#filtro-descripcion").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let equiposFiltrados = listaEquipo.filter(function(item) {
        let coincideDescripcion = filtroDescripcion === "" ||
            (item.descripcion || "").toLowerCase().includes(filtroDescripcion);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideDescripcion && coincideEstado;
    });

    mostrarEquiposFiltrados(equiposFiltrados);
}

function mostrarEquiposFiltrados(equipos) {
    $("#tabla_referencial tbody").html("");

    if(equipos.length === 0) {
        $("#tabla_referencial tbody").html("<tr><td colspan='6' class='text-center'>NO HAY REGISTROS CON ESOS FILTROS</td></tr>");
    } else {
        equipos.forEach(function(item) {
            let estadoBadge = item.estado === 'ACTIVO' ?
                '<span class="badge bg-success">ACTIVO</span>' :
                '<span class="badge bg-danger">INACTIVO</span>';

            $("#tabla_referencial tbody").append(`
                <tr>
                    <td>${item.id_equipo}</td>
                    <td>${item.descripcion}</td>
                    <td>${item.marca}</td>
                    <td>${item.modelo}</td>
                    <td>${estadoBadge}</td>
                    <td>
                        <button class='btn btn-sm btn-primary' onclick="mostrarEditarEquipo(${item.id_equipo})">
                            <i class='bi bi-pencil'></i> Editar
                        </button>
                        <button class='btn btn-sm btn-danger' onclick="eliminarEquipo(${item.id_equipo})">
                            <i class='bi bi-trash'></i> Eliminar
                        </button>
                    </td>
                </tr>
            `);
        });
    }
}

function limpiarFiltrosEquipo() {
    $("#filtro-descripcion").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosEquipo();
}

function cargarListaMarcas() {
    let data = ejecutarAjax("controladores/equipo.php", "leer_marcas=1");
    if(data !== "0"){
        let marcas = JSON.parse(data);
        let html = '<option value="">Seleccionar marca</option>';
        marcas.forEach(function(item) {
            html += `<option value="${item.id_marca}">${item.descripcion}</option>`;
        });
        $("#id_marca").html(html);
    }
}

function cargarListaModelos() {
    let data = ejecutarAjax("controladores/equipo.php", "leer_modelos=1");
    if(data !== "0"){
        let modelos = JSON.parse(data);
        let html = '<option value="">Seleccionar modelo</option>';
        modelos.forEach(function(item) {
            html += `<option value="${item.id_modelo}">${item.descripcion}</option>`;
        });
        $("#id_modelo").html(html);
    }
}
