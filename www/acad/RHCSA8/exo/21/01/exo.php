<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01: Install Apache Web Server</h3>

<ol>
<li>Depuis votre dépot RPM Installez le serveur Apache
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis votre machine hôte ou une machine distante accédez à la page web par défaut de votre serveur Apache
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=21/01/exo&mode=on">+ </a>Correction<BR>