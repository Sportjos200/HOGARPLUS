<?php require_once __DIR__ . '/../../extend/permiso.php'; requerir_nivel(['PROPIETARIO', 'ENCARGADO']);
      include __DIR__ . '/../../extend/header.php';?>
<!--pagina principal-->
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content #e0f7fa cyan lighten-5">
          <center><span class="card-title">UNIDADES</span></center>
           <p>VALIDAR UNIDADES</p>
           
           <!-- Campo Unidad -->
           <div class="input-field">
              <input type="text" name="unidad" required autofocus title="DEBE DE CONTENER ENTRE 8 Y 15 CARACTERES, SOLO LETRAS" pattern="[A-Za-z]{8,15}" id="unidad" onblur="may(this.value, this.id)">
              <label for="unidad">Unidad:</label>
           </div>

           <!-- Campo Monto -->
           <div class="input-field">
              <input type="number" name="precio" id="precio" required placeholder="Monto">
              <label for="precio">Monto del alquiler:</label>
           </div>

           <div class="verificar"></div>
      </div>
    </div>
  </div>
</div>
<!--terminael body y footer-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>