<?php
require_once __DIR__ . '/../../conexion/db.php';
session_start();
$id_permiso = isset($_SESSION['usuario']['id_permiso']) ? $_SESSION['usuario']['id_permiso'] : 0;
$db = new DB();
$pdo = $db->conectar();
?>

<style>
  body{
    background: linear-gradient(180deg,#f8fafc 0%, #f4f6f9 60%);
    min-height:100vh;
  }

  .container-fluid{ padding:2.5rem 1.25rem; }

  .card-clean{
    background:linear-gradient(180deg,#ffffff 0%, #fbfdff 100%);
    border-radius:16px;
    border:1px solid rgba(2,6,23,0.04);
    box-shadow:0 10px 30px rgba(2,6,23,0.06);
  }

  /* CARD MÁS GRANDE */
  .card-big{
    max-width:1600px;
    margin:auto;
  }

  .card-body{ padding:1.5rem 2rem; }

  /* Inputs y selects */
  .filter-control{
    height:46px;
    border-radius:12px;
    border:1px solid rgba(2,6,23,0.06);
    background:#fff;
    padding:.5rem .75rem;
    transition: box-shadow .12s ease, border-color .12s ease;
    font-size:0.95rem;
  }
  .filter-control:focus{
    border-color:rgba(13,110,253,.65);
    box-shadow:0 10px 30px rgba(13,110,253,.06);
    outline:0;
  }

  /* Grid de filtros: automático y responsive */
  .filters-grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap:1rem 1.25rem;
    align-items:end;
    margin-top:0.5rem;
  }

  .filters-actions{ display:flex; gap:.75rem; align-items:center; justify-content:flex-end; }

  .btn-reset{
    background:transparent;
    border:1px solid rgba(2,6,23,0.06);
    color:#495057;
    padding:.45rem .9rem;
    border-radius:10px;
    font-size:.95rem;
  }

  .btn-primary{ padding:.5rem 1.25rem; border-radius:10px; }

  /* Footer fijo dentro del card para acciones */
  .card-footer-actions{
    display:flex;
    justify-content:flex-end;
    gap:.75rem;
    padding-top:1rem;
    border-top:1px solid rgba(2,6,23,0.03);
    margin-top:1.25rem;
  }

  @media (max-width:767.98px){
    .card-header-clean{ flex-direction:column; align-items:flex-start; gap:.5rem; }
    .filters-actions{ width:100%; }
    .filters-grid{ grid-template-columns: 1fr 1fr; }
  }
</style>

<div class="container-fluid py-4">
  <div class="card card-clean card-big shadow-sm">
    <div class="card-body p-4 p-md-5">

      <!-- HEADER -->
      <div class="card-header-clean mb-3">
        <div>
          <h5 class="mb-1 fw-bold">Informes - Referenciales</h5>
          <div class="subtitle">Configure los filtros y genere el informe de referenciales</div>
        </div>
        <div class="actions-group d-flex align-items-center">
          <button id="btn-reset-ref" type="button" class="btn-reset me-2">Restablecer</button>
        </div>
      </div>

      <!-- FILTROS -->
      <form id="form-informe-ref">
        <div class="filters-grid">
          <div>
            <label class="form-label fw-semibold">Tipo de Referencial</label>
            <select id="ref_tipo" name="ref_tipo" class="form-control filter-control">
              <!-- Opciones se cargan dinámicamente por JavaScript -->
            </select>
          </div>
        </div>

        <!-- Contenedor para filtros dinámicos -->
        <div id="filtros-container" class="filters-grid mt-3">
          <!-- Los filtros se cargan aquí dinámicamente -->
        </div>

        <div class="card-footer-actions">
          <button id="btn-generar-ref" type="button" class="btn btn-primary">Generar informe</button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- Modal container -->
<div id="modal-container"></div></content>
<!-- <parameter name="filePath">c:\xampp\htdocs\jeferzon\paginas\informe\listar_referenciales.php -->