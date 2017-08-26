<?


  ' Specify one of these constants for "iSortBy"...
  CONST FILE_NAME     = 0
  CONST FILE_EXT      = 1
  CONST FILE_PATH     = 2
  CONST FILE_TYPE     = 3
  CONST FILE_SIZE     = 4
  CONST FILE_CREATED  = 5
  CONST FILE_MODIFIED = 6
  CONST FILE_ACCESSED = 7
  CONST FILE_TITLE    = 8

  CONST ASCENDING  =  1
  CONST DESCENDING = -1


  function getPageTitle(ByRef oFile)

    set f = oFile.OpenAsTextStream(1, 0)

    strTitle = left(oFile.Name, InStrRev(oFile.Name, ".", -1, 1) - 1)
    finished = false

    do while not finished and not f.AtendOfStream
      strLine = f.ReadLine
      if not isNull(strLine) then
        if inStr(1, strLine, "<TITLE>", 1) then
          iTitleStart = inStr(1, strLine, "<TITLE>", 1)  + 7
          iTitleend   = inStr(1, strLine, "</TITLE>", 1) - 1
          if iTitleend > iTitleStart then
            strTitle = mid(strLine, iTitleStart, iTitleend)
          else
            strTitle = right(strLine, len(strLine) - iTitleStart + 1)
            do while not finished and not f.AtendOfStream
              strLine = f.ReadLine
              if not isNull(strLine) then
                if inStr(1, strLine, "</TITLE>", 1) then
                  iTitleend = inStr(1, strLine, "</TITLE>", 1) - 1
                  strTitle  = strTitle & " " & left(strLine, iTitleend)
                else
                  strTitle = strTitle & " " & strLine
                end if
                finished = true
              end if
            loop
          end if
          finished = true
        end if
      end if
    loop

    f.Close

    getPageTitle = strTitle

  end function


  function getSortedDir(ByRef arrFiles, ByVal strDirectory, ByVal iSortBy, ByVal iSortorder)

    DIM oFileSys
    DIM oFolder
    DIM cFiles
    DIM oFile
    DIM currentSlot
    DIM fname, fpath, ftype, fsize, fcreate, fmod, faccess, fext, ftitle
    DIM fileCount
    DIM bAscending
    DIM iCompareType
    DIM minmax, minmaxSlot, temp
    DIM i, j, mark

    if isNull(iSortBy) or not isNumeric(iSortBy) then iSortBy = FILE_NAME

    if isNull(iSortorder) or not isNumeric(iSortorder) or iSortorder = ASCENDING then bAscending = true else bAscending = false

    set oFileSys = Server.CreateObject("Scripting.FileSystemObject")
    set cFiles   = oFileSys.GetFolder(strDirectory).Files

    ReDim arrFiles(500) ' arbitrary, this saves us from ReDim every element
    currentSlot = -1 ' start before first slot

    for each oFile in cFiles

      fname   = oFile.Name
      fpath   = oFile.Path
      ftype   = oFile.Type
      fsize   = oFile.Size
      fcreate = oFile.DateCreated
      fmod    = oFile.DateLastModified
      faccess = oFile.DateLastAccessed
      fext    = InStrRev(fname, ".")
      if fext < 1 then fext = "" else fext = Mid(fname,fext+1)

      if lcase(fext) = "htm" or lcase(fext) = "asp" then ftitle = GetPageTitle(oFile) else ftitle = fname

      currentSlot = currentSlot + 1
      if currentSlot > uBound(arrFiles) then ReDim Preserve arrFiles(currentSlot + 100) ' again, only ReDim every 100 elements

      arrFiles(currentSlot) = array(fname,fext,fpath,ftype,fsize,fcreate,fmod,faccess,ftitle)

    next

    fileCount = currentSlot ' actually, count is 1 more, since we start at 0
    ReDim Preserve arrFiles(fileCount) ' not really necessary, just saves a little space

    if fileCount >= 0 then

      REM -- (VarType=8 means "string")
      if VarType(arrFiles(0)(iSortBy)) = 8 then 
        if bAscending then iCompareType = 1 else iCompareType = 2 ' sorting strings...
      else
        if bAscending then iCompareType = 3 else iCompareType = 4 ' non-strings (numbers, dates)
      end if

      REM -- A simple bubble sort for now...easier to follow the code...
      for i = fileCount to 0 step -1

        minmax     = arrFiles(0)(iSortBy)
        minmaxSlot = 0

        for j = 1 to i
          select case iCompareType ' which kind of sort are we doing?
          REM -- after the "is bigger/smaller" test (as appropriate), 
          REM -- mark will be true if we need to "remember" this slot...
          case 1 ' string, ascending...we do case INsensitive!
            mark = (strComp(arrFiles(j)(iSortBy), minmax, vbTextCompare) > 0)
          case 2 ' string, descending...we do case INsensitive!
            mark = (strComp(arrFiles(j)(iSortBy), minmax, vbTextCompare) < 0)
          case 3 ' non-string, ascending ...
            mark = (arrFiles(j)(iSortBy) > minmax)
          case 4 ' non-string, descending ...
            mark = (arrFiles(j)(iSortBy) < minmax)
          end select
          REM -- so is the current slot bigger/smaller than the remembered one?
          if mark then 
            REM -- yep, so remember this one instead!
            minmax = arrFiles(j)(iSortBy)
            minmaxSlot = j
          end if
        next

        REM -- is the last slot the min (or max), as it should be?
        if minmaxSlot <> i then 
          REM -- nope...so do the needed swap...
          temp                 = arrFiles(minmaxSlot)
          arrFiles(minmaxSlot) = arrFiles(i)
          arrFiles(i)          = temp
        end if

      next

    end if

    getSortedDir = fileCount + 1  '  return actual number of entries, not uBound

  end function

?>