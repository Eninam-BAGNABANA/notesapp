<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Telnet Remote Access</h3>
<a href ="/DOCIT/CISCO/exo/ACCESS/01/Exercise - Telnet Remote Access.pka"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>

<p>Objectif : Configurer l'accès à distance via le protocole telnet sur les équipements cisco afin de permettre à l'administrateur depuis sa machine de faire des configurations au lieu de se déplacer physiquement.</p>


<ol>
<li>Nommer les équipements puis Faire l'adressage de la topologie<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur R1 et SW1 configurer l'accès au mode enable via le mot secret "lab". Cette configuration est indispensable pour l'accès distant<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur R1 Configurer l'accès telnet via un compte utilisateur. A cet effet configurer le compte "kodjo" avec mot de passe "kodjo"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur SW1 Configurer l'accès telnet via mot de passe. Utiliser comme mot de passe "cisco"<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le laptop accéder à R1, afficher la running-config<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le laptop accéder à SW1, afficher la running-config<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=ACCESS/01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>