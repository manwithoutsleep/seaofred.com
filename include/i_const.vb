    DIM dCurrentDate, qCurrentDate, dCurrentDateOnly, dCurrentTimeOnly

    DIM sScriptName

    DIM errorList

    DIM sPageTitle

    DIM nextPage





    REM ******************************************************

    REM -- FileSystemObject Constants



    CONST ForReading   = 1

    CONST ForWriting   = 2

    CONST ForAppending = 8





    REM -- email server variables

    CONST sMailerHost     = "mail.seaofred.com"

'    CONST sMailerUsername = "brad@seaofred.com"

'    CONST sMailerPassword = "~ready4LUV"

    CONST sMassMailerHost = "mail.seaofred.com"



    REM -- email addresses

    CONST sDeveloperEmail = "bradharris@mchsi.com"

    CONST sMailAdEmail    = "brad@SeaOfRed.com"



    dCurrentDate = Now()

    qCurrentDate = sqlStr(dCurrentDate)

    dCurrentDateOnly = cDate(fix(dCurrentDate))

    dCurrentTimeOnly = cDate(dCurrentDate - dCurrentDateOnly)



    sScriptName = lCase(Request.ServerVariables("SCRIPT_NAME"))



    errorList = New SimpleList
