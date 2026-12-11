<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 03: Aliases and Startup Programms</h3>


<ol>
<li>Editer le fichier /home/user1/.bash_profile en ajoutant le texte ci-dessous<BR>
echo BIENVENUE BASH_PROFILE<BR><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li> Editer le fichier .bashrc en ajoutant les lignes ci dessous<br><br>
# User specific aliases and functions<br>
alias ls='ls –la'<BR>
alias edit='vi'<br>
alias afficher='cat'<br>
echo BIENVENUE BASHRC<br><br>


	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<li>Re-executer /bin/bash et analyser le Output<BR> <BR>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Reconnecter le compte et analyser le Output<BR> <BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<li>Après l'analyse des 2 outputs, Quelle est la différence entre les paramètres de .bashrc et .bash_profile<BR><BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Afficher le contenu du fichier /etc/passwd avec l'Alias "afficher"<BR><BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Editer un fichier avec l'Alias "edit"<BR><BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Afficher le contenu du répertoire courant<BR><BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Créer dans votre répertoire personnel  le répertoire "SCRIPTS", dans ce dernier créer le fichier script "welcome" qui aura pour rôle de vous demander votre nom et d'afficher "BIENVENUE votre-nom" <BR><BR>

<li>Donner les permissions nécessaires et exécuter votre script en tapant "welcome",  en utilisant le chemin relatif puis en utilisant le chemin absolu<BR> <BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Editer le fichier .bashrc en ajoutant la ligne ci dessous<br>
export PATH="$PATH:/home/user1/SCRIPTS/" <BR> <BR>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<li>Réexécuter le bash puis Exécuter votre script en tapant "welcome"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=06/03-Aliases-Startup/exo&mode=on">+ </a>Correction<BR>