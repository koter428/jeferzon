let listaCobranzas = [];

function mostrarListaCobranzas() {
    let contenido = dameContenido("paginas/movimientos/ventas/cobranzas/listar.php");
    $("#contenido-principal").html(contenido);
    cargarCobranzas();
}

// Mostrar página de agregar cobranza
function mostrarAgregarCobranza() {
    let contenido = dameContenido("paginas/movimientos/ventas/cobranzas/agregar.php");
    $("#contenido-principal").html(contenido);
    // Inicializar con CONTADO por defecto
    $('#tipo_factura').val('CONTADO');
    cargarFacturasPendientes('CONTADO');
}

// Imprimir recibo de cobranza
function imprimirCobranza(id) {
    window.open("paginas/movimientos/ventas/cobranzas/imprimir.php?id=" + id, "_blank");
}

// Cargar lista de cobranzas
function cargarCobranzas() {
    $.post('controladores/cobranzas.php', { leer: 1 }, function(data) {
        var resultado = validarJSON(data);
        if (resultado !== '0' && resultado !== 0) {
            var html = '';
            $.each(resultado, function(key, value) {
                var estadoClass = value.estado === 'COBRADO' ? 'badge-success' : 'badge-danger';
                var accion = value.estado === 'COBRADO' ? 
                    '<button class="btn btn-sm btn-danger" onclick="anularCobranza(' + value.id_cobranza + ')">Anular</button> ' +
                    '<button class="btn btn-sm btn-info" onclick="imprimirCobranza(' + value.id_cobranza + ')">Imprimir</button>' :
                    '<button class="btn btn-sm btn-secondary disabled">Anulado</button>';
                
                html += '<tr>';
                html += '<td>' + value.id_cobranza + '</td>';
                html += '<td>' + formatearFecha(value.fecha) + '</td>';
                html += '<td>' + value.nro_factura + '</td>';
                html += '<td>' + value.cliente + '</td>';
                html += '<td>' + formatearMoneda(value.monto) + '</td>';
                html += '<td>' + value.tipo_pago + '</td>';
                html += '<td><span class="badge ' + estadoClass + '">' + value.estado + '</span></td>';
                html += '<td>' + accion + '</td>';
                html += '</tr>';
            });
            $('#tabla-cobranzas').html(html);
        } else {
            $('#tabla-cobranzas').html('<tr><td colspan="8" class="text-center text-muted">No hay cobranzas registradas</td></tr>');
        }
    });
}

// Cargar facturas pendientes de pago por tipo
function cargarFacturasPendientes(tipo) {
    tipo = tipo || 'CONTADO'; // default CONTADO

    if (tipo === 'CREDITO') {
        // Para tipo CREDITO, cargar cuotas pendientes de cuentas a recibir
        $.post('controladores/cobranzas.php', { leer_cuotas_pendientes: 1 }, function(data) {
            var resultado = validarJSON(data);
            var html = '<option value="">-- Seleccionar Cuota --</option>';
            if (resultado !== '0' && resultado !== 0) {
                $.each(resultado, function(key, value) {
                    html += '<option value="' + value.id_cuenta_recibir_detalle + '" data-pendiente="' + value.monto + '" data-total="' + value.monto + '" data-tipo="cuota" data-factura="' + value.id_factura_cabecera + '">';
                    html += 'Fact. ' + value.nro_factura + ' - Cuota ' + value.cuota_num + ' - ' + value.cliente + ' (Vence: ' + formatearFecha(value.fecha_vencimiento) + ' - Monto: ' + formatearMoneda(value.monto) + ')';
                    html += '</option>';
                });
            }
            $('#factura_pendiente').html(html);
        }).fail(function(xhr, status, error) {
            console.error('Error en la petición AJAX:', status, error);
        });
    } else {
        // Para tipo CONTADO, cargar facturas pendientes tradicionales
        $.post('controladores/cobranzas.php', { leer_facturas_pendientes: 1, tipo: tipo }, function(data) {
            var resultado = validarJSON(data);
            var html = '<option value="">-- Seleccionar Factura --</option>';
            if (resultado !== '0' && resultado !== 0) {
                $.each(resultado, function(key, value) {
                    html += '<option value="' + value.id_factura_cabecera + '" data-pendiente="' + value.pendiente + '" data-total="' + value.total_factura + '" data-tipo="factura">';
                    html += 'Fact. ' + value.nro_factura + ' - ' + value.cliente + ' (Pendiente: ' + formatearMoneda(value.pendiente) + ')';
                    html += '</option>';
                });
            }
            $('#factura_pendiente').html(html);
        }).fail(function(xhr, status, error) {
            console.error('Error en la petición AJAX:', status, error);
        });
    }
}

