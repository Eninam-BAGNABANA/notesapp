<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<h3>Exercice <?php $i++; echo "$i"   ?>:  Installation et Configuration du serveur web Apache (10 Points)</h3>


<ol>
<li>Installation du serveur Apache sous Windows<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Identifier les principaux fichiers de configuration du serveur<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Identifier les principales configurations utiles surtout en matière de sécurité<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Héberger une application et faire un accès depuis une machine distante<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer les VirtualHosts pour permettre au serveur d'héberger plusieurs applications web<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Illustrer l'accès aux différentes applications hébergées depuis une machine distante<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire les memes configurations sur un système Ubuntu<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=PRAC/02&mode=on">Correction </a><BR>