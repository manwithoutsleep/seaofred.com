<?php

  //********************************************************************
  //********************************************************************
  //**                                                                **
  //**  Library:                                                      **
  //**    i_error.asp                                                 **
  //**                                                                **
  //**  Description:                                                  **
  //**    This page displays any error stored in the errorList object **
  //**    or the Request("error") object.                             **
  //**                                                                **
  //**  Usage:                                                        **
  //**    It should be included on every page throughout the site     **
  //**                                                                **
  //**  Requires:                                                     **
  //**    Commerce Server objects defined in global.asa               **
  //**                                                                **
  //********************************************************************
  //********************************************************************

// Assuming SimpleList is a class with methods to add and get errors
$errorList = new SimpleList();

// Check if there are any errors in the request
if (isset($_REQUEST['error']) && is_array($_REQUEST['error'])) {
    foreach ($_REQUEST['error'] as $error) {
        $errorList->add($error);
    }
}

// Display errors if the list is not empty
if ($errorList->count() > 0) {
    if ($errorList->count() > 1) { ?>
        <p class="ErrorText">Please correct the following errors:</p>
    <?php } else { ?>
        <p class="ErrorText">Please correct the following error:</p>
    <?php } ?>
    <ul>
    <?php foreach ($errorList->getList() as $error) { ?>
        <li class="ErrorText"><?php echo htmlspecialchars($error); ?></li>
    <?php } ?>
    </ul>
<?php }

// Re-initialize errorList (if needed)
$errorList = new SimpleList();

// Clear any PHP errors (similar to VBScript's Err.Clear)
error_clear_last();

?>
