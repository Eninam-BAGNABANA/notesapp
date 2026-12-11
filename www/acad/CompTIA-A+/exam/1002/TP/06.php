<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 06 - Firewall Advanced Settings </h3>


<ol>
<li>Configurer depuis l'interface avancée de configuration du pare-feu, l'accès du navigateur web uniquement aux sites web https.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Tester un accès HTTP puis HTTPS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=1002/TP/06&mode=on">+ </a>Correction<BR>