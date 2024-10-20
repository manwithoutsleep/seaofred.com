/*********************************************************************
JavaScript 1.2 Validation Script (IE and Netscape)
  version 2.0 9/29/2003
  by Brad Harris (brad@southcountysound.com)

This file contains the documentation for javascript code supplied
in the following file:

    i_validation.asp - javascript code file

*********************************************************************/
/*********************************************************************

  *****************************
  ** BASIC DOCUMENTATION ******
  *****************************

  Following all forms on a Web page add these lines, once for each
  form on the page which needs validation:

    <script language="javascript" type="text/javascript">
      <!--
      with (document.FormName)
      {
        ...
      }
      //-->
    </script>
    <script language="javascript" src="<%= site_root %>i_validation.asp"></script>

  The last line (the one with the i_validation.asp reference) need only be
  included once per page. The rest of this code block must be repeated once
  per form on the page.

  In the with statement change FormName to the name of the form being validated.

  Inside the with clause (where the ... is above) add as many form validation
  items as needed. Select any combination of validation fields from the list
  below.

  *****************************
  ** SKIPPING VALIDATION ******
  *****************************

  To skip validation for a form with multiple submit buttons, add the following
  field to the form:

		<input type="hidden" name="doValidation" value="1">

  Then each submit button on the form must have the following event handler:

    onclick="this.form.doValidation.value=1"

  For buttons which should validate before submitting the value should be set to 1.
  For buttons which should NOT validate, such as a cancel button, the value should
  be set to 0. Any other settings will cause unpredictable results. If the hidden
  doValidation field is not present in the form then validation will always occur.

  For example:

    <form name="myForm">
      <input type="hidden" name="doValidation" value="1">
      <input type="submit" name="btnSubmit"    value="submit" onclick="this.form.doValidation=1">
      <input type="submit" name="btnCancel"    value="cancel" onclick="this.form.doValidation=0">
    </form>

  This form will only validate when the Submit button is clicked.

  This differs from use of the .CLEAR function described below in that this method
  bypasses validation entirely. It will not support validation of a small portion
  of a form, such as the case of submission of a draft version. If you need to
  validate any fields on the form at all then you must use the .CLEAR function to
  removed all validation from unnecessary fields.

  *****************************
  *** AVAILABLE VALIDATIONS ***
  *****************************

    REQUIRED:      this field requires a value
    SIGNED:        allow negative numbers
    FLOAT:         must be a floating point number
      MIN:         minimum acceptable value for associated FLOAT
      MAX:         maximum acceptable value for associated FLOAT
    AMOUNT:        must be a dollar amount, dollar sign & decimal are optional
      MIN:         minimum acceptable value for associated AMOUNT
      MAX:         maximum acceptable value for associated AMOUNT
    INTEGER:       must be an integer value
      MIN:         minimum acceptable value for associated INTEGER
      MAX:         maximum acceptable value for associated INTEGER
    NUMBER:        must be a string of numbers, no letters or other characters
      MINLENGTH:   maximum number of digits allowed in associated NUMBER
      MAXLENGTH:   minimum number of digits allowed in associated NUMBER
      EXACTLENGTH: exact number of digits allowed in associated NUMBER
    MINLENGTH:     maximum number of characters allowed in non-NUMBER field
    MAXLENGTH:     minimum number of characters allowed in non-NUMBER field
    EXACTLENGTH:   exact number of characters allowed in non-NUMBER field
    DATE:          must be a valid date in a single field
    DATE3:         must be a valid date in three fields
    DATEORDER:     checks for 2 valid dates (DATE3 format) and 1st must be earlier than 2nd
    REGEXP:        must match entered Regular Expression
    PHONE:         must be a valid phone number (dashes optional)
    PHONE3:        must be a valid phone number in three fields
    SSN:           must be a valid social security number (dashes optional)
    EMAIL:         must be a valid email address
    ZIP:           must be a valid zip code (5 or 9 digits, dash optional)
    EQUAL:         all listed fields MUST have the same value as the root field
    NOTEQUAL:      all listed fields CANNOT have the same value as the root field
    OR:            at least one of the listed fields must have a value
    ORIF:          if this field has a value, at least one of the listed fields must have a value
    NULLON:        if this field has a value, none of the listed fields can have values
    NULLOFF:       if this field has no value, none of the listed fields can have values
    AND:           if this field has a value, all listed fields must also have values (same as ANDON)
    ANDON:         if this field has a value, all listed fields must also have values (same as AND)
    ANDOFF:        if this field is empty, all listed fields must have values
    ANDMATCH:      if this field has a specific value, all listed fields must also have values
    ANDONMULT:     if all fields in 1st set have values, then all listed fields must have values
    ANDOFFMULT:    if no fields in 1st set have values, then all listed fields must have values
    NOSPACE:       all white space is removed from the value
    UPPERCASE:     value is converted to all upper case characters
    LOWERCASE:     value is converted to all lower case characters
    CLEAR:         cancels any previously defined rules for this field

  Most entries will take one of these following forms:

    fieldName.VALIDATION = true;

  Or:

    fieldName.VALIDATION = value;

  Where fieldName is the name of the <form> field in the HTML and value is
  the value associated with that validation.

  For example:

    firstname.REQUIRED   = true;
    lastname.REQUIRED    = true;
    qty.SIGNED           = true;
    qty.INTEGER          = true;
    qty.MIN              = 5;
    qty.MAX              = 1000;
    areacode.NUMBER      = true;
    areacode.EXACTLENGTH = 3;
    phone.REQUIRED       = true;
    phone.PHONE          = true;

  The exceptions are DATE3, PHONE3, EQUAL, AND, OR, and NULL, used as follows:

  *****************************
  ** EQUAL ********************
  *****************************

    firstname.EQUAL = 
    {
      "fields" : new Array(lname, city),
      "msg"    : "Please enter the same value in the First Name, Last Name, and City fields"
    }

  This specifies that the value entered in the firstname field must
  also be entered in the lastname and city fields (all fields must
  be the same).

    firstname.NOTEQUAL =
    {
      "fields" : new Array(lname, city),
      "msg"    : "The Last Name and City fields cannot match the First Name field"
    }

  This specifies that the value entered in the firstname field cannot
  be entered in the lastname or city fields, though lastname and city
  could still be the same.

  *****************************
  ** AND **********************
  *****************************

    firstname.AND = new Array(lastname, address, phone, email)
    firstname.ANDON = new Array(lastname, address, phone, email)

  These two functions are identical.
  This specifies that if there is a value in the firstname field
  then the lastname, address, phone, and email fields all must
  have values in order for the form to validate successfully.

    firstname.ANDOFF = new Array(lastname, address, phone, email)

  The opposite of ANDON, this specifies that if there is NO value in
  the firstname field then the lastname, address, phone, and email
  fields all must have values in order for the form to validate
  successfully.

    firstname.ANDMATCH =
    {
      "matchText" : "Bob",
      "fields"    : new Array(lastname, address, phone, email)
    }

  Similarly, this specifies that if the value of the firstname field
  is "Bob" exactly then the lastname, address, phone, and email
  fields all must have values in order for the form to validate
  successfully.

    firstname.ANDONMULT =
    {
      "and-fields" : new Array(lastname, address),
      "req-fields" : new Array(city, state, zip),
      "msg"        : "Please enter the city, state, and zip"
    }

  This checks the root field (firstname in this case) and all the fields
  in the "and-fields" array. If each of them contains some value (or is
  checked in the case of checkboxes and radio boxes) then all of the
  fields in the "req-fields" array must also have some value.

    firstname.ANDOFFMULT =
    {
      "and-fields" : new Array(lastname, address),
      "req-fields" : new Array(city, state, zip),
      "msg"        : "Please enter the city, state, and zip"
    }

  Alternatively, this also checks the root field (firstname in this case)
  and all the fields in the "and-fields" array. In this case, though, if
  each of them is EMPTY (or unchecked in the case of checkboxes and radio
  buttons) then all of the fields in the "req-fields" array must have
  some value.

  *****************************
  ** OR ***********************
  *****************************

    firstname.OR = 
    {
      "fields" : new Array(lname, city),
      "msg"    : "Please enter your first name, your last name or your city"
    }

  This specifies that at least one of the firstname, lastname, or city
  fields must be specified.

    firstname.ORIF = 
    {
      "fields" : new Array(lname, city),
      "msg"    : "Please enter your first name, your last name or your city"
    }

  This specifies that if firstname is NOT empty, at least one of the
  firstname, lastname, or city fields must be specified.

    firstname.ORMATCH =
    {
      "matchText" : "Bob",
      "fields"    : new Array(lastname, address, phone, email),
      "msg"       : "Please enter a value in the last name, address, phone, or email field"
    }

  Similar to ANDMATCH, this specifies that if the value of the firstname field
  is "Bob" exactly then at least one of the fields lastname, address, phone,
  or email must have some value in order for the form to validate
  successfully.

  *****************************
  ** NULL *********************
  *****************************

    checkbox[0].NULLON = 
    {
      "fields" : new Array(fname, lname, city),
      "msg"    : "Since you've enabled the checkbox you can't have values in First Name, Last Name, or City"
    }

  As the message says, if the checkbox is enabled then all of the fields
  in the Array must be left blank.

    checkbox[0].NULLOFF = 
    {
      "fields" : new Array(fname, lname, city),
      "msg"    : "Since you've disabled the checkbox you can't have values in First Name, Last Name, or City"
    }

  Alternatively, if the checkbox is disabled then all the fields in the
  Array must be left blank.

  These functions will work with any field in place of the checkbox. For
  NULLON it validates if that field has any value entered; for NULLOFF it
  validates if that field is empty.

  *****************************
  ** DATE3 ********************
  *****************************

    month.DATE3 = 
    {
      "fields" : new Array(date, year),
      "msg"    : "Please select a valid date"
    }

  *****************************
  ** DATEORDER ****************
  *****************************

  This option specifies that two sets of date fields must be entered
  in a specific order. It doesn't require that the fields be filled in,
  but if the first month field is filled in then two other conditions
  must be met to validate:

    1. Both dates must evaluate to valid dates
    2. The second date must be later than the first

  The DATE3 field is not necessary for fields included in a DATEORDER
  validation since DATEORDER validates both dates.

  To require that the dates also be filled in you need only set the
  REQUIRED on the first month field.

  The fields MUST be entered in the order listed below for this to
  validate properly.

    month.DATEORDER = 
    {
      "fields" : new Array(date, year, month2, date2, year2),
      "msg"    : "Please enter an end date which is later than the start date"
    }

  *****************************
  ** PHONE3 *******************
  *****************************

    areacode.PHONE3 = 
    {
      "fields" : new Array(phoneprefix, phonesuffix),
      "msg"    : "Please enter a valid phone number"
    }

  *****************************
  ** Reporting Fields *********
  *****************************

  You can also use these fields to assist in error reporting:

    NAME: The name of the field to be reported in the error message
    MSG:  The text of the message to be reported (supercedes the NAME field)

  Examples:

    firstname.NAME = "First Name"
    firstname.MSG  = "Please enter your first name"

  *****************************
  ** Concepts & Conventions ***
  *****************************

  As a programming convention, and to make reading of the code easier, I
  always give each form field a NAME entry, and group the NAME fields
  together. Following the block of NAME fields I list any form fields
  which may require special MSG fields. Thirdly I list all fields which
  are REQUIRED on the page. This groups the main portion of the validation
  into easy-to-read sections.

  Following the list of REQUIRED fields I place any format validations
  which can be described on a single line, such as NUMBER, SSN, EMAIL,
  and ZIP. I usually place these lines in the same order that they appear
  on the form. Following this I place any AND and ANDON groupings, then
  finally the multiple-line fields such as OR, ANDOFF, DATE3, and PHONE3.

  Here is a sample code set that would be included on a page containing
  a form called MyForm:

<script language="javascript" type="text/javascript">
  <!--
    with (document.MyForm)
    {
      EmployeeNumber.NAME         = "Employee Number";
      SSN.NAME                    = "Social Security Number";
      Address1.NAME               = "Address Line 1";
      Address2.NAME               = "Address Line 2";
      City.NAME                   = "City";
      State.NAME                  = "State";
      Zip.NAME                    = "Zip";
      AnnualSalaryRange.NAME      = "Annual Salary Range";
      DesiredEntityAcronym1.NAME  = "Desired Location Choice 1";
      HoursPerWeek.NAME           = "Desired Hours Per Week";
      RefEmpName.NAME             = "Referring Employee Name"
      RefEmpAreaCode.NAME         = "Referring Employee's Area Code";
      RefEmpPhoneNumbPart1.NAME   = "Referring Employee's Phone Prefix"
      RefEmpPhoneNumbPart2.NAME   = "Referring Employee's Phone Suffix"
      ReferringEntityAcronym.NAME = "Referring Employee's Location"
      RelEmpName.NAME             = "Relative's Name";
      RelativeEntityAcronym.NAME  = "Relative's Location";

      Availability.MSG     = "Please specify when you can begin work";
      ReferralCategory.MSG = "Please specify how you learned of this position";
      ReferralSource.MSG   = "Please specify where you saw the job posting";
      PreferWeekHol[1].MSG = "You indicated you cannot work weekends, and also indicated you prefer weekends"

      EmployeeNumber.REQUIRED        = true;
      SSN.REQUIRED                   = true;
      Address1.REQUIRED              = true;
      City.REQUIRED                  = true;
      State.REQUIRED                 = true;
      Zip.REQUIRED                   = true;
      AnnualSalaryRange.REQUIRED     = true;
      DesiredEntityAcronym1.REQUIRED = true;
      HoursPerWeek.REQUIRED          = true;
      Availability.REQUIRED          = true;
      ReferralCategory.REQUIRED      = true;
      ReferralSource.REQUIRED        = true;

      EmployeeNumber.NUMBER      = true;
      EmployeeNumber.EXACTLENGTH = 10;
      SSN.SSN                    = true;
      Zip.ZIP                    = true;

      Related[0].ANDON        = new Array(RelEmpName,RelativeEntityAcronym);
      CanWorkWeekHol[1].ANDON = new Array(PreferWeekHol[1]);

      EmpStatus[0].OR =
      {
        "fields" : new Array(EmpStatus[1],EmpStatus[2]),
        "msg"    : "Please select a desired employment status"
      }
      Shift[0].OR =
      {
        "fields" : new Array(Shift[1],Shift[2],Shift[3]),
        "msg"    : "Please select a desired shift"
      }
      Shift[4].OR =
      {
        "fields" : new Array(Shift[5]),
        "msg"    : "Please select a desired day length"
      }
      CanWorkWeekHol[0].OR =
      {
        "fields" : new Array(CanWorkWeekHol[1]),
        "msg"    : "Please specify whether you can work weekends/holidays"
      }
      PreferWeekHol[0].OR =
      {
        "fields" : new Array(PreferWeekHol[1]),
        "msg"    : "Please specify whether you prefer to work weekends/holidays"
      }
      Related[0].OR =
      {
        "fields" : new Array(Related[1]),
        "msg"    : "Please specify whether you're related to anyone within BJC Healthcare"
      }
      ReferralCategory.ANDMATCH =
      {
        "matchText" : "Employee Referral",
        "fields"    : new Array(RefEmpName,RefEmpAreaCode,RefEmpPhoneNumbPart1,RefEmpPhoneNumbPart2,ReferringEntityAcronym),
        "msg"       : "If referred by an employee please provide that person's contact information"
      }
      RefEmpAreaCode.PHONE3 =
      {
        "fields" : new Array(RefEmpPhoneNumbPart1,RefEmpPhoneNumbPart2),
        "msg"    : "Please enter a valid Referral Phone Number"
      }
    }
  //-->
</script>
<script language="javascript" src="<%= site_root %>i_validation.asp"></script>

*********************************************************************/
