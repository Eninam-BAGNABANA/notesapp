<?php if (isset($i)) ; else $i=0;  ?> 
<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Généralités  (5 Points)</h3>

<ol>
<li>Citer 3 distributions Linux basées sur debian et 3 autres basées sur Red Hat (0,5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>La liberté au sens GNU est définie selon quatre principes. Lesquels?  (1 Point)
	<?php   if ($mode=="on") { echo'<br><br>  <font color="blue">
- liberté d\'exécuter le programme, pour tous les usages<br>
- liberté d\'étudier le fonctionnement du programme, de l\'adapter à ses besoins<br>
- liberté de redistribuer des copies<br>
- liberté d\'améliorer le programme et de publier ses améliorations, pour en faire profiter toute la communauté<br><br>

	</font><br><br>';     }   ?>
<li>Quel fut le rôle clef joué par Linus Benedict Torvalds en ce qui concerne le monde des systèmes Linux (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle est la première distribution Linux concue pour le monde des affaires? (0,5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décrire le projet Fedora et expliciter sa relation avec Red hat (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Les Systèmes Linux sont dits orientés fichiers. Expliquer le concept d'orienté fichiers (0,5 Point)
    <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelles sont les 3 grandes composantes du Sytème Linux (0,5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<a target="_blank" href ="index.php?dev=124/THEO/11&mode=on"><button id="sectionbutton2">Correction</button></a><BR>