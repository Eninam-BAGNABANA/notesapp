<?php if (isset($i)) ; else $i=1;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>


<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Systèmes de fichiers  (5 Points)</h3>

<ol>
<li>Citer les 4 principales composantes mécaniques d'un disque dur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	Les plateaux<br>
	Les têtes de lecture/écriture<br>
	Un moteur rotatif<br>
	Des positionneurs de têtes<br>
	</font><br><br>';     }   ?>
<li>Citer et décrire les 2 types de formatage des supports magnétiques
<li>Citer pour chacun des SE suivants un SGF qu'il supporte: Windows 10, Ubuntu, MAC OS
<li>Citer 2 sytèmes de fichiers utilisés sur les disques optiques
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Compact Disc File System (CDFS) and Universal Disk Format (UDF)
</font><br><br>';     }   ?>


<li>Etablir le tableau binaire des permisions sous UNIX
<li>Faire un schéma de l'arborescence des fichiers sous UNIX
<li>Le système d'exploitation UNIX manipule 3 catégories d'utilisateurs. Lesquelles?
<li>Citer les avantages du NTFS par rapport au FAT 32
<li>Citer et Décrire les 3 Techniques d'allocation des blocs sur le disque
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
■ Allocation contiguë : le fichier est enregistré sur des blocs consécutifs sur le disque<br><br>

■ Allocation chaînée : on divise le fichier en plusieurs blocs qu'."'".'on enregistre à des endroits espacés et on les relie par des liens.<br><br>

■ Allocation indexée : les blocs sont indépendants mais on conserve dans une structure statique ou dynamique (bloc index) les numéros des blocs appartenant au fichier.<br><br>


	</font><br><br>';     }   ?>
<li>Lister les informations qu'on retrouve dans l'inode
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

■ la taille,<br>
■ l'."'".'identité du propriétaire, du groupe et les droits d'."'".'accès au fichier,<br>
■ les dates de création, de dernière consultation et de dernière modification,<br>
■ le nombre de références existant pour ce fichier dans le système,<br>
■ l'."'".'adresse de blocs physiques. Ces blocs physiques contiennent soit les données du fichier, soit l'."'".'adresse d'."'".'autre blocs physiques (on parle alors de bloc d'."'".'indirection).

</font><br><br>';     }   ?>



</ol>