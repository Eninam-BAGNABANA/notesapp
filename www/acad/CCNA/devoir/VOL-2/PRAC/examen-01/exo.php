<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Examen Pratique 01: (6 Points) </h3>

<a href="devoir/VOL-2/PRAC/examen-01/Toto-Examen-01.rar"><button id="morebutton">Topologie</button></a><br><br>

Notation: 1 Point par question<br><br>

<img src="devoir/VOL-2/PRAC/examen-01/IP.jpg">

<ol>
<li>Configurer l'aggrégation de lien (LACP) entre S1 et S2 puis entre S2 et S3
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire l'adressage IPv4 et IPv6 de toute la topologie
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage OSPF v4 en incluant tous les réseaux publics
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer la redondance (HSRP) sur R1 et R2
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le NAT pour que le réseau privé accède  à internet et que SV1 soit accessible depuis internet <br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage OSPF v6 et tester la connectivité ipv6 entre PC2 et SV2 (Gateway R2)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>



<hr><hr>
<a target="_blank" href ="index.php?dev=VOL-2/PRAC/examen-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>