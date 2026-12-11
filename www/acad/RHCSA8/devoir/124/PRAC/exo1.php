<?php if (isset($i)) ; else $i=0;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Logical Volumes (10 Points)</h3>

<ol>
<li>Installer une machine virtuelle RHEL8 sans interface graphique avec les paramètres ci-dessous:<br>
	Mot de passe root : lab<br>
	Premier utilisateur : (votre prénom) son mot de passe (user)<br>
	Nom de la machine : (Votre nom de famille)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Ajouter 4 nouveaux disques durs SATA de 60 Go sur votre machine
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer des volumes physiques sur sdb, sdc, sdd  
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[root@rhel8 user1]# pvcreate /dev/nvme0n2<br>
[root@rhel8 user1]# pvcreate /dev/nvme0n3<br>
[root@rhel8 user1]# pvcreate /dev/nvme0n4<br>
	</font><br><br>';     }   ?>
<li>Afficher vos volumes Physiques [Faire une capture]
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer un volume group "GRP-01" avec les 3 volumes physiques
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[root@rhel8 user1]# vgcreate GRP-01 /dev/nvme0n2 /dev/nvme0n3 /dev/nvme0n4
  Volume group "GRP-01" successfully created

	</font><br><br>';     }   ?>
<li>Afficher vos volumes groups [Faire une capture]
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer un volume logique de 179 Go "LOG-01" sur "GRP-01"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[root@rhel8 user1]# lvcreate -L 179G -p rw -n LOG-1 GRP-01<br>
WARNING: ext4 signature detected on /dev/GRP-01/LOG-1 at offset 1080. Wipe it? [y/n]: y
  Wiping ext4 signature on /dev/GRP-01/LOG-1.
  Logical volume "LOG-1" created.

	</font><br><br>';     }   ?>
<li>Formater  "LOG-01" en XFS
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Monter "LOG-01" dans le répertoire /HDD-VOL-01/
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la structure de vos disques [Faire une capture]
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>



<hr><hr>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">

Notation: Question 3 à 9, 2 points chacun<br>
Capture:<br>
nom de la machine + Premier utilisateur  2 points<br>
Les 3 disques  LVM 2 points<br>
Configuration LVM 2 points<br>


</font><br><br>';     }   ?>


