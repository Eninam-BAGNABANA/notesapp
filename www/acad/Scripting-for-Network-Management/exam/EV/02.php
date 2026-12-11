<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Evaluation 1</h3>

<h4>Environnement:</h4>
2 Systèmes (Linux et Windows) Virtuels et/ou Physiques mis en réseau<br>
Linux : 10.30.20.20/24<br>
Windows : 10.30.20.1/24<br><br>

<h4>Instructions</h4>
■ Télécharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chaqune des questions les captures d'écran pour montrer les commandes exécutées et configurations faites<br>
■ Les captures doivent montrer clairement le prompt avec votre nom comme nom du Système<br>
■ Convertir le fichier en PDF , Ajouter votre nom au début du nom du fichier et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>

<ol>
<li>Modifier le nom de votre système Linux par votre nom de famille de telle sorte que le nom apparaisse dans le prompt lors des captures<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur les 2 systèmes configurer le serveur SNMP en RW en choisissant comme communauté le mot "examen" et version 2c<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis Linux exécuter la commande suivante : snmpget -v2c -c examen 10.30.20.20 memTotalReal.0<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis Linux exécuter la commande suivante : snmpget -v2c -c examen 10.30.20.1 sysDescr.0<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis Linux exécuter la commande suivante : snmpget -v2c -c examen 10.30.20.1 sysName.0<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="...&mode=on"><button id="sectionbutton2">Correction</button></a><BR>