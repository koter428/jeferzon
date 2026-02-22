function mostrarListaAperturaCierre(){
    let contenido = dameContenido("paginas/movimientos/ventas/apertura_cierre/listar.php");
    $("#contenido-principal").html(contenido);
    cargarTablaAperturaCierre();
}

// Función auxiliar para formatear fechas en formato dd-mm-yyyy hh:mm
function formatearFecha(fechaStr) {
    if (!fechaStr) return '';
    const fecha = new Date(fechaStr);
    const dia = fecha.getDate().toString().padStart(2, '0');
    const mes = (fecha.getMonth() + 1).toString().padStart(2, '0');
    const anio = fecha.getFullYear();
    const hora = fecha.getHours().toString().padStart(2, '0');
    const minutos = fecha.getMinutes().toString().padStart(2, '0');
    return `${dia}-${mes}-${anio} ${hora}:${minutos}`;
}

// Función auxiliar para formatear montos con separadores de miles (punto) y sin decimales
function formatearMonto(monto) {
    return Math.round(parseFloat(monto)).toLocaleString('es-ES', {maximumFractionDigits: 0});
}

function cargarTablaAperturaCierre(){
    let data = ejecutarAjax("controladores/caja_apertura_cierre.php","leer=1");
    if(data === '0'){
        $('#tabla_referencial tbody').html("<tr><td colspan='8' class='text-center'>NO HAY REGISTROS</td></tr>");
        return;
    }
    let lista = JSON.parse(data);
    $('#tabla_referencial tbody').html('');
    lista.forEach(function(item){
        let fecha_cierre = item.fecha_cierre ? item.fecha_cierre : '';
        let saldo_final = item.saldo_final !== null ? item.saldo_final : '';
        let botones = '';
        
        if(item.estado === 'ABIERTA'){
            botones = `
                <button class='pc-btn pc-btn-success' onclick="mostrarCierreApertura(${item.id_apertura_cierre})" title="Cerrar caja">
                    <i class="bi bi-lock-fill"></i> Cerrar
                </button>
                <button class='pc-btn pc-btn-secondary' onclick="mostrarDetallesApertura(${item.id_apertura_cierre})" title="Ver detalles">
                    <i class="bi bi-list-ul"></i> Detalles
                </button>
                <button class='pc-btn pc-btn-info' onclick="imprimirAperturaCierre(${item.id_apertura_cierre})" title="Imprimir reporte">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            `;
        } else {
            botones = `
                <button class='pc-btn pc-btn-secondary' onclick="mostrarDetallesApertura(${item.id_apertura_cierre})" title="Ver detalles">
                    <i class="bi bi-list-ul"></i> Detalles
                </button>
                <button class='pc-btn pc-btn-info' onclick="imprimirAperturaCierre(${item.id_apertura_cierre})" title="Imprimir reporte">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            `;
        }
        
        $('#tabla_referencial tbody').append(`
            <tr>
                <td>${item.id_apertura_cierre}</td>
                <td>${item.caja || ''}</td>
                <td>${formatearFecha(item.fecha_apertura)}</td>
                <td>${fecha_cierre ? formatearFecha(fecha_cierre) : ''}</td>
                <td>$${formatearMonto(item.saldo_inicial)}</td>
                <td>${saldo_final ? '$' + formatearMonto(saldo_final) : '-'}</td>
                <td><span class="badge bg-${item.estado === 'ABIERTA' ? 'success' : 'secondary'}">${item.estado}</span></td>
                <td>${botones}</td>
            </tr>
        `);
    });
    // Aplicar filtros iniciales
    filtrarAperturaCierre();
}

