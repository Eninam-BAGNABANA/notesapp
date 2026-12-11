<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Projet: SNMP (10 Points) </h3>

<ol>
<li>Configurer sur une machine Linux le serveur SNMP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer sur une machine Windows le serveur SNMP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sous Linux écrire un Script en bash qui va interroger Linux ou Windows et afficher tout objet demandé par un utilisateur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sous Windows installer un client SNMP (AdRem SNMP Walker) et interroger Linux ou Windows et afficher tout objet demandé par un utilisateur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>



NB:<br>
■ A rendre au plus tard le Vendredi 09 Octobre 2020<br>
■ La notation se fera en live par des tests vous m'apporterai donc  votre machine<br>
■ Chaque point vaut 2,5 Point<br>
■ Vous devez pouvoir expliquer chaque étape de configuration<br>
■ Possible que j' efface la configuration et vous demande de refaire devant moi<br>
■ La Notation peut se faire bien avant le 09 Octobre 2020<br>




<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=PROJ-01/exo&mode=on">+ </a>Correction<BR>