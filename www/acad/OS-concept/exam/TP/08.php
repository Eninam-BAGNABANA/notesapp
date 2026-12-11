<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Installation et Configuration du serveur web Apache</h3>

<ol>
<li>Installation du serveur Apache sous Windows
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Identifier les principaux fichiers de configuration du serveur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Identifier les principales configurations utiles surtout en matière de sécurité
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Héberger une application et faire un accès depuis une machine distante
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer les VirtualHosts pour permettre au serveur d'héberger plusieurs applications web
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Illustrer l'accès aux différentes applications hébergées depuis une machine distante
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire les memes configurations sur un système Ubuntu
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=TP/08&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>