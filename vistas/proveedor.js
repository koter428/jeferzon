let listaProveedor = [];

function mostrarListaProveedor() {
    let contenido = dameContenido("paginas/referenciales/proveedor/listar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar filtros
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    inicializarFiltrosProveedor();
    cargarTablaProveedor();
}

function mostrarAgregarProveedor() {
    let contenido = dameContenido("paginas/referenciales/proveedor/agregar.php");
    $("#contenido-principal").html(contenido);
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Proveedor");
    $("#texto-boton").text("Guardar Proveedor");
    inicializarEstadoVisual();
}

function mostrarEditarProveedor(id) {
    let contenido = dameContenido("paginas/referenciales/proveedor/agregar.php");
    $("#contenido-principal").html(contenido);
    let data = ejecutarAjax("controladores/proveedor.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_proveedor);
        $("#nombre_proveedor").val(item.nombre_proveedor);
        $("#ruc").val(item.ruc || '');
        $("#direccion").val(item.direccion || '');
        $("#telefono").val(item.telefono || '');
        $("#titulo-formulario").text("Editar Proveedor");
        $("#texto-boton").text("Actualizar Proveedor");
        inicializarEstadoVisual(item.estado);
    }
}

function cargarTablaProveedor() {
    let data = ejecutarAjax("controladores/proveedor.php", "leer=1");
    if(data === "0") {
        listaProveedor = [];
        mostrarProveedoresFiltrados([]);
    } else {
        listaProveedor = JSON.parse(data);
        aplicarFiltrosProveedor();
    }
}

function guardarProveedor() {
    let id = $("#id_referencial").val();
    let estadoSeleccionado = $("#estado").val() || "ACTIVO";

    let datos = {
        nombre_proveedor: $("#nombre_proveedor").val(),
        ruc: $("#ruc").val(),
        direccion: $("#direccion").val(),
        telefono: $("#telefono").val(),
        estado: estadoSeleccionado
    };

    if(!datos.nombre_proveedor){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Ingrese el nombre del proveedor',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(id == "0"){
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/proveedor.php", "guardar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Proveedor registrado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaProveedor();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe un proveedor con este nombre',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el proveedor',
                confirmButtonColor: '#dc2626'
            });
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/proveedor.php", "actualizar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Proveedor actualizado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaProveedor();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe otro proveedor con este nombre',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar el proveedor',
                confirmButtonColor: '#dc2626'
            });
        }
    }
}

function eliminarProveedor(id) {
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
            let response = ejecutarAjax('controladores/proveedor.php', 'eliminar=' + id);
            if(response === '1' || response === '') {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'El proveedor ha sido eliminado',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaProveedor();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar el proveedor',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}

function inicializarEstadoVisual(estadoActual = "ACTIVO") {
    // Configurar el valor del select de estado
    $("#estado").val(estadoActual);
}

function inicializarFiltrosProveedor() {
    // Event listener para filtro de nombre
    $("#filtro-nombre").on("input", function() {
        aplicarFiltrosProveedor();
    });

    // Event listeners para botones de estado
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosProveedor();
    });
}

function aplicarFiltrosProveedor() {
    let filtroNombre = ($("#filtro-nombre").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let proveedoresFiltrados = listaProveedor.filter(function(item) {
        let coincideNombre = filtroNombre === "" ||
            (item.nombre_proveedor || "").toLowerCase().includes(filtroNombre);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideNombre && coincideEstado;
    });

    mostrarProveedoresFiltrados(proveedoresFiltrados);
}

function mostrarProveedoresFiltrados(proveedores) {
    $("#tabla_referencial tbody").html("");

    if(proveedores.length === 0) {
        $("#tabla_referencial tbody").html("<tr><td colspan='6' class='text-center'>NO HAY REGISTROS CON ESOS FILTROS</td></tr>");
    } else {
        proveedores.forEach(function(item) {
            let estadoBadge = item.estado === 'ACTIVO' ?
                '<span class="badge bg-success">ACTIVO</span>' :
                '<span class="badge bg-danger">INACTIVO</span>';

            $("#tabla_referencial tbody").append(`
                <tr>
                    <td>${item.id_proveedor}</td>
                    <td>${item.nombre_proveedor}</td>
                    <td>${item.ruc || '-'}</td>
                    <td>${item.direccion || '-'}</td>
                    <td>${item.telefono || '-'}</td>
                    <td>${estadoBadge}</td>
                    <td>
                        <button class='btn btn-sm btn-primary' onclick="mostrarEditarProveedor(${item.id_proveedor})">
                            <i class='bi bi-pencil'></i> Editar
                        </button>
                        <button class='btn btn-sm btn-danger' onclick="eliminarProveedor(${item.id_proveedor})">
                            <i class='bi bi-trash'></i> Eliminar
                        </button>
                    </td>
                </tr>
            `);
        });
    }
}

function limpiarFiltrosProveedor() {
    $("#filtro-nombre").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosProveedor();
}
