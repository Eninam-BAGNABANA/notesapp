<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 03 - Hyperviseurs (VMWare Workstation, VMWare ESXI, Hyper-V)</h3>



<ol>
<li>Sur un Computer Physical Hardware , Installer un hyperviseur de type 1 (VMWare ESXI ou Microsoft Hyper-V)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>A défaut d'un Physical Hardware le faire sur un Virtual Hardware (de préférence un hardware VMWare Workstation)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur l'hyperviseur de type 1, Installer et démarrer un OS (N'importe lequel). Nommer la VM par votre nom de famille - votre prénom
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire et insérer une capture montrant clairement l'interface ESXI ou Microsoft Hyper-V et votre VM installée (laissant aparaître le nom)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>	
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=TP/03&mode=on"><button id="sectionbutton2">Correction</button></a><BR>