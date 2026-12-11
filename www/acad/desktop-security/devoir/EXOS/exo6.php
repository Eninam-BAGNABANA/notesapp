<?php if (isset($i)) ; else $i=5;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<h3>Exercice <?php $i++; echo "$i"   ?>:   (5 Points)</h3>

<ol>
<li>Citer les 5 points qui résument la prévention du risque informatique
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Analyser les risques<br>
Définir une politique de sécurité<br>
Mettre en œuvre une solution<br>
Evaluer cette solution<br>
Mettre à jour la solution et la politique au regard de l’évolution des risques<br>

	</font><br><br>';     }   ?>

<li>Citer les 5 principaux objectifs que vise la sécurité informatique

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
L\'intégrité <br>
La disponibilité <br>
La confidentialité <br>
La non répudiation <br>
L\'authentification <br>
	</font><br><br>';     }   ?>

<li>Quels sont les avantages et inconvénients du CLI et du GUI ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer 2 CLI Shells sous Windows et 2 CLI Shells sous Linux
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer 2 hyperviseurs de type 1 et 2 hyperviseurs de type 2
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>