let listaPedidosCompra = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaPedidoCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/pedido_compra/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaPedidoCompra();
}

function mostrarAgregarPedidoCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/pedido_compra/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    cargarListaDepositoUsuario("#deposito");
    cargarListaProductoCompra("#producto_lst");
    cargarListaProveedorCompra("#proveedor");
    $("#id_pedido_cabecera").val("0");
    $("#titulo-formulario").text("Nuevo Pedido de Compra");
    $("#texto-boton").text("Confirmar pedido");
    $("#detalle_tb").html("");
}

function mostrarEditarPedidoCompra(id) {
    let contenido = dameContenido("paginas/movimientos/compra/pedido_compra/agregar.php");
    $("#contenido-principal").html(contenido);
    // Cargar listas primero
    cargarListaDepositoUsuario("#deposito");
    cargarListaProveedorCompra("#proveedor");
    // Cargar datos del pedido
    let dataCabecera = ejecutarAjax("controladores/pedido_compra.php", "leer_uno=" + id);
    if (dataCabecera !== "0") {
        let cabecera = JSON.parse(dataCabecera);
        $("#fecha").val(cabecera.fecha);
        $("#deposito").val(cabecera.id_deposito);
        $("#proveedor").val(cabecera.id_proveedor);
    }
    // Cargar detalle
    let dataDetalle = ejecutarAjax("controladores/pedido_compra.php", "leer_detalle=" + id);
    $("#detalle_tb").html(""); // Limpiar la tabla antes de cargar
    if (dataDetalle !== "0") {
        let detalles = JSON.parse(dataDetalle);
        detalles.forEach(function(item) {
            $("#detalle_tb").append(`
                <tr>
                    <td>${item.id_producto}</td>
                    <td>${item.nombre}</td>
                    <td>${item.cantidad}</td>
                    <td><button class='btn btn-danger remover-item-pedido'>Remover</button></td>
                </tr>
            `);
        });
    }
    // Establecer el ID del pedido
    $("#id_pedido_cabecera").val(id);
    $("#titulo-formulario").text("Editar Pedido de Compra");
    $("#texto-boton").text("Actualizar pedido");
    // Cargar productos basados en depósito
    cargarListaProductoCompra("#producto_lst", $("#deposito").val());
}

function cargarTablaPedidoCompra() {
    let data = ejecutarAjax("controladores/pedido_compra.php", "leer=1");
    $("#pedido_compra_tb").html("");
    if (data === "0") {
        $("#pedido_compra_tb").html("<tr><td colspan='5'>NO HAY REGISTRO</td></tr>");
    } else {
        listaPedidosCompra = JSON.parse(data);
        filtrarPedidoCompra();
    }
}

function filtrarPedidoCompra() {
    $("#pedido_compra_tb").html("");
    let datos = listaPedidosCompra;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let proveedor = ($("#filtro-proveedor").val() || "").toLowerCase().trim();
    let estado = $("#filtro-estado").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha && item.fecha >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha && item.fecha <= fechaHasta);
    }
    if (proveedor) {
        datos = datos.filter(item => (item.nombre_proveedor || "").toLowerCase().includes(proveedor));
    }
    if (estado) {
        datos = datos.filter(item => item.estado && item.estado === estado);
    }

    if (datos.length === 0) {
        $("#pedido_compra_tb").html("<tr><td colspan='5'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estado = item.estado || 'ACTIVO';
        let disabledAnular = estado === 'UTILIZADO' || estado === 'ANULADO' ? 'disabled' : '';
        $("#pedido_compra_tb").append(`
                <tr>
                    <td>${item.id_pedido_compra || ''}</td>
                    <td>${formatearFecha(item.fecha) || ''}</td>
                    <td>${item.nombre_proveedor || ''}</td>
                    <td>${estado}</td>
                    <td>
                        <button class="btn btn-danger anular-pedido-compra" ${disabledAnular} title="Anular">
                            <i class="bi bi-x-circle"></i>
                        </button>
                        <button class="btn btn-warning editar-pedido-compra" ${disabledAnular} title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-primary imprimir-pedido-compra" title="Imprimir">
                            <i class="bi bi-printer"></i>
                        </button>
                    </td>
                </tr>
            `);
    });
}

