<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 08 - Active Directory - Centralisation des Comptes Utilisateurs</h3>


<ol>
<li>L'exercice nécessite 2 systèmes Windows, Un Windows Server et un Windows client joint au domaine.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer un nouvel utilisateur sur le contrôleur de domaine
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur la machine cliente, connectez-vous avec le nouveau compte utilisateur.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=1002/TP/08&mode=on">+ </a>Correction<BR>