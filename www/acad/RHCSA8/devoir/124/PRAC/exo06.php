<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Homework 02: RPM Repository</h3>

■ Télécharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chacune des questions les captures d'écran pour montrer les commandes exécutées et configurations faites<br>
■ Les captures doivent montrer clairement le prompt<br>
■ Convertir le fichier en PDF , Ajouter votre nom au début du nom du fichier et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>



<hr>
<table><tr> <td width="60%">     
VM1 (Type RHEL8.4 sans GUI)<br>
hostname : S-<i>VOTRE-NOM</i><br>
dns name : server.lab.tg<br>
IP: 10.0.0.50<br>
root password : "lab"<br>
First user: username "admin1", password "admin"<br></td>

<td>VM2 (Type RHEL8.4 avec GUI)<br>
hostname : C-<i>VOTRE-NOM</i><br>
dns name : client.lab.tg<br>
IP: 10.0.0.28<br>
root password : "lab"<br>
First user: username "user1", password "user"<br></td>
</tr></table>
<hr>


<ol>
<li>Installer les 2 VMs RHEL8 décrites plus haut en respectant les paramètres<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis C-<i>VOTRE-NOM</i>.lab.tg et avec le compte user1 exécuter la commande "ping -c5 server.lab.tg" puis faire une capture . Le ping doit être positif	[5 Points]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur S-<i>VOTRE-NOM</i>.lab.tg, configurer un dépôt rpm accessible via ftp<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur C-<i>VOTRE-NOM</i>.lab.tg, Configurer l'accessibilité au dépôt ftp configuré sur S-<i>VOTRE-NOM</i>.lab.tg . Le fichier de configuration doit porter votre nom.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Afficher le fichier de configuration puis faire une capture [5 Points]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li> Sur C-<i>VOTRE-NOM</i>.lab.tg, Exécuter la commande "yum search http" puis faire une capture  [5 Points]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur C-<i>VOTRE-NOM</i>.lab.tg, Installer Apache avec la commande "yum module install httpd" <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Exécuter la commande "systemctl start httpd.service"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Exécuter la commande "systemctl status httpd.service" puis faire une capture [5 Points]<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Correction<br><br>
Q2 : 5 Points<br>
- ping Positif<br>
- prompt Hostname Correct<br>


</font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=124/PRAC/exo06&mode=on"><button id="sectionbutton2">Correction</button></a><BR>