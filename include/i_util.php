<?php

  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   writeln Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function writeln(byVal inStr)
      Response.Write(cStr(inStr) & "<BR>")
    end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   noString Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function noString(byVal strIn)
      DIM boolNoStr
      if isNull(strIn) then
        boolNoStr = TRUE
      elseif len(cStr(strIn)) <= 0 then
        boolNoStr = TRUE
      else
        boolNoStr = FALSE
      end if
      noString = boolNoStr
    end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   validString Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function validString(byVal strIn)
      validString = not noString(strIn)
    end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   sqlStr Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function sqlStr(byVal strInput)
      DIM sQuote
      sQuote = chr(39)
      if isNull(strInput) then
        sqlStr = "null"
      elseif strInput = "" then
        sqlStr = "''"
      else
        sqlStr = sQuote & Replace(strInput,sQuote,sQuote & sQuote) & sQuote
      end if
    end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   sqlInt Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function sqlInt(byVal strInput)
      if isNull(strInput) then
        sqlInt = "null"
      else
        sqlInt = cInt(strInput)
      end if
    end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ function sqlBln
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function sqlBln(ByVal bIn)
      sqlBln = 0
      if not isObject(bIn) then
        if not isNull(bIn) then
          if isNumeric(bIn) then
            if bIn <> 0 then sqlBln = 1
          else
            if (uCase(cStr(bIn)) = "TRUE") then sqlBln = 1
            if (uCase(cStr(bIn)) = "YES")  then sqlBln = 1
            if (uCase(cStr(bIn)) = "ON")   then sqlBln = 1
          end if
        else
          sqlBln = "null"
        end if
      end if
    end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   sqlFix Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function sqlFix(byVal strInput)
      DIM sQuote
      sQuote = chr(39)
      if not isNull(strInput) then
        sqlFix = sQuote & Replace(strInput,sQuote,sQuote & sQuote) & sQuote
      else
        sqlFix = "null"
      end if
    end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   jsStr Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function jsStr(ByVal strIn)
      DIM sQuote
      sQuote    = chr(39)
      dQuote    = chr(34)
      backslash = chr(92)
      if not isNull(strIn) then
        jsStr = sQuote & Replace(Replace(Replace(strIn, backslash, backslash & backslash), dQuote, backslash & dQuote), sQuote, backslash & sQuote) & sQuote
      else
        jsStr = "''"
      end if
    end function


  '************************************************
  '*                                              *
  '* function HTMLEncode()                        *
  '*                                              *
  '************************************************

  function HTMLEncode(ByVal strIn)
    if not isNull(strIn) then
      HTMLEncode = Server.HTMLEncode(strIn)
    else
      HTMLEncode = ""
    end if
  end function


  '************************************************
  '*                                              *
  '* function URLEncode()                        *
  '*                                              *
  '************************************************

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
  '\\   stripNonNumeric Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function stripNonNumeric(byVal strIn)
      DIM strOut
      strOut = ""
      for i = 1 to len(strIn)
        if isNumeric(mid(strIn, i, 1)) then strOut = strOut & mid(strIn, i, 1)
      next
      stripNonNumeric = strOut
    end function


    '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    '\\
    '\\   removeHTML Function
    '\\
    '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function removeHTML(byVal strIn)
      DIM strOut
      strOut = ""
      if validString(strIn) then
        if inStr(1, strIn, "<") < inStr(1, strIn, ">") then
          bInTag = false
          i = 1
          do while i <= len(strIn)
            if mid(strIn, i, 1) = "<" then
              do while i <= len(strIn) and mid(strIn, i, 1) <> ">"
                i = i + 1
              loop
            else
              strOut = strOut & mid(strIn, i, 1)
            end if
            i = i + 1
          loop
        else
          strOut = strIn
        end if
        strOut = Replace(strOut, chr(13) & chr(10), "<br />")
        strOut = Replace(strOut, chr(13), "<br />")
        strOut = Replace(strOut, chr(10), "<br />")
      end if
      removeHTML = strOut
    end function


    '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    '\\
    '\\   stripAnchors Function
    '\\
    '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    function stripAnchors(ByVal strIn)
      DIM strOut, strTemp, iCount
      strOut = ""
      iCount = 1
      do while iCount <= len(strIn)
        strTemp = ""
        if lCase(mid(strIn, iCount, 4)) = "</a>" then
          iCount = iCount + 4
        elseif lCase(mid(strIn, iCount, 3)) = "<a " then
          do while mid(strIn, iCount, 1) <> ">"
            iCount = iCount + 1
          loop
          iCount = iCount + 1
        else
          strOut = strOut & mid(strIn, iCount, 1)
          iCount = iCount + 1
        end if
      loop
      stripAnchors = strOut
    end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   SafeRequest Function
  '\\
  '\\   This function gets a string from either the
  '\\   Request object or the aspSmartUpload object.
  '\\   It requires that the aspSmartUpload object
  '\\   be named fileUpload. It also requires the
  '\\   existence of a Commerce.SimpleList object
  '\\   called errorList.
  '\\
  '\\   Globals Used:
  '\\     fileUpload  aspSmartUpload.SmartUpload
  '\\     errorList   Commerce.SimpleList
  '\\
  '\\   Passed Vars:
  '\\     strItem     string  Name of form field
  '\\                         being retrieved
  '\\
  '\\   Modifies:
  '\\     errorList   adds errors that occurred
  '\\                 if requested item was not
  '\\                 found
  '\\
  '\\   Returns:
  '\\     string      text
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  Function SafeRequest(byVal strItem)
    Dim strTemp
    Dim errNumber
    Dim errDesc
    DIM slErrorTemp
    DIM strError

    set slErrorTemp = New SimpleList

    On Error Resume Next
      strTemp = cStr(Trim(Request.QueryString(strItem)))
      if Err.Number <> 0 then slErrorTemp.Add "Error retrieving string from Request.QueryString collection (Error #" & Err.Number & ": " & Err.Description & ")"
      if noString(strTemp) then
        strTemp = cStr(Trim(Request.Form(strItem)))
        if Err.Number <> 0 then slErrorTemp.Add "Error retrieving string from Request.Form collection (Error #" & Err.Number & ": " & Err.Description & ")"
        if noString(strTemp) and isObject(fileUpload) then
          strTemp = cStr(Trim(fileUpload.Form(strItem)))
          if Err.Number <> 0 then slErrorTemp.Add "Error retrieving string from fileUpload.Form collection (Error #" & Err.Number & ": " & Err.Description & ")"
        end if
      end if
    On Error Goto 0

    if noString(strTemp) then
      strTemp = ""
      for each strError in slErrorTemp.GetList