function cargarListaProductoPedidoCompra(componente){
    let data  = ejecutarAjax("controladores/producto.php","leer=1");
    if(data === "0"){
        $(componente).html("");
    }else{
        let json_data =  JSON.parse(data);
        $(componente).html("<option value='0'>Selecciona un Producto</option>");
        json_data.map(function (item) {
            $(componente).append(`<option value="${item.id_producto}">${item.nombre}</option>`);
        });
    }
}

function cargarListaProveedorPedidoCompra(componente){
    let data = ejecutarAjax("controladores/proveedor_proyecto.php","leer_activo=1");
    if(data === "0"){
        $(componente).html("");
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Selecciona un proveedor</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_proveedor}">${item.nombre_proveedor}</option>`);
        });
    }
}

function agregarProductoPedidoCompra(){
    if($("#deposito").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un depósito","ATENCION");
        return;
    }
    if($("#producto_lst").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un artículo","ATENCION");
        return;
    }
    if($("#cantidad").val().trim().length === 0){
        mensaje_dialogo_info_ERROR("Debes ingresar una cantidad","ATENCION");
        return;
    }
    if(parseInt($("#cantidad").val()) <= 0){
        mensaje_dialogo_info_ERROR("La cantidad debe ser mayor a cero","ATENCION");
        return;
    }
    let repetido = false;
    $("#detalle_tb tr").each(function(){
        if($(this).find("td:eq(0)").text() === $("#producto_lst").val()){
            repetido = true;
        }
    });
    if(repetido){
        mensaje_dialogo_info_ERROR("El registro ya ha sido agregado","ATENCION");
        return;
    }
    let cantidad = parseInt($("#cantidad").val());
    let opcionSeleccionada = $("#producto_lst option:selected");
    let nombreProducto = opcionSeleccionada.data("nombre") || opcionSeleccionada.text();
    $("#detalle_tb").append(`
        <tr>
            <td>${$("#producto_lst").val()}</td>
            <td>${nombreProducto}</td>
            <td>${cantidad}</td>
            <td><button class='btn btn-danger remover-item-pedido'>Remover</button></td>
        </tr>
    `);
    // Resetear los campos después de agregar
    $("#producto_lst").val("0");
    $("#cantidad").val("");
}

$(document).on("click",".remover-item-pedido",function(){
    $(this).closest("tr").remove();
});

function guardarPedidoCompra(){
    if($("#detalle_tb tr").length === 0){
        mensaje_dialogo_info_ERROR("Debes agregar productos","ATENCION");
        return;
    }
    if($("#proveedor").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un proveedor","ATENCION");
        return;
    }
    if($("#deposito").val() === "0"){
        mensaje_dialogo_info_ERROR("Debes seleccionar un depósito","ATENCION");
        return;
    }
    let idPedido = $("#id_pedido_cabecera").val();
    if(idPedido == "0"){
        // Nuevo pedido
        let textoDeposito = $("#deposito option:selected").text();
        let cabecera = {
            'fecha': $("#fecha").val(),
            'observacion': `Depósito: ${textoDeposito}`,
            'proveedor': $("#proveedor").val(),
            'deposito': $("#deposito").val(),
            'estado':'PENDIENTE'
        };
        console.log(cabecera);
        let g = ejecutarAjax("controladores/pedido_compra.php","guardar="+JSON.stringify(cabecera));
        console.log(g);
        if(g !== '1'){
            mensaje_dialogo_info_ERROR("Error al guardar pedido: " + g, "ERROR");
            return;
        }
        let id = ejecutarAjax("controladores/pedido_compra.php","dameUltimoId=1");
        $("#detalle_tb tr").each(function(){
            let detalle = {
                'id_pedido_compra': id,
                'id_producto': $(this).find("td:eq(0)").text(),
                'cantidad': $(this).find("td:eq(2)").text()
            };
         let dg =   ejecutarAjax("controladores/pedido_compra.php","guardar_detalle="+JSON.stringify(detalle));
        console.log(dg);
        });
        mensaje_dialogo_info("Guardado Correctamente");
    } else {
        // Actualizar pedido
        let textoDeposito = $("#deposito option:selected").text();
        let cabecera = {
            'id': idPedido,
            'fecha': $("#fecha").val(),
            'observacion': `Depósito: ${textoDeposito}`,
            'proveedor': $("#proveedor").val(),
            'deposito': $("#deposito").val()
        };
        console.log(cabecera);
        let g = ejecutarAjax("controladores/pedido_compra.php","actualizar="+JSON.stringify(cabecera));
        console.log(g);
        if(g !== '1'){
            mensaje_dialogo_info_ERROR("Error al actualizar pedido: " + g, "ERROR");
            return;
        }
        // Actualizar detalle
        let detalles = [];
        $("#detalle_tb tr").each(function(){
            detalles.push({
                'id_producto': $(this).find("td:eq(0)").text(),
                'cantidad': $(this).find("td:eq(2)").text()
            });
        });
        let detalleData = {
            'id_pedido_compra': idPedido,
            'detalles': detalles
        };
        let dg = ejecutarAjax("controladores/pedido_compra.php","actualizar_detalle="+JSON.stringify(detalleData));
        console.log(dg);
        mensaje_dialogo_info("Actualizado Correctamente");
    }
    mostrarListaPedidoCompra();
}

