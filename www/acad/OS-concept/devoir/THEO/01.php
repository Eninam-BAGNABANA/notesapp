<?php if (isset($i)) ; else $i=0;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>


<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Computer System (5 Points)</h3>

<ol>
<li>Citer et décrire les composantes d'un "Computer System"
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
the hardware,<br>
the operating system,<br>
the application programs,<br>
the users<br>
</font><br><br>';     }   ?>



<li>Définir un système d'exploitation

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Un système d’exploitation (SE) est un ensemble de programmes responsables de la liaison entre les ressources matérielles d’un ordinateur et les applications informatiques de l’utilisateur (traitement de textes, vidéo,...).
</font><br><br>';     }   ?>


<li>Décrire explicitement les étapes de démarrage d'un système d'exploitation
<li>Avec quel Système apparait le BIOS?

<?php   if ($mode=="on") { echo'  <br><font color="blue">CP/M</font><br><br>';     }   ?>


<li>Quel composante du SE gère les ressources matérielles ? Citer ses 3 grandes fonctions.

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Le noyau assure la gestion des ressources physiques et logiques du systeme :<br><br>
gestion des périphériques par les pilotes integrés au noyau<br>
gestion des fichiers associés a la gestion des périphériques<br>
gestion des processus a l\'aide de l\'ordonnanceur ((( process scheduler )))<br>
</font><br><br>';     }   ?>


<li>Unix est un système d’exploitation multi-utilisateur et multi-tâche. Expliquer les termes "multi-utilisateur" et "multi-tâche"
<li>Qu'est ce qu'un système parallèle. Citer 2 exemples de machines hautement parallèles
<li>Cache, Mémoire principale, SSD,  Disques Optiques, Régistres,Bandes Magnétiques, HDD. Choisir dans cette liste les unités construites à partir de semi-conducteurs
<?php   if ($mode=="on") { echo'  <br><font color="blue">Régistres, Cache, Mémoire principale, SSD</font><br><br>';     }   ?>


<li>Réordonner par ordre décroissant la liste selon la vitesse des unités
<li>Citer les avantages dont dispose le NTFS par rapport au FAT 32
</ol>

<a target="_blank" href ="index.php?dev=THEO/01&mode=on"><button id="sectionbutton2">Correction</button></a><BR>