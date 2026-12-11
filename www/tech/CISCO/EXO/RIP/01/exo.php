<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - RIP Configuration</h3>
<a href ="/DOCIT/CISCO/EXO/RIP/01/Exercise - RIP Configuration.pka"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Renommer les Routeurs selon les noms qu'ils portent sur la Topologie puis Réaliser l'adressage.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Router(config)#hostname R1<br>
R1(config)#int f0/1<br>
R1(config-if)#ip address 192.168.10.2 255.255.255.252<br><br>

R1(config)#int f0/0<br>
R1(config-if)#ip address 10.0.0.9<br><br>

Router(config)#hostname R2<br>
R2(config)#int f0/0<br>
R2(config-if)#ip address 10.0.0.10 255.255.255.252<br><br>

R2(config-if)#int f0/1<br>
R2(config-if)#ip address 192.168.10.22 255.255.255.252<br><br>


	</font><br><br>';     }   ?>

<li>Configurer le routage RIP afin de faire communiquer les 2 réseaux extrêmes.<br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

R1(config)#router rip<br>
R1(config-router)#version 2<br>
R1(config-router)#network 10.0.0.8<br>
R1(config-router)#network 192.168.10.0<br>
R1(config-router)#no auto-summary<br><br>

R2(config)#router rip<br>
R2(config-router)#version 2<br>
R2(config-router)#network 10.0.0.8<br>
R2(config-router)#network 192.168.10.20<br>
R2(config-router)#no auto-summary<br><br>

	</font><br><br>';     }   ?>

<li>Afficher la Table de Routage RIP sur chacun des routeurs<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Tester la connectivité Réseau entre les 2 laptops<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=RIP/01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>