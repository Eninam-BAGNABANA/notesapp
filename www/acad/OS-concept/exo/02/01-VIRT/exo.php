<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01 :  Virtualisation</h3>

<ol>
<li>En utilisant un hyperviseur de type 2 de votre choix, Installer sur des VMs les Systèmes Windows 10 et Ubuntu
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur une machine Physique ou une VM, Installer l'hyperviseur de type 1 VMWare ESXI et explorer son interface
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Si vos ressources le permettent, Installer une VM Windows ou Ubuntu sur VMWare ESXI
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=02/01-VIRT/exo&mode=on">+ </a>Correction<BR>