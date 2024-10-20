//<SCRIPT>

/*********************************************************************
JavaScript 1.2 Validation Script (IE, Netscape, Mozilla)
  version 2.0 9/29/2003
  by Brad Harris (brad@southcountysound.com)

This file supplies javascript code for the client-side validation
of HTML forms. Documentation on the use and syntax of the features
provided can be found in this file:

  i_validation_docs.asp

*********************************************************************/


/*====================================================================
Function: ValidSubmit
Purpose:  Custom form submit function
Inputs:   None
Returns:  boolean
====================================================================*/
function ValidSubmit(oForm)
{
  // Execute onbeforevalidate processing
  if(typeof oForm.onbeforevalidate=="function" && oForm.onbeforevalidate()==false)
    return false;
  if(oForm.doValidation)
  {
    doValidation = oForm.doValidation.value-0 == 1;
  } else {
    doValidation = true;
  }
  if(doValidation)
  {
    var i, oElement, iElements=oForm.elements.length;
    // Validate individual elements
    for(i=0;i<iElements;i++)
    {
      oElement=oForm.elements[i];
      oElement.ERROR = false;
      // Perform default validation for element
      if (oElement.valid())
      {
        if(oElement.RAISED)
        {
          oElement.style.backgroundColor = oElement.SAVEDBGD;
        }
      }
    }
    if (Validation.Err.Count)
    {
      Validation.Err.raise();
      return false;
    }
  }
  // Execute onaftervalidate processing
  if(typeof oForm.onaftervalidate=="function" && oForm.onaftervalidate()==false)
    return false;

  oForm.submit();

}


