
<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Fichiers  (5 Points)</h3>

<ol>
<li>Connectez vous avec le compte utilisateur "prenom.nom" et assurez vous d'être dans le répertoire personnel 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer le répertoire "MY-DATA" dans votre répertoire personnel
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Dans le répertoire "MY-DATA" créer les fichiers "Users" et "Groups"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une redirection du contenu du fichier /etc/passwd dans "Users" et celui du fichier /etc/group dans "Groups"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer un lien symbolique "SLINK" et un lien physique "PLINK" du fichier "Users" dans le répertoire ~/Desktop
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Exécuter la commande ll ~/Desktop puis faire une capture
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer une archive tar compressée avec XZ. Créer l'archive avec les fichiers "Users" et "Groups" et la nommer "ARCHIVES"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur "Users" configurer les permissions rw-r----- et sur "Groups" les permissons rw-rw-r--
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ajouter les permissions spéciales rw à l'utisateur "user3" sur le fichier "users"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Exécuter les commandes "ll MY-DATA/", "getfacl ~/MY-DATA/Users " puis faire des captures
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>