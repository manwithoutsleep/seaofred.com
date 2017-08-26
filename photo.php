<?php

$PageTitle = "Sea Of Red Photo Gallery";

include "include/i_header.php";

?>

    <table align="center" cellpadding="0" cellspacing="0" class="TablePhotos">
      <tr>
        <td>
          <table align="center" cellpadding="0" cellspacing="0" class="TableThumbs">
<?php       for iThumbLoop = 0 to iHalfFiles
              sPhotoName = right(arrThumbs(iThumbLoop)(FILE_NAME), len(arrThumbs(iThumbLoop)(FILE_NAME)) - 4) ?>
              <tr><td><a href="photo.asp?group_id=<?php echo  group_id ?>&next_photo_id=<?php echo  iThumbLoop ?>"><img src="<?php echo  strThumbPathWeb & arrThumbs(iThumbLoop)(FILE_NAME) ?>" alt="<?php echo  sPhotoName ?>" class="ImgThumb"></a></td></tr>
<?php       next ?>
          </table>
        </td>
        <td>

          <p align="center" class="PageTitle"><?php echo  rsPhotoGroup("group_name") ?></p>

          <center>

            <img id="PageImage" name="PageImage" src="<?php echo  strFilePathWeb & arrFiles(current_photo_id)(FILE_NAME) ?>" border="0" alt="<?php echo  arrFiles(current_photo_id)(FILE_NAME) ?>">

            <br clear="all" />

            <table align="center" cellpadding="0" cellspacing="0" class="TablePhotoNav">
              <tr>
                <td>
                  <form action="<?php echo  Request.ServerVariables("SCRIPT_NAME") ?>" method="post" name="select_photo1" id="select_photo1">
                    <input type="hidden" name="group_id"          value="<?php echo  group_id         ?>">
                    <input type="hidden" name="previous_photo_id" value="<?php echo  current_photo_id ?>">
<?php               if bOnFirstPhoto then ?>
                      <input type="button" name="PagingMove" value="   &lt;&lt;   " disabled="disabled" class="ButtonPhotoNav">
                      <input type="button" name="PagingMove" value="   &lt;    "    disabled="disabled" class="ButtonPhotoNav">
<?php               else ?>
                      <input type="submit" name="PagingMove" value="   &lt;&lt;   " class="ButtonPhotoNav">
                      <input type="submit" name="PagingMove" value="   &lt;    "    class="ButtonPhotoNav">
<?php               end if ?>
                  </form>
                </td>

                <td>
                  <form action="<?php echo  Request.ServerVariables("SCRIPT_NAME") ?>" method="post" name="select_photo2" id="select_photo2">
                    <input type="hidden" name="group_id" value="<?php echo  group_id ?>">
                    <select name="next_photo_id" onchange="this.form.submit()">
<?php                 for iFileLoop = 0 to iFileCount - 1
                        showOption iFileLoop, current_photo_id, arrFiles(iFileLoop)(FILE_NAME) & "&nbsp;&nbsp;&nbsp;(" & formatNumber(arrFiles(iFileLoop)(FILE_SIZE)\1024, 0, 0, false, true) & " K)"
                      next ?>
                    </select>
                  </form>
                </td>

                <td>
                  <form action="<?php echo  Request.ServerVariables("SCRIPT_NAME") ?>" method="post" name="select_photo3" id="select_photo3">
                    <input type="hidden" name="group_id"          value="<?php echo  group_id         ?>">
                    <input type="hidden" name="previous_photo_id" value="<?php echo  current_photo_id ?>">
<?php               if bOnLastPhoto Then ?>
                      <input type="button" name="PagingMove" value="    &gt;   "    disabled="disabled" class="ButtonPhotoNav">
                      <input type="button" name="PagingMove" value="   &gt;&gt;   " disabled="disabled" class="ButtonPhotoNav">
<?php               else ?>
                      <input type="submit" name="PagingMove" value="    &gt;   "    class="ButtonPhotoNav">
                      <input type="submit" name="PagingMove" value="   &gt;&gt;   " class="ButtonPhotoNav">
<?php               end if ?>
                  </form>
                </td>

              </tr>
            </table>

            <table align="center" border="0" cellpadding="0" cellspacing="0" width="750"><tr><td style="text-align: left"><?php echo  rsPhotoGroup("group_desc_long") ?></td></tr></table>

            <hr width="85%" />

            <form action="photos.asp" method="post">
              <input type="submit" name="submit" value="Return to main photos page">
            </form>

            <p>or select a different photo gallery to view:</p>

            <form action="<?php echo  Request.ServerVariables("SCRIPT_NAME") ?>" method="post">
              <select name="group_id" onchange="this.form.submit()">
<?php           sqlText = "SELECT group_id, group_list_item FROM seaofred_photogroups ORDER BY group_order"
                set rsGroupList = DBConn.Execute(sqlText, iRecordsAffected, adCmdText)
                do while not rsGroupList.EOF
                  showOption rsGroupList("group_id"), group_id, rsGroupList("group_list_item")
                  rsGroupList.MoveNext
                loop ?>
              </select>
            </form>

          </center>

        </td>
        <td>
          <table align="center" cellpadding="0" cellspacing="0" class="TableThumbs">
<?php       for iThumbLoop = iHalfFiles + 1 to iThumbCount - 1
              sPhotoName = right(arrThumbs(iThumbLoop)(FILE_NAME), len(arrThumbs(iThumbLoop)(FILE_NAME)) - 4) ?>
              <tr><td><a href="photo.asp?group_id=<?php echo  group_id ?>&next_photo_id=<?php echo  iThumbLoop ?>"><img src="<?php echo  strThumbPathWeb & arrThumbs(iThumbLoop)(FILE_NAME) ?>" alt="<?php echo  sPhotoName ?>" class="ImgThumb"></a></td></tr>
<?php       next ?>
          </table>
        </td>
      </tr>
    </table>

<?php include "include/i_footer.php"; ?>
