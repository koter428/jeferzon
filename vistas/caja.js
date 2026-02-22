let listaCaja = [];

function mostrarListaCaja() {
    let contenido = dameContenido("paginas/referenciales/caja/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaCaja();
    inicializarFiltrosCaja();
}

function inicializarFiltrosCaja() {
    // Event listener para filtro de nombre
    $("#filtro-nombre").on("input", function() {
        aplicarFiltrosCaja();
    });

    // Event listeners para botones de estado
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosCaja();
    });
}

function aplicarFiltrosCaja() {
    let filtroNombre = ($("#filtro-nombre").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let cajasFiltradas = listaCaja.filter(function(item) {
        let coincideNombre = filtroNombre === "" ||
            (item.descripcion || "").toLowerCase().includes(filtroNombre);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideNombre && coincideEstado;
    });

    mostrarCajasFiltradas(cajasFiltradas);
}

function mostrarCajasFiltradas(cajas) {
    $("#tabla_referencial tbody").html("");

    if(cajas.length === 0) {
        $("#tabla_referencial tbody").html("<tr><td colspan='6' class='text-center'>NO HAY REGISTROS CON ESOS FILTROS</td></tr>");
    } else {
        cajas.forEach(function(item) {
            let estadoBadge = item.estado === 'ACTIVO' ?
                '<span class="badge bg-success">ACTIVO</span>' :
                '<span class="badge bg-danger">INACTIVO</span>';

            $("#tabla_referencial tbody").append(`
                <tr>
                    <td>${item.id_caja}</td>
                    <td>${item.sucursal || ''}</td>
                    <td>${item.descripcion}</td>
                    <td>${estadoBadge}</td>
                    <td>
                        <button class='btn btn-sm btn-primary' onclick="mostrarEditarCaja(${item.id_caja})">
                            <i class='bi bi-pencil'></i> Editar
                        </button>
                        <button class='btn btn-sm btn-danger' onclick="eliminarCaja(${item.id_caja})">
                            <i class='bi bi-trash'></i> Eliminar
                        </button>
                    </td>
                </tr>
            `);
        });
    }
}

function limpiarFiltrosCaja() {
    $("#filtro-nombre").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosCaja();
}

function mostrarAgregarCaja() {
    let contenido = dameContenido("paginas/referenciales/caja/agregar.php");
    $("#contenido-principal").html(contenido);
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nueva Caja");
    $("#texto-boton").text("Guardar Caja");
    inicializarEstadoVisual();
    cargarSucursales();
}

function mostrarEditarCaja(id) {
    let contenido = dameContenido("paginas/referenciales/caja/agregar.php");
    $("#contenido-principal").html(contenido);
    let data = ejecutarAjax("controladores/caja.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_caja);
        $("#id_sucursal").val(item.id_sucursal);
        $("#descripcion").val(item.descripcion);
        $("#titulo-formulario").text("Editar Caja");
        $("#texto-boton").text("Actualizar Caja");
        inicializarEstadoVisual(item.estado);
        cargarSucursales();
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

function cargarSucursales() {
    let data = ejecutarAjax("controladores/sucursal.php", "leer=1");
    if(data !== "0") {
        let sucursales = JSON.parse(data);
        $("#id_sucursal").html('<option value="">Seleccione una sucursal</option>');
        sucursales.forEach(function(sucursal) {
            $("#id_sucursal").append(`<option value="${sucursal.id_sucursal}">${sucursal.nombre}</option>`);
        });
    }
}

function cargarTablaCaja() {
    let data = ejecutarAjax("controladores/caja.php", "leer=1");
    if(data === "0") {
        listaCaja = [];
        mostrarCajasFiltradas([]);
    } else {
        listaCaja = JSON.parse(data);
        aplicarFiltrosCaja();
    }
}

function guardarCaja() {
    let id = $("#id_referencial").val();
    let estadoSeleccionado = $(".pc-status-btn.active").data("status");

    let datos = {
        id_sucursal: $("#id_sucursal").val(),
        descripcion: $("#descripcion").val(),
        estado: estadoSeleccionado
    };

    if(!datos.descripcion){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Ingrese la descripción de la caja',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(!datos.id_sucursal){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Seleccione una sucursal',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(id == "0"){
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/caja.php", "guardar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Caja registrada correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaCaja();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe una caja con esta descripción',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar la caja',
                confirmButtonColor: '#dc2626'
            });
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/caja.php", "actualizar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Caja actualizada correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaCaja();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe otra caja con esta descripción',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar la caja',
                confirmButtonColor: '#dc2626'
            });
        }
    }
}

function eliminarCaja(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let response = ejecutarAjax('controladores/caja.php', 'eliminar=' + id);
            if(response === '1' || response === '') {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'La caja ha sido eliminada',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaCaja();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar la caja',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}

function limpiarFiltrosCaja() {
    $("#filtro-nombre").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosCaja();
}

function eliminarCaja(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let response = ejecutarAjax('controladores/caja.php', 'eliminar=' + id);
            if(response === '1' || response === '') {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'La caja ha sido eliminada',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaCaja();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar la caja',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}
