<?php if (isset($i)) ; else $i=1;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Configuration Réseau  (10 Points)</h3>

<ol>
<li>Configurer la machine hôte et votre machine RHEL sur le commutateur VMnet7 (10.0.0.0/24)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Donner à  votre machine RHEL l'adresse 10.0.0.11 et à la machine hôte 10.0.0.1
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Désactiver les outils de sécurité pour autoriser la comunication entre l'hôte et RHEL (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis RHEL lancer un ping sur l'hôte puis faire une capture (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ping positif (1 Point)
	</font><br><br>';     }   ?>
<li>Depuis l'hôte lancer un ping sur RHEL puis faire une capture (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ping positif (1 Point)
	</font><br><br>';     }   ?>
<li>Configurer le DNS en éditant les fichiers hosts sur RHEL et sur l'hôte (RHEL: redhat.lab.tg , Hôte: host.lab.tg)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis RHEL exécuter "ping host.lab.tg" puis faire une capture (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ping positif (1 Point)
	</font><br><br>';     }   ?>
<li>Activer le web console sur RHEL
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis l'hôte, Ouvrir le navigateur web accéder au web console via l'adresse IP. Faire une capture (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accéder ensuite via le nom "redhat.lab.tg". Faire une capture (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



</ol>