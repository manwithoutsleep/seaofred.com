<?php

$PageTitle = "Sea Of Red Flyer Archives";

include "include/i_header.php";

$ThumbPath = getcwd() . "/Assets/flyers/thumbs";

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

<p>
    Witness the exciting history of flyers for <span class="NameText">Sea Of Red</span> shows!<br />
    Click on a thumbnail to see it without needing a magnifying glass.
</p>

<div class="FlyerThumbnailGrid">

<?php foreach ( $arrFiles as $ThumbFile ) {

    $FlyerDate = substr($ThumbFile, 4, 2) . "/" . substr($ThumbFile, 6, 2) . "/" . substr($ThumbFile, 0, 4);
    $FlyerFile = substr($ThumbFile, 0, 8) . ".jpg";
    $FlyerAlt  = "Sea Of Red Flyer from " . $FlyerDate; ?>

    <div class="FlyerThumbnail">
        <a href="Assets/flyers/<?php echo $FlyerFile ?>" target="_blank">
            <img src="Assets/flyers/thumbs/<?php echo $ThumbFile ?>" border="0" alt="<?php echo $FlyerAlt ?>"><br />
            <?php echo $FlyerDate ?>
        </a>
    </div>

    <?php } ?>

</div>

<?php include "include/i_footer.php"; ?>