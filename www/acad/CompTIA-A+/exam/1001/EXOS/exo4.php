<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<h3>Exercice <?php $i++; echo "$i"   ?>:   (5 Points)</h3>

<ol>
<li>Citer 3 composants d'évacuation thermique au sein d'un ordinateur?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En cas d'ouverture de l'unité centrale, quelle disposition faut-il prendre pour éviter une ESD ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En cas d'ouverture de l'unité centrale, quelle disposition faut-il prendre pour éviter une EMI ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer 4 Topologies réseaux
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Dire quelle est la plus usuelle et expliquer son fonctionement.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

