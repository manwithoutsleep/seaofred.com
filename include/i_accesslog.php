<?php
    'sqlText = "INSERT INTO seaofred_log ("
    'sqlText = sqlText & "log_local_addr,"
    'sqlText = sqlText & "log_server_name,"
    'sqlText = sqlText & "log_server_port,"
    'sqlText = sqlText & "log_script_name,"
    'sqlText = sqlText & "log_query_string,"
    'sqlText = sqlText & "log_request_method,"
    'sqlText = sqlText & "log_remote_addr,"
    'sqlText = sqlText & "log_remote_host,"
    'sqlText = sqlText & "log_auth_user,"
    'sqlText = sqlText & "log_http_user_agent,"
    'sqlText = sqlText & "log_http_cookie,"
    'sqlText = sqlText & "log_date_created"
    'sqlText = sqlText & ") VALUES ("
    'sqlText = sqlText & sqlStr(Request.ServerVariables("LOCAL_ADDR"))      & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("SERVER_NAME"))     & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("SERVER_PORT"))     & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("SCRIPT_NAME"))     & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("QUERY_STRING"))    & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("REQUEST_METHOD"))  & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("REMOTE_ADDR"))     & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("REMOTE_HOST"))     & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("AUTH_USER"))       & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("HTTP_USER_AGENT")) & ","
    'sqlText = sqlText & sqlStr(Request.ServerVariables("HTTP_COOKIE"))     & ","
    'sqlText = sqlText & qCurrentDate                                     & ")"

    'writeln("sqlText: " & sqlText)

    'On Error Resume Next
    '  DBConn.Execute sqlText, iRecordsAffected, adCmdText + adExecuteNoRecords
    'On Error Goto 0 ?>
