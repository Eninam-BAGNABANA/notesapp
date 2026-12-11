<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<hr><h3>Exercice : Fondamentaux sur les Réseaux Informatiques  (5 Points)</h3>

<ol>
<li>Citer 5 équipements réseaux
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer et faire un schéma des 4 Topologies Réseaux
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Qu'est ce que le modèle OSI et citez dans l'ordre les Couches de ce modèle
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire un tableau comparatif entre les modèle OSI, TCP-IP et TCP-IP Updated
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Décrire les 3 étapes de fonctionnement du protocole CSMA/CD et citer les étapes de la gestion des collisions
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
écoute du réseau avant transmission<br>
écoute du réseau lors transmission<br>
arret de toute transmission en cas de collision<br><br>

1. A jam signal informs all devices that a collision occurred.<br>
2. The collision invokes a random backoff algorithm.<br>
3. Each device on the Ethernet segment stops transmitting for a short time until its backoff timer expires.<br>
4. All hosts have equal priority to transmit after the timers have expired.<br>


	</font><br><br>';     }   ?>
<li>Citer dans l'ordre les couleurs du code T568A et du code T568B
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Expliquer le Mécanisme de l'encapsulation et de la désencapsulation
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel sont les 2 principaux Protocoles de la couche Transport et quelle est la différence entre les deux?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Citer les Phases des opérations DHCP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
DHCP discovery<br>
DHCP offer<br>
DHCP request<br>
DHCP acknowledgement<br>

	</font><br><br>';     }   ?>
<li>Pour chacun des protocoles suivants donner le port par défaut utilisé: http, https, smtp, pop, imap, ssh et dns
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<a target="_blank" href ="index.php?dev=VOL-1/THEO/exo1&mode=on"><button id="sectionbutton2">Correction</button></a><BR>