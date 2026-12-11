<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE: ACL 04</h3>

<a href="/courses/ccna/exo/acl-04/ACL-04-Topo.rar">Topologie</a><br><br>

<ol>
<li>Faire l'adressage de la topologie
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer sur le serveur les services HTTP, MAIL, WEB
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage statique pour que tous les hôtes communiquent entre eux
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ajouter les adresses des hôtes A,B,C,D,E sur le serveur DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester la commnication entre machines se basant sur les noms au lieu des adresses IP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Empêcher le réseau 192.168.2.0 de faire usage du service DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>A ne doit accéder qu'au service web du serveur. Configurer R1 à cet effet
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En faisant usage d'une ACL Nommée empêcher le réseau 192.168.3.0 de communiquer avec le serveur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En faisant usage d'une ACL Nommée empêcher B d'utiliser le service DNS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=acl-04/exo&mode=on">+ </a>Correction<BR>