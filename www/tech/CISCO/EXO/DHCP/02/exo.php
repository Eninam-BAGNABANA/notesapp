<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - DHCP Relay</h3>
<a href ="/DOCIT/CISCO/exo/DHCP/02/Exercise - DHCP Relay.pka"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Adressez statiquement les routeurs RA et RB après les avoir nommé<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer la route par défaut pour permettre à RB de communiquer avec les réseaux distants<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur RB , Configurer le serveur DHCP pour le réseau 192.168.20.0/24 (pool="WIRED")<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer ensuite le serveur DHCP pour le réseau 192.168.10.0/24 (pool="WIRELESS")<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Dans la configuration DHCP utiliser comme serveur DNS le 8.8.8.8<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer le relai DHCP sur RA pour les 2 réseaux<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester sur les machines clientes la configuration IPv4 via DHCP<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=DHCP/02/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>