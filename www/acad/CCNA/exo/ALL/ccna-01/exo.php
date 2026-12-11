<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise:  CCNA</h3>

<a href="/courses/ccna/exo/ccna-01/TOPO-CCNA-01.rar">Topologie</a><br><br>

<ol>
<li>Renommer tous les Routeurs et Switchs par les noms qu'ils portent sur la topologie
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sécuriser l'accès au mode privilégié avec le mot de passe "lab" sur tous les Routeurs et Switchs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sécuriser l'accès à la console avec le mot de passe "cisco" sur tous les Routeurs et Switchs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur le switch "BACKBONE" configurer les VLANs:<br>
	VLAN 10  192.168.10.0/24 (S1)<br>
	VLAN 20  192.168.20.0/24 (S2)<br>
	VLAN 30  192.168.30.0/24 (S3)<br>
	VLAN 40  192.168.40.0/24 (AP-01)<br>
	VLAN 50  192.168.50.0/24 (R1)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer ensuite le routage inter VLANs pour que les machines des utilisateurs Paul, Marie, Etienne et Marc communiquent
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Sur le switch "SW-INTERNET", Configurer les VLANs:<br>
	VLAN 2 56.89.56.0/24 (GMAIL)<br>
	VLAN 3 56.89.57.0/24 (YAHOO)<br>
	VLAN 4 56.89.58.0/24 (FACEBOOK)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer le routage inter VLANs pour que les serveurs GMAIL, YAHOO et FACEBOOK communiquent
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Définir et proposer un plan d'adressage pour la topologie en gaspillant le moins possible d'adresses
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Adresser toute la topologie en vous basant sur votre plan d'adressage
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer sur "BACKBONE" le serveur DHCP pour le réseau Wifi
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configuer le routage OSPF pour que toutes les machines accèdent aux serveurs FACEBOOK, YAHOO, GMAIL
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=ccna-01/exo&mode=on">+ </a>Correction<BR>

