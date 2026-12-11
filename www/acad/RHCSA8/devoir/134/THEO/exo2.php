<?php if (isset($i)) ; else $i=0;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>:   Bash Scripting  (5 Points)</h3>

<ol>

<li>Une des fonctionnalités disponibles dans le bash est le "Scripting". Quelle est l'importance de cette fonctionnalité?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Automatisation des Tâches
	</font><br><br>';     }   ?>

<li>Dans un script bash nous avons la possibilité de traiter des arguments. Quels sont les variables natives qui permettent de récupérer les valeurs des arguments?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
$1 à $9 
	</font><br><br>';     }   ?>


<li>Quelle fonction permet au script d'interagir avec l'utilisateur en lui donnant la possibilité de fournir des informations via le clavier
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
read
	</font><br><br>';     }   ?>

<li>Ecrire un script bash qui affiche "Bravo Prénom". Le prénom à afficher sera saisi au clavier par l'utilisateur sur demande du script (2 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

#!/bin/bash<br>
    echo "Veuillez saisir votre prénom"<br>
    read name<br>
    echo "Bravo $name"<br>
	</font><br><br>';     }   ?>


</ol>