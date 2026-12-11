<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Examen 03:</h3>

<h4>Instructions</h4>

■ Télécharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chaqune des questions les captures d'écran pour montrer les commandes exécutées et configurations faites<br>
■ Convertir le fichier en PDF , Ajouter votre nom au début du nom du fichier et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>

<h4>Système Windows</h4>

<ol>
<li>Lancer une analyse de recherche de malwares avec votre Windows Defender<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Capturer l'interface de configuration simple de Windows Defender Firewall<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Capturer l'interface de configuration avancée de Windows Defender Firewall<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une configuration avancée pour autoriser le traffic web entrant<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une configuration avancée pour autoriser le traffic ICMP via la commande ping<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

<h4>Système Linux</h4>
<font color="red">
■ Les captures doivent montrer clairement le prompt avec votre nom comme nom du Système<br>
■ Toujours utiliser les chemins absolus<br>
■ Tout faire pour que les captures ne contiennent pas des lignes de commandes erronées.<br></font>

<ol>
<li>Créer un fichier nommé "EXAM-FILE" et définir les permissions rwxr-xr-x avec la méthode des chiffres en Octal sur le fichier.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accorder la permission spéciale rwx à l'utilisateur "dodji"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accorder la permission spéciale rwx au groupe "REDTEAM"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Afficher la configuration des permissions avancées sur le fichier<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Dans la Configuration du Firewalld, créer la zone EXAMENFINAL<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En Faire la zone par défaut.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Y Ajouter votre interface réseau<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Autoriser le traffic du service ftp<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le mode SELINUX actuel<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Basculer dans le second mode<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?dev=EV/03&mode=on"><button id="sectionbutton2">Correction</button></a><BR>