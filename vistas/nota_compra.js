let listaNotaCompras = [];

function formatearFecha(fecha) {
    if (!fecha) return '';
    let partesFechaHora = fecha.split(' ');
    if (partesFechaHora.length !== 2) return fecha;
    let partesFecha = partesFechaHora[0].split('-');
    if (partesFecha.length !== 3) return fecha;
    let fechaFormateada = partesFecha[2] + '/' + partesFecha[1] + '/' + partesFecha[0];
    let hora = partesFechaHora[1].substring(0, 5); // HH:MM
    return fechaFormateada + ' ' + hora;
}

function mostrarListaNotaCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/nota_compra/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaNotaCompra();
}

function mostrarAgregarNotaCompra() {
    let contenido = dameContenido("paginas/movimientos/compra/nota_compra/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaComprasActivas("#compra_base");
    cargarListaDepositoUsuario("#id_deposito");
    dameFechaActual("fecha_nota");
}

function cargarTablaNotaCompra() {
    let data = ejecutarAjax("controladores/nota_compra.php", "leer=1");
    $("#nota_compra_tb").html("");
    if (data === "0") {
        $("#nota_compra_tb").html("<tr><td colspan='7'>NO HAY REGISTRO</td></tr>");
    } else {
        listaNotaCompras = JSON.parse(data);
        filtrarNotaCompra();
    }
}

function filtrarNotaCompra() {
    $("#nota_compra_tb").html("");
    let datos = listaNotaCompras;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let proveedor = ($("#filtro-proveedor").val() || "").toLowerCase().trim();
    let tipo = $("#filtro-tipo").val();
    let estado = $("#filtro-estado").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha && item.fecha >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha && item.fecha <= fechaHasta);
    }
    if (proveedor) {
        datos = datos.filter(item => item.nombre_proveedor && item.nombre_proveedor.toLowerCase().includes(proveedor));
    }
    if (tipo) {
        datos = datos.filter(item => item.tipo_nota === tipo);
    }
    if (estado) {
        datos = datos.filter(item => item.estado === estado);
    }

    if (datos.length === 0) {
        $("#nota_compra_tb").html("<tr><td colspan='7'>NO HAY REGISTROS CON LOS FILTROS APLICADOS</td></tr>");
        return;
    }

    datos.forEach((item, index) => {
        let fila = `
            <tr>
                <td>${index + 1}</td>
                <td>${formatearFecha(item.fecha)}</td>
                <td>${item.numero_nota}</td>
                <td>${item.tipo_nota}</td>
                <td>${item.nombre_proveedor}</td>
                <td>${item.nro_factura}</td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-primary" onclick="imprimirNotaCompra(${item.id_nota_compra})" title="Imprimir">
                            <i class="bi bi-printer"></i>
                        </button>
                        ${item.estado === 'ACTIVO' ? `<button class="btn btn-sm btn-outline-danger" onclick="anularNotaCompra(${item.id_nota_compra})" title="Anular">
                            <i class="bi bi-x-circle"></i>
                        </button>` : ''}
                    </div>
                </td>
            </tr>
        `;
        $("#nota_compra_tb").append(fila);
    });
}

function cargarListaComprasActivas(selector) {
    let data = ejecutarAjax("controladores/nota_compra.php", "leer_compras_activas=1");
    if (data !== "0") {
        let compras = JSON.parse(data);
        $(selector).html('<option value="0">Seleccionar compra</option>');
        compras.forEach(compra => {
            $(selector).append(`<option value="${compra.id_compra}">${compra.nro_factura} - ${compra.nombre_proveedor}</option>`);
        });
    }
}

// function cargarListaDepositosNota(selector) {
// let data = ejecutarAjax("controladores/nota_compra.php", "leer_depositos=1");
// console.log(data);
// if (data !== "0") {
//     let depositos = JSON.parse(data);
//     $(selector).html('<option value="0">Seleccionar depósito</option>');
//     depositos.forEach(dep => {
//         $(selector).append(`<option value="${dep.id_deposito}">${dep.nombre_deposito}</option>`);
//     });
// }
// }

