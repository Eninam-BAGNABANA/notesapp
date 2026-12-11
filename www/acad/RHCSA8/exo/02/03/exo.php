<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 02 : Environment Variables</h3>



<ol>
<li>Dans votre répertoire personnel créer un répertoire nommé "SCRIPTS"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Dans le répertoire "SCRIPTS" créer le fichier "bravo" en l'éditant avec le texte ci-dessous<br><br>
#!/bin/bash<br>
echo "Veuillez saisir votre prénom"<br>
read name<br>
echo "Bravo $name"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ce texte est en effet un script qui demande à l'utilisateur qui demande à l'utilisateur de saisir son prénom et qui ensuite affiche Bravo le prénom saisi<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Accordez les permissions nécessaires sur le fichier pour qu'il soit exécutable<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Exécuter le script via son chemin absolu<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Exécuter le script via son chemin relatif<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Exécuter le script directement via son nom<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Vous remarquez que le script n'est pas exécuté directement via son nom. Modifiez la variable d'environnement $PATH pour que cela soit possible<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ré-Exécuter le script directement via son nom<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=02/03/exo&mode=on">+ </a>Correction<BR>