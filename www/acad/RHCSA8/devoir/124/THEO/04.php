<?php if (isset($i)) ; else $i=3;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Environnement du système  (5 Points)</h3>

<ol>
<li>Quel outil se charge de l'installation du système RHEL8
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">Anaconda</font><br><br>';     }   ?>
<li>Expliquer c'est quoi un shell et donner une liste de 5 shells sous linux 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Environement qui permet à l\'utilisateur d\'interagir avec le système
	</font><br><br>';     }   ?>
<li>Quels sont les GUI Shell et CLI Shell par défaut de RHEL8?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Default GUI Shell: GNOME<br>
Default CLI Shell: Bash

	</font><br><br>';     }   ?>
<li>Quelles sont les composantes du prompt du bash?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer 1 éditeur de fichiers en CLI et un autre en GUI
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quels sont les 3 modes d'exécution des commandes de l'outil vim?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Command Mode<br>
Insert mode<br>
Last Line Mode
	</font><br><br>';     }   ?>
<li>Quelle commande permet d'afficher les varibles d'environnement du système? 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">env</font><br><br>';     }   ?>
<li>Citer 2 outils nous fournissant de l'aide 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">man , pinfo</font><br><br>';     }   ?>
<li>Quel est le répertoire de stockage des manuels d'aide?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">/usr/share/doc</font><br><br>';     }   ?>
<li>Quelle commande affiche l'historique des commandes exécutées par un utilisateur?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">history</font><br><br>';     }   ?>

</ol>