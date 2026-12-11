<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE: Disques</h3>

Le Système Windows dispose de 2 Outils pour la gestion des disques
<ol>
<li>Gestion des disques (Outil en GUI)
<li>DISKPART (Outil en CLI)
</ol>

En utilisant le premier outil "Gestion des disques (Outil en GUI)":

<ol>
<li>Créer HDD Virtuel de 60 Go
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Initialiser ce disque en MBR
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer 2 Partitions primaires de 30 Go chacune
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Formater les 2 partitions en NTFS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Monter les 2 Volumes sur les lecteurs G: et H: puis accéder aux volumes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Démonter les 2 volumes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Supprimer la seconde partition
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Etendre la première partition à 60 Go
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Monter la partition sur le lecteur G:
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=01/01-Disks/exo&mode=on">+ </a>Correction<BR>