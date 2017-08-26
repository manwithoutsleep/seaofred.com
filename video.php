<?php

$PageTitle = "Sea Of Red Video";

include "include/i_header.php";

?>

<?php  $VideoName = $_GET("sVideoName");

    if (empty($VideoName)) { $VideoName = "/seaofred/Assets/video/20050521-Paws02.avi"; ?>

    <p class="SubTitle"><span class="NameText">New</span> Live Video!</p>
    <p><span class="TextLarge">With the advent of cheap video recording technology built into ubiquitous devices like cell phones, we've had a spat of short video clips of our live shows turn up lately. As a personal favor to you, we've posted one of them here for you to view and enjoy!</p>

    <script type="text/javascript">
      if(-1 != navigator.userAgent.indexOf("Firefox"))
      {
        document.write('<object id="Player"'); 
        document.write(' type="application/x-ms-wmp"'); 
        document.write(' width=320 height=284>');
        document.write('<param name="URL" value="<?php echo  $VideoName ?>" />');
        document.write('<param name="autostart" value="true" />');
        document.write('</object>');
      }
      else
      {
        document.write('<object id="Player"');
        document.write(' classid="clsid:6BF52A52-394A-11d3-B153-00C04F79FAA6"');
        document.write(' width=320 height=284>');
        document.write('<param name="URL" value="<?php echo  $VideoName ?>" />');
        document.write('</object>');
      }         
    </script>

<!--

    <object
      id="MediaPlayer1"
      classid="CLSID:6BF52A52-394A-11d3-B153-00C04F79FAA6"
      codebase="http://activex.microsoft.com/activex/controls/mplayer/en/nsmp2inf.cab#Version=5,1,52,701"
      standby="Loading Microsoft Windows® Media Player components..."
      type="application/x-ms-wmp"
      width="320"
      height="284"
      >
      <param name="URL" value="<?php echo  $VideoName ?>" />
    </object>

    <object
      id="MediaPlayer"
      classid="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95"
      width="320"
      height="240"
      standby="Loading Windows Media Player components..."
      type="application/x-oleobject"
      >
      <param name="FileName" value="<?php echo  $VideoName ?>" />
      <embed type="application/x-mplayer2" width="320" height="287" name="MediaPlayer" src="<?php echo  $VideoName ?>" bgcolor="#000000" border="0" />
    </object>
-->

    <p>Please give the download time, it is quite large, and remember, it was recorded on a small digital camera, so you might hear an occassional pop or click; don't be alarmed! This is quite normal and is meant to enhance your listening pleasure!</p>

<?php include "include/i_footer.php"; ?>
