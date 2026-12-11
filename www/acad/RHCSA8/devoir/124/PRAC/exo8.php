<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>DEVOIR FINAL: PRATIQUES</h3>


<ol>
<li>Ajouter sur votre système RHEL8.1 3 HDD SATA de 500 Go
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Utilisez ces 3 HDD pour créér un volume logique de 1,5 To formaté en XFS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=124/DF-01/exo&mode=on">+ </a>Correction<BR>