<?php
 if (session_status() == PHP_SESSION_NONE) {
    session_start();
 }
$id_permiso = isset($_SESSION['usuario']['id_permiso']) ? $_SESSION['usuario']['id_permiso'] : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CYBERFIX | Inicio</title>
  <!-- Favicon -->
  <link rel="shortcut icon" href="./img/svg/logo.svg" type="image/x-icon">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <!-- Custom styles -->
  <link rel="stylesheet" href="./css/style.min.css">
  <link rel="stylesheet" href="./css/style.css">
</head>

<body>
  <div class="layer"></div>
<!-- ! Body -->
<a class="skip-link sr-only" href="#skip-target">Skip to content</a>
<div class="page-flex">
  <!-- ! Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-start">
        <div class="sidebar-head">
            <a href="/" class="logo-wrapper" title="Home">
                <span class="sr-only">Home</span>
                <!-- <span class="icon logo" aria-hidden="true"></span> -->
                <div class="logo-text" style="text-align: center;">
                    <span class="logo-title">CYBERFIX</span>
                    <?php
                    $usuario = isset($_SESSION['usuario']['usuario']) ? $_SESSION['usuario']['usuario'] : 'Usuario';
                    ?>
                    <span class="logo-subtitle"><?php echo $usuario; ?></span>
                </div>

            </a>
            <button class="sidebar-toggle transparent-btn" title="Menu" type="button">
                <span class="sr-only">Toggle menu</span>
                <span class="icon menu-toggle" aria-hidden="true"></span>
            </button>
        </div>
        <div class="sidebar-body">
            <ul class="sidebar-body-menu">
                <li>
                    <a class="active" href="index.php"><span class="icon home" aria-hidden="true"></span>Inicio</a>
                </li>
                <?php if ($id_permiso == 1) { ?>
                <li>
                    <a class="show-cat-btn" href="#">
                        <span class="icon folder" aria-hidden="true"></span>Referenciales
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Referenciales</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="#" onclick="mostrarListaTipoAjuste(); return false;">Tipo de Ajuste</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaSucursal(); return false;">Sucursal</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaProveedor(); return false;">Proveedor</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaEquipo(); return false;">Equipo</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaCliente(); return false;">Cliente</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaClienteEquipo(); return false;">Cliente / Equipo</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaEmpleado(); return false;">Empleado</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaBanco(); return false;">Banco</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaCaja(); return false;">Caja</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaArticulo(); return false;">Artículo</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaTimbrado(); return false;">Timbrado</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaUsuario(); return false;">Usuarios</a>
                        </li>
                    </ul>
                </li>
                <?php } ?>
                 <?php
                if (in_array($id_permiso, [1,2,7])) {
                    ?>
                <li>
                    <a class="show-cat-btn" href="#">
                        <span class="icon document" aria-hidden="true"></span>Compras
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Compras</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="#" onclick="mostrarListaPedidoCompra(); return false;">Pedidos Compras</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaPresupuestoCompra(); return false;">Presupuestos de Compra</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaOrdenCompra(); return false;">Orden de Compras</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaCompra(); return false;">Factura Compras</a>
                        </li>
                        <!-- <li>
                            <a href="#">Factura Compras</a>
                        </li> -->
                        <li>
                            <a href="#" onclick="mostrarListaRemisionCompra(); return false;">Nota de Remisión</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaNotaCompra(); return false;">Registrar Nota de Crédito / Débito</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaAjusteStock(); return false;">Ajustes de Stock</a>
                        </li>
                    </ul>
                </li>
                <?php
                }
                ?>
                <?php
                if (in_array($id_permiso, [1,4,6])) {
                    ?>
                <li>
                    <a class="show-cat-btn" href="#">
                        <span class="icon folder" aria-hidden="true"></span>Servicios
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Servicios</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="#" onclick="mostrarListaRecepcion(); return false;">Recepción de Equipos</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaDiagnostico(); return false;">Diagnostico de los Equipos</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaPresupuesto(); return false;">Presupuesto</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaOrdenServicio(); return false;">Orden de Servicios</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaInsumosUtilizado(); return false;">Insumos Utilizados</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaServicioTerminado(); return false;">Servicios Terminados / Entregas</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaReclamo(); return false;">Reclamos</a>
                        </li>
                    </ul>
                </li>
                <?php
                }
                ?>
                <?php
                if (in_array($id_permiso, [1,3,5])) {
                    ?>
                <li>
                    <a class="show-cat-btn" href="#">
                        <span class="icon image" aria-hidden="true"></span>Ventas
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Ventas</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="#" onclick="mostrarListaAperturaCierre(); return false;">Apertura / Cierre</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaArqueo(); return false;">Arqueo de Caja</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaRecaudacion(); return false;">Recaudaciones a Depositar</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaPedidoCliente(); return false;">Pedidos de Cliente</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaFacturaVenta(); return false;">Facturas de Venta</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaCobranzas(); return false;">Cobranzas</a>
                        </li>
                        <li>
                            <a href="#" onclick="mostrarListaNotaVenta(); return false;">Nota de Crédito / Débito</a>
                        </li>
                        
                    </ul>
                </li>
                <?php
                }
                ?>
                <!-- <li>
                    <a class="show-cat-btn" href="#">
                        <span class="icon paper" aria-hidden="true"></span>Pages
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Open list</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="pages.html">All pages</a>
                        </li>
                        <li>
                            <a href="new-page.html">Add new page</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="comments.html">
                        <span class="icon message" aria-hidden="true"></span>
                        Comments
                    </a>
                    <span class="msg-counter">7</span>
                </li> -->
            </ul>
            <?php
                if (in_array($id_permiso, [1,6,7,5])) {
                    ?>
            <span class="system-menu__title">Informes</span>
            <ul class="sidebar-body-menu">
                <!-- <li>
                    <a href="appearance.html"><span class="icon edit" aria-hidden="true"></span>Informes</a>
                </li> -->
                <li>
                    <a class="show-cat-btn" href="#">
                        <span class="icon category" aria-hidden="true"></span>Informes
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Informes</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                     
                <?php
                if (in_array($id_permiso, [1])) {
                    ?>
                        <li>
                            <a href="#" onclick="mostrarInformesReferenciales(); return false;">Referenciales</a>
                        </li>
                         <?php
                }
                ?>
                         
                
                      <li>
                        <a href="#" onclick="mostrarInformes(); return false;">Movimientos</a>
                      </li>
                      
                   
                    </ul>
                </li>
                   <?php
                }
                ?>
                <li>
                    <a href="./img/avatar/EJEMPLO AYUDA.pdf" target="_blank"><span class="icon document" aria-hidden="true"></span>Manual de Usuario</a>
                </li>
                <!-- <li>
                    <a class="show-cat-btn" href="#">
                        <span class="icon user-3" aria-hidden="true"></span>Users
                        <span class="category__btn transparent-btn" title="Open list">
                            <span class="sr-only">Open list</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="users-01.html">Users-01</a>
                        </li>
                        <li>
                            <a href="users-02.html">Users-02</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#"><span class="icon setting" aria-hidden="true"></span>Settings</a>
                </li> -->
            </ul> 
        </div>
    </div>
    <!-- <div class="sidebar-footer">
        <a href="#" class="sidebar-user">
            <span class="sidebar-user-img">
                <picture><source srcset="./img/avatar/avatar-illustrated-01.webp" type="image/webp"><img src="./img/avatar/avatar-illustrated-01.png" alt="User name"></picture>
            </span>
            <div class="sidebar-user-info">
                <span class="sidebar-user__title">Nafisa Sh.</span>
                <span class="sidebar-user__subtitle">Support manager</span>
            </div>
        </a>
    </div> -->
