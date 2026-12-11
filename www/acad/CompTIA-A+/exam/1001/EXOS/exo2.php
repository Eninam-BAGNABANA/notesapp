<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<h3>Exercice <?php $i++; echo "$i"   ?>:   (5 Points)</h3>

<ol>
<li>En tant que PC Tech Quelle méthodologie suivez vous lors d'un troubleshooting ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citez 3 technologies de connexion aux périphériques d'affichage.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Laquelle permet de transporter à  la fois le son et l'image ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelles sont les attitudes à adopter envers un périphérique de stockage optique pour éviter de l'abimer ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est l'intérêt du RAID ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


