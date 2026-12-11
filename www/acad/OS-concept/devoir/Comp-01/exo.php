<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<hr><h3>Exercise <?php $i++; echo "$i"   ?>:  (5 Points)</h3>

<ol>
<li>Citer et décrire les composantes d'un "Computer System"
<li>Définir un système d'exploitation
<li>Décrire explicitement les étapes de démarrage d'un système d'exploitation
<li>Avec quel Système apparait le BIOS?

<?php   if ($mode=="on") { echo'  <br><font color="blue">CP/M</font><br><br>';     }   ?>


<li>Quel composante du SE gère les ressources matérielles ? Citer ses 3 grandes fonctions.
<li>Unix est un système d’exploitation multi-utilisateur et multi-tâche. Expliquer les termes "multi-utilisateur" et "multi-tâche"
<li>Qu'est ce qu'un système parallèle. Citer 2 exemples de machines hautement parallèles
<li>Cache, Mémoire principale, SSD,  Disques Optiques, Régistres,Bandes Magnétiques, HDD. Choisir dans cette liste les unités construites à partir de semi-conducteurs
<?php   if ($mode=="on") { echo'  <br><font color="blue">Régistres, Cache, Mémoire principale, SSD</font><br><br>';     }   ?>


<li>Réordonner par ordre décroissant la liste selon la vitesse des unités
<li>Citer les avantages dont dispose le NTFS par rapport au FAT 32
</ol>