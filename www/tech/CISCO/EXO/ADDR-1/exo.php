<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - IPv4 Addressing</h3>
<a href ="/courses/ccna/exo/05/eigrp-01/TOPO-EIGRP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Réalisez l'adressage statique IPv4 de la Topologie en se basant sur les IPs affectés aux différents équipements.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Allumer l'interface du routeur.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester la connectivité entre les différents équipements.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=ADDR-1/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>