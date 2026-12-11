<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Utilisateurs  (5 Points)</h3>

<ol>
<li>Citer les 6 étapes de création d'un nouvel utilisateur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle est la première valeur des UID des utilisateurs standard?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">1000</font><br><br>';     }   ?>
<li>Quelles sont les modes de stockage des mots de passe et quelle est la particularité de chaque mode?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelles commandes permettent de basculer entre ces différents modes?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est le principal fichier de configuration des comptes utilisateurs?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">/etc/passwd</font><br><br>';     }   ?>
<li>Quel est le principal fichier de configuration des mots de passe utilisateurs?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">/etc/shadow</font><br><br>';     }   ?>
<li>Quel est le répertoire personnel de l'utilisateur "carlos"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">/home/carlos</font><br><br>';     }   ?>
<li>Quelles commandes permettent de faire usage des privilèges plus élevés que les nôtres sur le système?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">su et sudo</font><br><br>';     }   ?>
<li>Quelles sont les principaux fichiers de configuration de ces commandes?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est le nom du super groupe utilisateurs?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">wheel</font><br><br>';     }   ?>


</ol>