<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 03: Monitoring des équipements Linux via SNMP</h3>


<ol>
<li>Configurer sur une VM ayant pour OS un système Linux, le serveur SNMP avec pour communauté "training"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Installer sur la machine hôte un client SNMP (Adrem SNMP Walker ou autre)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Lancer une requête SNMP (N'importe laquelle) sur le serveur SNMP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Passer présenter sur RDV ou lors des séances de cours

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=TP/03&mode=on"><button id="sectionbutton2">Correction</button></a><BR>