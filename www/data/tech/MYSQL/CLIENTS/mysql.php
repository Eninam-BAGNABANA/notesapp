<h3>mysql</h3>


mysql<br>

<?php
echo "<pre>" . htmlspecialchars(file_get_contents($dbdata."tech/mysql/CLIENTS/cmd_mysql.dav")) . "</pre>";
?>





mysql -u root -p -e "MySQL_console_command"<br><br>
mysql -u root -p -e "REPAIR TABLE nom_de_la_base.nom_de_la_table;"