// Al seleccionar tipo de factura, cargar facturas pendientes
$(document).on('change', '#tipo_factura', function() {
    var tipo = $(this).val();
    if (tipo) {
        // Cambiar el texto del label según el tipo
        if (tipo === 'CREDITO') {
            $('#label-pendiente').text('Cuota Pendiente');
            $('#factura_pendiente').find('option:first').text('-- Seleccionar Cuota --');
        } else {
            $('#label-pendiente').text('Factura Pendiente');
            $('#factura_pendiente').find('option:first').text('-- Seleccionar Factura --');
        }

        cargarFacturasPendientes(tipo);
        // Limpiar selección anterior
        $('#factura_pendiente').val('');
        $('#alertaPendiente').hide();
    } else {
        $('#label-pendiente').text('Factura/Cuota Pendiente');
        $('#factura_pendiente').html('<option value="">-- Seleccionar --</option>');
        $('#alertaPendiente').hide();
    }
});

// Al seleccionar factura, mostrar pendiente y inicializar formas de pago
$(document).on('change', '#factura_pendiente', function() {
    var option = $(this).find(':selected');
    var pendiente = parseFloat(option.data('pendiente')) || 0;
    var total = parseFloat(option.data('total')) || 0;
    
    if (pendiente > 0) {
        $('#alertaPendiente').show();
        $('#pendiente_monto').text(formatearMoneda(pendiente));
        // Limpiar formas de pago anteriores
        $('#tbody-formas-pago').empty();
        // Actualizar totales para setear pendiente-restante
        actualizarTotales();
        // Agregar primera forma de pago con el monto pendiente
        agregarFormaPago();
    } else {
        $('#alertaPendiente').hide();
        $('#tbody-formas-pago').empty();
        actualizarTotales();
    }
});

// Agregar forma de pago
function agregarFormaPago() {
    var index = $('#tbody-formas-pago tr').length;
    var html = '<tr>';
    html += '<td>';
    html += '<select class="form-select tipo-pago" name="tipo_pago_' + index + '" required>';
    html += '<option value="">-- Seleccionar --</option>';
    html += '<option value="EFECTIVO">EFECTIVO</option>';
    html += '<option value="TRANSFERENCIA">TRANSFERENCIA</option>';
    html += '<option value="TARJETA">TARJETA</option>';
    html += '<option value="CHEQUE">CHEQUE</option>';
    html += '</select>';
    html += '</td>';
    html += '<td>';
    html += '<input type="text" class="form-control monto-pago" name="monto_' + index + '" placeholder="Monto a pagar" required>';
    html += '</td>';
    html += '<td>';
    html += '<input type="text" class="form-control referencia-pago" name="referencia_' + index + '" placeholder="N° de cheque, referencia, etc." style="display: none;">';
    html += '</td>';
    html += '<td>';
    html += '<select class="form-select tarjeta-tipo" name="tarjeta_tipo_' + index + '" style="display: none;">';
    html += '<option value="">-- Tipo --</option>';
    html += '<option value="DEBITO">Débito</option>';
    html += '<option value="CREDITO">Crédito</option>';
    html += '</select>';
    html += '</td>';
    html += '<td>';
    html += '<select class="form-select cheque-tipo" name="cheque_tipo_' + index + '" style="display: none;">';
    html += '<option value="">-- Tipo --</option>';
    html += '<option value="VISTA">A la vista</option>';
    html += '<option value="DIFERIDO">Diferido</option>';
    html += '</select>';
    html += '<input type="date" class="form-control cheque-vencimiento mt-1" name="cheque_vencimiento_' + index + '" style="display: none;">';
    html += '</td>';
    html += '<td>';
    html += '<button type="button" class="btn btn-sm btn-danger" onclick="quitarFormaPago(this);"><i class="bi bi-trash"></i></button>';
    html += '</td>';
    html += '</tr>';
    $('#tbody-formas-pago').append(html);
    actualizarTotales();
}