function cargarDetalleDesdeCompra() {
    let id_compra = $("#compra_base").val();
    if (id_compra == 0) return;

    let data = ejecutarAjax("controladores/nota_compra.php", "cargar_desde_compra=" + id_compra);
    if (data !== "0") {
        let resultado = JSON.parse(data);
        $("#id_deposito").val(resultado.cabecera.id_deposito);
        $("#detalle_nota_tb").html("");
        resultado.detalle.forEach((det, index) => {
            let fila = `
                <tr data-id_producto="${det.id_producto}" data-cantidad_original="${det.cantidad}">
                    <td>${index + 1}</td>
                    <td>${det.nombre}</td>
                    <td><input type="number" class="form-control cantidad" value="${det.cantidad}" step="0.001" onchange="calcularTotales()"></td>
                    <td><input type="number" class="form-control precio_unitario" value="${det.precio_unitario}" step="0.01" onchange="calcularTotales()"></td>
                    <td><input type="number" class="form-control porc_iva" value="10" onchange="calcularTotales()"></td>
                    <td class="subtotal">0.00</td>
                    <td class="monto_iva">0.00</td>
                </tr>
            `;
            $("#detalle_nota_tb").append(fila);
        });
        calcularTotales();
    }
}

function calcularTotales() {
    let total = 0;
    $("#detalle_nota_tb tr").each(function() {
        let cantidad = parseFloat($(this).find(".cantidad").val()) || 0;
        let precio = parseFloat($(this).find(".precio_unitario").val()) || 0;
        let iva = parseFloat($(this).find(".porc_iva").val()) || 0;
        let subtotal = cantidad * precio;
        let monto_iva = subtotal * (iva / 100);
        $(this).find(".subtotal").text(subtotal.toFixed(2));
        $(this).find(".monto_iva").text(monto_iva.toFixed(2));
        total += subtotal + monto_iva;
    });
    $("#total_nota").val(total.toFixed(2));
}

function guardarNotaCompra() {
    let cabecera = {
        id_compra: $("#compra_base").val(),
        id_deposito: $("#id_deposito").val(),
        tipo_nota: $("#tipo_nota").val(),
        numero_nota: $("#numero_nota").val(),
        motivo: $("#motivo").val(),
        total_nota: $("#total_nota").val()
    };
    console.log("Cabecera a guardar:", cabecera);

    if (cabecera.id_compra == 0 || cabecera.id_deposito == 0 || !cabecera.numero_nota) {
        Swal.fire('Error', 'Complete todos los campos obligatorios', 'error');
        return;
    }

    let g = ejecutarAjax("controladores/nota_compra.php","guardar="+JSON.stringify(cabecera));
    console.log("Respuesta guardar cabecera:", g);
    if(g !== '1'){
        Swal.fire('Error', 'Error al guardar cabecera: ' + g, 'error');
        return;
    }
    
    let id = ejecutarAjax("controladores/nota_compra.php", "ultimo_id_nota_compra=1");
    console.log("ID obtenido:", id);
    
    let allSaved = true;
    $("#detalle_nota_tb tr").each(function(){
        let precio = parseFloat($(this).find(".precio_unitario").val()) || 0;
        let detalle = {
            'id_nota_compra': id,
            'id_producto': $(this).data("id_producto"),
            'descripcion': $(this).find("td:nth-child(2)").text(),
            'cantidad': $(this).find(".cantidad").val(),
            'cantidad_original': $(this).data("cantidad_original"),
            'precio_unitario': precio,
            'porc_iva': $(this).find(".porc_iva").val(),
            'subtotal': $(this).find(".subtotal").text(),
            'monto_iva': $(this).find(".monto_iva").text(),
            'tipo_nota': cabecera.tipo_nota,
            'id_deposito': cabecera.id_deposito
        };
        console.log("Enviando detalle:", detalle);
        let dg = ejecutarAjax("controladores/nota_compra.php","guardar_detalle="+JSON.stringify(detalle));
        console.log("Respuesta guardar detalle:", dg);
        if(dg !== '1'){
            Swal.fire('Error', 'Error al guardar detalle: ' + dg, 'error');
            allSaved = false;
            return false;
        }
    });
    
    if(allSaved){
        Swal.fire('Éxito', 'Nota guardada correctamente', 'success').then(() => {
            mostrarListaNotaCompra();
        });
    }
}

function anularNotaCompra(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: '¿Desea anular esta nota?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, anular',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let data = ejecutarAjax("controladores/nota_compra.php", "anular=" + id);
            console.log("Respuesta de anular:", data);
            if (data === "1") {
                Swal.fire('Anulada', 'La nota ha sido anulada', 'success');
                cargarTablaNotaCompra();
            } else {
                Swal.fire('Error', 'Error al anular: ' + data, 'error');
            }
        }
    });
}

function limpiarFiltrosNotaCompra() {
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-proveedor").val("");
    $("#filtro-tipo").val("");
    $("#filtro-estado").val("");
    cargarTablaNotaCompra();
}

function imprimirNotaCompra(id) {
    window.open("paginas/movimientos/compra/nota_compra/imprimir.php?id=" + id);
}