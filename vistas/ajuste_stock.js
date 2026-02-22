let listaAjusteStock = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partesFechaHora = fecha.split(' ');
    let fechaParte = partesFechaHora[0];
    let horaParte = partesFechaHora[1] || '';
    let partes = fechaParte.split('-');
    if (partes.length !== 3) return fecha;
    let fechaFormateada = partes[2] + '/' + partes[1] + '/' + partes[0];
    if (horaParte) {
        fechaFormateada += ' ' + horaParte;
    }
    return fechaFormateada;
}

function mostrarListaAjusteStock() {
    let contenido = dameContenido("paginas/movimientos/compra/ajuste_stock/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaAjusteStock();
}

function mostrarAgregarAjusteStock() {
    let contenido = dameContenido("paginas/movimientos/compra/ajuste_stock/agregar.php");
    $("#contenido-principal").html(contenido);
    dameFechaActual("fecha_ajuste");
    cargarListaDepositoUsuario("#id_deposito");
    cargarListaTiposAjuste("#id_tipo_ajuste");
    cargarListaProductos();
    setTimeout(() => {
        cargarProductosSelect();
    }, 500);
}

$(document).on("change","#id_deposito",function(){
    let idDeposito = $(this).val();
    cargarListaProductoCompra("#producto_select", idDeposito);
});

function cargarTablaAjusteStock() {
    let data = ejecutarAjax("controladores/ajuste_stock.php", "leer=1");
    $("#ajuste_stock_tb").html("");
    if (data === "0") {
        $("#ajuste_stock_tb").html("<tr><td colspan='7'>NO HAY REGISTRO</td></tr>");
    } else {
        listaAjusteStock = JSON.parse(data);
        filtrarAjusteStock();
    }
}

function filtrarAjusteStock() {
    $("#ajuste_stock_tb").html("");
    let datos = listaAjusteStock;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let estado = $("#filtro-estado").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha_ajuste && item.fecha_ajuste.split(' ')[0] >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha_ajuste && item.fecha_ajuste.split(' ')[0] <= fechaHasta);
    }
    if (estado) {
        datos = datos.filter(item => item.estado === estado);
    }

    if (datos.length === 0) {
        $("#ajuste_stock_tb").html("<tr><td colspan='7'>NO HAY REGISTROS CON LOS FILTROS APLICADOS</td></tr>");
        return;
    }

    datos.forEach((item, index) => {
        let fila = `
            <tr>
                <td>${index + 1}</td>
                <td>${formatearFecha(item.fecha_ajuste)}</td>
                <td>${item.nombre_deposito}</td>
                <td>${item.tipo_ajuste}</td>
                <td>${item.nombre_usuario}</td>
                <td>${item.estado}</td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-primary" onclick="imprimirAjusteStock(${item.id_ajuste_cabecera})" title="Imprimir">
                            <i class="bi bi-printer"></i>
                        </button>
                        ${item.estado === 'ACTIVO' ? `<button class="btn btn-sm btn-outline-danger" onclick="anularAjusteStock(${item.id_ajuste_cabecera})" title="Anular">
                            <i class="bi bi-x-circle"></i>
                        </button>` : ''}
                    </div>
                </td>
            </tr>
        `;
        $("#ajuste_stock_tb").append(fila);
    });
}

function cargarListaDepositos(selector) {
    let data = ejecutarAjax("controladores/ajuste_stock.php", "leer_depositos=1");
    if (data !== "0") {
        let depositos = JSON.parse(data);
        $(selector).html('<option value="0">Seleccionar depósito</option>');
        depositos.forEach(dep => {
            $(selector).append(`<option value="${dep.id_deposito}">${dep.nombre_deposito}</option>`);
        });
    }
}

let listaProductos = [];
let listaTiposAjuste = [];

function cargarListaTiposAjuste(selector) {
    let data = ejecutarAjax("controladores/ajuste_stock.php", "leer_tipos_ajuste=1");
    if (data !== "0") {
        listaTiposAjuste = JSON.parse(data);
        $(selector).html('<option value="0">Seleccionar tipo</option>');
        listaTiposAjuste.forEach(tipo => {
            $(selector).append(`<option value="${tipo.id_tipo_ajuste}">${tipo.descripcion}</option>`);
        });
    }
}

function cargarListaProductos() {
    let data = ejecutarAjax("controladores/ajuste_stock.php", "leer_productos=1");
    if (data !== "0") {
        listaProductos = JSON.parse(data);
        console.log('Productos cargados:', listaProductos);
    } else {
        console.log('No se cargaron productos');
    }
}

function cargarProductosSelect() {
    $("#producto_select").html('<option value="0">Seleccionar producto</option>');
    listaProductos.forEach(p => {
        $("#producto_select").append(`<option value="${p.id_producto}">${p.nombre}</option>`);
    });
}

