
<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Utilisateurs  (5 Points)</h3>

<ol>
<li>Installer une VM "RHEL 8.1" avec les paramètres ci-dessous:<br>
	Langue du système: Anglais<br>
	HDD: 60 Go<br>
	RAM: 2 Go<br>
	root password : "lab"<br>
	Premier utilisateur: "prenom.nom" (Chaque Etudiant met son prenom et son nom sous  le format indiqué)<br>
	Son mot de passe "userpass"<br><br>

 

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Nommer la machine par "redhat" et réexécuter le bash. Connectez vous au bash avec le premier compte utilisateur puis faire une capture (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[Capture]<br>
Voir le nom de l\'utilisateur dans le prompt (0.5 Point)<br>
Voir le nom de la machine dans le prompt (0.5 Point)<br>


	</font><br><br>';     }   ?>
<li>Créer les utilisateurs "user1" et "user2" (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Leur attribuer respectivement les mots de passe "user1pass" et "user2pass" (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En une seule ligne de commande créer l'utilisateur "user3" avec "user3pass" comme mot de passe et "ALI Bertrand" comme full name. Afficher la dernière ligne du fichier /etc/shadow puis faire une capture (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Modifier le shell par défaut de "user3" par /bin/sh 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les 3 dernières lignes du fichier /etc/passwd puis faire une capture d'écran (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[Capture]<br>
Voir les 3 utilisateurs user1, user2, user3 (0.5 Point)<br>
Voir le shell /bin/sh de "user3" (0.5 Point)<br>
	</font><br><br>';     }   ?>
<li>Créer le groupe d'utilisateurs "INGENIEURS" et y ajouter les utilisateurs "user1" et "user2"  (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer le groupe d'utilisateurs "COMMERCIAUX" et y ajouter les utilisateurs "user2" et "user3"  (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les 5 dernières lignes du fichier /etc/group puis faire une capture (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>