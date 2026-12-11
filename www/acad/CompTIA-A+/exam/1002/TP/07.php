<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 07 - Partage de fichiers</h3>


<ol>
<li>L'exercice nécessite 2 systèmes Windows mis en réseau
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le premier système partager en réseau un dossier  contenant des fichiers et sous dossiers
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Partager en lecture seule pour un compte utilisateur et en lecture écriture pour un autre.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le second système accéder au partage
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester l'accès en lecture seule
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester l'accès en lecture écriture.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=1002/TP/07/exo&mode=on">+ </a>Correction<BR>