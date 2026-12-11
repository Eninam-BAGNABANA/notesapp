<?php if (isset($i)) ; else $i=3;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>: SSH Configuration</h3>



<h4>Instructions</h4>
■ Télécharger le document word de l'exercice<br>
■ Remplir votre nom et prénom<br>
■ Faire la configuration demandée sur votre machine<br>
■ Insérer à chaque question les commandes exécutées dans le fichier word (En couleur Bleu)<br>
■ Faire et insérer les captures d'écran lorsque la question le demande<br>
■ Convertir le fichier en PDF et le soumettre sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>



<table>
  <tr> <td width="50%">    


<h4>Machine 1:</h4> 
Environnement : Sans GUI<br>
Langue du système: Anglais<br>
HDD: 60 Go, RAM: 2 Go<br>
Mot de passe root : lab<br>
Premier utilisateur : (admin1) son mot de passe (user)<br>
Nom de la machine : (server.lab.tg)<br>
Adresse IP: 10.100.0.7<br><br>

</td> <td>

<h4>Machine 2 :</h4>
Environnement : GUI (GNOME)<br>
Langue du système: Anglais<br>
HDD: 60 Go, RAM: 2 Go<br>
Mot de passe root : lab<br>
Premier utilisateur : (votre-prenom.votre-nom) son mot de passe (user)<br>
Nom de la machine : (client.lab.tg)<br>
Adresse IP: 10.100.0.11<br><br>
</td></tr>
</table>



<ol>
<li>Installer 2 VMs RHEL8.4 avec les paramètres ci-dessus (2 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer le DNS pour que les 2 VMs et la machine hôte Windows communiquent via les noms. [Faire des captures de la commande ping] (3 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Depuis client.lab.tg, Initier une communication SSH sur server.lab.tg en utilisant le compte "admin1" [Faire une capture] (3 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Depuis la machine hôte Windows, Initier une communication SSH sur server.lab.tg en utilisant le compte "admin1" [Faire une capture] (3 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur server.lab.tg, Autoriser Uniquement que les connexions ssh configurées en "Key-based Authentication" (3 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Empêcher l'accès ssh avec le compte "root" (3 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Depuis client.lab.tg, Initier une communication SSH key-based sur server.lab.tg en utilisant le compte "admin1" [Faire une capture] (3 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=exo_dir/exo&mode=on">+ </a>Correction<BR>