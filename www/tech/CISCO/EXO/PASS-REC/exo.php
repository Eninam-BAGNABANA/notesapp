<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Password Recovery</h3>
<a href ="/DOCIT/CISCO/EXO/PASS-REC/Topo-Password-Recovery.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Démarrer le routeur et essayer d'accéder au CLI
<li>Vous vous retrouvez avec un routeur dont vous n'avez pas les identifiants.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Vous allez devoir réinitialiser le mot de passe du mode privilégié pour reprendre le contrôle sur l'équipement
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Eteindre le routeur et le rallumer
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Forcer l'arrêt du démarrage pour rentrer en mode rommon
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Crtl+Shift+F6+C (Packet Tracer)
	</font><br><br>';     }   ?>
<li>Configurer le régistre pour démarrer l' équipement sans charger la startup-config
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
rommon 1 > confreg 0x2142<br>
rommon 2 > reset
	</font><br><br>';     }   ?>

<li>Le routeur redémarre sans la startup-config
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Passer en mode Privilégié puis Copier la startup-config dans la running-config
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Modifier le mot de passe du mode privilégié
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=PASS-REC/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>