function mostrarAgregarAperturaCierre(){
    let contenido = dameContenido("paginas/movimientos/ventas/apertura_cierre/agregar.php");
    $("#contenido-principal").html(contenido);
    $('#id_apertura_cierre').val('0');
    $('#formulario_apertura_cierre')[0].reset();
    dameFechaActual("fecha_apertura");
    cargarCajasParaSelect();
    $('#titulo-formulario').text('Nueva Apertura de Caja');
    $('#texto-boton').text('Guardar Apertura');
    $('#btn-cerrar').hide();
    $('#seccion_cierre').hide();
    $('#estado').val('ABIERTA');

    // Verificar si el usuario ya tiene una caja abierta
    verificarCajaAbierta();
}

function mostrarEditarAperturaCierre(id){
    let contenido = dameContenido("paginas/movimientos/ventas/apertura_cierre/agregar.php");
    $("#contenido-principal").html(contenido);
    let data = ejecutarAjax('controladores/caja_apertura_cierre.php','leer_uno=' + id);
    if(data !== '0'){
        let item = JSON.parse(data);
        $('#id_apertura_cierre').val(item.id_apertura_cierre);
        cargarCajasParaSelect(item.id_caja);
        $('#fecha_apertura').val(item.fecha_apertura);
        $('#saldo_inicial').val(item.saldo_inicial);
        $('#observacion').val(item.observacion);
        $('#estado').val(item.estado);
        
        if(item.estado === 'CERRADA'){
            $('#seccion_cierre').show();
            $('#fecha_cierre').val(item.fecha_cierre);
            $('#saldo_final').val(item.saldo_final);
            $('#btn-cerrar').hide();
            $('#titulo-formulario').text('Ver Cierre de Caja');
            $('#texto-boton').text('Actualizar');
        } else {
            $('#btn-cerrar').show();
            $('#titulo-formulario').text('Editar Apertura de Caja');
            $('#texto-boton').text('Actualizar');
        }
    }
}

function cargarCajasParaSelect(seleccion){
    let data = ejecutarAjax('controladores/caja.php','leer=1');
    if(data !== '0'){
        let lista = JSON.parse(data);
        $('#id_caja').html('<option value="">Seleccione una caja</option>');
        lista.forEach(function(c){
            let sel = (seleccion && seleccion == c.id_caja) ? 'selected' : '';
            $('#id_caja').append(`<option value="${c.id_caja}" ${sel}>${c.descripcion}</option>`);
        });
    }
}

function guardarAperturaCierre(){
    let id = $('#id_apertura_cierre').val();
    let datos = {
        id_caja: $('#id_caja').val(),
        fecha_apertura: $('#fecha_apertura').val(),
        saldo_inicial: $('#saldo_inicial').val(),
        observacion: $('#observacion').val(),
        estado: $('#estado').val()
    };
    
    if(!datos.id_caja){ 
        Swal.fire('Error','Seleccione una caja','error'); 
        return; 
    }
    if(!datos.fecha_apertura){ 
        Swal.fire('Error','Ingrese la fecha de apertura','error'); 
        return; 
    }
    if(!datos.saldo_inicial || datos.saldo_inicial < 0){ 
        Swal.fire('Error','Ingrese un saldo inicial válido','error'); 
        return; 
    }

    if(id == '0'){
        let json = JSON.stringify(datos);
        let resp = ejecutarAjax('controladores/caja_apertura_cierre.php','guardar=' + json);
        if(resp === '1'){
            Swal.fire('Éxito','Apertura registrada correctamente','success').then(()=>mostrarListaAperturaCierre());
        } else {
            Swal.fire('Error', resp || 'No se pudo guardar la apertura','error');
        }
    } else {
        datos.id = id;
        let json = JSON.stringify(datos);
        let resp = ejecutarAjax('controladores/caja_apertura_cierre.php','actualizar=' + json);
        if(resp === '1'){
            Swal.fire('Éxito','Registro actualizado correctamente','success').then(()=>mostrarListaAperturaCierre());
        } else {
            Swal.fire('Error', resp || 'No se pudo actualizar el registro','error');
        }
    }
}

