<?php

$PageTitle = "Sea Of Red Flyer Archives";

include "include/i_header.php";

$ThumbPath = getcwd() . "/Assets/photos/History/thumbs";

$arrFiles = [];

$cFiles = scandir($ThumbPath);

if ($cFiles) {
    foreach ($cFiles as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        array_push($arrFiles, $file);
    }
} ?>

<div class="FlyerThumbnailGrid">

<?php foreach ( $arrFiles as $ThumbFile ) {

    $FlyerDate = substr($ThumbFile, 4, 2) . "/" . substr($ThumbFile, 6, 2) . "/" . substr($ThumbFile, 0, 4);
    $FlyerFile = substr($ThumbFile, 0, 8) . ".jpg";
    $FlyerAlt  = "Sea Of Red Flyer from " . $FlyerDate; ?>

    <div class="FlyerThumbnail">
        <a href="Assets/photos/History/<?php echo $ThumbFile ?>" target="_blank">
            <img src="Assets/photos/History/thumbs/<?php echo $ThumbFile ?>" border="0" alt="<?php echo $FlyerAlt ?>"><br />
            <?php echo $FlyerDate ?>
        </a>
    </div>

    <?php } ?>

</div>

<?php include "include/i_footer.php"; ?>