// Quitar forma de pago
function quitarFormaPago(btn) {
    $(btn).closest('tr').remove();
    actualizarTotales();
}

// Actualizar totales
function actualizarTotales() {
    var totalCobrado = 0;
    $('.monto-pago').each(function() {
        var monto = $(this).data('value') || 0;
        totalCobrado += monto;
    });
    
    var pendiente = parseFloat($('#pendiente_monto').text().replace(/[^\d]/g, '')) || 0;
    
    // Si excede, ajustar el último monto
    if (totalCobrado > pendiente) {
        var ultimoInput = $('.monto-pago').last();
        var exceso = totalCobrado - pendiente;
        var ultimoMonto = ultimoInput.data('value') || 0;
        var nuevoMonto = Math.max(0, ultimoMonto - exceso);
        ultimoInput.data('value', nuevoMonto);
        ultimoInput.val(nuevoMonto.toLocaleString('es-PY'));
        totalCobrado = pendiente;
    }
    
    var restante = pendiente - totalCobrado;
    
    $('#total-cobrado').text(formatearMoneda(totalCobrado));
    $('#pendiente-restante').text(formatearMoneda(restante));
    
    // Cambiar color si excede (ahora no debería, pero por si acaso)
    if (restante < 0) {
        $('#pendiente-restante').css('color', 'red');
    } else {
        $('#pendiente-restante').css('color', 'black');
    }
}

// Evento para quitar formato al hacer focus en monto-pago
$(document).on('focus', '.monto-pago', function() {
    var valor = $(this).data('value') || 0;
    $(this).val(valor);
});

// Evento para actualizar totales al cambiar montos
$(document).on('input', '.monto-pago', function() {
    // Limpiar y formatear el input
    var val = $(this).val().replace(/[^\d]/g, ''); // quitar no dígitos
    var num = parseInt(val) || 0;
    $(this).data('value', num);
    $(this).val(formatearNumero(num));
    actualizarTotales();
});

// Evento para formatear al perder focus
$(document).on('blur', '.monto-pago', function() {
    var valor = $(this).data('value') || 0;
    $(this).val(formatearNumero(valor));
});

