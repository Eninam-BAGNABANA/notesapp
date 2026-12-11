<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 02 - VLANs</h3>
<img src="exam/TP/02/Topology.png">


<ol>
<li>Réaliser la Topologie ci-dessus<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Définissez-vous une marge d'interfaces switch pour le VLAN 10 et une autre pour le VLAN 20, puis faire la configuration sur les 2 switchs tout en nommant les VLANs<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Exécuter la commande "sh vlan" puis <font color="red">insérer la capture d'écran</font> (5 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Pour permettre aux membres d'un même VLAN de communiquer entre eux quelque soit les switches sur lesquels ils sont connectés, nous allons faire usage du protocole dot1q sur la liaison entre les 2 switchs.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire la configuration puis exécuter la commande "sh int trunk" <font color="red">insérer la capture d'écran</font> (5 Points) <br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis COM-1 faire un test de connectivité avec COM-4 <font color="red">insérer la capture d'écran </font> (5 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis ING-1 faire un test de connectivité avec ING-4 <font color="red">insérer la capture d'écran</font> (5 Points)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Traiter l'exercice faire et insérer les captures demandées , convertir le fichier Word en PDF puis soumettre

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?dev=TP/02/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>