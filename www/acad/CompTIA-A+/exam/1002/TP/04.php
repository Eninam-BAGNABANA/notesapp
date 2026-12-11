<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 04 - System Protection </h3>


<ol>
<li>En faisant usage de l' outil "System Protection" , Créer un point de restauration.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Modifier ensuite certains paramètres sdu système et Installer denouvelles applications
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Deux jours après faites une restauration du système avec le point précédemment restauré
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=1002/TP/04&mode=on">+ </a>Correction<BR>