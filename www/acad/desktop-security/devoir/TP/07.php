<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 07 - Installation et Configuration d'un antivirus centralisé</h3>

<ol>
<li>Choisir un Antivuris Centralisé de votre choix (Kaspersky Security center,...)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Déployer le sur un serveur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Déployer l'agent sur les autres machines du réseau
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Lancer depuis le serveur une analyse sur l'ensemble des machines
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=index.php?dev=TP/07&mode=on">+ </a>Correction<BR>