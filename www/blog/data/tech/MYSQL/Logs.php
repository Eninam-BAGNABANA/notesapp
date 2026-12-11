



<h4>Slow queries Logs</h4>
Open your MySQL configuration file (usually my.cnf or my.ini).<br><br>

[mysqld]<br>
  
 <table>
  <tr> <td><font color="blue">slow_query_log = 1</font>  </td> <td> # Activate Slow queries Logging<br> </td></tr>
  <tr> <td><font color="blue">slow_query_log_file = /var/log/mysql/mysql-slow.log</font>  </td> 
  	<td>  # Adjust the path as needed<br> </td></tr>
  <tr> <td><font color="blue">long_query_time = 2 </font>  </td> <td> # Log queries taking longer than 2 seconds<br> </td></tr>
  <tr> <td><font color="blue">log_queries_not_using_indexes = 1 </font>  </td> <td># Optional: Log queries not using indexes<br>  </td></tr>
</table><br><br>

MySQL Console Options<br><br>

<text ID="cmd">SET GLOBAL slow_query_log = 'ON';</text><br>
<text ID="cmd">SET GLOBAL long_query_time = 2;</text>  -- Set to 2 seconds<br>