let listaRecaudaciones = [];

function formatearFechaRec(fecha) {
    if (!fecha) return '';
    // Si tiene hora, separarla
    let partesFechaHora = fecha.split(' ');
    let soloFecha = partesFechaHora[0];
    let partesFecha = soloFecha.split('-');
    if (partesFecha.length !== 3) return fecha;
    return partesFecha[2] + '/' + partesFecha[1] + '/' + partesFecha[0];
}

function formatearNumeroRec(numero) {
    return parseFloat(numero || 0).toLocaleString('es-PY', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function mostrarListaRecaudacion() {
    let contenido = dameContenido("paginas/movimientos/ventas/recaudaciones/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaRecaudaciones();
}

function mostrarAgregarRecaudacion() {
    let contenido = dameContenido("paginas/movimientos/ventas/recaudaciones/agregar.php");
    $("#contenido-principal").html(contenido);
    cargarAperturasActivas("#id_apertura_rec");
    dameFechaActual("fecha_rec");
}

function cargarTablaRecaudaciones() {
    let data = ejecutarAjax("controladores/recaudaciones.php", "leer=1");
    $("#tabla-recaudaciones").html("");
    
    if (data === "0") {
        $("#tabla-recaudaciones").html("<tr><td colspan='8'>NO HAY REGISTROS</td></tr>");
        listaRecaudaciones = [];
    } else {
        try {
            listaRecaudaciones = JSON.parse(data);
            filtrarRecaudaciones();
        } catch (e) {
            console.error("Error parseando recaudaciones:", e);
            $("#tabla-recaudaciones").html("<tr><td colspan='8'>Error al cargar datos</td></tr>");
        }
    }
}

function filtrarRecaudaciones() {
    $("#tabla-recaudaciones").html("");
    let datos = listaRecaudaciones;

    // Obtener valores de filtros
    let fechaDesde = $("#filtro-fecha-desde-rec").val();
    let fechaHasta = $("#filtro-fecha-hasta-rec").val();
    let tipoPago = $("#filtro-tipo-pago-rec").val();
    let estado = $("#filtro-estado-rec").val();

    // Aplicar filtros
    if (fechaDesde) {
        datos = datos.filter(item => item.fecha && item.fecha >= fechaDesde);
    }
    if (fechaHasta) {
        datos = datos.filter(item => item.fecha && item.fecha <= fechaHasta);
    }
    if (tipoPago) {
        datos = datos.filter(item => item.tipo_pago === tipoPago);
    }
    if (estado) {
        datos = datos.filter(item => item.estado === estado);
    }

    if (datos.length === 0) {
        $("#tabla-recaudaciones").html("<tr><td colspan='8'>NO HAY REGISTROS CON LOS FILTROS APLICADOS</td></tr>");
        return;
    }

    datos.forEach((item, index) => {
        let estadoBadge = '';
        switch(item.estado) {
            case 'PENDIENTE':
                estadoBadge = '<span class="badge bg-warning text-dark">PENDIENTE</span>';
                break;
            case 'DEPOSITADO':
                estadoBadge = '<span class="badge bg-success">DEPOSITADO</span>';
                break;
            case 'ANULADO':
                estadoBadge = '<span class="badge bg-danger">ANULADO</span>';
                break;
        }

        let tipoBadge = '';
        switch(item.tipo_pago) {
            case 'EFECTIVO':
                tipoBadge = '<span class="badge bg-success">EFECTIVO</span>';
                break;
            case 'TRANSFERENCIA':
                tipoBadge = '<span class="badge bg-info">TRANSFERENCIA</span>';
                break;
            case 'CHEQUE':
                tipoBadge = '<span class="badge bg-primary">CHEQUE</span>';
                break;
            default:
                tipoBadge = '<span class="badge bg-secondary">OTRO</span>';
        }
        
        let operaciones = '';
        if (item.estado === 'PENDIENTE') {
            operaciones = `
                <button class="btn btn-sm btn-outline-success" onclick="marcarDepositado(${item.id_recaudacion})" title="Marcar como Depositado">
                    <i class="bi bi-check-circle"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="anularRecaudacion(${item.id_recaudacion})" title="Anular">
                    <i class="bi bi-x-circle"></i>
                </button>
            `;
        }
        
        let fila = `
            <tr>
                <td>${index + 1}</td>
                <td>${formatearFechaRec(item.fecha)}</td>
                <td>${item.caja || '-'}</td>
                <td>${tipoBadge}</td>
                <td class="text-end"><strong>${formatearNumeroRec(item.monto)}</strong></td>
                <td>${item.referencia || '-'}</td>
                <td>${estadoBadge}</td>
                <td>
                    <div class="btn-group" role="group">
                        ${operaciones}
                    </div>
                </td>
            </tr>
        `;
        $("#tabla-recaudaciones").append(fila);
    });
}

function cargarAperturasActivas(selector) {
    let data = ejecutarAjax("controladores/recaudaciones.php", "leer_aperturas_activas=1");
    $(selector).html('<option value="0">Seleccionar apertura de caja</option>');
    
    if (data !== "0") {
        try {
            let aperturas = JSON.parse(data);
            aperturas.forEach(apertura => {
                let fechaAp = formatearFechaRec(apertura.fecha_apertura);
                $(selector).append(`<option value="${apertura.id_apertura_cierre}">${apertura.caja} - ${fechaAp} (${apertura.usuario})</option>`);
            });
        } catch(e) {
            console.error("Error parseando aperturas:", e);
        }
    }
}

function cargarInfoCaja() {
    let idApertura = $("#id_apertura_rec").val();
    
    if (idApertura == 0) {
        $("#info-caja-section").hide();
        $("#disponible_caja").val("0.00");
        return;
    }
    
    let data = ejecutarAjax("controladores/recaudaciones.php", "obtener_total_efectivo=" + idApertura);
    
    try {
        let info = JSON.parse(data);
        if (info.error) {
            Swal.fire('Error', info.error, 'error');
            return;
        }
        
        let totalEfectivo = parseFloat(info.total_efectivo) || 0;
        let totalRecaudado = parseFloat(info.total_recaudado) || 0;
        let disponible = parseFloat(info.disponible) || 0;
        
        $("#info-caja-texto").html(`
            Total cobrado en efectivo: <strong>${formatearNumeroRec(totalEfectivo)} Gs.</strong><br>
            Ya recaudado: <strong>${formatearNumeroRec(totalRecaudado)} Gs.</strong><br>
            Disponible para recaudar: <strong>${formatearNumeroRec(disponible)} Gs.</strong>
        `);
        
        $("#disponible_caja").val(formatearNumeroRec(disponible));
        $("#info-caja-section").show();
        
        // Sugerir el monto disponible
        if (disponible > 0) {
            $("#monto_rec").val(disponible.toFixed(2));
        }
    } catch(e) {
        console.error("Error obteniendo info caja:", e);
    }
}

function guardarRecaudacion() {
    let recaudacion = {
        id_apertura_cierre: $("#id_apertura_rec").val(),
        fecha: $("#fecha_rec").val(),
        tipo_pago: $("#tipo_pago_rec").val(),
        monto: $("#monto_rec").val(),
        referencia: $("#referencia_rec").val(),
        estado: 'PENDIENTE'
    };
    
    // Validaciones
    if (recaudacion.id_apertura_cierre == 0) {
        Swal.fire('Error', 'Seleccione una apertura de caja', 'error');
        return;
    }
    
    if (!recaudacion.fecha) {
        Swal.fire('Error', 'Ingrese la fecha', 'error');
        return;
    }
    
    if (!recaudacion.monto || parseFloat(recaudacion.monto) <= 0) {
        Swal.fire('Error', 'Ingrese un monto válido', 'error');
        return;
    }
    
    let data = ejecutarAjax("controladores/recaudaciones.php", "guardar=" + JSON.stringify(recaudacion));
    
    if (data === '1') {
        Swal.fire('Éxito', 'Recaudación registrada correctamente', 'success').then(() => {
            mostrarListaRecaudacion();
        });
    } else {
        Swal.fire('Error', 'Error al guardar: ' + data, 'error');
    }
}

function marcarDepositado(id) {
    Swal.fire({
        title: '¿Confirmar depósito?',
        text: '¿Desea marcar esta recaudación como depositada?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, confirmar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let data = ejecutarAjax("controladores/recaudaciones.php", "marcar_depositado=" + id);
            if (data === '1') {
                Swal.fire('Éxito', 'Recaudación marcada como depositada', 'success');
                cargarTablaRecaudaciones();
            } else {
                Swal.fire('Error', 'Error al actualizar: ' + data, 'error');
            }
        }
    });
}

function anularRecaudacion(id) {
    Swal.fire({
        title: '¿Anular recaudación?',
        text: '¿Está seguro de anular esta recaudación?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, anular',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let data = ejecutarAjax("controladores/recaudaciones.php", "anular=" + id);
            if (data === '1') {
                Swal.fire('Anulada', 'La recaudación ha sido anulada', 'success');
                cargarTablaRecaudaciones();
            } else {
                Swal.fire('Error', 'Error al anular: ' + data, 'error');
            }
        }
    });
}

function limpiarFiltrosRecaudacion() {
    $("#filtro-fecha-desde-rec").val("");
    $("#filtro-fecha-hasta-rec").val("");
    $("#filtro-tipo-pago-rec").val("");
    $("#filtro-estado-rec").val("");
    cargarTablaRecaudaciones();
}

// Event listeners para filtros
$(document).on('change', '#filtro-fecha-desde-rec, #filtro-fecha-hasta-rec, #filtro-tipo-pago-rec, #filtro-estado-rec', function() {
    filtrarRecaudaciones();
});
