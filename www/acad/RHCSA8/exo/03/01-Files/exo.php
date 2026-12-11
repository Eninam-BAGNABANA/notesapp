<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 01: Files Hierarchy</h3>

<ol>
<li>Se basant sur les fichiers et répertoires ci-dessous construire l'arbre hiérarchique de la structure de fichiers<br>
	/boot/<br>
	/home/kossi/Desktop/PLINK.txt<br>
	/etc/passwd<br>
	/var/ftp/DVD/Config.cfg<br>
	/etc/sysconfig/network-scripts/ifcfg-eno160<br>
	/etc/yum.repos.d/redhat.repo<br>
	/home/edouard/script.sh<br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=03/03-Files/exo&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>