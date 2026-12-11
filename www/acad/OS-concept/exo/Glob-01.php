<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 1:</h3>


<ol>
<li>Installer sur une VM , 2 OS Linux et Windows.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Démarrer la VM et vérifier qu'au démarrage nous avons le choix entre les 2 systèmes.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Installer sur chacun des OS le serveur web Apache.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<p>Sur Windows</p>

<li>Afficher la fréquence de votre CPU ainsi que le nombre de coeurs et de processeurs logiques
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la taille de votre RAM ainsi que la taille de la mémoire paginée
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher vos volumes ainsi que les systèmes de fichiers utilisés sur ces volumes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des services
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des processus
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher l'état du service web Apache
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Identifier le ou les processus d'Apache
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les Logs d'Apache
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher une page web se trouvant sur votre système en tapant dans votre navigateur web "localhost" ou "127.0.0.1"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<p>Sur Linux</p>

<li>Afficher la liste des processus
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des services
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la taille de votre RAM ainsi que la taille de la mémoire paginée
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher l'état du service web Apache
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher une page web se trouvant sur votre système en tapant dans votre navigateur web "localhost" ou "127.0.0.1"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=Glob-01&mode=on"><button id="sectionbutton2">Correction</button></a><BR>