<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 02:</h3>

<ol>
<li>Sur votre Système RHEL8 (GUI) lancer le terminal et ouvrir un second onglet
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Dans l'onglet 1 , afficher les processus en cours
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Dans l'onglet 2 lancer firefox et retourner dans l'onglet 1 pour identifier son processus et son PID
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Dans l'onglet 2 Arrêter firefox, le relancer avec la priorité NI -15 et vérifier la priorité affecté dans l'onglet 1
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sans Arrêter firefox modifier sa priorité NI en -20 et vérifier la nouvelle priorité affecté dans l'onglet 1
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Arrêter firefox et le relancer en background
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=10/02/exo&mode=on">+ </a>Correction<BR>