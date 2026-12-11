<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 2:</h3>



<ol>
<li>Citer les 3 types de Switches virtuels disponibles dans la VSphere<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
vSphere Standard Switch (VSS)
Distributed virtual switch
Third-party switches
	</font><br><br>';     }   ?>

<li>Décrire et expliquer chacun de ces 3 Switches<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Citer les 3 types de Stockage disponibles dans la VSphere<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Direct attached storage
Network attached storage
Storage area network
	</font><br><br>';     }   ?>


<li>Décrire et expliquer chacun de ces 3 types de Stockage<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Citer les 5 Types de protocoles de stockage supportés par la Vsphere<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Fiber Channel
iSCSI
Fibre Channel over Ethernet (FCoE)
NFS
Local
	</font><br><br>';     }   ?>


<li>Citer les 2 systèmes de fichiers utilisés dans la Vsphere<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	NFS VMFS
	</font><br><br>';     }   ?>


<li>Citer les 2 types de disques utilisés dans la VSphere<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Virtual Machine Disk (VMDK) 
Raw Device Mapping (RDM).
	</font><br><br>';     }   ?>

<li>Relever Quelques défis liés à l' évolutivité.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Relever Quelques défis liés à l'Optimisation<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Relever Quelques défis liés au Management<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exam=EV/02&mode=on"><button id="sectionbutton2">Correction</button></a><BR>