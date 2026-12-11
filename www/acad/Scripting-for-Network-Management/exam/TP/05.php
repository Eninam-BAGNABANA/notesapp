<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise : Network Monitoring Tool</h3>



<ol>
<li>Etudier un outil de Monitoring Réseau
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une présentation en Salle
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Fournir une documentation
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>
Liste<br>
- Nagios<br>
- Zabbix<br>
- OPManager<br>
- PRTG<br>





<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exam=TP/05&mode=on"><button id="sectionbutton2">Correction</button></a><BR>