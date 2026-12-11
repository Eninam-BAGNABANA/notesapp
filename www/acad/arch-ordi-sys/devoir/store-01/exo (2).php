<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<hr><h3>Exercise <?php $i++; echo "$i"   ?>: Stockage (5 Points)</h3>
<ol>
<li>Quel Format de Mémoire vive est utilisé dans les laptops?
	<?php   if ($mode=="on") { echo'  <font color="blue"><br>SODIMM</font>';     }   ?>

<li>Citer les grandes catégories de disques et citer 2 technologies par catégorie
<li>Définir "Une partition principale"
<li>Combien de partitions principales peut on créer au maximum avec le MBR et le GPT
<li>Citer 2 services de stockage des données disponibles dans le cloud
<li>Citer 2 SGF utilisés sur les disques optiques
<li>Sur quel SGF peut t'on installer le système d'exploitation Windows 10?
<li>Expliciter la différence entre FAT32 et NTFS
<li>Quels sont les paramètres à analyser lors du choix d'un SGF?
<li>Citer 2 utilitaires disponibles sur Windows pour la gestion des disques.

</ol>