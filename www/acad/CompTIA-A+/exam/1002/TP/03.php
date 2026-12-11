<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 03 - Configuration DNS (File-based DNS) </h3>


<ol>
<li>Dans le même environnement que le TP Précédent. Configurez le DNS basé sur les fichiers hosts.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li> VM Windows (10.0.0.17 vmwindows.lab.tg) et votre Hôte Windows (10.0.0.1 host.lab.tg)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En utilisant les noms, Testez avec un ping de l'hôte vers la VM puis de la VM vers l'hôte.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=1002/TP/03&mode=on">+ </a>Correction<BR>