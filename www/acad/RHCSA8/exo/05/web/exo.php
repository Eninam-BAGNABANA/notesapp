<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01 : Web Console</h3>

<ol>
<li>Configurer la carte réseau de votre serveur RHEL8 avec l'adresse 10.0.0.11/24
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer l'acces au système via le Web
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis une machine distante accéder à votre serveur RHEL8 via le web
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=05/web/exo&mode=on">+ </a>Correction<BR>