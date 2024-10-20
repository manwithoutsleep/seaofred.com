<?php

  '********************************************************************

  '********************************************************************

  '**                                                                **

  '**  Library:                                                      **

  '**    i_error.asp                                                 **

  '**                                                                **

  '**  Description:                                                  **

  '**    This page displays any error stored in the errorList object **

  '**    or the Request("error") object.                             **

  '**                                                                **

  '**  Usage:                                                        **

  '**    It should be included on every page throughout the site     **

  '**                                                                **

  '**  Requires:                                                     **

  '**    Commerce Server objects defined in global.asa               **

  '**                                                                **

  '********************************************************************

  '********************************************************************





    if Request("error").Count > 0 then

      for each error in Request("error")

        errorList.Add error

      next

    end if



    if errorList.count > 0 then

      if errorList.count > 1 then ?>

        <p class="ErrorText">Please correct the following errors:</p>

<?    else ?>

        <p class="ErrorText">Please correct the following error:</p>

<?    end if ?>

      <ul>

<?      for each error in errorList.GetList ?>

          <li class="ErrorText"><?php echo  error ?></li>

<?      next ?>

      </ul>

<?  end if



    set errorList = New SimpleList



    Err.Clear

?>
