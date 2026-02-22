let listaArqueos = [];
let denominacionesDisponibles = [];
let totalSistemaActual = 0;

function formatearFechaArqueo(fecha) {
    if (!fecha) return '';
    let partesFechaHora = fecha.split(' ');
    let soloFecha = partesFechaHora[0];
    let partesFecha = soloFecha.split('-');
    if (partesFecha.length !== 3) return fecha;
    return partesFecha[2] + '/' + partesFecha[1] + '/' + partesFecha[0];
}

function formatearNumeroArqueo(numero) {
    return parseFloat(numero || 0).toLocaleString('es-PY', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

// ==================== NAVEGACIÓN ====================

function mostrarListaArqueo() {
    let contenido = dameContenido("paginas/movimientos/ventas/arqueo_caja/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaArqueos();
}

function mostrarAgregarArqueo() {
    let contenido = dameContenido("paginas/movimientos/ventas/arqueo_caja/agregar.php");
    $("#contenido-principal").html(contenido);
    inicializarFormularioArqueo();
}

function mostrarEditarArqueo(id) {
    let contenido = dameContenido("paginas/movimientos/ventas/arqueo_caja/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarArqueoParaEditar(id);
}

function mostrarDetalleArqueo(id) {
    let data = ejecutarAjax("controladores/arqueo_caja.php", "leer_uno=" + id);
    
    if (data === '0') {
        Swal.fire('Error', 'No se encontró el arqueo', 'error');
        return;
    }
    
    try {
        let arqueo = JSON.parse(data);
        mostrarModalDetalle(arqueo);
    } catch(e) {
        console.error("Error parseando arqueo:", e);
        Swal.fire('Error', 'Error al cargar los datos', 'error');
    }
}

// ==================== TABLA PRINCIPAL ====================

function cargarTablaArqueos() {
    let data = ejecutarAjax("controladores/arqueo_caja.php", "leer=1");
    $("#tabla-arqueos").html("");
    
    if (data === "0") {
        $("#tabla-arqueos").html("<tr><td colspan='8' class='text-center'>NO HAY REGISTROS</td></tr>");
        listaArqueos = [];
    } else {
        try {
            listaArqueos = JSON.parse(data);
            filtrarArqueos();
        } catch (e) {
            console.error("Error parseando arqueos:", e);
            $("#tabla-arqueos").html("<tr><td colspan='8' class='text-center'>Error al cargar datos</td></tr>");
        }
    }
}

function filtrarArqueos() {
    $("#tabla-arqueos").html("");
    let datos = listaArqueos;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde-arq").val();
    let fechaHasta = $("#filtro-fecha-hasta-arq").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha && item.fecha >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha && item.fecha <= fechaHasta + ' 23:59:59');
    }

    if (datos.length === 0) {
        $("#tabla-arqueos").html("<tr><td colspan='8' class='text-center'>NO HAY REGISTROS CON LOS FILTROS APLICADOS</td></tr>");
        return;
    }

    datos.forEach((item, index) => {
        let diferencia = parseFloat(item.diferencia) || 0;
        let diferenciaBadge = '';
        
        if (diferencia === 0) {
            diferenciaBadge = '<span class="badge bg-success">Cuadra</span>';
        } else if (diferencia > 0) {
            diferenciaBadge = `<span class="badge bg-info">Sobrante: ${formatearNumeroArqueo(diferencia)}</span>`;
        } else {
            diferenciaBadge = `<span class="badge bg-danger">Faltante: ${formatearNumeroArqueo(Math.abs(diferencia))}</span>`;
        }
        
        let fila = `
            <tr>
                <td>${index + 1}</td>
                <td>${formatearFechaArqueo(item.fecha)}</td>
                <td>${item.caja || '-'}</td>
                <td class="text-end"><strong>${formatearNumeroArqueo(item.total_sistema)}</strong></td>
                <td class="text-end"><strong>${formatearNumeroArqueo(item.efectivo_contado)}</strong></td>
                <td class="text-center">${diferenciaBadge}</td>
                <td>${item.usuario || '-'}</td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-info" onclick="mostrarDetalleArqueo(${item.id_arqueo})" title="Ver detalle">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-primary" onclick="mostrarEditarArqueo(${item.id_arqueo})" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarArqueo(${item.id_arqueo})" title="Eliminar">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        $("#tabla-arqueos").append(fila);
    });
}

function limpiarFiltrosArqueo() {
    $("#filtro-fecha-desde-arq").val("");
    $("#filtro-fecha-hasta-arq").val("");
    cargarTablaArqueos();
}

// ==================== FORMULARIO ====================

function inicializarFormularioArqueo() {
    $("#titulo-formulario-arqueo").html('<i class="bi bi-calculator"></i> Nuevo Arqueo de Caja');
    $("#btn-guardar-arqueo").text('Guardar Arqueo');
    $("#id_arqueo").val('');
    
    cargarAperturasActivasArqueo("#id_apertura_arq");
    cargarDenominaciones();
    dameFechaActual("fecha_arq");
    
    // Reset totales
    totalSistemaActual = 0;
    actualizarTotalesArqueo();
}

function cargarArqueoParaEditar(id) {
    let data = ejecutarAjax("controladores/arqueo_caja.php", "leer_uno=" + id);
    
    if (data === '0') {
        Swal.fire('Error', 'No se encontró el arqueo', 'error');
        mostrarListaArqueo();
        return;
    }
    
    try {
        let arqueo = JSON.parse(data);
        
        $("#titulo-formulario-arqueo").html('<i class="bi bi-pencil"></i> Editar Arqueo de Caja #' + id);
        $("#btn-guardar-arqueo").text('Actualizar Arqueo');
        $("#id_arqueo").val(id);
        
        // Cargar aperturas y seleccionar la correcta
        cargarAperturasActivasArqueo("#id_apertura_arq", arqueo.id_apertura_cierre);
        
        // Cargar fecha
        if (arqueo.fecha) {
            let fechaParts = arqueo.fecha.split(' ');
            $("#fecha_arq").val(fechaParts[0]);
        }
        
        // Cargar observación
        $("#observacion_arq").val(arqueo.observacion || '');
        
        // Cargar denominaciones con valores
        cargarDenominaciones(arqueo.denominaciones);
        
        // Establecer total sistema
        totalSistemaActual = parseFloat(arqueo.total_sistema) || 0;
        $("#total-sistema").text(formatearNumeroArqueo(totalSistemaActual));
        
        actualizarTotalesArqueo();
        
    } catch(e) {
        console.error("Error parseando arqueo:", e);
        Swal.fire('Error', 'Error al cargar los datos', 'error');
    }
}

function cargarAperturasActivasArqueo(selector, selected = null) {
    let data = ejecutarAjax("controladores/arqueo_caja.php", "leer_aperturas_activas=1");
    $(selector).html('<option value="0">Seleccionar apertura de caja</option>');
    
    if (data !== "0") {
        try {
            let aperturas = JSON.parse(data);
            aperturas.forEach(apertura => {
                let fechaAp = formatearFechaArqueo(apertura.fecha_apertura);
                let isSelected = (selected && apertura.id_apertura_cierre == selected) ? 'selected' : '';
                $(selector).append(`<option value="${apertura.id_apertura_cierre}" ${isSelected}>${apertura.caja} - ${fechaAp} (${apertura.usuario})</option>`);
            });
            
            // Si hay una seleccionada, cargar su total sistema
            if (selected) {
                cargarTotalSistema(selected);
            }
        } catch(e) {
            console.error("Error parseando aperturas:", e);
        }
    }
}

function cargarDenominaciones(valoresExistentes = null) {
    let data = ejecutarAjax("controladores/arqueo_caja.php", "obtener_denominaciones=1");
    
    if (data === "0") {
        $("#billetes-container").html('<p class="text-muted">No hay billetes configurados</p>');
        $("#monedas-container").html('<p class="text-muted">No hay monedas configuradas</p>');
        return;
    }
    
    try {
        denominacionesDisponibles = JSON.parse(data);
        
        let billetes = denominacionesDisponibles.filter(d => d.tipo === 'BILLETE');
        let monedas = denominacionesDisponibles.filter(d => d.tipo === 'MONEDA');
        
        // Crear mapa de valores existentes
        let valoresMap = {};
        if (valoresExistentes && Array.isArray(valoresExistentes)) {
            valoresExistentes.forEach(v => {
                valoresMap[v.id_denominacion] = v.cantidad;
            });
        }
        
        // Renderizar billetes
        let htmlBilletes = '';
        billetes.forEach(b => {
            let cantidad = valoresMap[b.id_denominacion] || 0;
            let subtotal = cantidad * parseFloat(b.valor);
            htmlBilletes += `
                <div class="denom-item" data-id="${b.id_denominacion}" data-valor="${b.valor}">
                    <div class="denom-valor">
                        <i class="bi bi-cash"></i>
                        <span>${formatearNumeroArqueo(b.valor)} Gs.</span>
                    </div>
                    <div class="denom-input">
                        <button type="button" class="denom-btn denom-minus" onclick="cambiarCantidad(${b.id_denominacion}, -1)">-</button>
                        <input type="number" id="cant_${b.id_denominacion}" class="denom-cantidad" value="${cantidad}" min="0" onchange="actualizarSubtotal(${b.id_denominacion})">
                        <button type="button" class="denom-btn denom-plus" onclick="cambiarCantidad(${b.id_denominacion}, 1)">+</button>
                    </div>
                    <div class="denom-subtotal">
                        <span id="sub_${b.id_denominacion}">${formatearNumeroArqueo(subtotal)}</span> Gs.
                    </div>
                </div>
            `;
        });
        $("#billetes-container").html(htmlBilletes || '<p class="text-muted">No hay billetes</p>');
        
        // Renderizar monedas
        let htmlMonedas = '';
        monedas.forEach(m => {
            let cantidad = valoresMap[m.id_denominacion] || 0;
            let subtotal = cantidad * parseFloat(m.valor);
            htmlMonedas += `
                <div class="denom-item" data-id="${m.id_denominacion}" data-valor="${m.valor}">
                    <div class="denom-valor">
                        <i class="bi bi-coin"></i>
                        <span>${formatearNumeroArqueo(m.valor)} Gs.</span>
                    </div>
                    <div class="denom-input">
                        <button type="button" class="denom-btn denom-minus" onclick="cambiarCantidad(${m.id_denominacion}, -1)">-</button>
                        <input type="number" id="cant_${m.id_denominacion}" class="denom-cantidad" value="${cantidad}" min="0" onchange="actualizarSubtotal(${m.id_denominacion})">
                        <button type="button" class="denom-btn denom-plus" onclick="cambiarCantidad(${m.id_denominacion}, 1)">+</button>
                    </div>
                    <div class="denom-subtotal">
                        <span id="sub_${m.id_denominacion}">${formatearNumeroArqueo(subtotal)}</span> Gs.
                    </div>
                </div>
            `;
        });
        $("#monedas-container").html(htmlMonedas || '<p class="text-muted">No hay monedas</p>');
        
        actualizarTotalesArqueo();
        
    } catch(e) {
        console.error("Error parseando denominaciones:", e);
    }
}

function cambiarCantidad(idDenom, delta) {
    let input = document.getElementById('cant_' + idDenom);
    let valor = parseInt(input.value) || 0;
    valor = Math.max(0, valor + delta);
    input.value = valor;
    actualizarSubtotal(idDenom);
}

function actualizarSubtotal(idDenom) {
    let cantidad = parseInt($("#cant_" + idDenom).val()) || 0;
    let denom = denominacionesDisponibles.find(d => d.id_denominacion == idDenom);
    
    if (denom) {
        let subtotal = cantidad * parseFloat(denom.valor);
        $("#sub_" + idDenom).text(formatearNumeroArqueo(subtotal));
    }
    
    actualizarTotalesArqueo();
}

function actualizarTotalesArqueo() {
    let totalContado = 0;
    
    denominacionesDisponibles.forEach(d => {
        let cantidad = parseInt($("#cant_" + d.id_denominacion).val()) || 0;
        totalContado += cantidad * parseFloat(d.valor);
    });
    
    let diferencia = totalContado - totalSistemaActual;
    
    // Actualizar UI
    $("#total-contado").text(formatearNumeroArqueo(totalContado));
    $("#total-contado-display").text(formatearNumeroArqueo(totalContado));
    
    // Diferencia con color
    let diferenciaElement = $("#diferencia-arqueo");
    diferenciaElement.text(formatearNumeroArqueo(diferencia));
    
    if (diferencia === 0) {
        diferenciaElement.removeClass('text-danger text-info').addClass('text-success');
        $("#estado-diferencia").html('<span class="badge bg-success"><i class="bi bi-check-circle"></i> Cuadra</span>');
    } else if (diferencia > 0) {
        diferenciaElement.removeClass('text-danger text-success').addClass('text-info');
        $("#estado-diferencia").html('<span class="badge bg-info"><i class="bi bi-arrow-up"></i> Sobrante</span>');
    } else {
        diferenciaElement.removeClass('text-success text-info').addClass('text-danger');
        $("#estado-diferencia").html('<span class="badge bg-danger"><i class="bi bi-arrow-down"></i> Faltante</span>');
    }
}

function cargarTotalSistema(idApertura) {
    if (!idApertura || idApertura == 0) {
        totalSistemaActual = 0;
        $("#total-sistema").text('0');
        $("#info-caja-section").hide();
        actualizarTotalesArqueo();
        return;
    }
    
    let data = ejecutarAjax("controladores/arqueo_caja.php", "obtener_total_sistema=" + idApertura);
    
    try {
        let info = JSON.parse(data);
        totalSistemaActual = parseFloat(info.total_sistema) || 0;
        
        $("#total-sistema").text(formatearNumeroArqueo(totalSistemaActual));
        
        // Mostrar desglose
        $("#info-caja-texto").html(`
            <div class="info-desglose">
                <div class="info-row"><span>Saldo inicial:</span><strong>${formatearNumeroArqueo(info.saldo_inicial)} Gs.</strong></div>
                <div class="info-row"><span>+ Cobranzas efectivo:</span><strong>${formatearNumeroArqueo(info.cobranzas_efectivo)} Gs.</strong></div>
                <div class="info-row"><span>- Compras efectivo:</span><strong>${formatearNumeroArqueo(info.compras_efectivo)} Gs.</strong></div>
                <div class="info-row"><span>- Recaudado:</span><strong>${formatearNumeroArqueo(info.total_recaudado)} Gs.</strong></div>
                <div class="info-row info-total"><span>= Total esperado:</span><strong>${formatearNumeroArqueo(info.total_sistema)} Gs.</strong></div>
            </div>
        `);
        $("#info-caja-section").show();
        
        actualizarTotalesArqueo();
        
    } catch(e) {
        console.error("Error obteniendo total sistema:", e);
        totalSistemaActual = 0;
        actualizarTotalesArqueo();
    }
}

function obtenerDenominacionesParaGuardar() {
    let denominaciones = [];
    
    denominacionesDisponibles.forEach(d => {
        let cantidad = parseInt($("#cant_" + d.id_denominacion).val()) || 0;
        if (cantidad > 0) {
            denominaciones.push({
                id_denominacion: d.id_denominacion,
                cantidad: cantidad,
                subtotal: cantidad * parseFloat(d.valor)
            });
        }
    });
    
    return denominaciones;
}

// ==================== OPERACIONES CRUD ====================

function guardarArqueo() {
    let idApertura = $("#id_apertura_arq").val();
    let fecha = $("#fecha_arq").val();
    let observacion = $("#observacion_arq").val();
    let idArqueo = $("#id_arqueo").val();
    
    // Validaciones
    if (!idApertura || idApertura == 0) {
        Swal.fire('Error', 'Seleccione una apertura de caja', 'error');
        return;
    }
    
    if (!fecha) {
        Swal.fire('Error', 'Ingrese la fecha del arqueo', 'error');
        return;
    }
    
    let denominaciones = obtenerDenominacionesParaGuardar();
    let efectivoContado = 0;
    denominaciones.forEach(d => efectivoContado += d.subtotal);
    
    if (efectivoContado === 0) {
        Swal.fire({
            title: '¿Confirmar arqueo en cero?',
            text: 'No se ha ingresado ninguna cantidad. ¿Desea guardar el arqueo con efectivo contado en $0?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, guardar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                ejecutarGuardarArqueo(idArqueo, idApertura, fecha, efectivoContado, observacion, denominaciones);
            }
        });
        return;
    }
    
    ejecutarGuardarArqueo(idArqueo, idApertura, fecha, efectivoContado, observacion, denominaciones);
}

function ejecutarGuardarArqueo(idArqueo, idApertura, fecha, efectivoContado, observacion, denominaciones) {
    let diferencia = efectivoContado - totalSistemaActual;
    
    let arqueo = {
        id_apertura_cierre: idApertura,
        fecha: fecha,
        efectivo_contado: efectivoContado,
        total_sistema: totalSistemaActual,
        diferencia: diferencia,
        observacion: observacion,
        denominaciones: denominaciones
    };
    
    let accion = 'guardar';
    if (idArqueo) {
        arqueo.id = idArqueo;
        accion = 'actualizar';
    }
    
    let data = ejecutarAjax("controladores/arqueo_caja.php", accion + "=" + JSON.stringify(arqueo));
    
    if (data === '1') {
        Swal.fire('Éxito', idArqueo ? 'Arqueo actualizado correctamente' : 'Arqueo registrado correctamente', 'success').then(() => {
            mostrarListaArqueo();
        });
    } else {
        Swal.fire('Error', 'Error al guardar: ' + data, 'error');
    }
}

function eliminarArqueo(id) {
    Swal.fire({
        title: '¿Eliminar arqueo?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let data = ejecutarAjax("controladores/arqueo_caja.php", "eliminar=" + id);
            if (data === '1') {
                Swal.fire('Eliminado', 'El arqueo ha sido eliminado', 'success');
                cargarTablaArqueos();
            } else {
                Swal.fire('Error', 'Error al eliminar: ' + data, 'error');
            }
        }
    });
}

// ==================== MODAL DETALLE ====================

function mostrarModalDetalle(arqueo) {
    let diferencia = parseFloat(arqueo.diferencia) || 0;
    let estadoBadge = '';
    
    if (diferencia === 0) {
        estadoBadge = '<span class="badge bg-success fs-6"><i class="bi bi-check-circle"></i> Cuadra perfectamente</span>';
    } else if (diferencia > 0) {
        estadoBadge = `<span class="badge bg-info fs-6"><i class="bi bi-arrow-up"></i> Sobrante: ${formatearNumeroArqueo(diferencia)} Gs.</span>`;
    } else {
        estadoBadge = `<span class="badge bg-danger fs-6"><i class="bi bi-arrow-down"></i> Faltante: ${formatearNumeroArqueo(Math.abs(diferencia))} Gs.</span>`;
    }
    
    // Construir tabla de denominaciones
    let tablaDenom = '';
    if (arqueo.denominaciones && arqueo.denominaciones.length > 0) {
        tablaDenom = `
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Denominación</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
        `;
        
        arqueo.denominaciones.forEach(d => {
            let icono = d.tipo === 'BILLETE' ? '<i class="bi bi-cash text-success"></i>' : '<i class="bi bi-coin text-warning"></i>';
            tablaDenom += `
                <tr>
                    <td>${icono} ${d.tipo}</td>
                    <td>${formatearNumeroArqueo(d.valor)} Gs.</td>
                    <td class="text-center"><strong>${d.cantidad}</strong></td>
                    <td class="text-end">${formatearNumeroArqueo(d.subtotal)} Gs.</td>
                </tr>
            `;
        });
        
        tablaDenom += '</tbody></table>';
    } else {
        tablaDenom = '<p class="text-muted">No hay denominaciones registradas</p>';
    }
    
    Swal.fire({
        title: `<i class="bi bi-calculator"></i> Arqueo #${arqueo.id_arqueo}`,
        html: `
            <div class="text-start">
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Fecha</small>
                        <div><strong>${formatearFechaArqueo(arqueo.fecha)}</strong></div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Caja</small>
                        <div><strong>${arqueo.caja || '-'}</strong></div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Total Sistema</small>
                        <div class="fs-5"><strong>${formatearNumeroArqueo(arqueo.total_sistema)} Gs.</strong></div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Efectivo Contado</small>
                        <div class="fs-5"><strong>${formatearNumeroArqueo(arqueo.efectivo_contado)} Gs.</strong></div>
                    </div>
                </div>
                
                <div class="text-center mb-3">
                    ${estadoBadge}
                </div>
                
                <hr>
                
                <h6><i class="bi bi-list-ol"></i> Detalle de Denominaciones</h6>
                ${tablaDenom}
                
                ${arqueo.observacion ? `<hr><small class="text-muted">Observación:</small><p>${arqueo.observacion}</p>` : ''}
            </div>
        `,
        width: '600px',
        showCloseButton: true,
        showConfirmButton: false
    });
}

// ==================== EVENT LISTENERS ====================

$(document).on('change', '#filtro-fecha-desde-arq, #filtro-fecha-hasta-arq', function() {
    filtrarArqueos();
});

$(document).on('change', '#id_apertura_arq', function() {
    cargarTotalSistema($(this).val());
});
