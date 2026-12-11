<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>TRAVAUX PRATIQUES: NAT</h3>
<img src="exo/11/TP-01/TOPO-TP-NAT.jpg"><br><br>


NB: 1 Point par Question
<ol>
<li>Réalisez la topologie ci-dessous
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurez le routage OSPF pour faire communiquer tous les réseaux publics
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester la communication entre LAPTOP et LAPTOP-SERVEUR
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le NAT Statique pour que LAPTOP soit accessible depuis LAPTOP-SERVEUR
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Communiquer le PAT pour que toutes les autres machines du réseau 192.168.1.0 communiquent avec LAPTOP-SERVEUR
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=11/TP-01/exo&mode=on">+ </a>Correction<BR>