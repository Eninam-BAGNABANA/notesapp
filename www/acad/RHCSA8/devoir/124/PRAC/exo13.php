<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>DEVOIR PARTIEL: EVALUATION PRATIQUE (12 Points)</h3>

<ol>
<li>Sur un système RHEL8.1 de type server (NO GUI) , Configurer un dépôt RPM accessible via FTP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=exo_dir/exo&mode=on">+ </a>Correction<BR>