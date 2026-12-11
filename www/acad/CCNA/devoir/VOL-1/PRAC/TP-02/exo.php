<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise : Routing (5 Points) </h3>

<img src="devoir/VOL-1/PRAC/TP-02/Topo.jpg">

<ol>
<li>Réaliser la topologie ci-dessus et faire l'adressage (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage statique pour faire communiquer les 2 laptops. Faire noter par l'encadreur puis annuler la configuration du routage (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage RIP pour faire communiquer les 2 laptops. Faire noter par l'encadreur puis annuler la configuration du routage (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage OSPF pour faire communiquer les 2 laptops. Faire noter par l'encadreur puis annuler la configuration du routage (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage EIGRP pour faire communiquer les 2 laptops. Faire noter par l'encadreur puis annuler la configuration du routage (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=VOL-1/PRAC/TP-02/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>