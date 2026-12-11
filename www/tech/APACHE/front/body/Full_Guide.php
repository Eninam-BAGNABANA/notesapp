
<hr><?php  include ("doc/Apache.php");  ?>

<h4>Vhost Configuration</h4>
<?php
echo "<pre>" . htmlspecialchars(file_get_contents($dbdata."/tech/APACHE/Vhost.dav")) . "</pre>";
?>

<hr><?php  include ("doc/Htaccess.php");  ?>
<hr><?php  include ("doc/Modules.php");  ?>

<hr><?php  include ($dbdata."/tech/APACHE/Redirection.php");  ?>