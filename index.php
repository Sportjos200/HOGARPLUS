<?php @session_start();
if (isset($_SESSION['nick'])) {
    header('location:inicio/');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="./Vista/css/materialize.min.css">
    <link rel="stylesheet" href="./Vista/css/estilos.css?v=<?php echo filemtime(__DIR__ . '/Vista/css/estilos.css'); ?>">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>HOGARPLUS</title>

</head>
<body class="grey lighten-2">
    <main>
        <div class="row">
            <div class="input-field col s12 center">
                <img src="./Vista/img/logoUAC.jpg" width="500" class="circle">
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col s12">
                    <div class="card z-depth-5">
                        <div class="card-content">
                            <span class="card-title"><center>HOGARPLUS - Inicio de sesion</center></span>
                            <form action="./login/index.php" method="post" autocomplete="off">
                                <div class="input-field">
                                    <i class="material-icons prefix">perm_identity</i>
                                    <input type="text" name="usuario" id="usuario" required pattern="[A-Za-z0-9]{8,15}" autofocus onblur="may(this.value, this.id)">
                                    <label for="usuario">Usuario</label>
                                </div>
                                <div class="input-field">
                                    <i class="material-icons prefix">vpn_key</i>
                                    <input type="password" name="contra" id="contra" required pattern="[A-Za-z0-9]{8,15}">
                                    <label for="contra">Contraseña</label>
                                </div>
                                <div class="input-field center">
                                    <button type="submit" class="btn waves-effect waves-light">Acceder</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script src="./Vista/js/jquery-3.2.1.min.js"></script>
    <script src="./Vista/js/materialize.min.js"></script>
    <script>
        // Conversion a mayusculas (misma funcion que en Vista/js/validacion.js)
        function may(obj, id) {
            document.getElementById(id).value = obj.toUpperCase();
        }
    </script>
</body>
</html>