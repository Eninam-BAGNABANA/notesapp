<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercice 01 : Systèmes de fichiers</h3>


<ol>
<li>Sous NTFS, Quelle est la longueur maximale du nom d'un fichier?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sous EXT4, Quelle est la longueur maximale du nom d'un fichier?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sous NTFS, Combien de niveaux au maximum peut'on avoir dans l'arborescence des fichiers et répertoires ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sous EXT4, Combien de niveaux au maximum peut' on avoir dans l'arborescence des fichiers et répertoires ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=01/02/exo&mode=on">+ </a>Correction<BR>