<?php

  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ URLEncode
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function URLEncode(ByVal strIn)
    if not isNull(strIn) then
      URLEncode = Server.URLEncode(strIn)
    else
      URLEncode = ""
    end if
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ HTMLEncode
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function HTMLEncode(ByVal strIn)
    if not isNull(strIn) then
      HTMLEncode = Server.HTMLEncode(strIn)
    else
      HTMLEncode = ""
    end if
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ Show Option
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function ShowOption (ByVal strOptionValue, strCurrentValue, strOptionDisplay)
    DIM varSelect
    if strOptionValue = strCurrentValue then 
      varSelect = "selected=""selected"""
    else
      varSelect = ""
    end if
    Response.Write("<option value=""" & strOptionValue & """ " & varSelect & ">" & strOptionDisplay & "</option>")
  end function  '\\ Show Option


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ Show Checkbox
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function ShowCheckbox (ByVal strCheckName, strCheckValue, strCurrentValue)
    DIM strChecked
    if cStr(strCheckValue) = cStr(strCurrentValue) then 
      strChecked = "checked=""checked"""
    else
      strChecked = ""
    end if
    Response.Write("<input type=""checkbox"" name=""" & strCheckName & """ value=""" & strCheckValue & """ " & strChecked & " />")
  end function  '\\ Show Checkbox


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ Show Radio
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function ShowRadio (ByVal strRadioName, strRadioValue, strCurrentValue)
    DIM strChecked
    if cStr(strRadioValue) = cStr(strCurrentValue) then 
      strChecked = "checked=""checked"""
    else
      strChecked = ""
    end if
    Response.Write("<input type=""radio"" name=""" & strRadioName & """ value=""" & strRadioValue & """ " & strChecked & " />")
  end function  '\\ Show Radio


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ buildSelectList
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function buildSelectList(ByVal AttributeName, ByVal currentValue, ByVal sortOrder, ByVal sortDir, ByRef cmdTemp)

    DIM sqlText
    DIM rsSelect
    DIM attrSelected
    DIM Counter

    On Error Resume Next
      currentValue = cStr(currentValue)
      if Err.Number <> 0 then
        currentValue = ""
        Err.Clear
      end if
    On Error Goto 0

    sqlText = "SELECT AttributeValue, AttributeDesc FROM LB_AttributeValue WHERE AttributeName='" & AttributeName & "' "
    if sortOrder = "Desc" then
      sqlText = sqlText & "ORDER BY AttributeDesc "
    else
      sqlText = sqlText & "ORDER BY AttributeValue "
    end if
    if sortDir = "+" then
      sqlText = sqlText & "ASC "
    else
      sqlText = sqlText & "DESC "
    end if

    cmdTemp.CommandText = sqlText
    set rsSelect = Server.CreateObject("ADODB.Recordset")
    rsSelect.Open cmdTemp, , adOpenStatic, adLockReadOnly

    attrSelected = false

	Counter = 1
    do while not(rsSelect.EOF) ?>
      <option value="<% = Counter ?>"<%
      if cStr(rsSelect("AttributeValue")) = currentValue then
        ?> selected="selected"<% 
        attrSelected = true
      end if
      ?>><?php echo  rsSelect("AttributeDesc") ?></option><%
      Counter = Counter + 1
      rsSelect.MoveNext
    loop

    CloseRecordset(rsSelect)

    buildSelectList = attrSelected

  end function  '\\ buildSelectList


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ buildMultSelectList
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function buildMultSelectList(ByVal strAttrName, ByRef arrCurrentValue, ByVal numCountValues, ByVal strSortOrder, ByVal strSortDir, ByRef cmdTemp)

    sqlText = "SELECT AttributeValue, AttributeDesc FROM LB_AttributeValue WHERE AttributeName='" & strAttrName & "' "
    if strSortOrder = "Desc" then
      sqlText = sqlText & "ORDER BY AVDESC "
    else
      sqlText = sqlText & "ORDER BY AVCVAL "
    end if
    if strSortDir = "+" then
      sqlText = sqlText & "ASC "
    else
      sqlText = sqlText & "DESC "
    end if

    cmdTemp.CommandText = sqlText
    set rsSelect = Server.CreateObject("ADODB.Recordset")
    rsSelect.Open cmdTemp, , adOpenStatic, adLockReadOnly

    attrSelected = false

    do while not(rsSelect.EOF) ?>
      <option value="<?php echo  rsSelect("AVCVAL") ?>"<%
      for i = 1 to numCountValues
        if cStr(rsSelect("AVCVAL")) = cStr(arrCurrentValue(i)) then
          ?> selected="selected"<% 
          attrSelected = true
          exit for
        end if
      next
      ?>><?php echo  rsSelect("AVDESC") ?></option><%
      rsSelect.MoveNext
    loop

    CloseRecordset(rsSelect)

    buildMultSelectList = attrSelected

  end function  '\\ buildMultSelectList

?>