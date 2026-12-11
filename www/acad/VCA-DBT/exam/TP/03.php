<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 03 - Mise en Réseau de VMs</h3>


<ol>
<li>Mettez en réseau les deux VMs de ESXI. Les deux machines doivent communiquer entre elles
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Network : 10.10.10.0/24
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ping Positif entre les 2 VMs (20 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Prendre RDV pour présenter
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=TP/03&mode=on"><button id="sectionbutton2">Correction</button></a><BR>