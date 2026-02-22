let listaNotaVentas = [];

function formatearFechaNV(fecha) {
    if (!fecha) return '';
    let partesFechaHora = fecha.split(' ');
    if (partesFechaHora.length !== 2) return fecha;
    let partesFecha = partesFechaHora[0].split('-');
    if (partesFecha.length !== 3) return fecha;
    let fechaFormateada = partesFecha[2] + '/' + partesFecha[1] + '/' + partesFecha[0];
    let hora = partesFechaHora[1].substring(0, 5); // HH:MM
    return fechaFormateada + ' ' + hora;
}

function mostrarListaNotaVenta() {
    let contenido = dameContenido("paginas/movimientos/ventas/nota_venta/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaNotaVenta();
}

function mostrarAgregarNotaVenta() {
    let contenido = dameContenido("paginas/movimientos/ventas/nota_venta/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarListaFacturasActivas("#factura_base");
    cargarListaDepositoUsuario("#id_deposito_nv");
    dameFechaActual("fecha_nota_venta");
    // Cargar número de nota según timbrado activo y tipo por defecto (CREDITO)
    setTimeout(function() {
        obtenerNroTimbradoPorTipo("NOTA CREDITO");
    }, 100);
    
    // Agregar event listener para cambio de tipo de nota
    $("#tipo_nota_venta").on("change", function() {
        let tipoSeleccionado = $(this).val();
        console.log("NOTA_VENTA - Cambio de tipo de nota a:", tipoSeleccionado);
        let tipoParaTimbrado = tipoSeleccionado === 'CREDITO' ? 'NOTA CREDITO' : 'NOTA DEBITO';
        obtenerNroTimbradoPorTipo(tipoParaTimbrado);
    });
}

// Obtener número de timbrado activo según tipo de nota y usuario logeado
function obtenerNroTimbradoPorTipo(tipo){
    if(!tipo) return;
    
    console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - Tipo enviado:", tipo);
    
    let data = ejecutarAjax("controladores/timbrado.php", "obtener_timbrado_activo_por_tipo=" + tipo);
    
    console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - Respuesta del servidor:", data);
    
    try{
        let res = JSON.parse(data);
        console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - JSON parseado:", res);
        
        if(res && !res.error){
            // usar campo 'nro' retornado sin prefijo
            if(res.nro){
                console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - Número generado:", res.nro);
                
                $("#numero_nota_venta").val(res.nro);
                
                // Mostrar también el número de timbrado
                if(res.timbrado){
                    console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - Timbrado:", res.timbrado);
                    $("#numero_timbrado").val(res.timbrado);
                }
            } else {
                console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - No se recibió campo 'nro' en la respuesta");
            }
        } else {
            console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - Error en respuesta:", res ? res.error : "Respuesta vacía");
        }
    }catch(e){
        console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - Error parseando JSON:", e);
        console.log("NOTA_VENTA - obtenerNroTimbradoPorTipo - Data recibida:", data);
    }
}

function cargarTablaNotaVenta() {
    let data = ejecutarAjax("controladores/nota_venta.php", "leer=1");
    $("#nota_venta_tb").html("");
    if (data === "0") {
        $("#nota_venta_tb").html("<tr><td colspan='7'>NO HAY REGISTRO</td></tr>");
    } else {
        listaNotaVentas = JSON.parse(data);
        filtrarNotaVenta();
    }
}

function filtrarNotaVenta() {
    $("#nota_venta_tb").html("");
    let datos = listaNotaVentas;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde-nv").val();
    let fechaHasta = $("#filtro-fecha-hasta-nv").val();
    let cliente = ($("#filtro-cliente-nv").val() || "").toLowerCase().trim();
    let tipo = $("#filtro-tipo-nv").val();
    let estado = $("#filtro-estado-nv").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha && item.fecha >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha && item.fecha <= fechaHasta);
    }
    if (cliente) {
        datos = datos.filter(item => item.nombre_cliente && item.nombre_cliente.toLowerCase().includes(cliente));
    }
    if (tipo) {
        if (tipo === 'CREDITO') {
            datos = datos.filter(item => item.condicion === 'DEBITO');
        } else if (tipo === 'DEBITO') {
            datos = datos.filter(item => item.condicion === 'CREDITO');
        }
    }
    if (estado) {
        datos = datos.filter(item => item.estado === estado);
    }

    if (datos.length === 0) {
        $("#nota_venta_tb").html("<tr><td colspan='7'>NO HAY REGISTROS CON LOS FILTROS APLICADOS</td></tr>");
        return;
    }

    datos.forEach((item, index) => {
        let estadoBadge = item.estado === 'ACTIVO' 
            ? '<span class="badge bg-success">ACTIVO</span>' 
            : '<span class="badge bg-danger">ANULADO</span>';
        let tipoBadge = item.condicion === 'DEBITO' 
            ? '<span class="badge bg-info">CRÉDITO</span>' 
            : '<span class="badge bg-warning text-dark">DÉBITO</span>';
        
        let fila = `
            <tr>
                <td>${index + 1}</td>
                <td>${formatearFechaNV(item.fecha)}</td>
                <td>${item.numero_nota}</td>
                <td>${tipoBadge}</td>
                <td>${item.nombre_cliente}</td>
                <td>${item.nro_factura}</td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-primary" onclick="imprimirNotaVenta(${item.id_nota_venta})" title="Imprimir">
                            <i class="bi bi-printer"></i>
                        </button>
                        ${item.estado === 'ACTIVO' ? `<button class="btn btn-sm btn-outline-danger" onclick="anularNotaVenta(${item.id_nota_venta})" title="Anular">
                            <i class="bi bi-x-circle"></i>
                        </button>` : ''}
                    </div>
                </td>
            </tr>
        `;
        $("#nota_venta_tb").append(fila);
    });
}

