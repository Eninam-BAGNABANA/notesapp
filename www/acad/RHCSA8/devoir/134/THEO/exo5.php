<?php if (isset($i)) ; else $i=4;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Bash Scripting  (10 Points)</h3>

<ol>
<li>Ecrire un script bash qui automatise la configuration d'un dépôt RPM accessible via ftp
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>