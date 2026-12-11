<?php if (isset($i)) ; else $i=2;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<hr><h3>Exercice  <?php $i++; echo "$i"   ?>: Gestion de la Mémoire (5 Points)</h3>

<ol>
<li>Faire le schéma des 3 variantes de l'Organisation de la mémoire en monoprogrammation

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/DATA/OS/Fund/Memory/monoprogrammation-01.png" height="400" width="700"><br>
</font><br><br>';     }   ?>	
<li>Citer pour chaque variante le type de machines qui l'utilise 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
a) mini-ordinateurs<br>
b) ordinateurs de poche ou systèmes embarqués.<br>
c) premiers ordinateurs personnels (ceux que faisait fonctionner MS-DOS)<br>

	</font><br><br>';     }   ?>
<li>Qu'est ce qu'une mémoire swap? Expliquez son mode de fonctionnement
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Qu'est ce qu'une mémoire virtuelle?	Expliquez son mode de fonctionnement
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer et expliquer les Stratégies d'allocation des Partitions contiguës dynamiques
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
1. Stratégie du premier qui convient (First Fit): La liste des partitions libres est triée par ordre des adresses croissantes. La recherche commence par la partition libre de plus basse adresse et continue jusqu'."'".'à la rencontre de la première partition dont la taille est au moins égale à celle du processus en attente.<br><br>

2. Stratégie du meilleur qui convient (Best Fist): On alloue la plus petite partition dont la taille est au moins égale à celle du processus en attente. La table des partitions libres est de préférence triée par tailles croissantes.<br><br>

3. Stratégie du pire qui convient (Worst Fit): On alloue au processus la partition de plus grande taille.

	</font><br><br>';     }   ?>
</ol>