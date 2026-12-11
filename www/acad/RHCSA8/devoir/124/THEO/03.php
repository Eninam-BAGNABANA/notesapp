<?php if (isset($i)) ; else $i=2;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Système de fichiers  (5 Points)</h3>

<ol>
<li>Se basant sur les fichiers et répertoires ci-dessous construire l'arbre hiérarchique de la structure de fichiers<br>
/boot/<br>
/home/kossi/Desktop/PLINK.txt<br>
/etc/passwd<br>
/var/ftp/DVD/Config.cfg<br>
/etc/sysconfig/network-scripts/ifcfg-eno160<br>
/etc/yum.repos.d/redhat.repo<br>
/home/edouard/script.sh<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est le rôle des répertoires suivants: /boot/, /dev/, /etc/, /etc/sysconfig/network-scripts/, /home/, /var/, /root/, /sbin
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle différence existe t'il entre le chemin absolu et le chemin relatif. Donner un exemple illustratif
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer les 3 types de compression fournis par l'outil tar
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Expliquer ce qu'est un lien physique et un lien symbolique
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>