// Evento para mostrar/ocultar referencia según tipo de pago
$(document).on('change', '.tipo-pago', function() {
    var tipo = $(this).val();
    var row = $(this).closest('tr');
    var referenciaInput = row.find('.referencia-pago');
    var tarjetaTipoSelect = row.find('.tarjeta-tipo');
    var chequeTipoSelect = row.find('.cheque-tipo');
    var chequeVencInput = row.find('.cheque-vencimiento');
    var montoInput = row.find('.monto-pago');
    if (tipo === 'EFECTIVO') {
        referenciaInput.hide().val('');
        tarjetaTipoSelect.hide().val('');
        chequeTipoSelect.hide().val('');
        chequeVencInput.hide().val('');
    } else if (tipo === 'TARJETA') {
        referenciaInput.show();
        tarjetaTipoSelect.show();
        chequeTipoSelect.hide().val('');
        chequeVencInput.hide().val('');
    } else if (tipo === 'CHEQUE') {
        referenciaInput.show();
        tarjetaTipoSelect.hide().val('');
        chequeTipoSelect.show();
        if (chequeTipoSelect.val() !== 'DIFERIDO') {
            chequeVencInput.hide().val('');
        }
    } else {
        referenciaInput.show();
        tarjetaTipoSelect.hide().val('');
        chequeTipoSelect.hide().val('');
        chequeVencInput.hide().val('');
    }
    // Auto-completar monto con el restante si está vacío
    if (tipo && (!montoInput.val() || parseInt(montoInput.data('value')) === 0)) {
        var restante = parseFloat($('#pendiente-restante').text().replace(/[^\d]/g, '')) || 0;
        if (restante > 0) {
            montoInput.data('value', restante);
            montoInput.val(restante.toLocaleString('es-PY'));
            actualizarTotales();
        }
    }
});

// Mostrar/ocultar fecha de vencimiento según tipo de cheque
$(document).on('change', '.cheque-tipo', function() {
    var tipoCheque = $(this).val();
    var row = $(this).closest('tr');
    var vencInput = row.find('.cheque-vencimiento');
    if (tipoCheque === 'DIFERIDO') {
        vencInput.show();
    } else {
        vencInput.hide().val('');
    }
});

// Mostrar modal de agregar cobranza (desde listar)
function mostrarModalAgregarCobranza() {
    $('#id_cobranza').val('');
    $('#formCobranza')[0].reset();
    $('#modalCobranzaLabel').text('Nueva Cobranza');
    $('#alertaPendiente').hide();
    
    // Obtener apertura activa
    $.post('controladores/cobranzas.php', { obtener_apertura_activa: 1 }, function(data) {
        var resultado = validarJSON(data);
        if (resultado === '0' || resultado === 0) {
            alert('No hay caja abierta. Por favor, abra una caja primero.');
            return;
        }
        $('#modalCobranza').modal('show');
    });
}

