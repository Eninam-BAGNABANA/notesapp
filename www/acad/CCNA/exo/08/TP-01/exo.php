<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques : VLANs</h3>

<img src="/courses/ccna/exo/08/TP-01/TOPO-TP-01.jpg"><br><br>

VLAN 10: 192.168.10.0/24 COMMERCIAUX (COM1, COM2)<br>
VLAN 20: 192.168.20.0/24 TECHNICIENS (TECH1, TECH2)<br>
Native VLAN: VLAN 100

<ol>
<li>Réalisez la topologie ci-dessus (5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer les VLANs comme décrit sur les 2 Switchs (5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le protocole dot1q pour que les machines d'un meme VLAN communiquent quelque soit le switch sur lequel ils sont connectés (5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage inter VLANs pour que les machines de différents VLANs communiquent (5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=08/TP-01/exo&mode=on">+ </a>Correction<BR>