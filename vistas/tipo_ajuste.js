let listaTipoAjuste = [];

function mostrarListaTipoAjuste() {
    let contenido = dameContenido("paginas/referenciales/tipo_ajuste/listar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar filtros
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    inicializarFiltrosTipoAjuste();
    cargarTablaTipoAjuste();
}

function mostrarAgregarTipoAjuste() {
    let contenido = dameContenido("paginas/referenciales/tipo_ajuste/agregar.php");
    $("#contenido-principal").html(contenido);
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Tipo de Ajuste");
    $("#texto-boton").text("Guardar Tipo de Ajuste");
}

function mostrarEditarTipoAjuste(id) {
    let contenido = dameContenido("paginas/referenciales/tipo_ajuste/agregar.php");
    $("#contenido-principal").html(contenido);
    let data = ejecutarAjax("controladores/tipo_ajuste.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_tipo_ajuste);
        $("#descripcion").val(item.descripcion);
        $("#estado").val(item.estado);
        $("#titulo-formulario").text("Editar Tipo de Ajuste");
        $("#texto-boton").text("Actualizar Tipo de Ajuste");
    }
}

function cargarTablaTipoAjuste() {
    let data = ejecutarAjax("controladores/tipo_ajuste.php", "leer=1");
    $("#tabla_referencial tbody").html("");
    if(data === "0") {
        $("#tabla_referencial tbody").html("<tr><td colspan='4' class='text-center'>NO HAY REGISTROS</td></tr>");
    } else {
        listaTipoAjuste = JSON.parse(data);
        aplicarFiltrosTipoAjuste();
    }
}

function guardarTipoAjuste() {
    let id = $("#id_referencial").val();
    let estadoSeleccionado = $("#estado").val() || "ACTIVO";

    let datos = {
        descripcion: $("#descripcion").val(),
        estado: estadoSeleccionado
    };

    if(!datos.descripcion){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Ingrese la descripción del tipo de ajuste',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    if(id == "0"){
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/tipo_ajuste.php", "guardar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Tipo de Ajuste registrado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaTipoAjuste();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe un tipo de ajuste con esta descripción',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el tipo de ajuste',
                confirmButtonColor: '#dc2626'
            });
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/tipo_ajuste.php", "actualizar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Tipo de Ajuste actualizado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaTipoAjuste();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Ya existe otro tipo de ajuste con esta descripción',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar el tipo de ajuste',
                confirmButtonColor: '#dc2626'
            });
        }
    }
}

function eliminarTipoAjuste(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción no se puede deshacer",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let response = ejecutarAjax("controladores/tipo_ajuste.php", "eliminar=" + id);
            if(response === "1" || response === "") {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'El tipo de ajuste ha sido eliminado',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaTipoAjuste();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar el tipo de ajuste',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}

function inicializarFiltrosTipoAjuste() {
    // Event listener para filtro de descripción
    $("#filtro-descripcion").on("input", function() {
        aplicarFiltrosTipoAjuste();
    });

    // Event listeners para botones de estado
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosTipoAjuste();
    });
}

function aplicarFiltrosTipoAjuste() {
    let filtroDescripcion = ($("#filtro-descripcion").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let tiposFiltrados = listaTipoAjuste.filter(function(item) {
        let cumpleDescripcion = filtroDescripcion === "" ||
            (item.descripcion || "").toLowerCase().includes(filtroDescripcion);
        let cumpleEstado = filtroEstado === "" || item.estado === filtroEstado;

        return cumpleDescripcion && cumpleEstado;
    });

    mostrarTiposFiltrados(tiposFiltrados);
}

function mostrarTiposFiltrados(tipos) {
    $("#tabla_referencial tbody").html("");

    if(tipos.length === 0) {
        $("#tabla_referencial tbody").html("<tr><td colspan='4' class='text-center'>NO HAY REGISTROS QUE COINCIDAN CON LOS FILTROS</td></tr>");
    } else {
        tipos.forEach(function(item) {
            let estadoBadge = item.estado === 'ACTIVO' ? '<span class="badge bg-success">ACTIVO</span>' : '<span class="badge bg-danger">INACTIVO</span>';
            $("#tabla_referencial tbody").append(`
                <tr>
                    <td>${item.id_tipo_ajuste}</td>
                    <td>${item.descripcion}</td>
                    <td>${estadoBadge}</td>
                    <td>
                        <button class='btn btn-sm btn-primary' onclick="mostrarEditarTipoAjuste(${item.id_tipo_ajuste})">
                            <i class='bi bi-pencil'></i> Editar
                        </button>
                        <button class='btn btn-sm btn-danger' onclick="eliminarTipoAjuste(${item.id_tipo_ajuste})">
                            <i class='bi bi-trash'></i> Eliminar
                        </button>
                    </td>
                </tr>
            `);
        });
    }
}

function limpiarFiltrosTipoAjuste() {
    $("#filtro-descripcion").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosTipoAjuste();
}
