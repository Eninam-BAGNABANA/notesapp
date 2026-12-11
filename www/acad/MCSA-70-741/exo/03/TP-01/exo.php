<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 01: IPv6</h3>



<ol>
<li>Voir la configuration IPv6 en utilisant Ipconfig et l’applet Get-NetAdresseIP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer IPv6 sur un contrôleur de domaine et un serveur.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Vérifier que la communication IPv6 est fonctionnelle.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer une étendue IPv6 dans DHCP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer un enregistrement de ressource hôte IPv6 (AAAA) pour une adresse IPv6
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Vérifier la résolution de noms pour un enregistrement de ressource hôte IPv6 (AAAA)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=03/TP-01/exo&mode=on">+ </a>Correction<BR>