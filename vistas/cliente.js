let listaCliente = [];
let listaPersonasCliente = [];

function mostrarListaCliente() {
    let contenido = dameContenido("paginas/referenciales/cliente/listar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar filtros
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    inicializarFiltrosCliente();
    cargarTablaCliente();
}

function mostrarAgregarCliente() {
    let contenido = dameContenido("paginas/referenciales/cliente/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaPersonas();
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Cliente");
    $("#texto-boton").text("Guardar Cliente");
    inicializarEstadoVisual();
}

function mostrarEditarCliente(id) {
    let contenido = dameContenido("paginas/referenciales/cliente/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaPersonas();
    let data = ejecutarAjax("controladores/cliente.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_cliente);
        $("#id_persona").val(item.id_persona);
        $("#titulo-formulario").text("Editar Cliente");
        $("#texto-boton").text("Actualizar Cliente");
        inicializarEstadoVisual(item.estado);
    }
}

function cargarListaPersonas() {
    let data = ejecutarAjax("controladores/cliente.php", "leer_personas=1");
    if(data !== "0"){
        listaPersonasCliente = JSON.parse(data);
        let html = '<option value="">Seleccionar persona</option>';
        listaPersonasCliente.forEach(function(item) {
            html += `<option value="${item.id_persona}">${item.nombre}</option>`;
        });
        $("#id_persona").html(html);
    }
}

function cargarTablaCliente() {
    let data = ejecutarAjax("controladores/cliente.php", "leer=1");
    if(data === "0") {
        listaCliente = [];
        mostrarClientesFiltrados([]);
    } else {
        listaCliente = JSON.parse(data);
        aplicarFiltrosCliente();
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

function inicializarFiltrosCliente() {
    $("#filtro-nombre").on("input", function() {
        aplicarFiltrosCliente();
    });
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosCliente();
    });
}

function aplicarFiltrosCliente() {
    let filtroNombre = ($("#filtro-nombre").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let clientesFiltrados = listaCliente.filter(function(item) {
        let nombreCompleto = ((item.nombre || "") + ' ' + (item.apellido || "")).toLowerCase();
        let coincideNombre = filtroNombre === "" || nombreCompleto.includes(filtroNombre);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideNombre && coincideEstado;
    });

    mostrarClientesFiltrados(clientesFiltrados);
}

function mostrarClientesFiltrados(clientes) {
    $("#tabla_referencial tbody").html("");

    if(clientes.length === 0) {
        $("#tabla_referencial tbody").html("<tr><td colspan='6' class='text-center'>NO HAY REGISTROS CON ESOS FILTROS</td></tr>");
    } else {
        clientes.forEach(function(item) {
            let estadoBadge = item.estado === 'ACTIVO' ?
                '<span class="badge bg-success">ACTIVO</span>' :
                '<span class="badge bg-danger">INACTIVO</span>';
            let nombrePersona = item.nombre ? (item.nombre + ' ' + item.apellido) : 'Sin asignar';

            $("#tabla_referencial tbody").append(`
                <tr>
                    <td>${item.id_cliente}</td>
                    <td>${nombrePersona}</td>
                    <td>${item.cedula_ruc || '-'}</td>
                    <td>${item.telefono || '-'}</td>
                    <td>${estadoBadge}</td>
                    <td>
                        <button class='btn btn-sm btn-primary' onclick="mostrarEditarCliente(${item.id_cliente})">
                            <i class='bi bi-pencil'></i> Editar
                        </button>
                        <button class='btn btn-sm btn-danger' onclick="eliminarCliente(${item.id_cliente})">
                            <i class='bi bi-trash'></i> Eliminar
                        </button>
                    </td>
                </tr>
            `);
        });
    }
}

function limpiarFiltrosCliente() {
    $("#filtro-nombre").val("");
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    aplicarFiltrosCliente();
}

function guardarCliente() {
    let id = $("#id_referencial").val();
    let estadoSeleccionado = $("#estado").val() || "ACTIVO";

    let datos = {
        id_persona: $("#id_persona").val(),
        estado: estadoSeleccionado
    };
    
    if(!datos.id_persona){
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Seleccione una persona',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    
    if(id == "0"){
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/cliente.php", "guardar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Cliente registrado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaCliente();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Esta persona ya está registrada como cliente',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al registrar el cliente',
                confirmButtonColor: '#dc2626'
            });
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let response = ejecutarAjax("controladores/cliente.php", "actualizar=" + json);
        if(response === "1"){
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Cliente actualizado correctamente',
                confirmButtonColor: '#059669',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                mostrarListaCliente();
            });
        } else if(response === "DUPLICADO"){
            Swal.fire({
                icon: 'error',
                title: 'Duplicado',
                text: 'Esta persona ya está registrada como cliente',
                confirmButtonColor: '#dc2626'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar el cliente',
                confirmButtonColor: '#dc2626'
            });
        }
    }
}

function eliminarCliente(id) {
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
            let response = ejecutarAjax('controladores/cliente.php', 'eliminar=' + id);
            if(response === '1' || response === '') {
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminado!',
                    text: 'El cliente ha sido eliminado',
                    confirmButtonColor: '#059669',
                    timer: 1500,
                    timerProgressBar: true
                });
                cargarTablaCliente();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar el cliente',
                    confirmButtonColor: '#dc2626'
                });
            }
        }
    });
}

