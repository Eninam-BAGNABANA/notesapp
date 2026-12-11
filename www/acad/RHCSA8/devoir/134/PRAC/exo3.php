<?php if (isset($i)) ; else $i=2;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>


<h4>Instructions</h4>
■ Télécharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chaque question les captures d'écran pour montrer les commandes exécutées et configurations faites<br>
■ Les captures doivent montrer clairement le prompt avec votre nom comme nom du Système<br>
■ Convertir le fichier en PDF , Ajouter votre nom au début du nom du fichier et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>



<hr><h3>Exercice <?php $i++; echo "$i"   ?>: SSH Configuration  (10 Points)</h3>

<ol>
	<li>Installer une machine virtuelle RHEL8 sans interface graphique avec les paramètres ci-dessous:<br>
Langue du système: Anglais<br>
HDD: 60 Go, RAM: 2 Go<br>
Mot de passe root : lab<br>
Premier utilisateur : (votre prénom) son mot de passe (user)<br>
Nom de la machine : (Votre nom de famille)<br><br>
	


	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Créer les utilisateurs sshclient1, sshclient2, sshadmin1, sshadmin2<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Donner pour mot de passe "user" aux utilisateurs sshclient1 et sshclient2<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Donner pour mot de passe "admin" aux utilisateurs sshadmin1 et sshadmin2<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le compte sshclient1 initier une communication ssh sur la machine elle-même avec le compte sshadmin1<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quitter la connexion ssh puis Afficher la clef publique que vous avez recu du serveur ssh. Faire une capture<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le compte sshclient2 configurer le key-based Authentication avec "sshpass" comme passphrase<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Afficher votre clef privée et votre clef publique. Faire des captures<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Initier une communication ssh sur la machine elle-même avec le compte sshadmin2<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer le serveur SSH pour que seuls les utilisateurs ayant configuré le key-based authentication aient accès<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

<a target="_blank" href ="index.php?dev=134/PRAC/exo3&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>