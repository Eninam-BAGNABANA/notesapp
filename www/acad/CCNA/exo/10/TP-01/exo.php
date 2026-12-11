<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>TRAVAUX PRATIQUES : ACL </h3>

<img src="exo/10/TP-01/TOPO.jpg">

<ol>
<li>Réalisez la topologie, Faites l'adressage puis le routage statique pour que tous les equipements communiquent
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Activez l'accès web sur R2 et accéder à la page web du routeur depuis PC-A
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur R1 Configurer l'ACL 100 pour que les paquets ICMP ne passent pas entre PC-A et PC-B
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester en lancant un ping puis un tracert entre les 2 machines
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Autoriser uniquement PC-A à accéder à la page web de R2
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=10/TP-01/exo&mode=on">+ </a>Correction<BR>