'        errorList.Add strError
      next
    end if

    SafeRequest = strTemp

  End Function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   ParameterExists Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  Function ParameterExists(byVal strItem)
    Dim strTemp
    if validString(SafeRequest(strItem)) then
      ParameterExists = true
    else
      ParameterExists = false
    end if
  End Function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   RequestString Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  Function RequestString(byVal strItem, byVal strDefault)
    Dim strTemp
    strTemp = cStr(Trim(SafeRequest(strItem)))
    If validString(strTemp) Then
      RequestString = strTemp
    Else
      RequestString = strDefault
    End if
  End Function   


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   RequestNumber Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  Function RequestNumber(byVal strItem, byVal intDefault)
    Dim intTemp
    intTemp = Trim(SafeRequest(strItem))
    If IsNumeric(intTemp) Then
      RequestNumber = Fix(intTemp)
    Else
      RequestNumber = intDefault
    End if
  End Function   


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   RequestDate Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function RequestDate(byVal strItem, byVal strDefault)
    DIM strTemp
    strTemp = Trim(SafeRequest(strItem))
    if isDate(strTemp) Then
      RequestDate = cDate(strTemp)
    elseif isDate(strDefault) then
      RequestDate = cDate(strDefault)
    else
      RequestDate = null
    end if
  end function   


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   RequestTime Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  Function RequestTime(byVal strItem, byVal strDefault)
    Dim strTemp
    strTemp = Trim(SafeRequest(strItem))
    If IsDate(strTemp) Then
      RequestDate = CDate(strTemp)
    Else
      RequestDate = CDate(strDefault)
    End if
  End Function   


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   RequestBoolean Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function RequestBoolean(byVal strItem, blnDefault)
    DIM blnTemp
    blnTemp = uCase(Trim(SafeRequest(strItem)))
    if blnTemp = "FALSE" or blnTemp = "NO" or blnTemp = "OFF" or blnTemp = false or blnTemp = "0" then
      RequestBoolean = false
    elseif blnTemp = "TRUE" or blnTemp = "YES" or blnTemp = "ON" or (isNumeric(blnTemp) and blnTemp <> "0") then
      RequestBoolean = true
    else
      RequestBoolean = blnDefault
    end if
  end function   


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   RequestBooleanCheck Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\


  function RequestBooleanCheck(ByVal strIn)
    DIM sValue
    sValue = uCase(trim(SafeRequest(strIn)))
    if (sValue = "TRUE") or (sValue = "YES")  or (sValue = "ON")   or (isNumeric(sValue) and sValue <> "0") then
      RequestBooleanCheck = true
    else
      RequestBooleanCheck = false
    end if
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   RequestErrors Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  Function RequestErrors(ByRef errorList)
    nErrorCount = Request("error").Count
    for i = 1 to nErrorCount
      errorList.Add Request("error")(i)
    next
    set RequestErrors = errorList
  End Function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ InCollection
  '\\   Checks to see if a value is in a
  '\\   collection.
  '\\
  '\\ Expects
  '\\   colValue  the collection
  '\\   varValue  the value
  '\\
  '\\ Modifies
  '\\   --
  '\\
  '\\ Returns
  '\\   If varValue exists in colValue then
  '\\   returns true
  '\\   else false
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function InCollection(ByRef colValue, ByVal varValue)

    DIM item
    DIM strVarValue
    DIM strColValue

    strVarValue = Trim(Cstr(varValue))

    for each item in colValue
      strColValue = Trim(Cstr(item))
      if strComp(strVarValue, strColValue, 1) = 0 then
        InCollection = true
        exit function
      end if
    next

    InCollection = false

  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\ InArray
  '\\   Checks to see if a value is in an
  '\\   array.
  '\\
  '\\ Expects
  '\\   arrValue  the array
  '\\   arrCount  # of objects in arrValue
  '\\   varValue  the value
  '\\
  '\\ Modifies
  '\\   --
  '\\
  '\\ Returns
  '\\   If varValue exists in arrValue then
  '\\   returns position in array,
  '\\   else -1.
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function InArray(ByRef arrValue, ByVal varValue)

    DIM i
    DIM strArrValue
    DIM strVarValue

    strVarValue = Trim(Cstr(varValue))

    for i = lBound(arrValue) to uBound(arrValue)
      strArrValue = Trim(Cstr(arrValue(i)))
      if strComp(strVarValue, strArrValue, 1) = 0 then
        InArray = i
        exit function
      end if
    next

    InArray = -1

  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getDatePart Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getDatePart(ByRef dIn)

    DIM iYear
    DIM iMonth
    DIM iDay

    On Error Resume Next
      dIn = cDate(dIn)
      if Err.number <> 0 then
        getDatePart = ""
        exit function
      end if
    On Error Goto 0

    iYear  = cInt(datePart("yyyy", dIn))
    iMonth = cInt(datePart("m",    dIn))
    iDay   = cInt(datePart("d",    dIn))

    getDatePart = cStr(iMonth & "/" & iDay & "/" & iYear)

  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getTimePart Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getTimePart(ByRef dIn)

    DIM iHour
    DIM iMinute
    DIM strMinute
    DIM strAMPM

    On Error Resume Next
      dIn = cDate(dIn)
      if Err.number <> 0 then
        getTimePart = ""
        exit function
      end if
    On Error Goto 0

    iHour   = cInt(datePart("h", dIn))
    iMinute = cInt(datePart("n", dIn))

    if iHour > 11 then
      strAMPM = "PM"
      if iHour > 12 then iHour = iHour - 12
    else
      strAMPM = "AM"
      if iHour = 0 then iHour = 12
    end if

    if iMinute < 10 then
      strMinute = "0" & cStr(iMinute)
    else
      strMinute = cStr(iMinute)
    end if

    getTimePart = cStr(iHour & ":" & strMinute & " " & strAMPM)

  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   forceDate Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function forceDate(ByRef dIn)
    On Error Resume Next
      dIn = cDate(dIn)
      if Err.number <> 0 then
        dIn = Date()
      end if
    On Error Goto 0
    forceDate = cDate(dIn)
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getQuarter Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getQuarter(ByRef dIn)
    DIM iTemp
    const iQuarterOffset = 2
    dIn = forceDate(dIn)
    iTemp = datePart("q", dIn) + iQuarterOffset
    if iTemp > 4 then iTemp = iTemp - 4
    getQuarter = iTemp
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getQuarterText Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getQuarterText(ByRef iQuarter)
    select case iQuarter
      case 1
        getQuarterText = "First Quarter"
      case 2
        getQuarterText = "Second Quarter"
      case 3
        getQuarterText = "Third Quarter"
      case else
        getQuarterText = "Fourth Quarter"
    end select
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getFiscalYear Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getFiscalYear(ByRef dIn)
    const iMonthOffset = 6
    dIn = forceDate(dIn)
    if datePart("m", dIn) > iMonthOffset then
      getFiscalYear = datePart("yyyy", dIn) + 1
    else
      getFiscalYear = datePart("yyyy", dIn)
    end if
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getStartOfFYear Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getStartOfFYear(ByRef dIn)
    DIM iYear
    dIn = forceDate(dIn)
    if getQuarter(dIn) = 1 or getQuarter(dIn) = 2 then
      iYear = cInt(datePart("yyyy", dIn))
    else
      iYear = cInt(datePart("yyyy", dIn)) - 1
    end if
    getStartOfFYear = cDate("7/1/" & iYear)
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getEndOfFYear Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getEndOfFYear(ByRef dIn)
    DIM iYear
    dIn = forceDate(dIn)
    if getQuarter(dIn) = 1 or getQuarter(dIn) = 2 then
      iYear = cInt(datePart("yyyy", dIn)) + 1
    else
      iYear = cInt(datePart("yyyy", dIn))
    end if
    getEndOfFYear = cDate("6/30/" & iYear)
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getStartOfQuarter Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getStartOfQuarter(ByRef dIn)
    DIM iCurrentQtr
    dIn = forceDate(dIn)
    iCurrentQtr = getQuarter(dIn)
    select case iCurrentQtr
      case 1
        getStartOfQuarter = cDate("7/1/" & datePart("yyyy", dIn))
      case 2
        getStartOfQuarter = cDate("10/1/" & datePart("yyyy", dIn))
      case 3
        getStartOfQuarter = cDate("1/1/" & datePart("yyyy", dIn))
      case else
        getStartOfQuarter = cDate("4/1/" & datePart("yyyy", dIn))
    end select
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getEndOfQuarter Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getEndOfQuarter(ByRef dIn)
    dIn = forceDate(dIn)
    select case getQuarter(dIn)
      case 1
        getEndOfQuarter = cDate("9/30/" & datePart("yyyy", dIn))
      case 2
        getEndOfQuarter = cDate("12/31/" & datePart("yyyy", dIn))
      case 3
        getEndOfQuarter = cDate("3/31/" & datePart("yyyy", dIn))
      case else
        getEndOfQuarter = cDate("6/30/" & datePart("yyyy", dIn))
    end select
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   getDateFromQuarter Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function getDateFromQuarter(ByRef iQuarter, ByRef iYear)
    On Error Resume Next
      iQuarter = cInt(iQuarter)
      if Err.number <> 0 or iQuarter < 1 then
        iQuarter = 1
      end if
      iYear = cInt(iYear)
      if Err.number <> 0 or iYear < 1 then
        iYear = cStr(datePart("yyyy", Date()))
      end if
    On Error Goto 0
    select case iQuarter
      case 1
        getDateFromQuarter = cDate("7/1/" & iYear - 1)
      case 2
        getDateFromQuarter = cDate("10/1/" & iYear - 1)
      case 3
        getDateFromQuarter = cDate("1/1/" & iYear)
      case else
        getDateFromQuarter = cDate("4/1/" & iYear)
    end select
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   formatPhone Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function formatPhone(ByVal sPhoneIn)
    DIM sPhoneOut
    if validString(sPhoneIn) then
      sPhoneIn = trim(cStr(sPhoneIn))
    else
      sPhoneIn = ""
    end if
    sPhoneOut = ""
    if isNumeric(sPhoneIn) then
      if len(sPhoneIn) = 7 then
        sPhoneOut = Left(sPhoneIn, 3) & "-" & Right(sPhoneIn, 4)
      elseif len(sPhoneIn) = 10 then
        sPhoneOut = "(" & Left(sPhoneIn, 3) & ")&nbsp;" & Mid(sPhoneIn, 4, 3) & "-" & Right(sPhoneIn, 4)
      elseif len(sPhoneIn) >= 10 then
        sPhoneOut = "(" & Left(sPhoneIn, 3) & ")&nbsp;" & Mid(sPhoneIn, 4, 3) & "-" & Mid(sPhoneIn, 6, 4) & "&nbsp;ext.&nbsp;" & Right(sPhoneIn, len(sPhoneIn) - 10)
      else
        sPhoneOut = sPhoneIn
      end if
    end if
    formatPhone = sPhoneOut
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   formatZip Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function formatZip(ByVal sZipIn)
    sZipIn  = trim(sZipIn)
    sZipOut = ""
    if validString(sZipIn) then
      if len(sZipIn) = 9 then
        sZipOut = Left(sZipIn, 5) & "-" & Right(sZipIn, 4)
      else
        sZipOut = sZipIn
      end if
    end if
    formatZip = sZipOut
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   formatMoney Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function formatMoney(ByVal iCurrencyIn)
    if isNumeric(iCurrencyIn) then
      formatMoney = formatCurrency(iCurrencyIn)
    else
      formatMoney = formatCurrency(0)
    end if
  end function


  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\
  '\\   updateTableOrder Function
  '\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
  '\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

  function updateTableOrder(ByRef iCurrentID, ByRef iCurrentOrder, ByRef strSQLTextGet, ByRef strTableName, ByRef strTablePrefix)

    ' create a dictionary for temp storage of new sort order
    set dictOrder = Server.CreateObject("Scripting.Dictionary")

    ' get all id's from table in order
    set rsOrder = MoRAP_DBConn.Execute(strSQLTextGet, iRecordsAffected, adCmdText)

    ' sort them with the new changes
    iCounter = 0
    do while not rsOrder.EOF
      iCounter = iCounter + 1

      if iCounter = iCurrentOrder then
        dictOrder.Add iCurrentID, iCurrentOrder
        iCounter = iCounter + 1
      end if
      if iCurrentID = rsOrder(strTablePrefix & "_id") then rsOrder.MoveNext
      if not rsOrder.EOF then
        if rsOrder(strTablePrefix & "_id") <> iCurrentID then
          key = rsOrder(strTablePrefix & "_id")
          dictOrder.Add key, iCounter
        end if
        rsOrder.MoveNext
      end if
    loop

    ' close the old recordset
    rsOrder.Close
    set rsOrder = Nothing

    ' insert iCurrentID if order moved past end of list
    if iCounter < iCurrentOrder then
      iCurrentOrder = iCounter + 1
      dictOrder.Add iCurrentID, iCurrentOrder
    end if

    ' save the new changes in the database
    for each key in dictOrder
      sqlText = "UPDATE " & strTableName & " SET " & strTablePrefix & "_order = " & dictOrder(key) & " WHERE " & strTablePrefix & "_id = " & key
      MoRAP_DBConn.Execute sqlText, iRecordsAffected, adCmdText + adExecuteNoRecords
    next

    ' return order it was actually inserted at
    updateTableOrder = iCurrentOrder

  end function

  set errorList = New SimpleList

?>