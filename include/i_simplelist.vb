<?php

  class SimpleList

    Private cr_Count
    Private cr_arrSimpleList()


    private sub Class_Initialize()
      Erase cr_arrSimpleList
      cr_Count = 0
    end sub


    private sub Class_Terminate()
      Erase cr_arrSimpleList
      cr_Count = null
    end sub


    Public Property Let Count(ByVal incr_Count)
      cr_Count = incr_Count
    End Property
    Public Property Get Count()
      Count = cr_Count
    End Property


    Public Default function GetList()
      if isNull(cr_Count) or cr_Count <= 0 then
        cr_Count = 0
        Erase cr_arrSimpleList
      end if
      GetList = cr_arrSimpleList
    end function


    Public function GetItem(ByVal iItemIndex)

      DIM l_bValidItem

      l_bValidItem = false

      On Error Resume Next
        if isNumeric(iItemIndex) and cInt(iItemIndex) >= 0 and cInt(iItemIndex) <= cr_Count then l_bValidItem = true
      On Error Goto 0

      if l_bValidItem then
        if isObject(cr_arrSimpleList(iItemCount)) then
          set GetItem = cr_arrSimpleList(iItemCount)
        else
          GetItem = cr_arrSimpleList(iItemCount)
        end if
      else
        GetItem = null
      end if

    end function


    Public function Add(ByVal itemIn)
      if isNull(cr_Count) or cr_Count < 0 then
        cr_Count = 1
      else
        cr_Count = cr_Count + 1
      end if
      REDIM Preserve cr_arrSimpleList(cr_Count - 1)
      if isObject(itemIn) then
        set cr_arrSimpleList(cr_Count - 1) = itemIn
      else
        cr_arrSimpleList(cr_Count - 1) = itemIn
      end if
    end function


    Public function Delete(ByVal iIndex)
      DIM l_iIndex
      if iIndex > 0 and iIndex <= uBound(cr_arrSimpleList) then
        for l_iIndex = iIndex + 1 to uBound(cr_arrSimpleList)
          cr_arrSimpleList(l_iIndex - 1) = cr_arrSimpleList(l_iIndex)
        next
        ReDIM Preserve cr_arrSimpleList(cr_Count - 1)
      end if
    end function


    Public function Clear()
      cr_Count = 0
      Erase cr_arrSimpleList
    end function

  end class

?>