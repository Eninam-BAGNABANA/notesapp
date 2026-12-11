<?php if (isset($i)) ; else $i=1;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Storage  (5 Points)</h3>

<ol>
<li>Quelle est la nomenclature des disques SATA ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est le système de fichiers par défaut du système ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Donner la commande qui affiche la structure des disques.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Il est possible de clôner un disque. Pour le faire nous disposons de 2 méthodes (Commandes). Lesquelles?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle est la méthode la plus recommandée ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Comment procédez vous pour créer 2 partitions sur un disque nouvellement placé dans votre machine?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer les 6 étapes de configuration du LVM sur le disque principal (OS Disk)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer les 3 étapes de configuration du LVM sur des disques additionnels utilisés pour le stockage
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Quelle commande nous permet de formater une partition ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle est le nom du fichier qui nous permet de configurer l'automontage d'une partition ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>