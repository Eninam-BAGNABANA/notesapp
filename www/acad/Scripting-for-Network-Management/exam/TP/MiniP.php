<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Mini Projet</h3>


<p>Ecrire un programme de Network Monitoring en Java, Pyhton ou tout autre language de programmation. Il serait intéressant que ce programme soit en GUI.</p>

Ce programme doit pouvoir nous afficher une liste de machines administrées avec possibilité d'ajouter une nouvelle machine.<br>
Dans la liste il nous faut au moins une machine Windows et une machine Linux. Si possible un équipement Cisco.<br>
En choisissant ou en cliquant sur une des machines nous devons pouvoir afficher les informations ci-dessous<br><br>


- Nom du système<br>
- Le nom de l'OS et sa version<br>
- Taille Totale de la RAM<br>
- Taille Utilisée de la RAM<br>
- Taux ou pourcentage d'utilisation de la RAM<br>
- Taille Totale du disque dur<br>
- Taille Utilisée du disque dur<br>
- Pourcentage d'utilisation du disque dur <br><br>


Le projet doit être fait en groupes et soumis (Code + Documentation)<br>
L'équipe doit présenter le projet en salle ou prendre RDV pour présenter au cas où la présentation en salle n'a pas pu être faite.<br>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="...&mode=on"><button id="sectionbutton2">Correction</button></a><BR>