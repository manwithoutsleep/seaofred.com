<?php

$PageTitle = "Sea Of Red Flyer Archives";

include "include/i_header.php";

?>

    <p>Witness the exciting history of flyers for <span class="NameText">Sea Of Red</span> shows!<br />Click on a thumbnail to see it without needing a magnifying glass.</p>

    <table align="center" cellpadding="0" cellspacing="0" class="TableFlyers">
      <tr>

<?php   $ThumbPath = Server.MapPath("Assets/flyers/thumbs/");

        $arrFiles = array();
        $FileCount = getSortedDir($arrFiles, $ThumbPath, $FILE_NAME, $ASCENDING);

        $ColCount = 1;

        foreach ( $arrFiles as $ThumbFile ) {

          if ( $ColCount > 6 ) {
            $ColCount = 1; ?>
            </tr><tr>
<?php     }
          
          $FlyerPath = left($ThumbFile($FILE_NAME), 8) & right($ThumbFile($FILE_NAME), 4);
          $FlyerDate = mid($ThumbFile($FILE_NAME), 5, 2) & "/" & mid($ThumbFile($FILE_NAME), 7, 2) & "/" & left($ThumbFile($FILE_NAME),4);
          $FlyerAlt  = "Sea Of Red Flyer from " . $FlyerDate; ?>

          <td>
            <table align="center" cellpadding="0" cellspacing="0" class="TableFlyer">
              <tr><th><a href="Assets/flyers/<?php echo $FlyerPath ?>" target="_blank"><img src="Assets/flyers/thumbs/<?php echo $ThumbFile($FILE_NAME) ?>" border="0" alt="<?php echo $FlyerAlt ?>"></a></th></tr>
              <tr><td><?php echo $FlyerDate ?></td></tr>
            </table>
          </td>

<?php     $ColCount += 1;

        } ?>

      </tr>
    </table>

<?php include "include/i_footer.php"; ?>