function cargarListaFacturasActivas(selector) {
    let data = ejecutarAjax("controladores/nota_venta.php", "leer_facturas_activas=1");
    // Inicializar select con opción por defecto
    $(selector).html('<option value="0">Seleccionar factura</option>');

    // Si el servidor no devuelve datos, mostrar mensaje amigable
    if (!data || data === "0") {
        $(selector).append('<option value="0" disabled>No hay facturas cobradas disponibles</option>');
        return;
    }

    // Intentar parsear la respuesta JSON
    try {
        let facturas = JSON.parse(data);
        if (!Array.isArray(facturas) || facturas.length === 0) {
            $(selector).append('<option value="0" disabled>No hay facturas cobradas disponibles</option>');
            return;
        }

        facturas.forEach(factura => {
            $(selector).append(`<option value="${factura.id_factura_cabecera}">${factura.nro_factura} - ${factura.nombre_cliente}</option>`);
        });
    } catch (e) {
        console.error('Error parseando facturas (esperado JSON):', e, data);
        $(selector).append('<option value="0" disabled>Error cargando facturas</option>');
    }
}

function cargarDetalleDesdeFactura() {
    let id_factura = $("#factura_base").val();
    if (id_factura == 0) return;

    let data = ejecutarAjax("controladores/nota_venta.php", "cargar_desde_factura=" + id_factura);
    if (data !== "0") {
        let resultado = JSON.parse(data);
            // Seleccionar depósito asociado a la factura.
            let idDep = resultado.cabecera.id_deposito;
            let $selDep = $("#id_deposito_nv");
            // Si no existe la opción en el select, intentar agregarla con la descripción recibida o con un texto genérico
            if ($selDep.find("option[value='" + idDep + "']").length === 0) {
                let desc = resultado.cabecera.deposito_descripcion || resultado.cabecera.descripcion_deposito || ('Depósito ' + idDep);
                $selDep.append(`<option value="${idDep}">${desc}</option>`);
            }
            $selDep.val(idDep);
            // también actualizar número de nota por tipo seleccionado
            obtenerNroTimbradoPorTipo($("#tipo_nota_venta").val());
        $("#detalle_nota_venta_tb").html("");
        resultado.detalle.forEach((det, index) => {
            // Determinar porcentaje de IVA según id_impuesto
            let porcIva = 10;
            if (det.id_impuesto == 1) porcIva = 10;
            else if (det.id_impuesto == 2) porcIva = 5;
            else if (det.id_impuesto == 3) porcIva = 0;

            let fila = `
                <tr data-id_producto="${det.id_producto}" data-cantidad_original="${det.cantidad}">
                    <td><input type="checkbox" class="incluir_nota" checked onchange="calcularTotalesNV()"></td>
                    <td>${index + 1}</td>
                    <td>${det.nombre}</td>
                    <td><input type="number" class="form-control cantidad" value="${det.cantidad}" step="0.001" min="1" max="${det.cantidad}" onchange="calcularTotalesNV()"></td>
                    <td><input type="number" class="form-control precio_unitario" value="${det.precio_unitario}" step="0.01" onchange="calcularTotalesNV()"></td>
                    <td><input type="number" class="form-control porc_iva" value="${porcIva}" onchange="calcularTotalesNV()"></td>
                    <td class="subtotal">0.00</td>
                    <td class="monto_iva">0.00</td>
                </tr>
            `;
            $("#detalle_nota_venta_tb").append(fila);
        });
        calcularTotalesNV();
    }
}

