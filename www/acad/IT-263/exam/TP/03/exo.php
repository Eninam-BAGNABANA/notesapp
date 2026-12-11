<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 03 : IPv4 Routing (20 Points) </h3>

<img src="exam/TP/03/Topo.jpg">

<ol>
<li>Réaliser la topologie ci-dessus et faire l'adressage <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage statique pour faire communiquer les 2 laptops. (5 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage RIP pour faire communiquer les 2 laptops. (5 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage OSPF pour faire communiquer les 2 laptops. (5 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le routage EIGRP pour faire communiquer les 2 laptops. (5 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=TP/03/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>