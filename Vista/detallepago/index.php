<!--llama a la cabecera-->
<?php include "../../extend/header.php";?>
<!--pagina principal-->
<div class="row">
  <div class="col s12">
    <div class="card">
      <div class="card-content #e0f7fa cyan lighten-5">
          <center><span class="card-title">DETALLE DE COBRO</span></center>
           <p>VERIFICAR DETALLE DE COBRO</p>
           <div class="input-field">
              <input type="text" name="detalle" required autofocus title="SOLO NUMEROS" pattern="[0-9]{1,10}" id="detalle">
              <label for="detalle">N° de detalle de cobro:</label>
            </div>
           <div class="verificar_detalle"></div>
      </div>
    </div>
  </div>
</div>
<!--terminael body y footer-->
<?php include __DIR__ . '/../../extend/scripts.php'; ?>
