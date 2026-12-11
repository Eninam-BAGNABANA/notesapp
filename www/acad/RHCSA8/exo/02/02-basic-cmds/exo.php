<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01 : Basic Commands</h3>

<ol>
<li>Connectez vous à votre machine RHEL nouvellement installée
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Dans quel Shell vous vous retrouvez?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">BASH</font><br><br>';     }   ?>
<li>Affichez le prompt du Shell "sh"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	[student@localhost ~]$ sh<br>
[student@localhost ~]$ /bin/sh<br>
	</font><br><br>';     }   ?>
<li>Retournez dans le Shell par défaut
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">sh-4.2$ bash<br>
/bin/bash
	</font><br><br>';     }   ?>


<li>Afficher le contenu du fichier qui liste l’ensemble des shells disponibles sur le système
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<li>Affichez le nom du répertoire dans lequel vous vous retrouvez
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
1.	[student@localhost ~]$ pwd
	</font><br><br>';     }   ?>
<li>Listez son contenu
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Listez le détail de son contenu
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Listez son contenu y compris les fichiers et répertoires cachés
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Listez le détail de son contenu y compris ceux des fichiers et répertoires cachés
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Déplacez vous sur votre bureau et Observez le prompt
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le nom de la machine puis modifier le nom de facon permanante par "redhat"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Identifiez l’architecture de votre système
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[root@localhost student]# uname -p
	</font><br><br>';     }   ?>

<li>Créez dans votre répertoire personnel un répertoire nommé "DATA"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Retournez dans votre répertoire personnel
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créez dans le répertoire DATA un répertoire nommé "AGENCES" avec ses sous répertoires "LOME" et "KPALIME" en une seule ligne de commande
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer en une seule ligne de commande les fichiers "RAPPORT1" et "RAPPORT2" dans le répertoire "LOME"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Copier les fichiers "RAPPORT1" et "RAPPORT2" dans le répertoire "KPALIME"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Renommer dans "LOME" les fichiers "RAPPORT1" et "RAPPORT2" par "RAPPORT-LOME-1" et "RAPPORT-LOME-2"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer une archive ZIP nommée "ARCH1" avec les fichiers  "RAPPORT-LOME-1" et "RAPPORT-LOME-2"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Afficher la date puis l'heure
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Effacez le terminal<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher l’historique de vos commandes<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Dans quel fichier l’historique est enregistre<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le contenu de  ce fichier<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>





<li>Arrêter la machine depuis le terminal
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=02/02-basic-cmds/exo&mode=on">+ </a>Correction<BR>