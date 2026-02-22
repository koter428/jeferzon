let listaSucursal = [];

function mostrarListaSucursal() {
    let contenido = dameContenido("paginas/referenciales/sucursal/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaSucursal();
    inicializarFiltrosSucursal();
}

function inicializarFiltrosSucursal() {
    // Event listener para filtro de nombre
    $("#filtro-nombre").on("input", function() {
        aplicarFiltrosSucursal();
    });

    // Event listeners para botones de estado
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosSucursal();
    });
}

function aplicarFiltrosSucursal() {
    let filtroNombre = ($("#filtro-nombre").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let sucursalesFiltradas = listaSucursal.filter(function(item) {
        let coincideNombre = filtroNombre === "" ||
            (item.nombre || "").toLowerCase().includes(filtroNombre);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideNombre && coincideEstado;
    });

    mostrarSucursalesFiltradas(sucursalesFiltradas);
}

function mostrarSucursalesFiltradas(sucursales) {
    $("#tabla_referencial tbody").html("");

    if(sucursales.length === 0) {
        $("#tabla_referencial tbody").html("<tr><td colspan='6' class='text-center'>NO HAY REGISTROS CON ESOS FILTROS</td></tr>");
    } else {
        sucursales.forEach(function(item) {
            let estadoBadge = item.estado === 'ACTIVO' ?
                '<span class="badge bg-success">ACTIVO</span>' :
                '<span class="badge bg-danger">INACTIVO</span>';

            $("#tabla_referencial tbody").append(`
                <tr>
                    <td>${item.id_sucursal}</td>
                    <td>${item.nombre}</td>
                    <td>${item.direccion || ''}</td>
                    <td>${item.telefono || ''}</td>
                    <td>${estadoBadge}</td>
                    <td>
                        <button class='btn btn-sm btn-primary' onclick="mostrarEditarSucursal(${item.id_sucursal})">
                            <i class='bi bi-pencil'></i> Editar
                        </button>
                        <button class='btn btn-sm btn-danger' onclick="eliminarSucursal(${item.id_sucursal})">
                            <i class='bi bi-trash'></i> Eliminar
                        </button>
                    </td>
                </tr>
            `);
        });
    }
}

function limpiarFiltrosSucursal() {
    $("#filtro-nombre").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosSucursal();
}

function mostrarAgregarSucursal() {
    let contenido = dameContenido("paginas/referenciales/sucursal/agregar.php");
    $("#contenido-principal").html(contenido);
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nueva Sucursal");
    $("#texto-boton").text("Guardar Sucursal");
    inicializarEstadoVisual();
}

function mostrarEditarSucursal(id) {
    let contenido = dameContenido("paginas/referenciales/sucursal/agregar.php");
    $("#contenido-principal").html(contenido);
    let data = ejecutarAjax("controladores/sucursal.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_sucursal);
        $("#nombre").val(item.nombre);
        $("#direccion").val(item.direccion || '');
        $("#telefono").val(item.telefono || '');
        $("#titulo-formulario").text("Editar Sucursal");
        $("#texto-boton").text("Actualizar Sucursal");
        inicializarEstadoVisual(item.estado);
    }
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

function cargarTablaSucursal() {
    let data = ejecutarAjax("controladores/sucursal.php", "leer=1");
    if(data === "0") {
        listaSucursal = [];
        mostrarSucursalesFiltradas([]);
    } else {
        listaSucursal = JSON.parse(data);
        aplicarFiltrosSucursal();
    }
}

function guardarSucursal() {
    let id = $("#id_referencial").val();
    let estadoSeleccionado = $(".pc-status-btn.active").data("status");

    let datos = {
        nombre: $("#nombre").val(),
        direccion: $("#direccion").val(),
        telefono: $("#telefono").val(),
        estado: estadoSeleccionado
    };

    if(!datos.nombre){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Ingrese el nombre de la sucursal',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(id == "0"){
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/sucursal.php", "guardar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Sucursal registrada correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaSucursal();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe una sucursal con este nombre',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar la sucursal',
                confirmButtonColor: '#dc2626'
            });
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/sucursal.php", "actualizar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Sucursal actualizada correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaSucursal();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe otra sucursal con este nombre',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar la sucursal',
                confirmButtonColor: '#dc2626'
            });
        }
    }
}

function eliminarSucursal(id) {
    Swal.fire({
        title: '�Est� seguro?',
        text: 'Esta acci�n no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'S�, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let response = ejecutarAjax('controladores/sucursal.php', 'eliminar=' + id);
            if(response === '1' || response === '') {
                Swal.fire({
                    icon: 'success',
                    title: '�Eliminado!',
                    text: 'La sucursal ha sido eliminada',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaSucursal();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar la sucursal',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}
