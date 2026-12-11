<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - </h3>

<ol>
<li>Faire une proposition de topologie adoptant le schéma simple d'un réseau sécurisé (Vous pouvez utiliser un routeur à la place d'un pare-feu)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Votre LAN a accès au Réseau Internet via un ISP. (41.34.56.67/24 IP Public fourni par l'ISP)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Vous avez au sein de votre infrastructure un serveur Web et un serveur mail qui doivent être acessibles via un internaute à distance
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Soumettre votre fichier pkt et un fichier contenant le plan d'adressage les configurations faites sur tous les équipements
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tous les équipements doivent être renommés dans la configuration en ajoutant votre nom de famille (sur la Topologie et aussi dans le prompt)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

<h4>Notation</h4>
- L'utilisateur a accès à une ressource sur internet (3 Points) <br>
- L'internaute a accès au serveur web (3 Points) <br>
- L'internaute peut envoyer et recevoir un mail (3 Points) <br>
- Seul la route par défaut est configurée sur l'équipement connecté à l' ISP (3 Points) <br>
- L'ACL empêchant tout accès aux machines utilisateurs depuis l'extérieur (3 Points) <br>
- L'ACL autorisant uniquement les accès aux services WEB et MAIL (3 Points) <br>
- L'utilisation d'un firewall  (2 Points) <br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=index.php?dev=01/01&mode=on"><button id="sectionbutton2">Correction</button></a><BR>