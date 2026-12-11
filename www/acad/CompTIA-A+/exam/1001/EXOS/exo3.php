<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<h3>Exercice <?php $i++; echo "$i"   ?>:   (5 Points)</h3>

<ol>
<li>En quoi consiste la défragmentation d'un disque ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelles sont les étapes recommandées à suivre pour remplacer un CPU ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Qu'est ce que le BIOS et quel rôle joue t'il ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est le Chip sur lequel les paramètres du BIOS sont stockés
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel composant alimente ce chip en courant électrique ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