</aside>
  <div class="main-wrapper">
    <!-- ! Main nav -->
    <nav class="main-nav--bg">
  <div class="container main-nav">
    <div class="main-nav-start">
      <!-- <div class="search-wrapper">
        <i data-feather="search" aria-hidden="true"></i>
        <input type="text" placeholder="Enter keywords ..." required>
      </div> -->
    </div>
    <div class="main-nav-end">
      <button class="sidebar-toggle transparent-btn" title="Menu" type="button">
        <span class="sr-only">Toggle menu</span>
        <span class="icon menu-toggle--gray" aria-hidden="true"></span>
      </button>
      <!-- <div class="lang-switcher-wrapper">
        <button class="lang-switcher transparent-btn" type="button">
          EN
          <i data-feather="chevron-down" aria-hidden="true"></i>
        </button>
        <ul class="lang-menu dropdown">
          <li><a href="#">English</a></li>
          <li><a href="#">French</a></li>
          <li><a href="#">Uzbek</a></li>
        </ul>
      </div> -->
      <button class="theme-switcher gray-circle-btn" type="button" title="Switch theme">
        <span class="sr-only">Switch theme</span>
        <i class="sun-icon" data-feather="sun" aria-hidden="true"></i>
        <i class="moon-icon" data-feather="moon" aria-hidden="true"></i>
      </button>
      <!-- <div class="notification-wrapper">
        <button class="gray-circle-btn dropdown-btn" title="To messages" type="button">
          <span class="sr-only">To messages</span>
          <span class="icon notification active" aria-hidden="true"></span>
        </button>
        <ul class="users-item-dropdown notification-dropdown dropdown">
          <li>
            <a href="#">
              <div class="notification-dropdown-icon info">
                <i data-feather="check"></i>
              </div>
              <div class="notification-dropdown-text">
                <span class="notification-dropdown__title">System just updated</span>
                <span class="notification-dropdown__subtitle">The system has been successfully upgraded. Read more
                  here.</span>
              </div>
            </a>
          </li>
          <li>
            <a href="#">
              <div class="notification-dropdown-icon danger">
                <i data-feather="info" aria-hidden="true"></i>
              </div>
              <div class="notification-dropdown-text">
                <span class="notification-dropdown__title">The cache is full!</span>
                <span class="notification-dropdown__subtitle">Unnecessary caches take up a lot of memory space and
                  interfere ...</span>
              </div>
            </a>
          </li>
          <li>
            <a href="#">
              <div class="notification-dropdown-icon info">
                <i data-feather="check" aria-hidden="true"></i>
              </div>
              <div class="notification-dropdown-text">
                <span class="notification-dropdown__title">New Subscriber here!</span>
                <span class="notification-dropdown__subtitle">A new subscriber has subscribed.</span>
              </div>
            </a>
          </li>
          <li>
            <a class="link-to-page" href="#">Go to Notifications page</a>
          </li>
        </ul>
      </div> -->
      <div class="nav-user-wrapper">
        <button href="#" class="nav-user-btn dropdown-btn" title="My profile" type="button">
          <span class="sr-only">My profile</span>
          <span class="nav-user-img">
            <picture><source srcset="./img/avatar/avatar-illustrated-02.webp" type="image/webp"><img src="./img/avatar/avatar-illustrated-02.png" alt="User name"></picture>
          </span>
        </button>
        <ul class="users-item-dropdown nav-user-dropdown dropdown">
          <!-- <li><a href="#">
              <i data-feather="user" aria-hidden="true"></i>
              <span>Profile</span>
            </a></li> -->
          <!-- <li><a href="#">
              <i data-feather="settings" aria-hidden="true"></i>
              <span>Account settings</span>
            </a></li> -->
          <li><a class="danger" href="controladores/cerrarSesion.php">
              <i data-feather="log-out" aria-hidden="true"></i>
              <span>Cerrar sesion</span>
            </a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>
    <!-- ! Main -->
    <main class="main users chart-page" id="skip-target">
      <div class="container-fluid vh-100 d-flex align-items-center justify-content-center" id="contenido-principal">
        <!-- Dashboard -->
        <div class="text-center" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
          <h1 style="font-size: 10rem; font-weight: bold; background: linear-gradient(to right, #007bff, #0056b3); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 1rem;">CYBERFIX</h1>
          <h2 style="font-size: 3.5rem; color: #333; text-align: center;">Bienvenido, admin!</h2>
        </div>
        <!-- End Dashboard -->
      </div>
    </main>
    <!-- ! Footer -->
    <footer class="footer">
  <div class="container footer--flex">
    <div class="footer-start">
      <p>2026 © CYBERFIX - Todos los derechos reservados</p>
    </div>
    <!-- <ul class="footer-end">
      <li><a href="#">About</a></li>
      <li><a href="#">Support</a></li>
      <li><a href="#">Puchase</a></li>
    </ul> -->
  </div>
