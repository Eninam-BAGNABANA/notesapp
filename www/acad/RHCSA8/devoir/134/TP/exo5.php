
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Travaux Pratiques 05 - Apache Configuration</h3>

■ Télécharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chaque question les captures d'écran pour montrer les commandes exécutées et configurations faites<br>
■ Convertir le fichier en PDF , Ajouter votre nom au début du nom du fichier et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>



<ol>
<li>Sécuriser l'accès ssh en empêchant l'accès via le compte "root" et Protéger l'accès au grub par le mot de passe "grubpass"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

	
<li>Essayer d'accéder au grub et faire une capture lorsque le système vous demande le mot passe avant l'accès
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer sur VMware le commutateur VMnet7 avec l'adresse réseau 10.0.0.0/24 (Host-Only)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Mettre en réseau la machine RHEL (10.0.0.11) et la machine hôte (10.0.0.1)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Configurer un dépôt RPM local
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Installer le serveur web Apache et démarrer son service
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Exécuter la commande "systemctl status httpd.service" puis faire une capture
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis le navigateur web de la machine hôte accéder à la page d'accueil du serveur Apache. Faire une capture
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Editer un contenu web et depuis le navigateur web de la machine hôte accéder à votre contenu web. Faire une capture
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer 2 VirtualHosts pour héberger 2 sites différents. Faire capture des 2 sites depuis le navigateur web de la machine hôte.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>