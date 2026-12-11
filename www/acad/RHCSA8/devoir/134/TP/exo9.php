<?php if (isset($i)) ; else $i=1;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercice <?php $i++; echo "$i"   ?>: (20 Points)</h3>

<ol>
<li>Installer un serveur RHEL8 de type server infrastructure (no GUI) et le nommer "panda" (root,lab  user1,user)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer sur votre hyperviseur le réseau 10.0.0.0/24 (dhcp activé) y placer la carte réseau de "panda" avec l'adresse 10.0.0.70
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer un dépôt rpm accessible via le serveur ftp de "panda"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sécuriser l'accès au GRUB par le mot de passe "grubpass"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le serveur SSH pour éviter qu'on y accède via le compte "root"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le serveur SSH pour que seuls les utilisateurs avec le key-based authentication puissent avoir accès
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer les serveurs SMB et NFS pour que "panda" puisse partager des fichiers avec d'autres machines (linux ou Windows)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le serveur Apache et héberger 5 sites web www.site1.tg ... www.site5.tg (le contenu des sites est laissé à votre choix)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Toutes les configurations doivent se faire en tenant compte que SELINUX et le firewall sont actifs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Installer automatiquement une nouvelle machine RHEL8 dans le meme réseau en utilisant kickstart
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=exo_dir/exo&mode=on">+ </a>Correction<BR>