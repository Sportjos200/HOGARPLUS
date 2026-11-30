<!-- jQuery primero (Ruta corregida hacia tu carpeta de JS) -->
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/jquery-3.2.1.min.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/jquery-3.2.1.min.js'); ?>"></script>

<!-- Materialize JS (Ruta corregida) -->
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/materialize.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/materialize.js'); ?>"></script>

<!-- SweetAlert2 JS desde CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.3.2/sweetalert2.js"></script>

<!-- Scripts propios con rutas corregidas -->
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/calcular.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/calcular.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/ejercicios.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/ejercicios.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/validacion.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/validacion.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/verificar_inquilino.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/verificar_inquilino.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/verificar_detalle.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/verificar_detalle.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/verificar.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/verificar.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/validar1.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/validar1.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/buscador.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/buscador.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/confirmar.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/confirmar.js'); ?>"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>/Vista/js/total_cobros.js?v=<?php echo filemtime(__DIR__ . '/../Vista/js/total_cobros.js'); ?>"></script>


<script>
    $('.button-collapse').sideNav();
</script>
</main>
</body>
</html>
