let listaPresupuestosCompra = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return partes[2] + '/' + partes[1] + '/' + partes[0];
}

function mostrarListaPresupuestoCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/presupuesto_compra/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaPresupuestoCompra();
}

function mostrarAgregarPresupuestoCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/presupuesto_compra/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha");
    dameFechaActual("fecha_vencimiento");
    cargarListaDepositoUsuario("#deposito");
    cargarListaProductoCompra("#producto_lst");
    cargarListaProveedorCompra("#proveedor");
    cargarListaPedidosActivos("#pedido_base");
}

function cargarTablaPresupuestoCompra() {
    let data = ejecutarAjax("controladores/presupuesto_compra.php", "leer=1");
    $("#presupuesto_compra_tb").html("");
    if (data === "0") {
        $("#presupuesto_compra_tb").html("<tr><td colspan='6'>NO HAY REGISTRO</td></tr>");
    } else {
        listaPresupuestosCompra = JSON.parse(data);
        filtrarPresupuestoCompra();
    }
}

function filtrarPresupuestoCompra() {
    $("#presupuesto_compra_tb").html("");
    let datos = listaPresupuestosCompra;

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
        $("#presupuesto_compra_tb").html("<tr><td colspan='6'>SIN RESULTADOS</td></tr>");
        return;
    }
    datos.map(function(item) {
        let estado = item.estado || 'ACTIVO';
        let disabledAnular = estado === 'UTILIZADO' || estado === 'ANULADO' ? 'disabled' : '';
        $("#presupuesto_compra_tb").append(`
                <tr>
                    <td>${item.id_presupuesto_cabecera || ''}</td>
                    <td>${formatearFecha(item.fecha) || ''}</td>
                    <td>${item.nombre_proveedor || ''}</td>
                    <td>${formatearNumero(item.total || 0)}</td>
                    <td>${estado}</td>
                    <td>
                        <button class="btn btn-danger anular-presupuesto-compra" ${disabledAnular} title="Anular">
                            <i class="bi bi-x-circle"></i>
                        </button>
                        <button class="btn btn-primary imprimir-presupuesto-compra" title="Imprimir">
                            <i class="bi bi-printer"></i>
                        </button>
                    </td>
                </tr>
            `);
    });
}

function cargarListaPedidosActivos(componente){
    let data = ejecutarAjax("controladores/presupuesto_compra.php","leer_pedidos_activos=1");
    if(data === "0"){
        $(componente).html("<option value='0'>No hay pedidos disponibles</option>");
    }else{
        let json_data = JSON.parse(data);
        $(componente).html("<option value='0'>Seleccionar pedido (opcional)</option>");
        json_data.map(function(item){
            $(componente).append(`<option value="${item.id_pedido_compra}">Pedido #${item.id_pedido_compra} - ${item.nombre_proveedor} - ${formatearFecha(item.fecha)}</option>`);
        });
    }
}

function cargarDesdePedido() {
    let idPedido = $("#pedido_base").val();
    if(idPedido == "0") {
        // Resetear campos
        $("#proveedor").val("0");
        $("#deposito").val("0");
        $("#descripcion").val("");
        $("#detalle_tb").html("");
        cargarListaProductoCompra("#producto_lst");
        return;
    }
    
    let data = ejecutarAjax("controladores/presupuesto_compra.php", "cargar_desde_pedido="+idPedido);
    if(data !== "0") {
        let resultado = JSON.parse(data);
        let cab = resultado.cabecera;
        let det = resultado.detalle;
        
        // Cargar datos de cabecera
        $("#proveedor").val(cab.id_proveedor);
        $("#deposito").val(cab.id_deposito);
        $("#descripcion").val(cab.observacion || "");
        
        // Cargar productos del depósito
        cargarListaProductoCompra("#producto_lst", cab.id_deposito);
        
        // Cargar detalle
        $("#detalle_tb").html("");
        det.map(function(item) {
            $("#detalle_tb").append(`
                <tr>
                    <td>${item.id_producto}</td>
                    <td>${item.descripcion}</td>
                    <td>${item.cantidad}</td>
                    <td><input type="number" class="form-control precio-input" value="0" min="0" step="0.01"></td>
                    <td><button class='btn btn-danger remover-item-presupuesto'>Remover</button></td>
                </tr>
            `);
        });
    }
}

