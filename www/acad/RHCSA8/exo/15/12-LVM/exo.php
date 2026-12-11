<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: Logical Volumes</h3>


<ol>
<li>Ajouter 3 nouveaux HDD SATA de 60 Go sur votre machine
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer des volumes physiques sur sdb, sdc, sdd  
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[root@rhel8 user1]# pvcreate /dev/sdb<br>
[root@rhel8 user1]# pvcreate /dev/sdc<br>
[root@rhel8 user1]# pvcreate /dev/sdd<br>
	</font><br><br>';     }   ?>
<li>Afficher vos volumes Physiques
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer un volume group "GRP-01" avec les 3 volumes physiques
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[root@rhel8 user1]# vgcreate GRP-01 /dev/sdb /dev/sdc /dev/sdd<br>
  Volume group "GRP-01" successfully created

	</font><br><br>';     }   ?>
<li>Afficher vos volumes groups
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer un volume logique de 179 Go "VOL-01" sur "GRP-01"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[root@rhel8 user1]# lvcreate -L 179G -p rw -n VOL-01 GRP-01<br>
  Logical volume "LOG-1" created.

	</font><br><br>';     }   ?>
<li>Créer un SGF XFS sur "VOL-01"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Monter "VOL-01" dans le répertoire /HDD-VOL-01/
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la structure de vos disques
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>



<hr><hr>
<a target="_blank" href ="index.php?exo=15/12-LVM/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>