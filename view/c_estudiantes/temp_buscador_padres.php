<?php
session_start();
 ?>
      <?php
      if (isset($_SESSION['buscador_padres_phidias_nombres'])):
        foreach (@$_SESSION['buscador_padres_phidias_nombres'] as $key) {
        $dat=explode("||", $key);
       ?>

                <option value="<?php echo $dat[0]; ?>"><?php echo $dat[1]."---".$dat[2]; ?></option>
                

<?php }  endif;?>
</table>
    