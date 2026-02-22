let listaBanco = [];

function mostrarListaBanco() {
    let contenido = dameContenido("paginas/referenciales/banco/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaBanco();
    inicializarFiltrosBanco();
}

function mostrarAgregarBanco() {
    let contenido = dameContenido("paginas/referenciales/banco/agregar.php");
    $("#contenido-principal").html(contenido);
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Banco");
    $("#texto-boton").text("Guardar Banco");
    inicializarEstadoVisual();
}

function mostrarEditarBanco(id) {
    let contenido = dameContenido("paginas/referenciales/banco/agregar.php");
    $("#contenido-principal").html(contenido);
    let data = ejecutarAjax("controladores/banco.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_banco);
        $("#nombre").val(item.nombre);
        $("#codigo").val(item.codigo || '');
        $("#titulo-formulario").text("Editar Banco");
        $("#texto-boton").text("Actualizar Banco");
        inicializarEstadoVisual(item.estado);
    }
}

function cargarTablaBanco() {
    let data = ejecutarAjax("controladores/banco.php", "leer=1");
    if(data === "0") {
        listaBanco = [];
        mostrarBancosFiltrados([]);
    } else {
        listaBanco = JSON.parse(data);
        aplicarFiltrosBanco();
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

function inicializarFiltrosBanco() {
    $("#filtro-nombre").on("input", function() {
        aplicarFiltrosBanco();
    });
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosBanco();
    });
}

function aplicarFiltrosBanco() {
    let filtroNombre = ($("#filtro-nombre").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let bancosFiltrados = listaBanco.filter(function(item) {
        let coincideNombre = filtroNombre === "" ||
            (item.nombre || "").toLowerCase().includes(filtroNombre);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideNombre && coincideEstado;
    });

    mostrarBancosFiltrados(bancosFiltrados);
}

function mostrarBancosFiltrados(bancos) {
    $("#tabla_referencial tbody").html("");

    if(bancos.length === 0) {
        $("#tabla_referencial tbody").html("<tr><td colspan='5' class='text-center'>NO HAY REGISTROS CON ESOS FILTROS</td></tr>");
    } else {
        bancos.forEach(function(item) {
            let estadoBadge = item.estado === 'ACTIVO' ?
                '<span class="badge bg-success">ACTIVO</span>' :
                '<span class="badge bg-danger">INACTIVO</span>';

            $("#tabla_referencial tbody").append(`
                <tr>
                    <td>${item.id_banco}</td>
                    <td>${item.nombre}</td>
                    <td>${item.codigo || '-'}</td>
                    <td>${estadoBadge}</td>
                    <td>
                        <button class='btn btn-sm btn-primary' onclick="mostrarEditarBanco(${item.id_banco})">
                            <i class='bi bi-pencil'></i> Editar
                        </button>
                        <button class='btn btn-sm btn-danger' onclick="eliminarBanco(${item.id_banco})">
                            <i class='bi bi-trash'></i> Eliminar
                        </button>
                    </td>
                </tr>
            `);
        });
    }
}

function limpiarFiltrosBanco() {
    $("#filtro-nombre").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosBanco();
}

function guardarBanco() {
    let id = $("#id_referencial").val();
    let estadoSeleccionado = $("#estado").val() || "ACTIVO";

    let datos = {
        nombre: $("#nombre").val(),
        codigo: $("#codigo").val(),
        estado: estadoSeleccionado
    };
    
    if(!datos.nombre){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Ingrese el nombre del banco',
            confirmButtonColor: '#2563eb'
        });
        return;
    }
    
    if(id == "0"){
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/banco.php", "guardar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Banco registrado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaBanco();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe un banco con este nombre',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el banco',
                confirmButtonColor: '#dc2626'
            });
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/banco.php", "actualizar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Banco actualizado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaBanco();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe otro banco con este nombre',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar el banco',
                confirmButtonColor: '#dc2626'
            });
        }
    }
}

function eliminarBanco(id) {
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
            let response = ejecutarAjax('controladores/banco.php', 'eliminar=' + id);
            if(response === '1' || response === '') {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'El banco ha sido eliminado',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaBanco();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar el banco',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}