$(document).on("click",".anular-pedido-compra",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Anulacion",
        text: "Estas seguro de anular el registro?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("controladores/pedido_compra.php","anular="+id);
            cargarTablaPedidoCompra();
        }
    });
});

function imprimirPedidoCompra(id){
    window.open("paginas/movimientos/compra/pedido_compra/imprimir.php?id="+id);
}

$(document).on("click",".nuevo-pedido-compra",function(){
    mostrarAgregarPedidoCompra();
});

$(document).on("click",".editar-pedido-compra",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    mostrarEditarPedidoCompra(id);
});

$(document).on("click",".imprimir-pedido-compra",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    imprimirPedidoCompra(id);
});

$(document).on("keyup","#buscar-pedido-compra",function(){
    filtrarPedidoCompra($(this).val());
});

// Event listeners para filtros
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta, #filtro-estado", function() {
    filtrarPedidoCompra();
});

$(document).on("keyup", "#filtro-proveedor", function() {
    filtrarPedidoCompra();
});

function limpiarFiltrosPedidoCompra() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-proveedor").val("");
    $("#filtro-estado").val("");
    filtrarPedidoCompra();
}


function cargarListaProductoCompra(componente, deposito = null){
    if(!deposito || deposito === "0"){
        $(componente).html("<option value='0'>Seleccione un depósito</option>");
        $(componente).prop("disabled", true);
        return;
    }
    let data  = ejecutarAjax("controladores/producto.php","leer_por_deposito="+deposito);
    if(data === "0"){
        $(componente).html("<option value='0'>Sin productos disponibles</option>");
        $(componente).prop("disabled", true);
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Selecciona un Producto</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_articulo}" data-precio="${item.precio_compra}" data-impuesto="${item.id_impuesto}" data-nombre="${item.descripcion}" data-stock="${item.stock}">${item.descripcion} (Stock: ${item.stock})</option>`);
        });
        $(componente).prop("disabled", false);
    }
}

function cargarListaProveedorCompra(componente){
    let data = ejecutarAjax("controladores/proveedor.php","leer=1");
    console.log(data);
    if(data === "0"){
        $(componente).html("<option value='0'>Selecciona un proveedor</option>");
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Selecciona un proveedor</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_proveedor}">${item.nombre_proveedor}</option>`);
        });
    }
}

function cargarListaDeposito(componente){
    let data = ejecutarAjax("controladores/deposito.php","leer_deposito_usuario=1");
    if(data === "0"){
        $(componente).html("<option value='0'>Sin depósitos disponibles</option>");
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>-- Seleccione un depósito --</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_deposito}">${item.descripcion}</option>`);
        });
    }
}

$(document).on("change","#deposito",function(){
    let idDeposito = $(this).val();
    cargarListaProductoCompra("#producto_lst", idDeposito);
    // No limpiar el detalle si estamos en la pantalla de facturas (evitar borrar detalle de venta)
    if($("#id_factura_cabecera").length === 0){
        $("#detalle_tb").html("");
    }
});