/*====================================================================
Function: Validation
Purpose:  Custom object constructor.
Inputs:   None
Returns:  undefined
====================================================================*/
function Validation()
{
  /*====================================================================
  Variables:  used throughout the object
  ====================================================================*/
  var errorFieldColor = '#FFFF00';
  /*====================================================================
  Function: Err
  Purpose:  Custom object constructor
  Inputs:   None
  Returns:  undefined
  ====================================================================*/
  var Err=function()
  {
    var oSource  = new Array();
    var sMessage = new Array();
    this.Count = 0
    /*********************************************************************
    Method:   Err.clear
    Purpose:  Clear values from Error object
    Inputs:   none
    Returns:  undefined
    *********************************************************************/
    this.clear=function ()
    {
      oSource  = new Array();
      sMessage = new Array();
      this.Count = 0;
    }
    /*********************************************************************
    Method:   Validation.Err.add
    Purpose:  Adds error to Error object
    Inputs:   oSource - source element object
          vType   - integer value of error type (or custom string)
          sFormat - optional date format
    Returns:  undefined
    *********************************************************************/
    this.add=function (oSrc,sMsg)
    {
      if(!oSrc.ERROR)
      {
        this.Count = oSource.length + 1;
        oSource[this.Count - 1]  = oSrc;
        sMessage[this.Count - 1] = sMsg;
        oSrc.ERROR = true;
      }
    }
    /*********************************************************************
    Method:   Err.raise
    Purpose:  Gives visual warning to user about all errors contained in
              the Error object
    Inputs:   none
    Returns:  undefined
    *********************************************************************/
    this.raise=function ()
    {
      if(this.Count>0)
      {
        var cmpMsg = '';
        var sMsg;
        var sName;
        var errorCount = this.Count;
        for(i=0;i<errorCount;i++)
        {
          // Preserve invalid field color for later restoration
          if(!oSource[i].RAISED)
          {
            oSource[i].SAVEDBGD = oSource[i].style.backgroundColor;
            oSource[i].RAISED = 1;
          }

          // Set invalid field color
          oSource[i].style.backgroundColor = errorFieldColor;
  
          if(!oSource[i].NOMSG)
          {
            sName = oSource[i].NAME;
            sMsg  = oSource[i].MSG;
  
            // append appropriate error message
            cmpMsg = cmpMsg + (cmpMsg?'\n':'') + (sMsg ? sMsg : sMessage[i] + (sName ? " in the "+sName+" field" : ""));
          } else {
            oSource[i].NOMSG = false;
          }
  
        }
  
        // Give invalid field focus
        if(oSource[0].focus) oSource[0].focus();
        if(oSource[0].select) oSource[0].select();
  
        // Alert the user of their errors and failings
        alert(cmpMsg);
  
        // Clear the Err object
        this.clear();
      }
    }
  }
  /*********************************************************************
  Function: isDate
  Purpose:  Check that value is a date of the correct format
  Inputs:   sDate   - date as string
            sFormat - string format
  Returns:  boolean
  *********************************************************************/
  function isDate(iMonth,iDay,iYear)
  {
  	if (!iMonth || !iDay || !iYear)
  	{
  		return false;
  	}
  	else
  	{
  		var DateString = ((iMonth) + "/" + iDay + "/" + iYear).toLocaleString();
  		var myDate = new Date(DateString);
  		if(myDate.getMonth()+1 != (iMonth-0))
  		{
  			return false;
  		}
  		else return true
  	}		
  }
  /*********************************************************************
  Function: checkDate
  Purpose:  depricated - replaced by isDate above
  Inputs:   sDate   - date as string
            sFormat - string format
  Returns:  boolean
  *********************************************************************/
  var checkDate=function (sDate,sFormat)
  {
    var aDaysInMonth=new Array(31,28,31,30,31,30,31,31,30,31,30,31);

    // Fetch the date separator from the user's input
    var sSepDate=sDate.charAt(sDate.search(/\D/));
    // Fetch the date separator from the format
    var sSepFormat=sFormat.charAt(sFormat.search(/[^MDY]/i));
    // Compare separators
    if (sSepDate!=sSepFormat)
      return false;

    // Fetch the three pieces of the date from the user's input and the format
    var aValueMDY=sDate.split(sSepDate);
    var aFormatMDY=sFormat.split(sSepFormat);

    // Assign day, month, year based on format
    var iMonth,iDay,iYear;
    iMonth = aValueMDY[0];
    iDay   = aValueMDY[1];
    iYear  = aValueMDY[2];

    // Validate that all pieces of the date are numbers
    if (  !isNum( iMonth )
      ||!isNum( iDay   )
      ||!isNum( iYear  ) )
      return false;

    // Require 4 digit year
    if(iYear.length!=4)
      return false;

    // Check for leap year
    var iDaysInMonth=(iMonth-0!=2)?aDaysInMonth[iMonth-1]:
      ((iYear%4==0 && iYear%100!=0 || iYear%400==0)?29:28);

    return (iDay!=null && iMonth!=null && iYear!=null
        && iMonth<13 && iMonth>0 && iDay>0 && iDay<=iDaysInMonth);
  }
  /********************************************
  Function: isNum
  Purpose:  Check that parameter is a number
  Inputs:   v - string value
  Returns:  boolean
  ********************************************/
  var isNum=function (v)
  {
    return (typeof v!="undefined" && v.toString() && !/\D/.test(v));
  }
  /********************************************
  Function: formatNumber
  Purpose:  Format an integer for display
  Inputs:   i - integer value (as string)
  Returns:  string
  ********************************************/
  var formatNumber=function (i)
  {
    var sEnd="$";
    i = i.toString();
    if (/\./.test(i))
      sEnd="\\.";
    var re = new RegExp("(\\d)(\\d{3})(,|"+sEnd+")");
    if(re.test(i))
      i = formatNumber(i.replace(re, "$1,$2$3"));
    return i;
  }
  /********************************************
  Function: getValueOf
  Purpose:  Return the value of a form field as seen at server
  Inputs:   oElement - form field
  Returns:  boolean
  ********************************************/
  var getValueOf=function (oElement)
  {
    var sReturnValue = null;
    switch (oElement.type)
    {
      case "text" : case "textarea" : case "file" : case "password" : case "hidden" :
        // Trim leading and trailing spaces
        if(this.value)
          this.value = this.value.trim();
        sReturnValue = oElement.value;
        break;
      case "select-one" :
        sReturnValue = oElement.options[oElement.selectedIndex].value;
        break;
      case "select-multiple" :
        var i, iOptions = oElement.options.length;
        for(i=0; i<iOptions; i++)
          if(oElement.options[i].selected && oElement.options[i].value.toString().trim())
          {
            sReturnValue = true;
            break;
          }
        break;
      case "radio" : case "checkbox" :
        if(oElement.checked)
          sReturnValue = oElement.value ? oElement.value : true;
        break;
    }
    return sReturnValue;
  }
  /*********************************************************************
  Method:   Validation.setup
  Purpose:  Set up methods and event handlers for all forms and elements
  Inputs:   none
  Returns:  undefined
  *********************************************************************/
  this.setup=function ()
  {
    // Fan through forms on page to perform initializations
    var i,oForm,iForms=document.forms.length;
    for(i=0; i<iForms; i++){
      oForm=document.forms[i];
      if(!oForm.bProcessed)
      {

        // *************************************
        // Capture and replace onsubmit event handler
        var fnSubmit=oForm.onsubmit;

        // *************************************
        // Create new onsubmit event handler
        // *************************************
        oForm.onsubmit=function ()
        {
          // Execute onbeforevalidate processing
          if(typeof this.onbeforevalidate=="function" && this.onbeforevalidate()==false)
            return false;
          if(this.doValidation)
          {
            doValidation = this.doValidation.value-0 == 1;
          } else {
            doValidation = true;
          }
          if(doValidation)
          {
            var i, oElement, iElements=this.elements.length;
            // Validate individual elements
            for(i=0;i<iElements;i++)
            {
              oElement=this.elements[i];
              oElement.ERROR = false;
              // Perform default validation for element
              if (oElement.valid())
              {
                if(oElement.RAISED)
                {
                  oElement.style.backgroundColor = oElement.SAVEDBGD;
                }
              }
            }
            if (Validation.Err.Count)
            {
              Validation.Err.raise();
              return false;
            }
          }
          // Execute onaftervalidate processing
          if(typeof this.onaftervalidate=="function" && this.onaftervalidate()==false)
            return false;

          // Perform original onsubmit event handler
          if (fnSubmit && fnSubmit()==false)
            return false;
        }
        oForm.bProcessed=true;
      }

      // *************************************
      // Create Input methods
      var j, iElements=oForm.elements.length;
      for(j=0; j<iElements; j++)
      {
        var oElement=oForm.elements[j];
        if(!oElement.bProcessed)
        {
          /**********************************************
          Method:   Input.valid
          Purpose:  Validate an element based on the
                    attributes provided in the HTML text
          Inputs:   none
          Returns:  boolean
          **********************************************/
          oElement.valid=function ()
          {
            if(!this.CLEAR)
            {
              var sValue = getValueOf(this);
              // ==============
              // REQUIRED
              if(this.REQUIRED && !sValue)
              {
                Validation.Err.add(this, "Please enter a value");
                 return false;
              }
              // ==============
              // SIGNED
              var bSigned=this.SIGNED;
              // ==============
              // FLOAT
              if (this.FLOAT && sValue)
              {
                var re=new RegExp("^"+((bSigned)?"-?":"")+"(\\d*(,?\\d{3})*\\.?\\d+|\\d+(,?\\d{3})*\\.?\\d*)$");
                if (!re.test(sValue))
                {
                  Validation.Err.add(this, "Please enter a number");
                  return false;
                }
                // --------------
                // MIN
                var iMin = this.MIN;
                if(iMin==parseFloat(iMin) && sValue.replace(/,/,"")<iMin)
                {
                  Validation.Err.add(this, "Please enter a value greater than or equal to "+formatNumber(iMin));
                  return false;
                }
                // --------------
                // MAX
                var iMax = this.MAX;
                if(iMax==parseFloat(iMax) && sValue.replace(/,/,"")>iMax)
                {
                  Validation.Err.add(this, "Please enter a value less than or equal to "+formatNumber(iMax));
                  return false;
                }
              }
              // ==============
              // AMOUNT
              if (this.AMOUNT && sValue)
              {
                var sSigned = "(\\$?-?|-?\\$?)";
                var re = new RegExp("^"+((bSigned)?sSigned:"\\$?")+"((\\d{1,3})*(,?\\d{3})*\\.?\\d{2}|\\d{1,3}(,?\\d{3})*\\.?(\\d{2})?)$");
                if(!re.test(sValue))
                {
                  Validation.Err.add(this, "Please enter a dollar amount");
                  return false;
                }
                // --------------
                // MIN
                var iMin = this.MIN;
                if(iMin==parseFloat(iMin) && sValue.replace(/[\$,]/,"")<iMin)
                {
                  Validation.Err.add(this, "Please enter a value greater than or equal to $"+formatNumber(iMin));
                  return false;
                }
                // --------------
                // MAX
                var iMax = this.MAX;
                if(iMax==parseFloat(iMax) && sValue.replace(/[\$,]/,"")>iMax)
                {
                  Validation.Err.add(this, "Please enter a value less than or equal to $"+formatNumber(iMax));
                  return false;
                }
              }
              // ==============
              // INTEGER
              if (this.INTEGER && sValue)
              {
  //              var re=new RegExp("^"+((bSigned)?"-?":"")+"\\d{1,3}((,)?\\d{3})*$");
  //            kludge to satisfy Netscape 4.77 otherwise numbers without commas fail:
                var re=new RegExp("^"+((bSigned)?"-?":"")+"([0-9][0-9]?[0-9]?)(,?\\d{3})*$");
                if (!re.test(sValue))
                {
                  Validation.Err.add(this, "Please enter an integer");
                  return false;
                }
                // --------------
                // MIN
                var iMin = this.MIN;
                if(iMin==parseInt(iMin) && sValue.replace(/,/,"")<iMin)
                {
                  Validation.Err.add(this, "Please enter a value greater than or equal to "+formatNumber(iMin));
                  return false;
                }
                // --------------
                // MAX
                var iMax = this.MAX;
                if(iMax==parseInt(iMax) && sValue.replace(/,/,"")>iMax)
                {
                  Validation.Err.add(this, "Please enter a value less than or equal to "+formatNumber(iMax));
                  return false;
                }
              }
              // ==============
              // NUMBER
              if (this.NUMBER && sValue)
              {
                var re=new RegExp("^(\\d)+$");
                if (!re.test(sValue))
                {
                  Validation.Err.add(this, "Please enter a number");
                  return false;
                }
                // only evaluate these length functions if NUMBER; error messages are different for STRINGS
                // --------------
                // MINLENGTH
                if(sValue && this.MINLENGTH && isNum(this.MINLENGTH) && sValue.length<this.MINLENGTH)
                {
                  Validation.Err.add(this, "Please enter a number with at least " + formatNumber(this.MINLENGTH) + " digits");
                  return false;
                }
                // --------------
                // MAXLENGTH
                if(sValue && this.MAXLENGTH && isNum(this.MAXLENGTH) && sValue.length>this.MAXLENGTH)
                {
                  Validation.Err.add(this, "Please enter a number with " + formatNumber(this.MAXLENGTH) + " or fewer digits");
                  return false;
                }
                // --------------
                // EXACTLENGTH
                if(sValue && this.EXACTLENGTH && isNum(this.EXACTLENGTH) && sValue.length-0!=this.EXACTLENGTH-0)
                {
                  if(this.EXACTLENGTH-0 == 1)
                  {
                    Validation.Err.add(this, "Please enter a number with 1 digit");
                  } else {
                    Validation.Err.add(this, "Please enter a number with " + formatNumber(this.EXACTLENGTH) + " digits");
                  }
                  return false;
                }
              } else {
                // only evaluate these length functions if not NUMBER; error messages are different for NUMBERS
                // --------------
                // MINLENGTH
                if(sValue && this.MINLENGTH && isNum(this.MINLENGTH) && sValue.length<this.MINLENGTH)
                {
                  if(this.MINLENGTH-0 == 1)
                  {
                    Validation.Err.add(this, "Please enter a value with at least 1 character");
                  } else {
                    Validation.Err.add(this, "Please enter a value with at least " + formatNumber(this.MINLENGTH) + " characters");
                  }
                  return false;
                }
                // --------------
                // MAXLENGTH
                if(sValue && this.MAXLENGTH && isNum(this.MAXLENGTH) && sValue.length>this.MAXLENGTH)
                {
                  if(this.EXACTLENGTH-0 == 1)
                  {
                    Validation.Err.add(this, "Please enter a value with 1 character");
                  } else {
                    Validation.Err.add(this, "Please enter a value with " + formatNumber(this.MAXLENGTH) + " or fewer characters");
                  }
                  return false;
                }
                // --------------
                // EXACTLENGTH
                if(sValue && this.EXACTLENGTH && isNum(this.EXACTLENGTH) && sValue.length-0!=this.EXACTLENGTH-0)
                {
                  if(this.EXACTLENGTH-0 == 1)
                  {
                    Validation.Err.add(this, "Please enter a value with 1 character");
                  } else {
                    Validation.Err.add(this, "Please enter a value with " + formatNumber(this.EXACTLENGTH) + " characters");
                  }
                  return false;
                }
              }
              // ==============
              // DATE
              if (this.DATE && sValue)
              {
                // Set default date format
                var sFormat = "MM/DD/YYYY";
                if (!checkDate(sValue,sFormat))
                {
                  Validation.Err.add(this, "Please enter a date as MM/DD/YYYY");
                  return false;
                }
              }
              // ==============
              // REGEXP
              var oRegexp=this.REGEXP;
              if(oRegexp && oRegexp.constructor==RegExp && sValue)
              {
                if(!oRegexp.test(sValue))
                {
                  Validation.Err.add(this, "Please enter a valid value");
                  return false;
                }
              }
              // ==============
              // PHONE
              if(this.PHONE && sValue)
              {
                var sPhone  = sValue.replace(/\D/g,"");
                var iDigits = sPhone.length;
                if( !(iDigits-0==10 || iDigits-0==11 && /^1/.test(sPhone)) )
                {
                  Validation.Err.add(this, "Please enter a valid phone number");
                  return false;
                } else {
                  if (/^1/.test(sPhone)) {
                    this.value=sPhone.substring(1)
                  } else {
                    this.value=sPhone
                  }
                }
              }
              // ==============
              // SSN
              if(this.SSN && sValue)
              {
                if(!/^\d{3}-?\d{2}-?\d{4}$/.test(sValue))
                {
                  Validation.Err.add(this, "Please enter a valid social security number");
                  return false;
                }
              }
              // ==============
              // EMAIL
              if(this.EMAIL && sValue)
              {
                if(!/^[\w_-]+(\.[\w_-]+)*@[\w_-]+(\.[\w_-]+)*\.\w{2,4}$/i.test(sValue))
                {
                  Validation.Err.add(this, "Please enter a valid email address");
                  return false;
                }
              }
              // ==============
              // ZIP Code
              if(this.ZIP && sValue)
              {
                if(!/^\d{5}(-?\d{4})?$/.test(sValue))
                {
                  Validation.Err.add(this, "Please enter a valid ZIP code");
                  return false;
                }
              }
              // ==============
              // EQUAL
              var vEqual=typeof this.EQUAL=="object";
              if(vEqual && sValue)
              {
                vEqual = this.EQUAL["fields"];
                if(vEqual)
                {
                  // If not an array, create one
                  if(vEqual.constructor!=Array)
                    vEqual = vEqual.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vEqual.length;
                  var success=true;
                  for(i=0; i<iFields; i++)
                  {
                    var oNewElement =
                      (vEqual[i].form)
                      ? vEqual[i]
                      : this.form.elements[vEqual[i].trim()];
                    if(oNewElement)
                      if(getValueOf(oNewElement)!=sValue)
                      {
                        success = false;
                        break;
                      }
                  }
                  if(!success)
                  {
                    Validation.Err.add(this, this.EQUAL["msg"]?this.EQUAL["msg"]:"Please enter a value");
                    for(i=0; i<iFields; i++)
                    {
                      var oNewElement =
                        (vEqual[i].form)
                        ? vEqual[i]
                        : this.form.elements[vEqual[i].trim()];
                      oNewElement.NOMSG = true;
                      Validation.Err.add(oNewElement, '');
                    }
                  }
                  return success;
                }
              }
              // ==============
              // NOTEQUAL
              var vNotEqual=typeof this.NOTEQUAL=="object";
              if(vNotEqual && sValue)
              {
                vNotEqual = this.NOTEQUAL["fields"];
                if(vNotEqual)
                {
                  // If not an array, create one
                  if(vNotEqual.constructor!=Array)
                    vNotEqual = vNotEqual.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vNotEqual.length;
                  var success=true;
                  for(i=0; i<iFields; i++)
                  {
                    var oNewElement =
                      (vNotEqual[i].form)
                      ? vNotEqual[i]
                      : this.form.elements[vNotEqual[i].trim()];
                    if(oNewElement)
                      if(getValueOf(oNewElement) == sValue)
                      {
                        success = false;
                        break;
                      }
                  }
                  if(!success)
                  {
                    Validation.Err.add(this, this.NOTEQUAL["msg"]?this.NOTEQUAL["msg"]:"Please enter a value");
                    for(i=0; i<iFields; i++)
                    {
                      var oNewElement =
                        (vNotEqual[i].form)
                        ? vNotEqual[i]
                        : this.form.elements[vNotEqual[i].trim()];
                      oNewElement.NOMSG = true;
                      Validation.Err.add(oNewElement, '');
                    }
                  }
                  return success;
                }
              }
              // ==============
              // OR
              var vOr=typeof this.OR=="object";
              if(vOr && !sValue)
              {
                vOr = this.OR["fields"];
                if(vOr)
                {
                  // If not an array, create one
                  if(vOr.constructor!=Array)
                    vOr = vOr.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vOr.length;
                  var bValue=false;
                  for(i=0; i<iFields; i++)
                  {
                    var oNewElement =
                      (vOr[i].form)
                      ? vOr[i]
                      : this.form.elements[vOr[i].trim()];
                    if(oNewElement)
                      bValue |= !!getValueOf(oNewElement);
                  }
                  if(!bValue)
                  {
                    Validation.Err.add(this, this.OR["msg"]?this.OR["msg"]:"Please enter a value");
                    for(i=0; i<iFields; i++)
                    {
                      var oNewElement =
                        (vOr[i].form)
                        ? vOr[i]
                        : this.form.elements[vOr[i].trim()];
                      oNewElement.NOMSG = true;
                      Validation.Err.add(oNewElement, '');
                    }
                    return false;
                  }
                }
              }
              // ==============
              // ORIF
              var vOr=typeof this.ORIF=="object";
              if(vOr && sValue)
              {
                vOr = this.ORIF["fields"];
                if(vOr)
                {
                  // If not an array, create one
                  if(vOr.constructor!=Array)
                    vOr = vOr.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vOr.length;
                  var bValue=false;
                  for(i=0; i<iFields; i++)
                  {
                    var oNewElement =
                      (vOr[i].form)
                      ? vOr[i]
                      : this.form.elements[vOr[i].trim()];
                    if(oNewElement)
                      bValue |= !!getValueOf(oNewElement);
                  }
                  if(!bValue)
                  {
                    Validation.Err.add(this, this.ORIF["msg"]?this.ORIF["msg"]:"Please enter a value");
                    for(i=0; i<iFields; i++)
                    {
                      var oNewElement =
                        (vOr[i].form)
                        ? vOr[i]
                        : this.form.elements[vOr[i].trim()];
                      oNewElement.NOMSG = true;
                      Validation.Err.add(oNewElement, '');
                    }
                    return false;
                  }
                }
              }
              // ==============
              // ORMATCH
              var vOrMatch=typeof this.ORMATCH=="object";
              if(vOrMatch && sValue && this.ORMATCH["matchText"] == sValue)
              {
                vOrMatch = this.ORMATCH["fields"];
                if(vOrMatch)
                {
                  // If not an array, create one
                  if(vOrMatch.constructor!=Array)
                    vOrMatch = vOrMatch.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vOrMatch.length;
                  var bValue=false;
                  for(i=0; i<iFields; i++)
                  {
                    var oNewElement =
                      (vOrMatch[i].form)
                      ? vOrMatch[i]
                      : this.form.elements[vOrMatch[i].trim()];
                    if(oNewElement)
                      bValue |= !!getValueOf(oNewElement);
                  }
                  if(!bValue)
                  {
                    Validation.Err.add(this, this.ORMATCH["msg"]?this.ORMATCH["msg"]:"Please enter a value");
                    for(i=0; i<iFields; i++)
                    {
                      var oNewElement =
                        (vOrMatch[i].form)
                        ? vOrMatch[i]
                        : this.form.elements[vOrMatch[i].trim()];
                      oNewElement.NOMSG = true;
                      Validation.Err.add(oNewElement, '');
                    }
                    return false;
                  }
                }
              }
              // ==============
              // NULLON
              var vNullOn=typeof this.NULLON=="object";
              if(vNullOn && sValue)
              {
                vNullOn = this.NULLON["fields"];
                if(vNullOn)
                {
                  // If not an array, create one
                  if(vNullOn.constructor!=Array)
                    vNullOn = vNullOn.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vNullOn.length;
                  for(i=0; i<iFields; i++)
                  {
                    var oNewElement =
                      (vNullOn[i].form)
                      ? vNullOn[i]
                      : this.form.elements[vNullOn[i].trim()];
                    if(oNewElement)
                    {
                      if(getValueOf(oNewElement))
                      {
                        Validation.Err.add(this, this.NULLON["msg"]?this.NULLON["msg"]:"Please enter a value");
                        for(i=0; i<iFields; i++)
                        {
                          var oNewElement =
                            (vNullOn[i].form)
                            ? vNullOn[i]
                            : this.form.elements[vNullOn[i].trim()];
                          oNewElement.NOMSG = true;
                          Validation.Err.add(oNewElement, '');
                        }
                        Validation.Err.add(oNewElement, "Please enter a value");
                        return false;
                      }
                    }
                  }
                  return true
                }
              }
              // ==============
              // NULLOFF
              var vNullOff=typeof this.NULLOFF=="object";
              if(vNullOff && !sValue)
              {
                vNullOff = this.NULLOFF["fields"];
                if(vNullOff)
                {
                  // If not an array, create one
                  if(vNullOff.constructor!=Array)
                    vNullOff = vNullOff.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vNullOff.length;
                  for(i=0; i<iFields; i++)
                  {
                    var oNewElement =
                      (vNullOff[i].form)
                      ? vNullOff[i]
                      : this.form.elements[vNullOff[i].trim()];
                    if(oNewElement)
                    {
                      if(getValueOf(oNewElement))
                      {
                        Validation.Err.add(this, this.NULLOFF["msg"]?this.NULLOFF["msg"]:"Please enter a value");
                        for(i=0; i<iFields; i++)
                        {
                          var oNewElement =
                            (vNullOff[i].form)
                            ? vNullOff[i]
                            : this.form.elements[vNullOff[i].trim()];
                          oNewElement.NOMSG = true;
                          Validation.Err.add(oNewElement, '');
                        }
                        Validation.Err.add(oNewElement, "Please enter a value");
                        return false;
                      }
                    }
                  }
                  return true
                }
              }
              // ==============
              // AND
              var vAnd=this.AND;
              if(vAnd && sValue)
              {
                // If not an array, create one
                if(vAnd.constructor!=Array)
                  vAnd = vAnd.toString().split(/,/);
                // Require each element in the list
                var i, iFields=vAnd.length;
                success = true;
                for(i=0; i<iFields; i++)
                {
                  var oNewElement =
                    (vAnd[i].form)
                    ? vAnd[i]
                    : this.form.elements[vAnd[i].trim()];
                  if(oNewElement)
                  {
                    if(!getValueOf(oNewElement))
                    {
                      Validation.Err.add(oNewElement, "Please enter a value");
                      success = false;
                    }
                  }
                }
                return success;
              }
              // ==============
              // ANDON
              var vAnd=this.ANDON;
              if(vAnd && sValue)
              {
                // If not an array, create one
                if(vAnd.constructor!=Array)
                  vAnd = vAnd.toString().split(/,/);
                // Require each element in the list
                var i, iFields=vAnd.length;
                success = true;
                for(i=0; i<iFields; i++)
                {
                  var oNewElement =
                    (vAnd[i].form)
                    ? vAnd[i]
                    : this.form.elements[vAnd[i].trim()];
                  if(oNewElement)
                  {
                    if(!getValueOf(oNewElement))
                    {
                      Validation.Err.add(oNewElement, "Please enter a value");
                      success = false;
                    }
                  }
                }
                return success;
              }
              // ==============
              // ANDOFF
              var vAnd=this.ANDOFF;
              if(vAnd && !sValue)
              {
                // If not an array, create one
                if(vAnd.constructor!=Array)
                  vAnd = vAnd.toString().split(/,/);
                // Require each element in the list
                var i, iFields=vAnd.length;
                success = true;
                for(i=0; i<iFields; i++)
                {
                  var oNewElement =
                    (vAnd[i].form)
                    ? vAnd[i]
                    : this.form.elements[vAnd[i].trim()];
                  if(oNewElement)
                  {
                    if(!getValueOf(oNewElement))
                    {
                      Validation.Err.add(oNewElement, "Please enter a value");
                      success = false;
                    }
                  }
                }
                return success;
              }
              // ==============
              // ANDMATCH
              var vAnd=typeof this.ANDMATCH=="object";
              if(vAnd && sValue && this.ANDMATCH["matchText"] == sValue)
              {
                vAnd = this.ANDMATCH["fields"];
                // If not an array, create one
                if(vAnd.constructor!=Array)
                  vAnd = vAnd.toString().split(/,/);
                // Require each element in the list
                var i, iFields=vAnd.length;
                success = true;
                for(i=0; i<iFields; i++)
                {
                  var oNewElement =
                    (vAnd[i].form)
                    ? vAnd[i]
                    : this.form.elements[vAnd[i].trim()];
                  if(oNewElement)
                  {
                    if(!getValueOf(oNewElement))
                    {
                      Validation.Err.add(oNewElement, "Please enter a value");
                      success = false;
                    }
                  }
                }
                return success;
              }
              // ==============
              // ANDONMULT
              var vAnd=typeof this.ANDONMULT=="object";
              if(vAnd && sValue)
              {
                vAnd = this.ANDONMULT["and-fields"];
                // If not an array, create one
                if(vAnd.constructor!=Array)
                  vAnd = vAnd.toString().split(/,/);
                // Require each element in the list
                var i, iAndFields=vAnd.length;
                success = true;
                verify  = true;
                for(i=0; i<iAndFields; i++)
                {
                  var oNewElement =
                    (vAnd[i].form)
                    ? vAnd[i]
                    : this.form.elements[vAnd[i].trim()];
                  if(oNewElement) if(!getValueOf(oNewElement)) verify = false;
                }
                if(verify)
                {
                  vReq = this.ANDONMULT["req-fields"];
                  // If not an array, create one
                  if(vReq.constructor!=Array)
                    vReq = vReq.toString().split(/,/);
                  // Require each element in the list
                  var i, iReqFields=vReq.length;
                  success = true;
                  for(i=0; i<iReqFields; i++)
                  {
                    var oNewElement =
                      (vReq[i].form)
                      ? vReq[i]
                      : this.form.elements[vReq[i].trim()];
                    if(oNewElement) if(!getValueOf(oNewElement)) success = false;
                  }
                }
                if(!success)
                {
                  Validation.Err.add(this, this.ANDONMULT["msg"]?this.ANDONMULT["msg"]:'Please enter a value');
                  for(i=0; i<iAndFields; i++)
                  {
                    var oNewElement =
                      (vAnd[i].form)
                      ? vAnd[i]
                      : this.form.elements[vAnd[i].trim()];
                    oNewElement.NOMSG = true;
                    Validation.Err.add(oNewElement, '');
                  }
                  for(i=0; i<iReqFields; i++)
                  {
                    var oNewElement =
                      (vReq[i].form)
                      ? vReq[i]
                      : this.form.elements[vReq[i].trim()];
                    oNewElement.NOMSG = true;
                    Validation.Err.add(oNewElement, '');
                  }
                }
                return success;
              }
              // ==============
              // ANDOFFMULT
              var vAnd=typeof this.ANDOFFMULT=="object";
              if(vAnd && !sValue)
              {
                vAnd = this.ANDOFFMULT["and-fields"];
                // If not an array, create one
                if(vAnd.constructor!=Array)
                  vAnd = vAnd.toString().split(/,/);
                // Require each element in the list to be empty
                var i, iAndFields=vAnd.length;
                success = true;
                verify  = true;
                for(i=0; i<iAndFields; i++)
                {
                  var oNewElement =
                    (vAnd[i].form)
                    ? vAnd[i]
                    : this.form.elements[vAnd[i].trim()];
                  if(oNewElement) if(getValueOf(oNewElement)) verify = false;
                }
                if(verify)
                {
                  vReq = this.ANDOFFMULT["req-fields"];
                  // If not an array, create one
                  if(vReq.constructor!=Array)
                    vReq = vReq.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vReq.length;
                  success = true;
                  for(i=0; i<iFields; i++)
                  {
                    var oNewElement =
                      (vReq[i].form)
                      ? vReq[i]
                      : this.form.elements[vReq[i].trim()];
                    if(oNewElement) if(!getValueOf(oNewElement)) success = false;
                  }
                }
                if(!success)
                {
                  Validation.Err.add(this, this.ANDOFFMULT["msg"]?this.ANDOFFMULT["msg"]:'Please enter a value');
                  for(i=0; i<iAndFields; i++)
                  {
                    var oNewElement =
                      (vAnd[i].form)
                      ? vAnd[i]
                      : this.form.elements[vAnd[i].trim()];
                    oNewElement.NOMSG = true;
                    Validation.Err.add(oNewElement, '');
                  }
                  for(i=0; i<iReqFields; i++)
                  {
                    var oNewElement =
                      (vReq[i].form)
                      ? vReq[i]
                      : this.form.elements[vReq[i].trim()];
                    oNewElement.NOMSG = true;
                    Validation.Err.add(oNewElement, '');
                  }
                }
                return success;
              }
              // ==============
              // DATE3
              var vDate3=typeof this.DATE3=="object";
              if(vDate3 && sValue)
              {
                vDate3 = this.DATE3["fields"];
                if(vDate3)
                {
                  // If not an array, create one
                  if(vDate3.constructor!=Array)
                    vDate3 = vDate3.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vDate3.length;
                  var bValue=false;
                  if (iFields = 2)
                  {
                    var DateString = (sValue + "/" + this.form.elements[vDate3[0].name].value + "/" + this.form.elements[vDate3[1].name].value).toString();
              			var myDate = new Date(DateString);
              			if(myDate.getMonth()+1 == sValue-0) bValue = true;
                  }
                  if(!bValue)
                  {
                    Validation.Err.add(this, this.DATE3["msg"]?this.DATE3["msg"]:'Please enter a value');
                    for(i=0; i<iFields; i++)
                    {
                      var oNewElement =
                        (vDate3[i].form)
                        ? vDate3[i]
                        : this.form.elements[vDate3[i].trim()];
                      oNewElement.NOMSG = true;
                      Validation.Err.add(oNewElement, '');
                    }
                    return false;
                  }
                }
              }
              // ==============
              // DATEORDER
              var vDateOrder=typeof this.DATEORDER=="object";
              if(vDateOrder && sValue)
              {
                vDateOrder = this.DATEORDER["fields"];
                if(vDateOrder)
                {
                  // If not an array, create one
                  if(vDateOrder.constructor!=Array)
                    vDateOrder = vDateOrder.toString().split(/,/);
                  // Require each element in the list
                  var i, iFields=vDateOrder.length;
                  var bValue=true;
                  if (iFields = 5)
                  {
                    var DateString = (sValue + "/" + this.form.elements[vDateOrder[0].name].value + "/" + this.form.elements[vDateOrder[1].name].value).toString();
              			var myDate1 = new Date(DateString);
              			if(myDate1.getMonth()+1 != (sValue-0))
              			{
                      Validation.Err.add(this, 'Please enter a valid date');
                      for(i=0; i<2; i++)
                      {
                        var oNewElement =
                          (vDateOrder[i].form)
                          ? vDateOrder[i]
                          : this.form.elements[vDateOrder[i].trim()];
                        oNewElement.NOMSG = true;
                        Validation.Err.add(oNewElement, '');
                      }
              			  bValue = false;
              			}
                    var DateString = (this.form.elements[vDateOrder[2].name].value + "/" + this.form.elements[vDateOrder[3].name].value + "/" + this.form.elements[vDateOrder[4].name].value).toString();
              			var myDate2 = new Date(DateString);
              			if(myDate2.getMonth()+1 != (this.form.elements[vDateOrder[2].name].value-0))
              			{
                      Validation.Err.add(this.form.elements[vDateOrder[2].name], 'Please enter a valid date');
                      for(i=3; i<5; i++)
                      {
                        var oNewElement =
                          (vDateOrder[i].form)
                          ? vDateOrder[i]
                          : this.form.elements[vDateOrder[i].trim()];
                        oNewElement.NOMSG = true;
                        Validation.Err.add(oNewElement, '');
                      }
              			  bValue = false;
              			}
                  }
                  if(bValue)
                  {
                    if(myDate1 > myDate2)
                    {
                      bValue = false;
                      Validation.Err.add(this, this.DATEORDER["msg"]?this.DATEORDER["msg"]:'Please correct the order of the dates');
                      for(i=0; i<iFields; i++)
                      {
                        var oNewElement =
                          (vDateOrder[i].form)
                          ? vDateOrder[i]
                          : this.form.elements[vDateOrder[i].trim()];
                        oNewElement.NOMSG = true;
                        Validation.Err.add(oNewElement, '');
                      }
                    }
                  }
                  return bValue;
                }
              }
              // ==============
              // PHONE3
              var vPhone3=typeof this.PHONE3=="object";
              if(vPhone3 && sValue)
              {
                vPhone3 = this.PHONE3["fields"];
                if(vPhone3)
                {
                  // If not an array, create one
                  if(vPhone3.constructor!=Array)
                    vPhone3 = vPhone3.toString().split(/,/);
                  // Check each element in the list
                  var i, iFields=vPhone3.length;
                  var bValue=true;
                  if (iFields = 2)
                  {
                    var re=new RegExp("^(\\d)+$");
                    if(!re.test(sValue)||sValue.length!=3)
                    {
                      bValue = false;
                    }
                    if(!re.test(this.form.elements[vPhone3[0].name].value)||this.form.elements[vPhone3[0].name].value.length!=3)
                    {
                      bValue = false;
                    }
                    if(!re.test(this.form.elements[vPhone3[1].name].value)||this.form.elements[vPhone3[1].name].value.length!=4)
                    {
                      bValue = false;
                    }
                  }
                  if(!bValue)
                  {
                    Validation.Err.add(this, this.PHONE3["msg"]?this.PHONE3["msg"]:'Please enter a value');
                    for(i=0; i<iFields; i++)
                    {
                      var oNewElement =
                        (vPhone3[i].form)
                        ? vPhone3[i]
                        : this.form.elements[vPhone3[i].trim()];
                      oNewElement.NOMSG = true;
                      Validation.Err.add(oNewElement, '');
                    }
                    return false;
                  }
                }
              }
              // ==============
              // NOSPACE
              if (this.NOSPACE && this.value)
                this.value=this.value.replace(/\s/g,"");
              // ==============
              // UPPERCASE
              if (this.UPPERCASE && this.value)
                this.value=this.value.toUpperCase();
              // ==============
              // LOWERCASE
              if (this.LOWERCASE && this.value)
                this.value=this.value.toLowerCase();
            }
            // Perform onvalidate event handler
            if(typeof this.onvalidate=="function" && this.onvalidate()==false)
              return false;

            return true;
          }
          oElement.bProcessed=true;
        }
      }
    }
  }
  // Limit use of script to valid environments
  if("".replace && window.RegExp)
  {
    /*********************************************************************
    Method:   String.trim
    Purpose:  Removing leading and trailing spaces
    Inputs:   none
    Returns:  string
    *********************************************************************/
    String.prototype.trim=function ()
    {
      return this.replace(/^\s+|\s+$/g,"");
    }

    // Form setup
    if(document.forms)
    {
      this.setup();
      this.Err=new Err;
    }
  }
}

Validation=new Validation;
