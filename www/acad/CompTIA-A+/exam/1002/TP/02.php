<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 02 - Mise en Réseau</h3>


<ol>
<li>Sur votre Hyperviseur VMWare Workstation, configurer le réseau VMNet 7 (10.0.0.0/24) DHCP Activé.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Mettez en réseau votre VM Windows (10.0.0.17) et votre Hôte Windows (10.0.0.1)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Testez avec un ping de l'hôte vers la VM puis de la VM vers l'hôte.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=1002/TP/02&mode=on">+ </a>Correction<BR>