function mostrarAgregarPersonaDesdeCliente() {
    Swal.fire({
        title: 'Agregar Nueva Persona',
        html: `
            <div style="text-align: left; margin-bottom: 20px;">
                <label for="swal-nombre" style="display: block; margin-bottom: 5px; font-weight: 500;">Nombre *</label>
                <input id="swal-nombre" type="text" class="swal2-input" placeholder="Ingrese el nombre" style="width: 100%; margin-bottom: 15px;">
                
                <label for="swal-apellido" style="display: block; margin-bottom: 5px; font-weight: 500;">Apellido *</label>
                <input id="swal-apellido" type="text" class="swal2-input" placeholder="Ingrese el apellido" style="width: 100%; margin-bottom: 15px;">
                
                <label for="swal-cedula" style="display: block; margin-bottom: 5px; font-weight: 500;">Cédula/RUC</label>
                <input id="swal-cedula" type="text" class="swal2-input" placeholder="Ingrese la cédula o RUC" style="width: 100%; margin-bottom: 15px;">
                
                <label for="swal-telefono" style="display: block; margin-bottom: 5px; font-weight: 500;">Teléfono</label>
                <input id="swal-telefono" type="text" class="swal2-input" placeholder="Ingrese el teléfono" style="width: 100%;">
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Guardar Persona',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#059669',
        cancelButtonColor: '#6b7280',
        preConfirm: () => {
            const nombre = document.getElementById('swal-nombre').value.trim();
            const apellido = document.getElementById('swal-apellido').value.trim();
            
            if (!nombre) {
                Swal.showValidationMessage('El nombre es obligatorio');
                return false;
            }
            if (!apellido) {
                Swal.showValidationMessage('El apellido es obligatorio');
                return false;
            }
            
            return { 
                nombre, 
                apellido,
                cedula: document.getElementById('swal-cedula').value.trim(),
                telefono: document.getElementById('swal-telefono').value.trim()
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            guardarPersonaDesdeCliente(result.value.nombre, result.value.apellido, result.value.cedula, result.value.telefono);
        }
    });
}

function guardarPersonaDesdeCliente(nombre, apellido, cedula, telefono) {
    let datos = {
        nombre: nombre,
        apellido: apellido,
        cedula: cedula || null,
        telefono: telefono || null,
        estado: 'ACTIVO'
    };
    
    let json = JSON.stringify(datos);
    let response = ejecutarAjax("controladores/cliente.php", "guardar_persona=" + json);
    
    if(response === "1"){
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: 'Persona agregada correctamente',
            confirmButtonColor: '#059669',
            timer: 1500,
            timerProgressBar: true
        });
        
        // Recargar la lista de personas y seleccionar la nueva
        cargarListaPersonas();
        
        // Intentar seleccionar la nueva persona después de un breve delay
        setTimeout(() => {
            // Buscar la persona recién agregada por nombre completo
            let nombreCompleto = nombre + ' ' + apellido;
            $("#id_persona option").each(function() {
                if ($(this).text() === nombreCompleto) {
                    $(this).prop('selected', true);
                    return false; // break
                }
            });
        }, 500);
        
    } else if(response === "DUPLICADO"){
        Swal.fire({
            icon: 'error',
            title: 'Duplicado',
            text: 'Ya existe una persona con ese nombre y apellido',
            confirmButtonColor: '#dc2626'
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al agregar la persona',
            confirmButtonColor: '#dc2626'
        });
    }
}
