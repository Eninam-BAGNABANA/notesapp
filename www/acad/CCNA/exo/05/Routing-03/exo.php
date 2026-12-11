<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>EXERCISE: Routing</h3>

<img src="/courses/ccna/exo/05/Routing-03/TOPO-Routing-03.jpg">

<ol>
<li>Réalisez la topologie ci-dessous et faire l' adressage (5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une copie de la topologie et configurer le routage statique pour permettre la communication entre tous les équipements (5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une copie de la topologie et configurer le routage OSPF pour permettre la communication entre tous les équipements (5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une copie de la topologie et configurer le routage EIGRP pour permettre la communication entre tous les équipements (5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>

NB:<br>
■ Vous n'avez aucun point si un seul test ne marche pas<br>
■ Soumettre 4 fichiers pkt bien nommés identifiant chacune des questions<br>




<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=05/Routing-03/exo&mode=on">+ </a>Correction<BR>