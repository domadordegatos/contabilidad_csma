<?php require_once "../home/navbar.php";
require_once "../../model/conexion.php";
$conexion = conexion();
require_once "../../model/libraries/lib.php";

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cr. Responsables</title>
</head>

<body onload="consulta_tabla()">

    <div class="contenedor p-3 d-flex">
        <div class="separador1 w-50">
            <div class="row col-sm-12">
                <h4>Creación de Respondables</h4>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <label for="nombre">Nombres</label>
                    <input type="text" id="nombre" class="form-control">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <label for="apellido">Apellidos</label>
                    <input type="text" id="apellido" class="form-control">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <label for="celular">Cedula</label>
                    <input type="number" id="celular" class="form-control">
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-sm-12">
                    <button class="btn btn-info btn-block btn-lg btn-sm" onclick="agregar_padre()">Agregar</button>
                </div>
            </div>
            <hr>
            <div class="row">

                <div class="col-sm-3">
                    <div class="row">
                        <div class="col-sm-12"><label for="">Nombre</label></div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <input type="text" id="buscador" name="buscador" class="form-control form-control-sm"
                                placeholder="Nombres... Apellidos...">
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <label for="resultados_estudiantes">Resultados</label>

                    <select name="resultados_datos_padre_phidias" id="resultados_datos_padre_phidias"
                        class="form-control form-control-sm">
                        <option value="A" selected>Resultados...</option>

                    </select>
                </div>
                <div class="col-sm-3">
                    <label># PHIDIAS</label>
                    <input type="text" id="code_phidias" name="code_phidias" class="form-control form-control-sm"
                        placeholder="1234">
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-sm-12">
                    <button class="btn btn-danger btn-block btn-lg btn-sm" onclick="actualizar_code_phidias()">Cargar
                        codigo phidias</button>
                </div>
            </div>
        </div>
        <div class="separador2 p-4 w-50">
            <div class="row">
                <div class="col-sm-12">
                    <div id="tabla_consulta" class="scrroll"
                        style="height: 520px; overflow: scroll; overflow-x: hidden;"></div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>

<style>
    .scrroll::-webkit-scrollbar {
        width: 16px;
    }

    .scrroll::-webkit-scrollbar-track {
        background-color: #e4e4e4;
        border-radius: 100px;
    }

    .scrroll::-webkit-scrollbar-thumb {
        background-color: #64AEF4;
        border-radius: 100px;
    }
</style>

<script>
        function actualizar_code_phidias() {
        if ($('#code_phidias').val() == '') {
            alertify.message("debes llenar todos los campos");
        } else {
            cadena = "form1=" + $('#code_phidias').val() +
                    "&form2=" + $('#resultados_datos_padre_phidias').val();
            $.ajax({
                type: "POST",
                url: "../../controller/actualizar_code_phidias.php", //validacion de datos de registro
                data: cadena,
                success: function (r) {
                    if (r == 1) {
                        alertify.message("Codigo phidias actualizado");
                        return false;
                    } else {
                        alertify.error("Error al actualizar codigo");
                        return false;
                    }
                }
            });
        }
    }

    $(document).ready(function () {
        $("input[name=buscador]").change(function () {
            cadena = "form1=" + $('#buscador').val();
            $.ajax({
                type: "POST",
                url: "../../controller/buscador_datos_padre_phidias.php", //validacion de datos de registro
                data: cadena,
                success: function (r) {
                    if (r == 1) {
                        $('#resultados_datos_padre_phidias').load("temp_buscador.php");
                        return false;
                    }
                }
            });
        });
    });

    function consulta_tabla() {
        $.ajax({
            type: "POST",
            url: "../../controller/buscar_tabla_padres.php", //validacion de datos de registro
            success: function (r) {
                if (r == 1) {
                    $('#tabla_consulta').load("temp_padres.php");
                    return false;
                }
            }
        });
    }

    function agregar_padre() {
        if ($('#nombre').val() == '' || $('#apellido').val() == '' || $('#celular').val() == '') {
            alertify.message("debes llenar todos los campos");
        } else {
            cadena = "form1=" + $('#nombre').val() +
                "&form2=" + $('#apellido').val() +
                "&form3=" + $('#celular').val();
            $.ajax({
                type: "POST",
                url: "../../controller/agregar_padre.php", //validacion de datos de registro
                data: cadena,
                success: function (r) {
                    if (r == 1) {
                        alertify.message("Padre Agregado");
                        //tabla_estudiantes();
                        $('#tabla_consulta').load("temp_padres.php");
                        return false;
                    } else if (r == 2) {
                        alertify.error("padre ya existe");
                        return false;
                    } else if (r == 3) {
                        alertify.error("Error creando padre");
                        return false;
                    } else {
                        alertify.error("Error al agregar");
                        return false;
                    }
                }
            });
        }
    }
</script>