function agregarProductoPresupuestoCompra(){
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
            <td><input type="number" class="precio-input" value="0" min="0" step="0.01"></td>
            <td class="text-center"><button class='btn btn-danger btn-sm remover-presupuesto-compra'>Remover</button></td>
        </tr>
    `);
    // Resetear los campos después de agregar
    $("#producto_lst").val("0");
    $("#cantidad").val("");
}

$(document).on("click",".remover-presupuesto-compra",function(){
    $(this).closest("tr").remove();
    calcularTotal();
});

$(document).on("input",".precio-input",function(){
    calcularTotal();
});

function calcularTotal() {
    let total = 0;
    $("#detalle_tb tr").each(function(){
        let cantidad = parseFloat($(this).find("td:eq(2)").text()) || 0;
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        total += cantidad * precio;
    });
    $("#total").data("raw", total);
    $("#total").val(Math.round(total).toLocaleString('es-ES'));
}

$(document).on("input", ".precio-input", function() {
    calcularTotal();
});

function guardarPresupuestoCompra(){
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
    
    // Verificar que todos los precios estén completos
    let preciosCompletos = true;
    $("#detalle_tb tr").each(function(){
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        if(precio <= 0) {
            preciosCompletos = false;
        }
    });
    
    if(!preciosCompletos){
        mensaje_dialogo_info_ERROR("Debes ingresar precios válidos para todos los productos","ATENCION");
        return;
    }
    
    let idPedidoBase = $("#pedido_base").val() != "0" ? $("#pedido_base").val() : 0;
    
    let cabecera = {
        'fecha': $("#fecha").val(),
        'fecha_vencimiento': $("#fecha_vencimiento").val(),
        'descripcion': $("#descripcion").val(),
        'id_proveedor': $("#proveedor").val(),
        'id_deposito': $("#deposito").val(),
        'total': $("#total").data("raw") || 0,
        'estado': 'PENDIENTE',
        'id_pedido_compra_cabecera': idPedidoBase
    };
    
    let g = ejecutarAjax("controladores/presupuesto_compra.php","guardar="+JSON.stringify(cabecera));
    if(g !== '1'){
        mensaje_dialogo_info_ERROR("Error al guardar presupuesto: " + g, "ERROR");
        return;
    }
    
    let id = ejecutarAjax("controladores/presupuesto_compra.php","dameUltimoId=1");
    
    $("#detalle_tb tr").each(function(){
        let precio = parseFloat($(this).find("td:eq(3) input").val()) || 0;
        let detalle = {
            'id_presupuesto': id,
            'id_producto': $(this).find("td:eq(0)").text(),
            'cantidad': $(this).find("td:eq(2)").text(),
            'precio': precio
        };
        let dg = ejecutarAjax("controladores/presupuesto_compra.php","guardar_detalle="+JSON.stringify(detalle));
    });
    
    mensaje_dialogo_info("Presupuesto guardado correctamente");
    mostrarListaPresupuestoCompra();
}

$(document).on("click",".anular-presupuesto-compra",function(){
    let id = $(this).closest("tr").find("td:eq(0)").text();
    Swal.fire({
        title: "Anulación",
        text: "Estas seguro de anular el presupuesto?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si"
    }).then((result)=>{
        if(result.isConfirmed){
            ejecutarAjax("controladores/presupuesto_compra.php","anular="+id);
            cargarTablaPresupuestoCompra();
        }
    });
});

function imprimirPresupuestoCompra(id){
    window.open("paginas/movimientos/compra/presupuesto_compra/imprimir.php?id="+id);
}

$(document).on("click",".imprimir-presupuesto-compra",function(){
    imprimirPresupuestoCompra($(this).closest("tr").find("td:eq(0)").text());
});

$(document).on("keyup","#buscar-presupuesto-compra",function(){
    filtrarPresupuestoCompra($(this).val());
});

// Event listeners para filtros
$(document).on("change", "#filtro-fecha-desde, #filtro-fecha-hasta, #filtro-estado", function() {
    filtrarPresupuestoCompra();
});

$(document).on("keyup", "#filtro-proveedor", function() {
    filtrarPresupuestoCompra();
});

function limpiarFiltrosPresupuestoCompra() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-proveedor").val("");
    $("#filtro-estado").val("");
    filtrarPresupuestoCompra();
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
});

$(document).on("change","#pedido_base",function(){
    cargarDesdePedido();
});