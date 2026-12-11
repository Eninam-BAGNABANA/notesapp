<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise : Monitoring des équipements Cisco via SNMP</h3>

snmp community : training<br>
enable secret : lab<br>

<a href ="/courses/Scripting-for-Network-Management/exam/TP/SNMP-CISCO/TOPO-SNMP.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>

<ol>
<li>Sur la topologie, Assurez vous que tous les équipements communiquent entre eux
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Activez le serveur SNMP sur R1 et SW1 .
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer un ACL pour que seule la machine "MANAGER" communique snmp avec R1
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accédez à la MIB du routeur R1, afficher le nom du routeur puis modifier son nom par "LAB-R1"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accédez à la MIB du routeur R2, afficher le nom du routeur puis modifier son nom par "LAB-R2"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accédez à la MIB du routeur SW1, afficher le nom du routeur puis modifier son nom par "LAB-SW1"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Soumettre pour évaluation votre fichier pkt en ajoutant votre nom et prénom au nom du fichier
</ol>


<?php   if ($mode=="on") { echo'<br>  
Notation: <br>
L\'étudiant n\'est pas censé configurer R2 il doit pas avoir le mot de passe<br><br>
- Le nom de R2 a été bien modifiée <font color="red"> (10 Points) </font><br>
- la machine utilisateur n\'arrive pas à communiquer snmp avec R1<font color="red"> (10 Points) </font><br>

<br><br>';     }   ?>



<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=TP/SNMP-CISCO/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>