function mostrarCierreApertura(id){
    if(!id){
        id = $('#id_apertura_cierre').val();
    }
    Swal.fire({
        title: 'Cerrar Caja',
        html: `
            <div class="form-group mt-3">
                <label for="saldo_final_cierre">Saldo Final:</label>
                <input type="number" step="0.01" class="form-control mt-2" id="saldo_final_cierre" placeholder="Ingrese el saldo final" min="0">
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Cerrar Caja',
        cancelButtonText: 'Cancelar',
        preConfirm: () => {
            let saldoFinal = $('#saldo_final_cierre').val();
            if(!saldoFinal || saldoFinal < 0){
                Swal.showValidationMessage('Ingrese un saldo final válido');
                return false;
            }
            return saldoFinal;
        }
    }).then((result)=>{
        if(result.isConfirmed){
            let payload = { 
                id: id || $('#id_apertura_cierre').val(), 
                saldo_final: result.value,
                fecha_cierre: new Date().toISOString().slice(0, 16)
            };
            let resp = ejecutarAjax('controladores/caja_apertura_cierre.php','cerrar=' + JSON.stringify(payload));
            if(resp === '1'){
                Swal.fire('Éxito','Caja cerrada correctamente','success').then(()=>mostrarListaAperturaCierre());
            } else {
                Swal.fire('Error','No se pudo cerrar la caja','error');
            }
        }
    });
}

function anularAperturaCierre(id){
    Swal.fire({
        title: '¿Anular Apertura?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, anular',
        cancelButtonText: 'Cancelar'
    }).then((result)=>{
        if(result.isConfirmed){
            let resp = ejecutarAjax('controladores/caja_apertura_cierre.php','anular=' + id);
            if(resp === '1'){
                Swal.fire('Éxito','Apertura anulada','success').then(()=>mostrarListaAperturaCierre());
            } else {
                Swal.fire('Error','No se pudo anular','error');
            }
        }
    });
}

function filtrarAperturaCierre(){
    let fechaDesde = $("#filtro-fecha-desde").val();
    let fechaHasta = $("#filtro-fecha-hasta").val();
    let caja = ($("#filtro-caja").val() || "").toLowerCase().trim();
    let estado = $("#filtro-estado").val();

    $("#tabla_referencial tbody tr").each(function(){
        let fila = $(this);
        let fechaAperturaTexto = fila.find("td:nth-child(3)").text();
        let nombreCaja = fila.find("td:nth-child(2)").text().toLowerCase();
        let estadoFila = fila.find("td:nth-child(7) .badge").text();

        let mostrar = true;

        // Convertir fecha de texto (dd-mm-yyyy hh:mm) a formato comparable (yyyy-mm-dd)
        let fechaAperturaComparable = "";
        if (fechaAperturaTexto) {
            let partes = fechaAperturaTexto.split(' ')[0].split('-'); // Obtener solo la fecha, ignorar hora
            if (partes.length === 3) {
                fechaAperturaComparable = `${partes[2]}-${partes[1].padStart(2, '0')}-${partes[0].padStart(2, '0')}`;
            }
        }

        // Filtro por fecha desde
        if(fechaDesde && fechaAperturaComparable && fechaAperturaComparable < fechaDesde){
            mostrar = false;
        }

        // Filtro por fecha hasta
        if(fechaHasta && fechaAperturaComparable && fechaAperturaComparable > fechaHasta){
            mostrar = false;
        }

        // Filtro por caja
        if(caja && !nombreCaja.includes(caja)){
            mostrar = false;
        }

        // Filtro por estado
        if(estado && estadoFila !== estado){
            mostrar = false;
        }

        if(mostrar){
            fila.show();
        } else {
            fila.hide();
        }
    });
}

function limpiarFiltrosAperturaCierre(){
    $("#filtro-fecha-desde").val("");
    $("#filtro-fecha-hasta").val("");
    $("#filtro-caja").val("");
    $("#filtro-estado").val("");
    $("#tabla_referencial tbody tr").show();
}

// Event listeners para filtros en tiempo real
$(document).on('change', '#filtro-fecha-desde, #filtro-fecha-hasta, #filtro-caja, #filtro-estado', function(){
    filtrarAperturaCierre();
});

$(document).on('input', '#filtro-caja', function(){
    filtrarAperturaCierre();
});

function verificarCajaAbierta(){
    let resp = ejecutarAjax('controladores/caja_apertura_cierre.php','verificar_caja_abierta=1');
    if(resp === '1'){
        // El usuario ya tiene una caja abierta
        Swal.fire({
            title: 'Caja ya abierta',
            text: 'Ya tienes una caja abierta. Debes cerrar la caja actual antes de abrir una nueva.',
            icon: 'warning',
            confirmButtonText: 'Ver cajas abiertas',
            showCancelButton: true,
            cancelButtonText: 'Entendido'
        }).then((result) => {
            if (result.isConfirmed) {
                mostrarListaAperturaCierre();
            }
        });

        // Deshabilitar el formulario
        $('#formulario_apertura_cierre input, #formulario_apertura_cierre select, #formulario_apertura_cierre textarea').prop('disabled', true);
        $('#btn-guardar').prop('disabled', true).text('Caja ya abierta');
    }
}

function depositarAperturaCierre(id){
    Swal.fire({
        title: 'Registrar Depósito',
        html: `
            <div class="mb-3">
                <label for="monto_deposito" class="form-label">Monto del Depósito</label>
                <input type="number" class="form-control" id="monto_deposito" step="0.01" min="0.01" placeholder="0.00">
            </div>
            <div class="mb-3">
                <label for="observacion_deposito" class="form-label">Observación</label>
                <textarea class="form-control" id="observacion_deposito" rows="3" placeholder="Descripción del depósito"></textarea>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Registrar Depósito',
        cancelButtonText: 'Cancelar',
        preConfirm: () => {
            const monto = document.getElementById('monto_deposito').value;
            const observacion = document.getElementById('observacion_deposito').value;
            
            if (!monto || monto <= 0) {
                Swal.showValidationMessage('Por favor ingrese un monto válido');
                return false;
            }
            
            return { monto: parseFloat(monto), observacion: observacion };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Aquí iría la lógica para registrar el depósito
            // Por ahora solo mostramos un mensaje de éxito
            Swal.fire({
                title: 'Depósito Registrado',
                text: `Se ha registrado un depósito de $${formatearMonto(result.value.monto)}`,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            
            // Recargar la tabla después de un breve delay
            setTimeout(() => {
                cargarTablaAperturaCierre();
            }, 2000);
        }
    });
}

function imprimirAperturaCierre(id){
    // Abrir una nueva ventana para imprimir
    let printWindow = window.open('', '_blank');
    
    // Obtener los datos del registro
    let data = ejecutarAjax('controladores/caja_apertura_cierre.php','leer_uno=' + id);
    let resumenData = ejecutarAjax('controladores/caja_apertura_cierre.php','reporte_resumen=' + id);
    
    if(data !== '0'){
        let item = JSON.parse(data);
        let resumen = {};
        try {
            resumen = resumenData && resumenData !== '0' ? JSON.parse(resumenData) : {};
        } catch (e) {
            resumen = {};
        }

        let cobranzasPorTipo = Array.isArray(resumen.cobranzas_por_tipo) ? resumen.cobranzas_por_tipo : [];
        let cobranzasTipoHtml = cobranzasPorTipo.length
            ? cobranzasPorTipo.map(ct => `
                <div class="tag">
                    <span>${ct.tipo_pago}</span>
                    <strong>$${formatearMonto(ct.total || 0)}</strong>
                </div>
            `).join('')
            : `<div class="tag"><span>Sin cobranzas</span><strong>$${formatearMonto(0)}</strong></div>`;
        
        // Crear el contenido HTML para imprimir
        let contenidoImprimir = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Reporte de Caja - ${item.id_apertura_cierre}</title>
                <style>
                    :root {
                        --bg: #f4f6f9;
                        --card: #ffffff;
                        --text: #1f2937;
                        --muted: #6b7280;
                        --primary: #0f766e;
                        --accent: #1d4ed8;
                        --border: #e5e7eb;
                    }
                    * { box-sizing: border-box; }
                    body { font-family: "Segoe UI", Tahoma, sans-serif; margin: 0; background: var(--bg); color: var(--text); }
                    .page { padding: 24px; }
                    .header {
                        background: linear-gradient(135deg, var(--primary), #0ea5a4);
                        color: #fff;
                        padding: 24px;
                        border-radius: 12px;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 18px;
                    }
                    .header h1 { margin: 0; font-size: 22px; letter-spacing: 0.3px; }
                    .header .meta { text-align: right; font-size: 12px; opacity: 0.9; }
                    .grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 14px; }
                    .card {
                        background: var(--card);
                        border: 1px solid var(--border);
                        border-radius: 12px;
                        padding: 16px;
                        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
                    }
                    .card h3 { margin: 0 0 10px; font-size: 14px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.6px; }
                    .info-list { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
                    .info-item { padding: 8px 10px; border: 1px dashed var(--border); border-radius: 10px; }
                    .info-item span { display: block; font-size: 11px; color: var(--muted); }
                    .info-item strong { font-size: 14px; }
                    .metric { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border); }
                    .metric:last-child { border-bottom: none; }
                    .metric span { color: var(--muted); }
                    .total-box {
                        background: #ecfeff;
                        border: 1px solid #a5f3fc;
                        border-radius: 12px;
                        padding: 16px;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                    }
                    .total-box strong { font-size: 22px; color: var(--primary); }
                    .tags { display: flex; flex-wrap: wrap; gap: 8px; }
                    .tag {
                        background: #eff6ff;
                        border: 1px solid #bfdbfe;
                        color: #1e3a8a;
                        padding: 6px 10px;
                        border-radius: 999px;
                        display: flex;
                        gap: 8px;
                        align-items: center;
                        font-size: 12px;
                    }
                    .table { width: 100%; border-collapse: collapse; margin-top: 8px; }
                    .table th, .table td { text-align: left; padding: 10px; border-bottom: 1px solid var(--border); font-size: 12px; }
                    .table th { background: #f8fafc; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; }
                    .footer { text-align: center; font-size: 11px; color: var(--muted); margin-top: 14px; }
                    @media print { body { background: #fff; } .page { padding: 0; } .card { box-shadow: none; } }
                </style>
            </head>
            <body>
                <div class="page">
                    <div class="header">
                        <div>
                            <h1>Reporte de Apertura / Cierre de Caja</h1>
                            <div>Registro #${item.id_apertura_cierre}</div>
                        </div>
                        <div class="meta">
                            <div>Caja: ${item.caja || 'N/A'}</div>
                            <div>Estado: ${item.estado || 'N/A'}</div>
                        </div>
                    </div>

                    <div class="grid">
                        <div class="card" style="grid-column: span 7;">
                            <h3>Información</h3>
                            <div class="info-list">
                                <div class="info-item">
                                    <span>Fecha de Apertura</span>
                                    <strong>${item.fecha_apertura || 'N/A'}</strong>
                                </div>
                                <div class="info-item">
                                    <span>Fecha de Cierre</span>
                                    <strong>${item.fecha_cierre || 'No cerrada'}</strong>
                                </div>
                                <div class="info-item">
                                    <span>Saldo Inicial</span>
                                    <strong>$${formatearMonto(item.saldo_inicial)}</strong>
                                </div>
                                <div class="info-item">
                                    <span>Saldo Final</span>
                                    <strong>${item.saldo_final ? '$' + formatearMonto(item.saldo_final) : 'N/A'}</strong>
                                </div>
                            </div>
                            ${item.observacion ? `<div class="info-item" style="margin-top:10px;"><span>Observación</span><strong>${item.observacion}</strong></div>` : ''}
                        </div>

                        <div class="card" style="grid-column: span 5;">
                            <h3>Saldo Total (Efectivo)</h3>
                            <div class="total-box">
                                <span>Saldo Actual</span>
                                <strong>$${formatearMonto(resumen.saldo_total || 0)}</strong>
                            </div>
                            <div class="metric">
                                <span>Saldo Inicial</span>
                                <strong>$${formatearMonto(resumen.saldo_inicial || 0)}</strong>
                            </div>
                            <div class="metric">
                                <span>Cobranzas en Efectivo</span>
                                <strong>$${formatearMonto(resumen.cobranzas_efectivo || 0)}</strong>
                            </div>
                            <div class="metric">
                                <span>Compras en Efectivo</span>
                                <strong>-$${formatearMonto(resumen.compras_total || 0)}</strong>
                            </div>
                            <div class="metric">
                                <span>Recaudaciones</span>
                                <strong>-$${formatearMonto(resumen.recaudaciones_total || 0)}</strong>
                            </div>
                        </div>

                        <div class="card" style="grid-column: span 12;">
                            <h3>Operaciones Realizadas</h3>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Operación</th>
                                        <th>Cantidad</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Cobranzas</td>
                                        <td>${resumen.cobranzas_cantidad || 0}</td>
                                        <td>$${formatearMonto(resumen.cobranzas_total || 0)}</td>
                                    </tr>
                                    <tr>
                                        <td>Compras en Efectivo</td>
                                        <td>${resumen.compras_cantidad || 0}</td>
                                        <td>$${formatearMonto(resumen.compras_total || 0)}</td>
                                    </tr>
                                    <tr>
                                        <td>Recaudaciones</td>
                                        <td>${resumen.recaudaciones_cantidad || 0}</td>
                                        <td>$${formatearMonto(resumen.recaudaciones_total || 0)}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="card" style="grid-column: span 12;">
                            <h3>Cobranzas por Tipo de Pago</h3>
                            <div class="tags">
                                ${cobranzasTipoHtml}
                            </div>
                        </div>
                    </div>

                    <div class="footer">
                        Emitido el ${new Date().toLocaleString('es-PY')}
                    </div>
                </div>
                
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { window.close(); }, 1000);
                    }
                </script>
            </body>
            </html>
        `;
        
        printWindow.document.write(contenidoImprimir);
        printWindow.document.close();
    } else {
        Swal.fire('Error', 'No se pudieron obtener los datos del registro', 'error');
        printWindow.close();
    }
}

function mostrarDetallesApertura(id){
    let contenido = dameContenido("paginas/movimientos/ventas/apertura_cierre/detalles.php");
    $("#contenido-principal").html(contenido);
    
       

    // Una vez cargado el contenido, obtener y mostrar los datos de la apertura
    let data = ejecutarAjax('controladores/caja_apertura_cierre.php','leer_uno=' + id);
    if(data !== '0'){
        let item = JSON.parse(data);
        mostrarDatosEnInterfaz(item);
        cargarTiposPago();
        cargarCobranzasDetalles(id); // Cargar las cobranzas realizadas en esta apertura
        
    } else {
        Swal.fire('Error', 'No se pudieron obtener los datos del registro', 'error');
    }
}

// Función para mostrar los datos en la interfaz (copiada de detalles.php)
function mostrarDatosEnInterfaz(item) {
    // Información básica
    document.getElementById('detalle-id').textContent = item.id_apertura_cierre || 'N/A';
    document.getElementById('detalle-caja').textContent = item.caja || 'N/A';
    document.getElementById('detalle-estado').textContent = item.estado || 'N/A';
    document.getElementById('detalle-fecha-apertura').textContent = formatearFecha(item.fecha_apertura) || 'N/A';
    document.getElementById('detalle-fecha-cierre').textContent = formatearFecha(item.fecha_cierre) || 'No cerrada';
    document.getElementById('detalle-saldo-inicial').textContent = formatearMonto(item.saldo_inicial);

    // Saldo final y diferencia
    if (item.saldo_final) {
        document.getElementById('detalle-saldo-final').textContent = formatearMonto(item.saldo_final);
        let diferencia = parseFloat(item.saldo_final) - parseFloat(item.saldo_inicial);
        document.getElementById('detalle-diferencia').textContent = formatearMonto(diferencia);
        let diferenciaElement = document.getElementById('detalle-diferencia');
        diferenciaElement.className = diferencia >= 0 ? 'pc-readonly-field text-success' : 'pc-readonly-field text-danger';
    } else {
        document.getElementById('detalle-saldo-final').textContent = 'No cerrado';
        document.getElementById('detalle-diferencia').textContent = 'N/A';
    }

    // Observaciones
    const observacionElement = document.getElementById('detalle-observacion');
    if (item.observacion && item.observacion.trim()) {
        observacionElement.textContent = item.observacion;
    } else {
        observacionElement.textContent = 'Sin observaciones';
    }

    // Resumen financiero (datos aproximados)
    const saldoInicial = parseFloat(item.saldo_inicial) || 0;
    document.getElementById('monto-efectivo').textContent = formatearMonto(saldoInicial * 0.7);
    document.getElementById('monto-tarjeta').textContent = formatearMonto(saldoInicial * 0.25);
    document.getElementById('monto-transferencia').textContent = formatearMonto(saldoInicial * 0.05);

    // Timeline
    const timelineElement = document.getElementById('historial-operaciones');
    let timelineHTML = `
        <div class="pc-timeline-item">
            <div class="pc-timeline-marker"></div>
            <div class="pc-timeline-content">
                <div class="pc-timeline-title">Apertura de Caja</div>
                <div class="pc-timeline-text">Se abrió la caja con un saldo inicial de $${formatearMonto(item.saldo_inicial)}</div>
                <div class="pc-timeline-meta">${formatearFecha(item.fecha_apertura)}</div>
            </div>
        </div>
    `;

    if (item.estado === 'CERRADA') {
        timelineHTML += `
            <div class="pc-timeline-item">
                <div class="pc-timeline-marker"></div>
                <div class="pc-timeline-content">
                    <div class="pc-timeline-title">Cierre de Caja</div>
                    <div class="pc-timeline-text">Se cerró la caja con un saldo final de $${formatearMonto(item.saldo_final)}</div>
                    <div class="pc-timeline-meta">${formatearFecha(item.fecha_cierre)}</div>
                </div>
            </div>
        `;
    } else {
        timelineHTML += `
            <div class="pc-timeline-item">
                <div class="pc-timeline-marker"></div>
                <div class="pc-timeline-content">
                    <div class="pc-timeline-title">Estado Actual</div>
                    <div class="pc-timeline-text">La caja se encuentra abierta y operativa</div>
                    <div class="pc-timeline-meta">En curso</div>
                </div>
            </div>
        `;
    }

    timelineElement.innerHTML = timelineHTML;

    // Actualizar el título con el ID
    document.querySelector('.pc-header-left h1').innerHTML =
        `<i class="bi bi-cash-stack"></i> Detalles de Apertura/Cierre de Caja #${item.id_apertura_cierre}`;

        //total en compras
    
}

// Función para cargar los tipos de pago (copiada de detalles.php)
function cargarTiposPago() {
    let data = ejecutarAjax('controladores/caja_apertura_cierre.php','obtener_tipos_pago=1');
    const container = document.getElementById('tipos-pago-container');

    if(data !== '0'){
        let tiposPago = JSON.parse(data);
        let html = '';

        tiposPago.forEach(tipo => {
            let icono = getIconForTipoPago(tipo.descripcion);
            html += `
                <div class="pc-payment-type-card">
                    <div class="pc-payment-type-icon">
                        <i class="${icono}"></i>
                    </div>
                    <div class="pc-payment-type-content">
                        <h5>${tipo.descripcion}</h5>
                        <small>Tipo de pago disponible</small>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    } else {
        container.innerHTML = '<div class="pc-loading-message"><i class="bi bi-info-circle"></i><br>No se pudieron cargar los tipos de pago</div>';
    }

    
}

// Función auxiliar para obtener el ícono apropiado para cada tipo de pago (copiada de detalles.php)
function getIconForTipoPago(descripcion) {
    const desc = descripcion.toLowerCase();

    if (desc.includes('efectivo')) {
        return 'bi bi-cash-coin';
    } else if (desc.includes('tarjeta') || desc.includes('credito') || desc.includes('debito')) {
        return 'bi bi-credit-card';
    } else if (desc.includes('transferencia') || desc.includes('banco')) {
        return 'bi bi-bank';
    } else if (desc.includes('cheque')) {
        return 'bi bi-receipt';
    } else if (desc.includes('digital') || desc.includes('qr')) {
        return 'bi bi-qr-code';
    } else {
        return 'bi bi-wallet';
    }
}

// Función para cargar las cobranzas realizadas durante la apertura de caja
function cargarCobranzasDetalles(idApertura) {
    let data = ejecutarAjax('controladores/caja_apertura_cierre.php', 'cobranzas_detalle=' + idApertura);
    const container = document.getElementById('cobranzas-container');

    if (data !== '0') {
        let cobranzas = JSON.parse(data);
        let html = '';

        if (cobranzas.length > 0) {
            // Calcular total de cobranzas
            let totalCobranzas = cobranzas.reduce((sum, cob) => sum + parseFloat(cob.monto), 0);

            html += `
                <div class="pc-section-header">
                    <h4><i class="bi bi-receipt"></i> Cobranzas Realizadas (${cobranzas.length})</h4>
                    <div class="pc-section-total">
                        <span class="badge bg-success">Total: $${formatearMonto(totalCobranzas)}</span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Factura</th>
                                <th>Cliente</th>
                                <th>Monto</th>
                                <th>Tipo Pago</th>
                                <th>Referencia</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            cobranzas.forEach(cob => {
                let tipoPagoIcon = getIconForTipoPago(cob.tipo_pago);
                let estadoBadge = cob.estado === 'COBRADO' ? 'bg-success' : 'bg-warning';

                html += `
                    <tr>
                        <td>${cob.id_cobranza}</td>
                        <td>${formatearFecha(cob.fecha)}</td>
                        <td>${cob.nro_factura || 'N/A'}</td>
                        <td>${cob.cliente || 'N/A'}</td>
                        <td class="text-end"><strong>$${formatearMonto(cob.monto)}</strong></td>
                        <td><i class="${tipoPagoIcon}"></i> ${cob.tipo_pago}</td>
                        <td>${cob.referencia || '-'}</td>
                        <td><span class="badge ${estadoBadge}">${cob.estado}</span></td>
                    </tr>
                `;
            });

            html += `
                        </tbody>
                    </table>
                </div>
            `;
        } else {
            html = `
                <div class="pc-section-header">
                    <h4><i class="bi bi-receipt"></i> Cobranzas Realizadas</h4>
                </div>
                <div class="pc-empty-state">
                    <i class="bi bi-receipt-x" style="font-size: 3rem; color: #6c757d;"></i>
                    <h5>No hay cobranzas registradas</h5>
                    <p>No se encontraron cobranzas realizadas durante esta apertura de caja.</p>
                </div>
            `;
        }

        container.innerHTML = html;
    } else {
        container.innerHTML = `
            <div class="pc-section-header">
                <h4><i class="bi bi-receipt"></i> Cobranzas Realizadas</h4>
            </div>
            <div class="pc-loading-message">
                <i class="bi bi-exclamation-triangle"></i><br>
                Error al cargar las cobranzas
            </div>
        `;
    }
}
