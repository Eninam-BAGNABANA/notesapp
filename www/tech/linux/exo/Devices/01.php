<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise : Devices</h3>

<ol>
<li>Afficher la liste des périphériques PCI connectés
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<font color="blue">[root@linux ~]# lspci</font><br><br>
	</font><br><br>';     }   ?>
<li>Identifier l'adresse hexadécimale du contrôleur Ethernet
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
L\'adresse est la valeur indiquée dans la première colonne du output
	</font><br><br>';     }   ?>
<li>Afficher les informations détaillées du contrôleur Ethernet
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/DOCIT/LINUX/exo/Devices/Pic1.png">
	</font><br><br>';     }   ?>
<li>Afficher les Modules en cours d'utilisation pour ce périphérique
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/DOCIT/LINUX/exo/Devices/Pic2.png">
	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=Devices/01&mode=on">+ </a>Correction<BR>