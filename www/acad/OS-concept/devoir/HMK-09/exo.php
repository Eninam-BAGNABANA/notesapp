<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Installation et Configuration d'un serveur de Logs</h3>

<ol>
<li>Configurer un serveur de Logs sur Windows
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer une autre machine de telle sorte qu'elle envoie ses logs au serveur de Logs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Générer des logs et vérifier si le serveur les a collectés
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire les mêmes configurations sur un système Ubuntu
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=HMK-09/exo&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>