let listaUsuario = [];

function mostrarListaUsuario() {
    let contenido = dameContenido("paginas/referenciales/usuario/listar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar filtros
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    cargarSucursalesSelectFiltro();
    inicializarFiltrosUsuario();
    cargarTablaUsuario();
}

function mostrarAgregarUsuario() {
    let contenido = dameContenido("paginas/referenciales/usuario/agregar.php");
    $("#contenido-principal").html(contenido);
    $("#id_usuario").val("0");
    $("#formulario_usuario")[0].reset();
    $("#titulo-formulario").text("Nuevo Usuario");
    $("#texto-boton").text("Guardar Usuario");
    $("#password").attr("required", true);
    $("#hint-password").text("Ingrese la contraseña");
    cargarCargosSelect();
    cargarPermisosSelect();
    cargarSucursalesSelect();
}

function mostrarEditarUsuario(id) {
    let contenido = dameContenido("paginas/referenciales/usuario/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarCargosSelect();
    cargarPermisosSelect();
    cargarSucursalesSelect();
    
    let data = ejecutarAjax("controladores/usuario.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_usuario").val(item.id_usuario);
        $("#usuario").val(item.usuario);
        $("#password").val(""); // No mostrar contraseña
        $("#password").attr("required", false);
        $("#hint-password").text("Dejar en blanco para mantener la contraseña actual");
        
        // Esperar un momento para que se carguen los selects
        setTimeout(function() {
            $("#id_cargo").val(item.id_cargo);
            $("#id_permiso").val(item.id_permiso);
            $("#id_sucursal").val(item.id_sucursal || "");
            $("#limite_intentos").val(item.limite_intentos);
            $("#estado").val(item.estado);
        }, 200);
        
        $("#titulo-formulario").text("Editar Usuario");
        $("#texto-boton").text("Actualizar Usuario");
    }
}

function cargarTablaUsuario() {
    try {
        let data = ejecutarAjax("controladores/usuario.php", "leer=1");
        console.log("Respuesta del servidor:", data);

        if(data === "0") {
            listaUsuario = [];
            mostrarUsuariosFiltrados([]);
        } else {
            // Verificar si es un error JSON
            try {
                let parsedData = JSON.parse(data);
                if(Array.isArray(parsedData)) {
                    listaUsuario = parsedData;
                    aplicarFiltrosUsuario();
                } else if(parsedData.error) {
                    mensaje_dialogo_info_ERROR("Error del servidor: " + parsedData.error, "ERROR");
                    return;
                } else {
                    console.error("Respuesta inesperada:", parsedData);
                    mensaje_dialogo_info_ERROR("Respuesta inesperada del servidor", "ERROR");
                }
            } catch (parseError) {
                console.error("Error al parsear JSON:", parseError, data);
                mensaje_dialogo_info_ERROR("Error al procesar respuesta del servidor", "ERROR");
            }
        }
    } catch (e) {
        console.error("Error al cargar usuarios:", e);
        mensaje_dialogo_info_ERROR("Error al cargar los usuarios: " + e.message, "ERROR");
    }
}

function mostrarUsuariosFiltrados(usuarios) {
    let html = "";
    usuarios.forEach(function(item) {
        let estadoClass = "";
        let estadoText = item.estado;

        switch(item.estado) {
            case "ACTIVO":
                estadoClass = "pc-status-activo";
                break;
            case "INACTIVO":
                estadoClass = "pc-status-inactivo";
                break;
            case "BLOQUEADO":
                estadoClass = "pc-status-bloqueado";
                break;
        }

        // Determinar si mostrar botón de desbloquear
        let btnDesbloquear = "";
        if(item.estado === "BLOQUEADO" || item.intentos >= item.limite_intentos) {
            btnDesbloquear = `
                <button class="pc-action-btn pc-action-btn-success" onclick="desbloquearUsuario(${item.id_usuario})" title="Desbloquear">
                    <i class="bi bi-unlock"></i>
                </button>
            `;
        }

        html += `
            <tr>
                <td>${item.id_usuario}</td>
                <td>${item.usuario}</td>
                <td>${item.cargo_nombre || 'N/A'}</td>
                <td>${item.permiso_nombre || 'N/A'}</td>
                <td>${item.sucursal_nombre || 'Sin asignar'}</td>
                <td>${item.intentos} / ${item.limite_intentos}</td>
                <td><span class="pc-status ${estadoClass}">${estadoText}</span></td>
                <td>
                    <div class="pc-actions">
                        <button class="pc-action-btn" onclick="mostrarEditarUsuario(${item.id_usuario})" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        ${btnDesbloquear}
                        <button class="pc-action-btn pc-action-btn-danger" onclick="desactivarUsuario(${item.id_usuario})" title="Desactivar">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    $("#tabla-usuario").html(html);
    $("#total-registros").text(usuarios.length + " registros encontrados");
}

function aplicarFiltrosUsuario() {
    let filtroUsuario = $("#filtro-usuario").val().toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status");
    let filtroSucursal = $("#filtro-sucursal").val();

    let filtrados = listaUsuario.filter(function(item) {
        let cumpleUsuario = filtroUsuario === "" ||
            item.usuario.toString().toLowerCase().includes(filtroUsuario);
        let cumpleEstado = filtroEstado === "" || filtroEstado === undefined || item.estado === filtroEstado;
        let cumpleSucursal = filtroSucursal === "" || 
            (item.id_sucursal && item.id_sucursal.toString() === filtroSucursal);

        return cumpleUsuario && cumpleEstado && cumpleSucursal;
    });

    mostrarUsuariosFiltrados(filtrados);
}

function inicializarFiltrosUsuario() {
    $("#filtro-usuario").on("input", function() {
        aplicarFiltrosUsuario();
    });

    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosUsuario();
    });

    $("#filtro-sucursal").on("change", function() {
        aplicarFiltrosUsuario();
    });
}

function guardarUsuario() {
    let id = $("#id_usuario").val();
    let data = {
        usuario: $("#usuario").val(),
        password: $("#password").val(),
        id_cargo: $("#id_cargo").val(),
        id_permiso: $("#id_permiso").val(),
        id_sucursal: $("#id_sucursal").val() || null,
        limite_intentos: $("#limite_intentos").val(),
        estado: $("#estado").val()
    };

    // Validaciones
    if(!data.usuario || data.usuario.trim() === "") {
        mensaje_dialogo_info_ERROR("Debe ingresar el nombre de usuario", "ATENCION");
        $("#usuario").focus();
        return;
    }

    // Solo validar password si es nuevo usuario
    if(id === "0" && (!data.password || data.password.trim() === "")) {
        mensaje_dialogo_info_ERROR("Debe ingresar la contraseña", "ATENCION");
        $("#password").focus();
        return;
    }

    if(!data.id_cargo || data.id_cargo === "") {
        mensaje_dialogo_info_ERROR("Debe seleccionar un cargo", "ATENCION");
        $("#id_cargo").focus();
        return;
    }

    if(!data.id_permiso || data.id_permiso === "") {
        mensaje_dialogo_info_ERROR("Debe seleccionar un permiso", "ATENCION");
        $("#id_permiso").focus();
        return;
    }

    if(!data.limite_intentos || data.limite_intentos < 1) {
        mensaje_dialogo_info_ERROR("El límite de intentos debe ser al menos 1", "ATENCION");
        $("#limite_intentos").focus();
        return;
    }

    let resultado;
    if(id === "0") {
        // Nuevo usuario
        resultado = ejecutarAjax("controladores/usuario.php", "guardar=" + JSON.stringify(data));
        if(resultado === "DUPLICADO") {
            mensaje_dialogo_info_ERROR("Ya existe un usuario con ese nombre", "ATENCION");
            return;
        }
    } else {
        // Actualizar usuario
        data.id_usuario = id;
        resultado = ejecutarAjax("controladores/usuario.php", "actualizar=" + JSON.stringify(data));
    }

    if(resultado === "1") {
        if(id === "0") {
            mensaje_dialogo_info("Usuario guardado correctamente");
        } else {
            mensaje_dialogo_info("Usuario actualizado correctamente");
        }
        mostrarListaUsuario();
    } else {
        mensaje_dialogo_info_ERROR("Error al guardar el usuario: " + resultado, "ERROR");
    }
}

function desactivarUsuario(id) {
    Swal.fire({
        title: "Desactivar Usuario",
        text: "¿Está seguro de que desea desactivar este usuario?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, desactivar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            let resultado = ejecutarAjax("controladores/usuario.php", "desactivar=" + id);
            if(resultado === "1") {
                mensaje_dialogo_info("Usuario desactivado correctamente");
                cargarTablaUsuario();
            } else {
                mensaje_dialogo_info_ERROR("Error al desactivar el usuario", "ERROR");
            }
        }
    });
}

function desbloquearUsuario(id) {
    Swal.fire({
        title: "Desbloquear Usuario",
        text: "¿Está seguro de que desea desbloquear este usuario? Se restablecerán los intentos a 0 y el estado a ACTIVO.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#16a34a",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, desbloquear",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            let resultado = ejecutarAjax("controladores/usuario.php", "desbloquear=" + id);
            if(resultado === "1") {
                mensaje_dialogo_info("Usuario desbloqueado correctamente");
                cargarTablaUsuario();
            } else {
                mensaje_dialogo_info_ERROR("Error al desbloquear el usuario", "ERROR");
            }
        }
    });
}

// Funciones para cargar selects
function cargarCargosSelect() {
    let data = ejecutarAjax("controladores/usuario.php", "leer_cargos=1");
    if(data !== "0") {
        try {
            let cargos = JSON.parse(data);
            // Verificar si es un array
            if(Array.isArray(cargos)) {
                let html = '<option value="">Seleccionar...</option>';
                cargos.forEach(function(item) {
                    html += `<option value="${item.id_cargo}">${item.descripcion}</option>`;
                });
                $("#id_cargo").html(html);
            } else {
                console.error("Respuesta no es un array:", cargos);
                mensaje_dialogo_info_ERROR("Error al cargar cargos", "ERROR");
            }
        } catch (e) {
            console.error("Error al parsear JSON:", e, data);
            mensaje_dialogo_info_ERROR("Error al procesar respuesta del servidor", "ERROR");
        }
    }
}

function cargarPermisosSelect() {
    let data = ejecutarAjax("controladores/usuario.php", "leer_permisos=1");
    if(data !== "0") {
        try {
            let permisos = JSON.parse(data);
            // Verificar si es un array
            if(Array.isArray(permisos)) {
                let html = '<option value="">Seleccionar...</option>';
                permisos.forEach(function(item) {
                    html += `<option value="${item.id_permiso}">${item.descripcion}</option>`;
                });
                $("#id_permiso").html(html);
            } else {
                console.error("Respuesta no es un array:", permisos);
                mensaje_dialogo_info_ERROR("Error al cargar permisos", "ERROR");
            }
        } catch (e) {
            console.error("Error al parsear JSON:", e, data);
            mensaje_dialogo_info_ERROR("Error al procesar respuesta del servidor", "ERROR");
        }
    }
}

function cargarSucursalesSelect() {
    let data = ejecutarAjax("controladores/usuario.php", "leer_sucursales=1");
    if(data !== "0") {
        try {
            let sucursales = JSON.parse(data);
            // Verificar si es un array
            if(Array.isArray(sucursales)) {
                let html = '<option value="">Sin sucursal asignada</option>';
                sucursales.forEach(function(item) {
                    html += `<option value="${item.id_sucursal}">${item.descripcion}</option>`;
                });
                $("#id_sucursal").html(html);
            } else {
                console.error("Respuesta no es un array:", sucursales);
                mensaje_dialogo_info_ERROR("Error al cargar sucursales", "ERROR");
            }
        } catch (e) {
            console.error("Error al parsear JSON:", e, data);
            mensaje_dialogo_info_ERROR("Error al procesar respuesta del servidor", "ERROR");
        }
    }
}

function cargarSucursalesSelectFiltro() {
    let data = ejecutarAjax("controladores/usuario.php", "leer_sucursales=1");
    if(data !== "0") {
        try {
            let sucursales = JSON.parse(data);
            // Verificar si es un array
            if(Array.isArray(sucursales)) {
                let html = '<option value="">Todas</option>';
                sucursales.forEach(function(item) {
                    html += `<option value="${item.id_sucursal}">${item.descripcion}</option>`;
                });
                $("#filtro-sucursal").html(html);
            } else {
                console.error("Respuesta no es un array:", sucursales);
                mensaje_dialogo_info_ERROR("Error al cargar sucursales", "ERROR");
            }
        } catch (e) {
            console.error("Error al parsear JSON:", e, data);
            mensaje_dialogo_info_ERROR("Error al procesar respuesta del servidor", "ERROR");
        }
    }
}

// Funciones para el modal de cargo
function mostrarModalCargo() {
    $("#descripcion_cargo").val("");
    $("#modal-cargo").show();
    $("#descripcion_cargo").focus();
}

function cerrarModalCargo() {
    $("#modal-cargo").hide();
    $("#formulario-cargo")[0].reset();
}

function guardarCargo() {
    let descripcion = $("#descripcion_cargo").val().trim();
    
    // Validaciones
    if(!descripcion || descripcion === "") {
        mensaje_dialogo_info_ERROR("Debe ingresar la descripción del cargo", "ATENCION");
        $("#descripcion_cargo").focus();
        return;
    }
    
    if(descripcion.length > 100) {
        mensaje_dialogo_info_ERROR("La descripción no puede tener más de 100 caracteres", "ATENCION");
        $("#descripcion_cargo").focus();
        return;
    }
    
    let resultado = ejecutarAjax("controladores/usuario.php", "guardar_cargo=" + encodeURIComponent(JSON.stringify({descripcion: descripcion})));
    
    if(resultado === "DUPLICADO") {
        mensaje_dialogo_info_ERROR("Ya existe un cargo con esa descripción", "ATENCION");
        return;
    }
    
    if(resultado === "1") {
        mensaje_dialogo_info("Cargo guardado correctamente");
        cerrarModalCargo();
        // Recargar el select de cargos
        cargarCargosSelect();
    } else {
        mensaje_dialogo_info_ERROR("Error al guardar el cargo: " + resultado, "ERROR");
    }
}