function agregarProducto() {
    let idProducto = $("#producto_select").val();
    let cantidad = $("#cantidad_input").val();
    let idDeposito = $("#id_deposito").val();
    let idTipoAjuste = $("#id_tipo_ajuste").val();

    if (idProducto == 0) {
        Swal.fire('Error', 'Seleccione un producto', 'error');
        return;
    }
    if (cantidad <= 0) {
        Swal.fire('Error', 'Ingrese una cantidad mayor a 0', 'error');
        return;
    }
    if (idDeposito == 0) {
        Swal.fire('Error', 'Seleccione un depósito', 'error');
        return;
    }
    if (idTipoAjuste == 0) {
        Swal.fire('Error', 'Seleccione un tipo de ajuste', 'error');
        return;
    }

    // Verificar stock si es SALIDA
    let tipoSeleccionado = listaTiposAjuste.find(t => t.id_tipo_ajuste == idTipoAjuste);
    if (tipoSeleccionado && tipoSeleccionado.descripcion === 'SALIDA') {
        let stockActual = ejecutarAjax("controladores/ajuste_stock.php", "obtener_stock=1&id_producto=" + idProducto + "&id_deposito=" + idDeposito);
        stockActual = parseInt(stockActual) || 0;
        if (stockActual < cantidad) {
            Swal.fire('Error', 'No hay suficiente stock. Stock actual: ' + stockActual, 'error');
            return;
        }
    }

    // Verificar si ya está agregado
    let repetido = false;
    $("#detalle_ajuste_tb tr").each(function() {
        if ($(this).find("td:eq(1)").text() == idProducto) {
            repetido = true;
        }
    });
    if (repetido) {
        Swal.fire('Error', 'El producto ya ha sido agregado', 'error');
        return;
    }

    let nombreProducto = $("#producto_select option:selected").text();
    let index = $("#detalle_ajuste_tb tr").length + 1;

    let fila = `
        <tr>
            <td>${index}</td>
            <td style="display:none;">${idProducto}</td>
            <td>${nombreProducto}</td>
            <td>${cantidad}</td>
            <td><button class="btn btn-sm btn-outline-danger" onclick="eliminarProducto(this)"><i class="bi bi-trash"></i></button></td>
        </tr>
    `;
    $("#detalle_ajuste_tb").append(fila);

    // Limpiar campos
    $("#producto_select").val(0);
    $("#cantidad_input").val(0);
}

function eliminarProducto(btn) {
    $(btn).closest('tr').remove();
    actualizarNumeros();
}

function actualizarNumeros() {
    $("#detalle_ajuste_tb tr").each(function(index) {
        $(this).find('td:first').text(index + 1);
    });
}

function guardarAjusteStock() {
    let cabecera = {
        id_deposito: $("#id_deposito").val(),
        id_tipo_ajuste: $("#id_tipo_ajuste").val(),
        motivo: $("#motivo").val()
    };
console.log(cabecera);
    if (cabecera.id_deposito == 0 || cabecera.id_tipo_ajuste == 0) {
        Swal.fire('Error', 'Complete todos los campos obligatorios', 'error');
        return;
    }

    let g = ejecutarAjax("controladores/ajuste_stock.php", "guardar=" + JSON.stringify(cabecera));
    console.log(g); 
    if (g !== '1') {
        Swal.fire('Error', 'Error al guardar cabecera: ' + g, 'error');
        return;
    }

    let id = ejecutarAjax("controladores/ajuste_stock.php", "dameUltimoId=1");
    console.log('ID cabecera:', id);
    console.log('Filas en tabla:', $("#detalle_ajuste_tb tr").length);

    let errores = [];
    console.log('Iniciando guardado de detalles...');
    $("#detalle_ajuste_tb tr").each(function() {
        let id_producto = $(this).find("td:eq(1)").text();
        let cantidad = $(this).find("td:eq(3)").text();

        console.log('Procesando fila - id_producto:', id_producto, 'cantidad:', cantidad);
        if (id_producto && cantidad && cantidad != 0) {
            let detalle = {
                'id_ajuste_cabecera': id,
                'id_producto': id_producto,
                'cantidad': cantidad
            };
            console.log('Detalle a guardar:', detalle);   
            let dg = ejecutarAjax("controladores/ajuste_stock.php", "guardar_detalle=" + JSON.stringify(detalle));
            console.log('Respuesta del servidor:', dg);
            if (dg !== '1') {
                errores.push('Error en producto ' + id_producto + ': ' + dg);
            }
        } else {
            console.log('Fila omitida por condición: id_producto vacío, cantidad vacía o cero');
        }
    });

    if (errores.length > 0) {
        Swal.fire('Advertencia', 'Algunos detalles tuvieron errores:\n' + errores.join('\n'), 'warning');
    } else {
        Swal.fire('Éxito', 'Ajuste guardado correctamente', 'success').then(() => {
            mostrarListaAjusteStock();
        });
    }
}

function anularAjusteStock(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: '¿Desea anular este ajuste?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, anular',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let data = ejecutarAjax("controladores/ajuste_stock.php", "anular=" + id);
            if (data === "1") {
                Swal.fire('Anulado', 'El ajuste ha sido anulado', 'success');
                cargarTablaAjusteStock();
            } else {
                Swal.fire('Error', 'Error al anular', 'error');
            }
        }
    });
}

function limpiarFiltrosAjusteStock() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-estado").val("");
    cargarTablaAjusteStock();
}

function imprimirAjusteStock(id) {
    window.open("paginas/movimientos/compra/ajuste_stock/imprimir.php?id=" + id);
}