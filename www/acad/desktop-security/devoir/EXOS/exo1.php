<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Cryptographie  (5 Points)</h3>

<ol>
<li>Quelle est la différence fondamentale entre un algorithme de cryptage et un algorithme de hashage? (0,5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle sont les propriétés du hashage concernant les longueurs du input et du output? (0,5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle est la différence fondamentale entre un algorithme symétrique et un algorithme asymétrique?(0,5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer 4 domaines d'intervention de la cryptographie(0,5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une description de chacun de ces 4 domaines que vous avez cité (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire un schéma simple explicitant l'authentification. Nous devons pouvoir distinguer sur le schéma le processus de la création du compte ou profil utilisateur et celui de la connexion à l'espace utilisateur.(2 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>