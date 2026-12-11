<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01: Filters</h3>

<ol>
<li>Créer dans votre répertoire personnel le fichier “FICHIER1”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le contenu du fichier
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le contenu du fichier /etc/passwd tout en redirigeant le resultat de l’ecran vers le fichier “FICHIER1”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher de nouveau le contenu de “FICHIER1”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les 10 dernières lignes de “FICHIER1”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les 3 dernieres lignes de “FICHIER1”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les 10 premières lignes de “FICHIER1”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les 3 premières lignes de  “FICHIER1”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le contenu de “FICHIER1” tout en modifiant le caractere “a” par “A”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher le contenu de “FICHIER1” tout en modifiant le caractere “a” par “A” et le caractere “i” par “I”.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher uniquement les lignes de “FICHIER1” qui contiennent le mot “bash”
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher uniquement les lignes de “FICHIER1” qui contiennent le mot “bash” tout en precisant les numeros de lignes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les lignes qui ne contiennent pas le mot “nologin” tout en précisant les numeros des lignes
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher toutes les lignes commencant par “n”.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher toutes les lignes terminant  par “sh”.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les lignes par ordre alphabétique
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les lignes par ordre alphabétique dans l’ordre décroissant
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>




<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=04/01/exo&mode=on">+ </a>Correction<BR>