function calcularTotalesNV() {
    let total = 0;
    $("#detalle_nota_venta_tb tr").each(function() {
        // if there's a checkbox and it's unchecked, skip this row
        let chk = $(this).find('.incluir_nota');
        if (chk.length && !chk.prop('checked')) {
            $(this).find('.subtotal').text('0.00');
            $(this).find('.monto_iva').text('0.00');
            return; // continue
        }

        let cantidad = parseFloat($(this).find(".cantidad").val()) || 0;
        let precio = parseFloat($(this).find(".precio_unitario").val()) || 0;
        let iva = parseFloat($(this).find(".porc_iva").val()) || 0;

        // enforce bounds: min 1, max = data-cantidad_original
        let cantidadOriginal = parseFloat($(this).data('cantidad_original')) || 0;
        if (cantidad < 1) cantidad = 1;
        if (cantidadOriginal > 0 && cantidad > cantidadOriginal) cantidad = cantidadOriginal;
        // update input in case it was out of bounds
        $(this).find('.cantidad').val(cantidad);

        let subtotal = cantidad * precio;
        let monto_iva = subtotal * (iva / (100 + iva));
        $(this).find(".subtotal").text(subtotal.toFixed(2));
        $(this).find(".monto_iva").text(monto_iva.toFixed(2));
        total += subtotal;
    });
    $("#total_nota_venta").val(total.toFixed(2));
}

function guardarNotaVenta() {
    let tipoNota = $("#tipo_nota_venta").val();
    let cabecera = {
        id_factura_cabecera: $("#factura_base").val(),
        id_deposito: $("#id_deposito_nv").val(),
        tipo_nota: tipoNota,
        numero_nota: $("#numero_nota_venta").val(),
        motivo: $("#motivo_nv").val(),
        total_nota: $("#total_nota_venta").val(),
        condicion: tipoNota === 'CREDITO' ? 'DEBITO' : 'CREDITO'
    };
    console.log("Cabecera a guardar:", cabecera);

    if (cabecera.id_factura_cabecera == 0 || cabecera.id_deposito == 0 || !cabecera.numero_nota) {
        Swal.fire('Error', 'Complete todos los campos obligatorios', 'error');
        return;
    }

    let g = ejecutarAjax("controladores/nota_venta.php","guardar="+JSON.stringify(cabecera));
    console.log("Respuesta guardar cabecera:", g);
    if(g !== '1'){
        Swal.fire('Error', 'Error al guardar cabecera: ' + g, 'error');
        return;
    }
    
    let id = ejecutarAjax("controladores/nota_venta.php", "ultimo_id_nota_venta=1");
    console.log("ID obtenido:", id);
    
    let allSaved = true;
    // ensure at least one item selected
    let anySelected = false;
    $("#detalle_nota_venta_tb tr").each(function(){
        let chk = $(this).find('.incluir_nota');
        if (chk.length && !chk.prop('checked')) return; // skip unmarked
        anySelected = true;

        let precio = parseFloat($(this).find(".precio_unitario").val()) || 0;
        let detalle = {
            'id_nota_venta': id,
            'id_producto': $(this).data("id_producto"),
            'descripcion': $(this).find("td:nth-child(3)").text(),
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
        let dg = ejecutarAjax("controladores/nota_venta.php","guardar_detalle="+JSON.stringify(detalle));
        console.log("Respuesta guardar detalle:", dg);
        if(dg !== '1'){
            Swal.fire('Error', 'Error al guardar detalle: ' + dg, 'error');
            allSaved = false;
            return false;
        }
    });

    if (!anySelected) {
        Swal.fire('Error', 'Seleccione al menos un ítem para la nota.', 'error');
        return;
    }
    
    if(allSaved){
        Swal.fire('Éxito', 'Nota de venta guardada correctamente', 'success').then(() => {
            mostrarListaNotaVenta();
        });
    }
}

function anularNotaVenta(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: '¿Desea anular esta nota de venta?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, anular',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let data = ejecutarAjax("controladores/nota_venta.php", "anular=" + id);
            console.log("Respuesta de anular:", data);
            if (data === "1") {
                Swal.fire('Anulada', 'La nota de venta ha sido anulada', 'success');
                cargarTablaNotaVenta();
            } else {
                Swal.fire('Error', 'Error al anular: ' + data, 'error');
            }
        }
    });
}

function limpiarFiltrosNotaVenta() {
    $("#filtro-fecha-desde-nv").val("");
    $("#filtro-fecha-hasta-nv").val("");
    $("#filtro-cliente-nv").val("");
    $("#filtro-tipo-nv").val("");
    $("#filtro-estado-nv").val("");
    cargarTablaNotaVenta();
}

function imprimirNotaVenta(id) {
    window.open("paginas/movimientos/ventas/nota_venta/imprimir.php?id=" + id);
}

// Al cambiar el tipo de nota, actualizar el número desde timbrado activo
$(document).on('change', '#tipo_nota_venta', function(){
    let tipo = $(this).val();
    obtenerNroTimbradoPorTipo(tipo);
});
