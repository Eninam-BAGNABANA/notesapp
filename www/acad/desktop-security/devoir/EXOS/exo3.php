<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Bonnes Pratiques  (5 Points)</h3>

<ol>
<li>Citer les 2 types de Hardware utilisés pour les postes de travail.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">Physical Hardware<br>
Virtual Hardware</font><br><br>';     }   ?>
<li>Quels sont les avantages et inconvénients de chacun des 2 types ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Choisir un mot de passe complexe est indispensable pour assurer la sécurité de son compte utilisateur. Quelles sont les caractéristiques d’un mot de passe complexe ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Très fréquemment les mots de passe sont oubliés ou perdus par les utilisateurs. Quelles recommandations faîtes vous pour pallier à cette situation?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Citer 2 précautions à prendre lors d’une navigation web.<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelles mesures faut-il prendre sur les ressources partagées lorsque vous êtes connecté à Internet ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Citer 4 services Internet
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<li>Citer les 5 grandes composantes d'une application web
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Dans la technologie web, citer 2 précautions à prendre dans le développement d'un programme Client-Side

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Dans la technologie web, citer 2 précautions à prendre dans la communication avec une base de données

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



</ol>


