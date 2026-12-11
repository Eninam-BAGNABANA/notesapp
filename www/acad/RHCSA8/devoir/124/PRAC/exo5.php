<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Homework 01 - Basic Tools</h3>
<h4>Instructions</h4>
■ Télecharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chaque question les commandes exécutées dans le fichier word (En couleur Bleu)<br>
■ Faire et insérer les captures d'écran lorsque la question le demande<br>
■ Convertir le fichier en PDF et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br><br><br>


Installer une machine virtuelle RHEL9 sans interface graphique avec les paramètres ci-dessous:<br>
Langue du système: Anglais<br>
HDD: 60 Go, RAM: 2 Go<br>
Mot de passe root : lab<br>
Premier utilisateur : (votre prénom) son mot de passe (user)<br>
Nom de la machine : (Votre nom de famille)<br><br>


<ol>
<li>Modifier le nom de votre machine en lui donnant votre nom de famille<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Recharger le bash puis Afficher le nom de la machine [Faire une capture]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Lister le contenu de votre répertoire personnel y compris les fichiers cachés et le détail sur le contenu [Faire une capture]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Afficher le nom du répertoire courant [Faire une capture]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Afficher la date du système [Faire une capture]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le calendrier [Faire une capture]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Modifier la date du système sur le 25 Décembre 2021<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Modifier l'heure du système sur 15h30min<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Réafficher la date du système [Faire une capture]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ramener la date et l'heure sur le temps actuel<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le contenu du fichier qui contient les informations détaillées sur le CPU <br><br> 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
cat /proc/cpuinfo
	</font><br><br>';     }   ?>
<li>Afficher le contenu du fichier qui contient les informations détaillées sur la Mémoire<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
cat /proc/meminfo
	</font><br><br>';     }   ?>
<li>Dans votre répertoire personnel créer le répertoire "MY-DATA", déplacer vous dans ce répertoire , exécuter la commande "pwd" puis faire une capture<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Copier le fichier /etc/passwd dans le répertoire "MY-DATA"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Renommer cette copie par "motsdepasse"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher l'encodage du fichier "motsdepasse"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les informations statistiques sur le fichier "motsdepasse"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ouvrez le manuel de la commande "ls" retrouvez l'option qui nous permet d'ordonner le contenu selon la date de la dernière modification [Faire une capture]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">ls -lt</font><br><br>';     }   ?>
<li>Créer un lien Physique nommé "PLINK" et un lien Symbolique nommé "SLINK" dans votre sous-répertoire "Desktop"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En faisant usage du chemin absolu, Afficher le contenu de votre sous-répertoire "Desktop"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=124/HWK-01/exo&mode=on">+ </a>Correction<BR>