// Guardar cobranza desde página agregar
function guardarCobranzaDesdeAgregar() {
    var id_seleccionado = $('#factura_pendiente').val();
    var tipo_factura = $('#tipo_factura').val();
    var formas_pago = [];
    var errorValidacion = '';

    console.log('id_seleccionado:', id_seleccionado, 'tipo_factura:', tipo_factura);

    // Recolectar formas de pago
    $('#tbody-formas-pago tr').each(function(index) {
        var tipo_pago = $(this).find('.tipo-pago').val();
        var montoInput = $(this).find('.monto-pago');
        // Obtener monto desde data('value') o del valor visible del input
        var monto = montoInput.data('value') || parseInt(montoInput.val().replace(/[^\d]/g, '')) || 0;
        var referencia = $(this).find('.referencia-pago').val();
        var tarjeta_tipo = $(this).find('.tarjeta-tipo').val();
        var cheque_tipo = $(this).find('.cheque-tipo').val();
        var cheque_vencimiento = $(this).find('.cheque-vencimiento').val();

        console.log('Fila', index, '- tipo_pago:', tipo_pago, 'monto_input_val:', montoInput.val(), 'monto_data:', montoInput.data('value'), 'monto_final:', monto);

        if (tipo_pago === 'TARJETA') {
            if (!tarjeta_tipo) {
                errorValidacion = 'Seleccione el tipo de tarjeta (débito o crédito).';
                return false;
            }
        }
        if (tipo_pago === 'CHEQUE') {
            if (!cheque_tipo) {
                errorValidacion = 'Seleccione si el cheque es a la vista o diferido.';
                return false;
            }
            if (cheque_tipo === 'DIFERIDO' && !cheque_vencimiento) {
                errorValidacion = 'Ingrese la fecha de vencimiento del cheque diferido.';
                return false;
            }
        }

        if (tipo_pago && monto > 0) {
            formas_pago.push({
                tipo_pago: tipo_pago,
                monto: monto,
                referencia: referencia || null,
                tarjeta_tipo: tipo_pago === 'TARJETA' ? tarjeta_tipo : null,
                cheque_tipo: tipo_pago === 'CHEQUE' ? cheque_tipo : null,
                cheque_vencimiento: tipo_pago === 'CHEQUE' ? cheque_vencimiento : null
            });
        }
    });

    if (errorValidacion) {
        alert(errorValidacion);
        return;
    }

    if (!id_seleccionado) {
        alert('Seleccione una ' + (tipo_factura === 'CREDITO' ? 'cuota' : 'factura'));
        return;
    }
    if (formas_pago.length === 0) {
        alert('Ingrese al menos una forma de pago');
        return;
    }

    var totalCobrado = formas_pago.reduce((sum, forma) => sum + forma.monto, 0);
    var pendiente = parseFloat($('#pendiente_monto').text().replace(/[^\\d.-]/g, '')) || 0;
    console.log('totalCobrado:', totalCobrado, 'pendiente:', pendiente);

    // Obtener id_apertura_cierre
    $.post('controladores/cobranzas.php', { obtener_apertura_activa2: 1 }, function(data) {
        var resultado = validarJSON(data);
        console.log('apertura activa:', resultado);
        
        if (resultado === '0' || resultado === 0) {
            alert('No hay caja abierta.');
            return;
        }
        
        // resultado ya debería ser un objeto si es válido
        var id_apertura = resultado.id_apertura_cierre;
        console.log('id_apertura_cierre:', id_apertura);
        var payload;

        if (tipo_factura === 'CREDITO') {
            // Para cuotas, enviar id_cuota_detalle
            payload = {
                id_cuota_detalle: id_seleccionado,
                formas_pago: formas_pago,
                id_apertura_cierre: id_apertura
            };
        } else {
            // Para facturas, enviar id_factura
            payload = {
                id_factura: id_seleccionado,
                formas_pago: formas_pago,
                id_apertura_cierre: id_apertura
            };
        }

        console.log('Payload a enviar:', payload);

        $('#texto-boton').text('Guardando...');
        $('#texto-boton').prop('disabled', true);

        var endpoint = tipo_factura === 'CREDITO' ? { guardar_cuota: JSON.stringify(payload) } : { guardar: JSON.stringify(payload) };

        $.post('controladores/cobranzas.php', endpoint, function(response) {
            console.log('Respuesta del servidor:', response);
            if (response === '1') {
                alert('Cobranza registrada correctamente');
                mostrarListaCobranzas();
            } else {
                alert('Error al guardar cobranza: ' + response);
                $('#texto-boton').text('Guardar Cobranza');
                $('#texto-boton').prop('disabled', false);
            }
        });
    });
}

// Anular cobranza
function anularCobranza(id) {
    if (confirm('¿Desea anular esta cobranza?')) {
        $.post('controladores/cobranzas.php', { anular: id }, function(response) {
            if (response === '1') {
                alert('Cobranza anulada correctamente');
                cargarCobranzas();
                cargarFacturasPendientes();
            } else {
                alert('Error al anular cobranza');
            }
        });
    }
}

// Limpiar filtros
function limpiarFiltrosCobranzas() {
    $('#filtro-fecha-desde').val('');
    $('#filtro-fecha-hasta').val('');
    $('#filtro-cliente').val('');
    $('#filtro-estado').val('');
    cargarCobranzas();
}

// Funciones auxiliares
function validarJSON(data) {
    try {
        return JSON.parse(data);
    } catch (e) {
        return data;
    }
}

function formatearMoneda(monto) {
    return new Intl.NumberFormat('es-PY', {
        style: 'currency',
        currency: 'PYG'
    }).format(monto);
}

function formatearFecha(fecha) {
    var date = new Date(fecha);
    return date.toLocaleDateString('es-PY');
}
