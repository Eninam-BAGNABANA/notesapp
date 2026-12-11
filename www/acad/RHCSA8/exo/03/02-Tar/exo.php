<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 02: Tar Tool</h3>



<ol>
<li>Créer des fichiers portant les noms des pays de l'UEMOA
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Editer ces Fichiers avec 5 noms de villes de chacun de ces pays
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créér une archive "ARCH-1" contenant les fichiers des pays
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créér des archives compressées "ARCH-GZIP", "ARCH-BZIP2", "ARCH-XZ" respectivement avec les compressions gzip, bzip2 et xz contenant les fichiers des pays
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Comparez les différentes tailles de ces 4 archives
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décompressez les 3 archives compressés
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Extraire le contenu de l'archive "ARCH-GZIP"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=03/01-Tar/exo&mode=on">+ </a>Correction<BR>