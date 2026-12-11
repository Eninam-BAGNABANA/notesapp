<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 01 : Permissions</h3>

<ol>
<li>En utilisant le compte "user1" Créer le fichier "/DATA/Welcome.sh"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Editer le fichier avec le contenu ci dessous.<br><br>
#!/bin/bash<br>
echo "Veuillez saisir votre prénom"<br>
read name<br>
echo "Bravo $name"<br><br>


	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les permissions sur le fichier
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Créer le groupe "STAGIAIRES" puis y ajouter les utilisateurs stagiaire1 et stagiaire2
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Attribuer la propriété du fichier au groupe "STAGIAIRES" 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer les permissions rwxrw-r-x sur le fichier.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Tester les 3 permissions pour chacun des comptes "user1", "stagiaire1", "etudiant1"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=DHCP-Router-01/exo&mode=on"><button id="sectionbutton2">Correction </button></a><BR>





