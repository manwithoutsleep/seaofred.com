<?

    DIM bLoggedIn, rsLogin

    bLoggedIn = false

    if validString(Session("username")) and validString(Session("password")) then
      sqlText = "seaofred_sp_login(" & sqlStr(Session("username")) & "," & sqlStr(Session("password")) & ")"
      set rsLogin = DBConn.Execute(sqlText, iRecordsAffected, adCmdStoredProc)
      if not rsLogin.EOF then bLoggedIn = true
      rsLogin.Close
      set rsLogin = Nothing
    end if

    if not bLoggedIn then
      nextPage = "/seaofred/login.asp"
      Response.Redirect nextPage
      writeln("<a href=""" & nextPage & """>" & nextPage & "</a>")
    end if

?>