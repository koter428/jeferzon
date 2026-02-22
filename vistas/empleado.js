let listaEmpleado = [];
let listaPersonasEmpleado = [];
let listaRoles = [];

function mostrarListaEmpleado() {
    let contenido = dameContenido("paginas/referenciales/empleado/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaEmpleado();
    inicializarFiltrosEmpleado();
}

function mostrarAgregarEmpleado() {
    let contenido = dameContenido("paginas/referenciales/empleado/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaPersonas();
    cargarListaRoles();
    dameFechaActual("fecha_ingreso");
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Empleado");
    $("#texto-boton").text("Guardar Empleado");
    inicializarEstadoVisual();
}

function mostrarEditarEmpleado(id) {
    let contenido = dameContenido("paginas/referenciales/empleado/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaPersonas();
    cargarListaRoles();
    let data = ejecutarAjax("controladores/empleado.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_empleado);
        $("#fecha_ingreso").val(item.fecha_ingreso);
        $("#fecha_salida").val(item.fecha_salida || '');
        $("#id_persona").val(item.id_persona);
        $("#id_rol").val(item.id_rol);
        $("#antiguedad").val(item.antiguedad);
        $("#salario").val(item.salario);
        $("#titulo-formulario").text("Editar Empleado");
        $("#texto-boton").text("Actualizar Empleado");
        inicializarEstadoVisual(item.estado);
    }
}

function cargarListaPersonas() {
    let data = ejecutarAjax("controladores/empleado.php", "leer_personas=1");
    if(data !== "0"){
        listaPersonasEmpleado = JSON.parse(data);
        let html = '<option value="">Seleccionar persona</option>';
        listaPersonasEmpleado.forEach(function(item) {
            html += `<option value="${item.id_persona}">${item.nombre}</option>`;
        });
        $("#id_persona").html(html);
    }
}

function cargarListaRoles() {
    let data = ejecutarAjax("controladores/empleado.php", "leer_roles=1");
    if(data !== "0"){
        listaRoles = JSON.parse(data);
        let html = '<option value="">Seleccionar rol</option>';
        listaRoles.forEach(function(item) {
            html += `<option value="${item.id_rol}">${item.descripcion}</option>`;
        });
        $("#id_rol").html(html);
    }
}

function cargarTablaEmpleado() {
    let data = ejecutarAjax("controladores/empleado.php", "leer=1");
    if(data === "0") {
        listaEmpleado = [];
        mostrarEmpleadosFiltrados([]);
    } else {
        listaEmpleado = JSON.parse(data);
        aplicarFiltrosEmpleado();
    }
}

function inicializarEstadoVisual(estadoActual = "ACTIVO") {
    $(".pc-status-btn").removeClass("active");
    $(`.pc-status-btn[data-status="${estadoActual}"]`).addClass("active");
    $(".pc-status-btn").off("click").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
    });
}

function inicializarFiltrosEmpleado() {
    $("#filtro-nombre").on("input", function() {
        aplicarFiltrosEmpleado();
    });
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosEmpleado();
    });
}

function aplicarFiltrosEmpleado() {
    let filtroNombre = ($("#filtro-nombre").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let empleadosFiltrados = listaEmpleado.filter(function(item) {
        let nombreCompleto = ((item.nombre || "") + ' ' + (item.apellido || "")).toLowerCase();
        let coincideNombre = filtroNombre === "" || nombreCompleto.includes(filtroNombre);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideNombre && coincideEstado;
    });

    mostrarEmpleadosFiltrados(empleadosFiltrados);
}

function mostrarEmpleadosFiltrados(empleados) {
    $("#tabla_referencial tbody").html("");

    if(empleados.length === 0) {
        $("#tabla_referencial tbody").html("<tr><td colspan='8' class='text-center'>NO HAY REGISTROS CON ESOS FILTROS</td></tr>");
    } else {
        empleados.forEach(function(item) {
            let estadoBadge = item.estado === 'ACTIVO' ?
                '<span class="badge bg-success">ACTIVO</span>' :
                '<span class="badge bg-danger">INACTIVO</span>';
            let nombrePersona = item.nombre ? (item.nombre + ' ' + item.apellido) : 'Sin asignar';

            $("#tabla_referencial tbody").append(`
                <tr>
                    <td>${item.id_empleado}</td>
                    <td>${nombrePersona}</td>
                    <td>${item.rol_desc || '-'}</td>
                    <td>${item.fecha_ingreso}</td>
                    <td>${item.salario}</td>
                    <td>${item.antiguedad}</td>
                    <td>${estadoBadge}</td>
                    <td>
                        <button class='btn btn-sm btn-primary' onclick="mostrarEditarEmpleado(${item.id_empleado})">
                            <i class='bi bi-pencil'></i> Editar
                        </button>
                        <button class='btn btn-sm btn-danger' onclick="eliminarEmpleado(${item.id_empleado})">
                            <i class='bi bi-trash'></i> Eliminar
                        </button>
                    </td>
                </tr>
            `);
        });
    }
}

function limpiarFiltrosEmpleado() {
    $("#filtro-nombre").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosEmpleado();
}

function guardarEmpleado() {
    let id = $("#id_referencial").val();
    let estadoSeleccionado = $("#estado").val() || "ACTIVO";

    let datos = {
        fecha_ingreso: $("#fecha_ingreso").val(),
        fecha_salida: $("#fecha_salida").val() || null,
        id_persona: $("#id_persona").val(),
        id_rol: $("#id_rol").val(),
        antiguedad: $("#antiguedad").val(),
        salario: $("#salario").val(),
        estado: estadoSeleccionado
    };
    
    if(!datos.fecha_ingreso){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Ingrese la fecha de ingreso',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    // Validar que fecha de salida no sea anterior a fecha de ingreso
    if(datos.fecha_salida && new Date(datos.fecha_salida) < new Date(datos.fecha_ingreso)){
        Swal.fire({
            icon: 'warning',
            title: 'Fecha inválida',
            text: 'La fecha de salida no puede ser anterior a la fecha de ingreso',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(!datos.id_persona){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Seleccione una persona',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(!datos.id_rol){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Seleccione un rol',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(!datos.antiguedad){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Ingrese la antigüedad',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(!datos.salario){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Ingrese el salario',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    
    if(id == "0"){
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/empleado.php", "guardar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Empleado registrado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaEmpleado();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Esta persona ya está registrada como empleado',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el empleado',
                confirmButtonColor: '#dc2626'
            });
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/empleado.php", "actualizar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Empleado actualizado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaEmpleado();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Esta persona ya está registrada como empleado',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar el empleado',
                confirmButtonColor: '#dc2626'
            });
        }
    }
}

function eliminarEmpleado(id) {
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
            let response = ejecutarAjax('controladores/empleado.php', 'eliminar=' + id);
            if(response === '1' || response === '') {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'El empleado ha sido eliminado',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaEmpleado();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar el empleado',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}
