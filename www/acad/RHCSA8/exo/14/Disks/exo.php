<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 01 : Disks Management</h3>

<ol>
<li>Ajouter 5 nouveaux disques de 60 Go sur "rhgui1" puis démarrer la machine
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Identifier les nouveaux disques ajoutés
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">[root@redhat ~]# lsblk</font><br><br>';     }   ?>


<li>Sur le disque sdb créer une partition de 60 Go
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    [root@redhat ~]# fdisk /dev/sdb<br>
	</font><br><br>';     }   ?>
<li>Sur le disque sdc créer 4 partitions principales de 15 Go
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur le disque sdd créer 3 partitions principales de 10 Go et 2 partitions secondaires de 15 Go
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Formater la première partition de sdb en EXT4
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    [root@redhat ~]# mkfs -t ext4 /dev/sdb1
	</font><br><br>';     }   ?>
<li>Formater la première partition de sdc en XFS et la seconde en EXT4
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
     [root@redhat ~]# mkfs.xfs /dev/sdc1<br>
     [root@redhat ~]# mkfs.ext4 /dev/sdc2<br>
	</font><br><br>';     }   ?>
<li>Monter sdb1 dans le Répertoire /DATA/HDD1/, sdc1 dans /DATA/HDD2/ et sdc2 dans /DATA/HDD3/
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le montage automatique de ces 3 partitions
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>

<hr>


<hr><hr>
<a target="_blank" href ="index.php?exo=14/Disks/exo&mode=on">+ </a>Correction<BR>
