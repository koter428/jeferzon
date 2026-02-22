let listaArticulo = [];
let listaMarcas = [];
let listaModelos = [];
let listaCategorias = [];
let listaUnidades = [];
let listaImpuestos = [];

function mostrarListaArticulo() {
    let contenido = dameContenido("paginas/referenciales/articulo/listar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar filtros
    $(".pc-status-btn").removeClass("active");
    $(".pc-status-btn[data-status='']").addClass("active");
    inicializarFiltrosArticulo();
    cargarTablaArticulo();
}

function mostrarAgregarArticulo() {
    let contenido = dameContenido("paginas/referenciales/articulo/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListasArticulo();
    $("#id_referencial").val("0");
    $("#formulario_referencial")[0].reset();
    $("#titulo-formulario").text("Nuevo Artículo");
    $("#texto-boton").text("Guardar Artículo");
    inicializarEstadoVisual();
}

function mostrarEditarArticulo(id) {
    let contenido = dameContenido("paginas/referenciales/articulo/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListasArticulo();
    let data = ejecutarAjax("controladores/articulo.php", "leer_uno=" + id);
    if(data !== "0"){
        let item = JSON.parse(data);
        $("#id_referencial").val(item.id_articulo);
        $("#descripcion").val(item.descripcion);
        $("#id_marca").val(item.id_marca);
        $("#id_modelo").val(item.id_modelo);
        $("#id_categoria").val(item.id_categoria);
        $("#id_unidad").val(item.id_unidad);
        $("#descripcion_larga").val(item.descripcion_larga);
        $("#precio_compra").val(item.precio_compra);
        $("#precio_venta").val(item.precio_venta);
        $("#id_impuesto").val(item.id_impuesto);
        $("#titulo-formulario").text("Editar Artículo");
        $("#texto-boton").text("Actualizar Artículo");
        inicializarEstadoVisual(item.estado);
    }
}

function cargarListasArticulo() {
    // Cargar marcas
    let dataMarcas = ejecutarAjax("controladores/articulo.php", "leer_marcas=1");
    if(dataMarcas !== "0"){
        listaMarcas = JSON.parse(dataMarcas);
        let html = '<option value="">Seleccionar marca</option>';
        listaMarcas.forEach(function(item) {
            html += `<option value="${item.id_marca}">${item.descripcion}</option>`;
        });
        $("#id_marca").html(html);
    }

    // Cargar modelos
    let dataModelos = ejecutarAjax("controladores/articulo.php", "leer_modelos=1");
    if(dataModelos !== "0"){
        listaModelos = JSON.parse(dataModelos);
        let html = '<option value="">Seleccionar modelo</option>';
        listaModelos.forEach(function(item) {
            html += `<option value="${item.id_modelo}">${item.descripcion}</option>`;
        });
        $("#id_modelo").html(html);
    }

    // Cargar categorias
    let dataCategorias = ejecutarAjax("controladores/articulo.php", "leer_categorias=1");
    if(dataCategorias !== "0"){
        listaCategorias = JSON.parse(dataCategorias);
        let html = '<option value="">Seleccionar categoría</option>';
        listaCategorias.forEach(function(item) {
            html += `<option value="${item.id_categoria}">${item.nombre}</option>`;
        });
        $("#id_categoria").html(html);
    }

    // Cargar unidades
    let dataUnidades = ejecutarAjax("controladores/articulo.php", "leer_unidades=1");
    if(dataUnidades !== "0"){
        listaUnidades = JSON.parse(dataUnidades);
        let html = '<option value="">Seleccionar unidad</option>';
        listaUnidades.forEach(function(item) {
            html += `<option value="${item.id_unidad}">${item.nombre}</option>`;
        });
        $("#id_unidad").html(html);
    }

    // Cargar impuestos
    let dataImpuestos = ejecutarAjax("controladores/articulo.php", "leer_impuestos=1");
    if(dataImpuestos !== "0"){
        listaImpuestos = JSON.parse(dataImpuestos);
        let html = '<option value="">Seleccionar impuesto</option>';
        listaImpuestos.forEach(function(item) {
            html += `<option value="${item.id_impuesto}">${item.descripcion}</option>`;
        });
        $("#id_impuesto").html(html);
    }
}

function cargarTablaArticulo() {
    let data = ejecutarAjax("controladores/articulo.php", "leer=1");
    if(data === "0") {
        listaArticulo = [];
        mostrarArticulosFiltrados([]);
    } else {
        listaArticulo = JSON.parse(data);
        aplicarFiltrosArticulo();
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

function inicializarFiltrosArticulo() {
    $("#filtro-descripcion").on("input", function() {
        aplicarFiltrosArticulo();
    });
    $(".pc-status-btn").on("click", function() {
        $(".pc-status-btn").removeClass("active");
        $(this).addClass("active");
        aplicarFiltrosArticulo();
    });
}

function aplicarFiltrosArticulo() {
    let filtroDescripcion = ($("#filtro-descripcion").val() || "").toLowerCase();
    let filtroEstado = $(".pc-status-btn.active").data("status") || "";

    let articulosFiltrados = listaArticulo.filter(function(item) {
        let coincideDescripcion = filtroDescripcion === "" || (item.descripcion || "").toLowerCase().includes(filtroDescripcion);
        let coincideEstado = filtroEstado === "" || item.estado === filtroEstado;
        return coincideDescripcion && coincideEstado;
    });

    mostrarArticulosFiltrados(articulosFiltrados);
}

function mostrarArticulosFiltrados(articulos) {
    $("#tabla_referencial tbody").html("");

    if(articulos.length === 0) {
        $("#tabla_referencial tbody").html('<tr><td colspan="9" class="text-center">No se encontraron artículos</td></tr>');
        return;
    }

    articulos.forEach(function(item) {
        let estadoClass = item.estado === 'ACTIVO' ? 'badge-light-success' : 'badge-light-danger';
        let estadoText = item.estado === 'ACTIVO' ? 'Activo' : 'Inactivo';
        let html = `
            <tr>
                <td>${item.id_articulo}</td>
                <td>${item.descripcion}</td>
                <td>${item.marca || ''}</td>
                <td>${item.modelo || ''}</td>
                <td>${item.categoria || ''}</td>
                <td>${item.unidad || ''}</td>
                <td>${item.precio_venta}</td>
                <td><span class="badge ${estadoClass}">${estadoText}</span></td>
                <td>
                    <button class='btn btn-sm btn-primary' onclick="mostrarEditarArticulo(${item.id_articulo})">
                        <i class='bi bi-pencil'></i> Editar
                    </button>
                    <button class='btn btn-sm btn-danger' onclick="eliminarArticulo(${item.id_articulo})">
                        <i class='bi bi-toggle-off'></i> Desactivar
                    </button>
                </td>
            </tr>
        `;
        $("#tabla_referencial tbody").append(html);
    });
}

function guardarArticulo() {
    let formData = new FormData(document.getElementById("formulario_referencial"));
    let estado = $(".pc-status-btn.active").data("status") || "ACTIVO";
    formData.append("estado", estado);

    let data = {};
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    delete data.id_referencial; // No enviar id_referencial en guardar

    let jsonData = JSON.stringify(data);

    let response;
    if($("#id_referencial").val() === "0") {
        response = ejecutarAjax("controladores/articulo.php", "guardar=" + encodeURIComponent(jsonData));
    } else {
        data.id = $("#id_referencial").val();
        jsonData = JSON.stringify(data);
        response = ejecutarAjax("controladores/articulo.php", "actualizar=" + encodeURIComponent(jsonData));
    }

    if(response === "1") {
        mensaje_dialogo_info("Artículo guardado correctamente", "EXITO");
        mostrarListaArticulo();
    } else if(response === "DUPLICADO") {
        mensaje_dialogo_info_ERROR("Ya existe un artículo con esa descripción", "ATENCION");
    } else {
        mensaje_dialogo_info_ERROR("Error al guardar el artículo: " + response, "ERROR");
    }
}

function eliminarArticulo(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: '¿Desea desactivar este artículo?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, desactivar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let response = ejecutarAjax("controladores/articulo.php", "eliminar=" + id);
            if(response === '1') {
                cargarTablaArticulo();
                mensaje_dialogo_info("Artículo desactivado correctamente", "EXITO");
            } else {
                mensaje_dialogo_info_ERROR("Error al desactivar el artículo", "ERROR");
            }
        }
    });
}