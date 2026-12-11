<?php if (isset($i)) ; else $i=0;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Kernel, Kickstart  (5 Points)</h3>

<ol>
<li>Citer les fonctions du noyau au sein du système
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelles sont les 2 commandes qui nous permettent de faire la mise à niveau du noyau?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel outil permet d'automatiser l'installation de RHEL
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer les 3 étapes à suivre pour l'installation automatisée
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Détailler ces étapes (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décrire les étapes du démarrage d'un système Linux (1,5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est le bootloader utilisé par RHEL8
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>