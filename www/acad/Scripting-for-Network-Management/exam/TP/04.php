<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 04: Monitoring des équipements Windows via SNMP</h3>


<ol>
<li>Installer le serveur SNMP sur une VM Windows ou un hôte Windows
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis les clients SNMP snmpget et snmpwalk d'un système Linux, lancer une requête SNMP sur la machine Windows
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Passer Présenter sur RDV ou lors des séances de cours


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=TP/04&mode=on"><button id="sectionbutton2">Correction</button></a><BR>