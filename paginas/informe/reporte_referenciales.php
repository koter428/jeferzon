<?php
require_once __DIR__ . '/../../conexion/db.php';

// Parámetros recibidos por GET
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';

$db = new DB();
$pdo = $db->conectar();

try{
    $sql = '';
    $params = [];
    $headers = [];
    $title = '';

    switch($tipo){
        case 'tipo_ajuste':
            $sql = "SELECT id_tipo_ajuste as ID, descripcion as 'Descripción', estado as Estado FROM tipo_ajuste WHERE 1=1";
            $title = 'Tipo de Ajuste';
            $headers = ['ID', 'Descripción', 'Estado'];
            if(isset($_GET['filtro_descripcion']) && $_GET['filtro_descripcion'] !== ''){
                $sql .= " AND descripcion LIKE :descripcion";
                $params['descripcion'] = '%' . $_GET['filtro_descripcion'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'sucursal':
            $sql = "SELECT id_sucursal as ID, nombre as Nombre, estado as Estado, fecha_creacion as 'Fecha Creación' FROM sucursales WHERE 1=1";
            $title = 'Sucursal';
            $headers = ['ID', 'Nombre', 'Estado', 'Fecha Creación'];
            if(isset($_GET['filtro_nombre']) && $_GET['filtro_nombre'] !== ''){
                $sql .= " AND nombre LIKE :nombre";
                $params['nombre'] = '%' . $_GET['filtro_nombre'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'proveedor':
            $sql = "SELECT id_proveedor as ID, nombre_proveedor as 'Nombre Proveedor', ruc as RUC, direccion as Dirección, telefono as Teléfono, estado as Estado FROM proveedor WHERE 1=1";
            $title = 'Proveedor';
            $headers = ['ID', 'Nombre Proveedor', 'RUC', 'Dirección', 'Teléfono', 'Estado'];
            if(isset($_GET['filtro_nombre_proveedor']) && $_GET['filtro_nombre_proveedor'] !== ''){
                $sql .= " AND nombre_proveedor LIKE :nombre";
                $params['nombre'] = '%' . $_GET['filtro_nombre_proveedor'] . '%';
            }
            if(isset($_GET['filtro_ruc']) && $_GET['filtro_ruc'] !== ''){
                $sql .= " AND ruc LIKE :ruc";
                $params['ruc'] = '%' . $_GET['filtro_ruc'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'equipo':
            $sql = "SELECT e.id_equipo as ID, e.descripcion as Descripción, e.estado as Estado, m.descripcion as Marca, mo.descripcion as Modelo FROM equipo e LEFT JOIN marca m ON e.id_marca = m.id_marca LEFT JOIN modelo mo ON e.id_modelo = mo.id_modelo WHERE 1=1";
            $title = 'Equipo';
            $headers = ['ID', 'Descripción', 'Estado', 'Marca', 'Modelo'];
            if(isset($_GET['filtro_descripcion']) && $_GET['filtro_descripcion'] !== ''){
                $sql .= " AND e.descripcion LIKE :descripcion";
                $params['descripcion'] = '%' . $_GET['filtro_descripcion'] . '%';
            }
            if(isset($_GET['filtro_marca']) && $_GET['filtro_marca'] !== ''){
                $sql .= " AND m.descripcion LIKE :marca";
                $params['marca'] = '%' . $_GET['filtro_marca'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND e.estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'cliente':
            $sql = "SELECT c.id_cliente as ID, p.nombre as Nombre, p.apellido as Apellido, p.direccion as Dirección, p.cedula_ruc as 'Cédula/RUC', p.telefono as Teléfono, c.estado as Estado FROM cliente c JOIN persona p ON c.id_persona = p.id_persona WHERE 1=1";
            $title = 'Cliente';
            $headers = ['ID', 'Nombre', 'Apellido', 'Dirección', 'Cédula/RUC', 'Teléfono', 'Estado'];
            if(isset($_GET['filtro_nombre']) && $_GET['filtro_nombre'] !== ''){
                $sql .= " AND p.nombre LIKE :nombre";
                $params['nombre'] = '%' . $_GET['filtro_nombre'] . '%';
            }
            if(isset($_GET['filtro_apellido']) && $_GET['filtro_apellido'] !== ''){
                $sql .= " AND p.apellido LIKE :apellido";
                $params['apellido'] = '%' . $_GET['filtro_apellido'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND c.estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'cliente_equipo':
            $sql = "SELECT ce.id_cliente_equipo as ID, CONCAT(p.nombre, ' ', p.apellido) as Cliente, e.descripcion as Equipo, ce.imei as IMEI, ce.tipo_pass as 'Tipo Pass', ce.pass as Pass, ce.estado as Estado FROM cliente_equipo ce JOIN cliente c ON ce.id_cliente = c.id_cliente JOIN persona p ON c.id_persona = p.id_persona JOIN equipo e ON ce.id_equipo = e.id_equipo WHERE 1=1";
            $title = 'Cliente / Equipo';
            $headers = ['ID', 'Cliente', 'Equipo', 'IMEI', 'Tipo Pass', 'Pass', 'Estado'];
            if(isset($_GET['filtro_imei']) && $_GET['filtro_imei'] !== ''){
                $sql .= " AND ce.imei LIKE :imei";
                $params['imei'] = '%' . $_GET['filtro_imei'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND ce.estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'empleado':
            $sql = "SELECT e.id_empleado as ID, p.nombre as Nombre, p.apellido as Apellido, e.fecha_ingreso as 'Fecha Ingreso', e.fecha_salida as 'Fecha Salida', e.antiguedad as Antigüedad, e.salario as Salario, e.estado as Estado FROM empleado e JOIN persona p ON e.id_persona = p.id_persona WHERE 1=1";
            $title = 'Empleado';
            $headers = ['ID', 'Nombre', 'Apellido', 'Fecha Ingreso', 'Fecha Salida', 'Antigüedad', 'Salario', 'Estado'];
            if(isset($_GET['filtro_nombre']) && $_GET['filtro_nombre'] !== ''){
                $sql .= " AND p.nombre LIKE :nombre";
                $params['nombre'] = '%' . $_GET['filtro_nombre'] . '%';
            }
            if(isset($_GET['filtro_apellido']) && $_GET['filtro_apellido'] !== ''){
                $sql .= " AND p.apellido LIKE :apellido";
                $params['apellido'] = '%' . $_GET['filtro_apellido'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND e.estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'banco':
            $sql = "SELECT id_banco as ID, nombre as Nombre, codigo as Código, estado as Estado, fecha_creacion as 'Fecha Creación' FROM bancos WHERE 1=1";
            $title = 'Banco';
            $headers = ['ID', 'Nombre', 'Código', 'Estado', 'Fecha Creación'];
            if(isset($_GET['filtro_nombre']) && $_GET['filtro_nombre'] !== ''){
                $sql .= " AND nombre LIKE :nombre";
                $params['nombre'] = '%' . $_GET['filtro_nombre'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'caja':
            $sql = "SELECT c.id_caja as ID, c.descripcion as Descripción, s.nombre as Sucursal, c.estado as Estado FROM caja c LEFT JOIN sucursales s ON c.id_sucursal = s.id_sucursal WHERE 1=1";
            $title = 'Caja';
            $headers = ['ID', 'Descripción', 'Sucursal', 'Estado'];
            if(isset($_GET['filtro_descripcion']) && $_GET['filtro_descripcion'] !== ''){
                $sql .= " AND c.descripcion LIKE :descripcion";
                $params['descripcion'] = '%' . $_GET['filtro_descripcion'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND c.estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'articulo':
            $sql = "SELECT a.id_articulo as ID, a.descripcion as Descripción, m.descripcion as Marca, mo.descripcion as Modelo, c.nombre as Categoría, u.nombre as Unidad, a.precio_compra as 'Precio Compra', a.precio_venta as 'Precio Venta', a.estado as Estado FROM articulo a LEFT JOIN marca m ON a.id_marca = m.id_marca LEFT JOIN modelo mo ON a.id_modelo = mo.id_modelo LEFT JOIN categoria c ON a.id_categoria = c.id_categoria LEFT JOIN unidad u ON a.id_unidad = u.id_unidad WHERE 1=1";
            $title = 'Artículo';
            $headers = ['ID', 'Descripción', 'Marca', 'Modelo', 'Categoría', 'Unidad', 'Precio Compra', 'Precio Venta', 'Estado'];
            if(isset($_GET['filtro_descripcion']) && $_GET['filtro_descripcion'] !== ''){
                $sql .= " AND a.descripcion LIKE :descripcion";
                $params['descripcion'] = '%' . $_GET['filtro_descripcion'] . '%';
            }
            if(isset($_GET['filtro_marca']) && $_GET['filtro_marca'] !== ''){
                $sql .= " AND m.descripcion LIKE :marca";
                $params['marca'] = '%' . $_GET['filtro_marca'] . '%';
            }
            if(isset($_GET['filtro_categoria']) && $_GET['filtro_categoria'] !== ''){
                $sql .= " AND c.nombre LIKE :categoria";
                $params['categoria'] = '%' . $_GET['filtro_categoria'] . '%';
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND a.estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        case 'timbrado':
            $sql = "SELECT id_timbrado as ID, nro_timbrado as 'Nro Timbrado', nro_sucursal as 'Nro Sucursal', nro_expedicion as 'Nro Expedición', nro_inicio as 'Nro Inicio', nro_fin as 'Nro Fin', nro_actual as 'Nro Actual', fecha_emision as 'Fecha Emisión', fecha_vencimiento as 'Fecha Vencimiento', estado as Estado, tipo as Tipo FROM timbrado WHERE 1=1";
            $title = 'Timbrado';
            $headers = ['ID', 'Nro Timbrado', 'Nro Sucursal', 'Nro Expedición', 'Nro Inicio', 'Nro Fin', 'Nro Actual', 'Fecha Emisión', 'Fecha Vencimiento', 'Estado', 'Tipo'];
            if(isset($_GET['filtro_nro_timbrado']) && $_GET['filtro_nro_timbrado'] !== ''){
                $sql .= " AND nro_timbrado LIKE :nro_timbrado";
                $params['nro_timbrado'] = '%' . $_GET['filtro_nro_timbrado'] . '%';
            }
            if(isset($_GET['filtro_tipo']) && $_GET['filtro_tipo'] !== ''){
                $sql .= " AND tipo = :tipo";
                $params['tipo'] = $_GET['filtro_tipo'];
            }
            if(isset($_GET['filtro_estado']) && $_GET['filtro_estado'] !== ''){
                $sql .= " AND estado = :estado";
                $params['estado'] = $_GET['filtro_estado'];
            }
            break;
        default:
            echo "<p>Tipo de referencial no válido.</p>";
            exit;
    }

    $sql .= " ORDER BY 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $e){
    $res = [];
}

?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Informe de <?php echo htmlspecialchars($title); ?></title>
<style>
  body{margin:0;padding:20px;background:#f6f8fb;font-family:Inter,Arial,sans-serif}
  .report-wrap{max-width:1200px;margin:18px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 20px rgba(20,30,50,.06)}
  .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
  .title{font-size:18px;font-weight:600}
  .filters{color:#556;font-size:13px}
  .btn{background:#0d6efd;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}
  table{width:100%;border-collapse:collapse;margin-top:12px}
  th,td{padding:10px;border:1px solid #e9eef6;text-align:left}
  th{background:#f8f9fa;font-weight:600}
  tr:nth-child(even){background:#f8f9fa}
  .no-data{text-align:center;padding:40px;color:#666}
</style>
</head>
<body>
<div class="report-wrap">
  <div class="toolbar">
    <div>
      <div class="title">Informe de <?php echo htmlspecialchars($title); ?></div>
      <div class="filters">Filtros aplicados: <?php
        $filtrosAplicados = [];
        foreach($_GET as $key => $value){
          if($key !== 'tipo' && $value !== ''){
            $filtrosAplicados[] = htmlspecialchars($key) . ': ' . htmlspecialchars($value);
          }
        }
        echo implode(', ', $filtrosAplicados);
      ?></div>
    </div>
    <button class="btn" onclick="window.print()">Imprimir</button>
  </div>

  <?php if(empty($res)): ?>
    <div class="no-data">No se encontraron registros para los filtros aplicados.</div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <?php foreach($headers as $header): ?>
            <th><?php echo htmlspecialchars($header); ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach($res as $row): ?>
          <tr>
            <?php foreach($headers as $header): ?>
              <td><?php echo htmlspecialchars($row[$header] ?? ''); ?></td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body>
</html>