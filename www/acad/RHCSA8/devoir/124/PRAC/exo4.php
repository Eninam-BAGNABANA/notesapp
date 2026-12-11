<?php if (isset($i)) ; else $i=3;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercise <?php $i++; echo "$i"   ?>: RHEL 9 Installation  (5 Points)</h3>

Nom de la VM : lab.rhel9<br>
RAM: 2Go<br>
HDD: 60 Go<br>
Langue du système: Anglais<br>
langue du clavier: Choisir le clavier que vous disposez<br>
Mot de passe superutilisateur : lab<br>
Premier utilisateur: Votre prénom ("user" son mot de passe )<br>

<ol>
<li>Dans un environnement VMWare Workstation, Installer l'OS RHEL9 avec les paramètres ci-dessus.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Démarrer votre système installé puis lancer le terminal. Faire une capture d'écran du terminal.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>