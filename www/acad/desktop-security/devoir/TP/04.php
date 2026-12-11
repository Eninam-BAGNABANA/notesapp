<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 04 - Outils natifs de Sécurité sous Linux</h3>


<ol>
<li>En faisant usage des permissions du système du fichiers Tester l'accès en lecture, écriture, exécution sur des fichiers par des utilisateurs autorisés et non autorisés.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer ensuite des permissions avancées en faisant usage de POSIX Access Lists puis Tester l'accès en lecture, écriture, exécution sur des fichiers par des utilisateurs autorisés et non autorisés.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le Zone-Based Firewall natif pour segmenter le réseau en 3 Zones (EXTERNE, INTERNE, DMZ) avec les accès correspondants à ces différentes zones
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

Chacun des groupes devra prendre RDV et présenter le TP au plutard le 1 Avril 2022


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=TP/04&mode=on">+ </a>Correction<BR>