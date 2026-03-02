<?php
session_start();
<<<<<<< HEAD
=======
 ?>
 <style>
    .table-sm td{padding: 0 0.3rem 0 0.3rem !important;}
 </style>
            <table class="table table-bordered table-sm mt-4">
                <tr class="table-info text-dark">
                    <td>Nombres</td>
                    <td>% Desc.</td>
                    <td>Recargo</td>
                    <td>Cartera</td>
                    <td>Suma Mes</td>
                    <td>Pagos Mes</td>
                    <td>Cartera Total</td>
                </tr>
            
      <?php
      if (isset($_SESSION['consulta_pagos'])):
        foreach (@$_SESSION['consulta_pagos'] as $key) {
        $dat=explode("||", $key);
       ?>
       <tr>
                <td><?php echo $dat[3]." ".$dat[2]; ?></td>
                <td><?php echo $dat[7]; ?></td>
                <td><?php if($dat[11] == 1){ echo "Aplicado";}?></td>
                <td><?php echo number_format($dat[13]); if($dat[12]>0){?><b><code>*</code></b><?php } ?></td><!-- cartera => cartera a fecha-->
                <td><?php echo number_format($dat[5]); ?></td>
                <td><?php echo number_format($dat[6]); ?></td>
                <td <?php ?>><?php if($dat[12]>0){echo number_format($dat[14]+$dat[12]);}else{
                    echo number_format($dat[14]);
                } ?></td>
        </tr>
>>>>>>> eee727eefb53b94ed29ec23f4fe78bda12ca7d58

// Aquí vamos a guardar todos los registros que cumplen condiciones
$registros_envio = [];
?>
<style>
    .table-sm td {
        padding: 0 0.3rem 0 0.3rem !important;
    }
</style>

<table class="table table-bordered table-sm mt-4">
    <tr class="table-info text-dark">
        <td>$M</td>
        <td>Nombres</td>
        <td>% Desc.</td>
        <td>Recargo</td>
        <td>Cartera</td>
        <td>Suma Mes</td>
        <td>Pagos Mes</td>
        <td>Cartera Total</td>
    </tr>

    <?php
    if (isset($_SESSION['consulta_pagos'])):
foreach (@$_SESSION['consulta_pagos'] as $key) {
    $dat = explode("||", $key);

    // --- Helpers (no cambian nombres del resto) ---
    $toIntMoney = function($v) {
        // Convierte "720,000", "$720.000", " 720000 " o "NULL" a int correcto
        $v = trim((string)$v);
        if ($v === '' || strtoupper($v) === 'NULL') return 0;
        return (int)preg_replace('/[^\d\-]/', '', $v);
    };

    $toIntIdOrNull = function($v) {
        $v = trim((string)$v);
        if ($v === '' || strtoupper($v) === 'NULL') return null;
        return (int)$v;
    };

    // IDs de padre y madre (si están vacíos o NULL, quedan como null)
    $idPadre = isset($dat[15]) ? $toIntIdOrNull($dat[15]) : null;
    $idMadre = isset($dat[16]) ? $toIntIdOrNull($dat[16]) : null;

    // Valores numéricos (robusto)
    $cartera      = isset($dat[13]) ? $toIntMoney($dat[13]) : 0; // Cartera
    $sumaMes      = isset($dat[5])  ? $toIntMoney($dat[5])  : 0; // Suma mes
    $carteraTotal = isset($dat[14]) ? $toIntMoney($dat[14]) : 0; // Base cartera total
    $pension      = isset($dat[12]) ? $toIntMoney($dat[12]) : 0; // Matrícula pendiente (en tu lógica)

    // Total real (igual que tu columna "Cartera Total" = dat14 + dat12)
    $totalCartera = $carteraTotal + $pension;

    // Strings
    $apellido = addslashes($dat[3] ?? '');
    $nombre   = addslashes($dat[2] ?? '');
    $fecha    = isset($dat[17]) ? addslashes($dat[17]) : '';

    // Condiciones (manteniendo tu idea)
    $sinAcudientes = ($idPadre === null && $idMadre === null);
    $estaAlDia     = ($totalCartera <= 0);
    $debe          = ($totalCartera > 0);
    $esSocio        = (trim($dat[7] ?? '') === '%S%');
    $tieneAcudiente = ($idPadre !== null || $idMadre !== null);

    $cumpleCond = !$esSocio && $totalCartera > 0 && $tieneAcudiente;

    if ($cumpleCond) {
        $registros_envio[] = [
            'idPadre'       => $idPadre,
            'idMadre'       => $idMadre,
            'cartera'       => $cartera,
            'suma_mes'      => $sumaMes,
            'cartera_total' => $carteraTotal, // (si quieres, puede ser $totalCartera, pero no cambio tu estructura)
            'pension'       => $pension,
            'apellido'      => $apellido,
            'nombre'        => $nombre,
            'fecha'         => $fecha,
        ];
    }
?>

    <tr>
        <!-- Botón individual $ -->
<!-- Botón individual $ -->
<td class="text-center">
    <?php if (!$esSocio) { ?>

        <?php if ($tieneAcudiente && $totalCartera > 0) { ?>
            <!-- ACTIVO (debe + tiene acudiente) -->
            <button
                class="btn btn-sm btn-info"
                style="margin-top:0px !important; margin-bottom:0px !important; padding-top:0px !important; padding-bottom:0px !important;"
                onclick="enviar_correo(
                    <?php echo $idPadre !== null ? $idPadre : 'null'; ?>,
                    <?php echo $idMadre !== null ? $idMadre : 'null'; ?>,
                    <?php echo $cartera; ?>,
                    <?php echo $sumaMes; ?>,
                    <?php echo $carteraTotal; ?>,
                    <?php echo $pension; ?>,
                    '<?php echo $apellido; ?>',
                    '<?php echo $nombre; ?>',
                    '<?php echo $fecha; ?>'
                )"
            >$</button>

        <?php } elseif ($idPadre === null && $idMadre === null) { ?>
            <!-- ROJO DESHABILITADO (sin acudientes) -->
            <button
                class="btn btn-sm btn-danger"
                style="margin-top:0px !important; margin-bottom:0px !important; padding-top:0px !important; padding-bottom:0px !important;"
                disabled
                title="Sin acudiente asignado (Padre y Madre en NULL)"
            >$</button>

        <?php } else { ?>
            <!-- VERDE DESHABILITADO (está al día / saldo a favor, pero tiene acudiente) -->
            <button
                class="btn btn-sm btn-success"
                style="margin-top:0px !important; margin-bottom:0px !important; padding-top:0px !important; padding-bottom:0px !important;"
                disabled
                title="Estudiante al día (Cartera Total ≤ 0)"
            >$</button>

        <?php } ?>

    <?php } ?>
</td>


        <!-- Nombre -->
        <td>
            <?php echo $dat[3]." ".$dat[2]; ?>
        </td>

        <!-- % Desc. -->
        <td>
            <?php echo $dat[7]; ?>
        </td>

        <!-- Recargo -->
        <td>
            <?php if ($dat[11] == 1) { echo "Aplicado"; } ?>
        </td>

        <!-- Cartera -->
        <td>
            <?php echo number_format($dat[13]);
            if ($dat[12] > 0) { ?><b><code>*</code></b><?php } ?>
        </td>

        <!-- Suma Mes -->
        <td>
            <?php echo number_format($dat[5]); ?>
        </td>

        <!-- Pagos Mes -->
        <td>
            <?php echo number_format($dat[6]); ?>
        </td>

        <!-- Cartera Total -->
        <td>
            <?php
                if ($dat[12] > 0) {
                    echo number_format($dat[14] + $dat[12]);
                } else {
                    echo number_format($dat[14]);
                }
            ?>
        </td>
    </tr>
    <?php
        } // foreach
    endif;
    ?>
</table>

<script>
    // Todos los registros que cumplen condiciones (no socios, cartera>0, con acudiente)
    // Importante: variable global para que se sobrescriba al cambiar de grado
    window.registrosCartera = <?php
        echo json_encode($registros_envio, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    ?>;

    async function enviar_todos() {
        const registros = window.registrosCartera || [];

        if (!registros.length) {
            alertify.message("No hay estudiantes con cartera pendiente (no socios) para enviar mensajes.");
            return;
        }

        const confirmar = confirm(
            "Se enviarán mensajes a " + registros.length + " estudiante(s).\n¿Desea continuar?"
        );
        if (!confirmar) return;

        // Enviar uno por uno reutilizando tu función enviar_correo
        for (const reg of registros) {
            await enviar_correo(
                reg.idPadre,
                reg.idMadre,
                reg.cartera,
                reg.suma_mes,
                reg.cartera_total,
                reg.pension,
                reg.apellido,
                reg.nombre,
                reg.fecha
            );
        }

       alertify.message("Proceso de envío masivo finalizado.");
    }
</script>
