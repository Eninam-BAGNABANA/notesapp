<?php if (isset($i)) ; else $i=0;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>:   (20 Points)</h3>

<ol>
<li>Sécuriser l'accès au grub par le mot de passe "grubpass". Tenter d'accéder au grub et faire une capture lorsqu'on vous demande le mot de passe.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sécuriser le serveur SSH pour éviter l'accès via le compte "root" et éviter l'accès sans le Key-Based Authentication. Faire une capture du fichier de configuration en encadrant les 2 paramètres.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Mettre en réseau la machine hôte (10.0.0.1/24) et la VM RHEL (10.0.0.11/24) sur le commutateur VMNet7. Faire un ping du RHEL vers l'hôte et vice versa. Faire la capture des 2 tests.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer la résolution de noms entre l'hôte et RHEL. Hôte (host.lab.tg) RHEL (redhat.lab.tg). Faire un ping via les noms du RHEL vers l'hôte et vice versa. Faire la capture des 2 tests.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Installer un serveur Apache et accéder à la page principale d'Apache depuis l'hôte  via http://redhat.lab.tg. Faire une capture
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Editer un contenu web et accéder à la page web de RHEL depuis l'hôte  via http://redhat.lab.tg. Faire une capture
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ajouter 3 HDD SATA de 500 Go, les utiliser pour créer un volume logique de 1,5 To . Prendre votre prenom comme nom du volume. Taper la commande "lsblk" puis faire une capture.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Formater le volume logique en XFS et le monter dans le répertoire /DATASPACE/. Exécuter la commande "lsblk -f" puis faire une capture
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le montage automatique du volume logique. Exécuter la commande "cat /etc/fstab" puis faire une capture.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Partager /DATASPACE/ via SMB. Accéder depuis un hôte Windows puis faire une capture
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>