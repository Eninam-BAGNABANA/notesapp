<h4>Default Users</h4>
<b>root</b> : the super administrator. By default he hasn’t password. He has all privileges<br>
<b>pma</b>: By default he hasn’t password. He has usage privileges<br>

<h4>User Account Creation</h4>
<text ID="cmd">mysql> CREATE USER '<text ID="var1">username</text>'@'<text ID="var1">Hostname_or_IP</text>' IDENTIFIED BY '<text ID="var1">password</text>';</text><br>
mysql> CREATE USER '<i>username</i>'@'<i>Hostname_or_IP</i>' IDENTIFIED WITH mysql_native_password BY '<i>password</i>';<br><br>

mysql> CREATE USER 'new_user'@'localhost' IDENTIFIED BY 'password';<br>
mysql> CREATE USER 'testuser'@'localhost' IDENTIFIED WITH mysql_native_password BY 'P@ss2023Shawid';<br>

<h4>Privileges</h4>
mysql> grant <i>privilege_1</i>, ... <i>privilege_n</i> on <i>database_name</i>.* to <i>username</i>