</footer>
  </div>
</div>
<!-- Chart library -->
<script src="./plugins/chart.min.js"></script>
<!-- Icons library -->
<script src="plugins/feather.min.js"></script>
<!-- Custom scripts -->
<script src="js/script.js"></script>
<script src="vistas/jquery-3.7.1.min.js"></script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="vistas/util.js"></script>
<script src="vistas/informe_compra.js"></script>
<script src="vistas/pedido_compra.js"></script>
<script src="vistas/presupuesto_compra.js"></script>
<script src="vistas/orden_compra.js"></script>
<script src="vistas/compra.js"></script>
<script src="vistas/remision_compra.js"></script>
<script src="vistas/nota_compra.js"></script>
<script src="vistas/ajuste_stock.js"></script>
<script src="vistas/recepcion.js"></script>
<script src="vistas/diagnostico.js"></script>
<script src="vistas/presupuesto.js"></script>
<script src="vistas/orden_servicio.js"></script>
<script src="vistas/insumos_utilizado.js"></script>
<script src="vistas/servicio_terminado.js"></script>
<script src="vistas/reclamo.js"></script>
<script src="vistas/tipo_ajuste.js"></script>
<script src="vistas/sucursal.js"></script>
<script src="vistas/proveedor.js"></script>
<script src="vistas/equipo.js"></script>
<script src="vistas/cliente.js"></script>
<script src="vistas/cliente_equipo.js"></script>
<script src="vistas/empleado.js"></script>
<script src="vistas/banco.js"></script>
<script src="vistas/caja.js"></script>
<script src="vistas/caja_apertura_cierre.js"></script>
<script src="vistas/articulo.js"></script>
<script src="vistas/pedido_cliente.js"></script>
<script src="vistas/timbrado.js"></script>
<script src="vistas/usuario.js"></script>
<script src="vistas/factura_venta.js"></script>
<script src="vistas/cobranzas.js"></script>
<script src="vistas/nota_venta.js"></script>
<script src="vistas/recaudaciones.js"></script>
<script src="vistas/arqueo_caja.js"></script>
</body> 

</html>