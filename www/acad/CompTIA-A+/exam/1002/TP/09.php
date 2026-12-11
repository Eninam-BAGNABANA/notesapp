<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 09 - Active Directory - GPO</h3>



<ol>
<li>Depuis un système Windows Server , configurer un GPO de votre choix
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester le GPO
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=1002/TP/09&mode=on">+ </a>Correction<BR>