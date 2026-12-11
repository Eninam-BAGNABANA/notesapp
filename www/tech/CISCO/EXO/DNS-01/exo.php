<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Domain name System (DNS)</h3>
<a href ="/DOCIT/CISCO/exo/DNS-01/TOPO-DNS-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Configurer server.lab.tg comme serveur DNS du réseau. Y ajouter tous les hôtes.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configurer le client DNS sur toutes les machines et le routeur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Tester la résolution des noms.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Configurer la résolution locale su R1
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#ip domain-lookup<br>
R1(config)#ip host komi.lab.tg 192.168.10.1<br>
R1(config)#ip host adjoa.lab.tg 192.168.10.2<br>
R1(config)#ip host ali.lab.tg 192.168.10.3<br>
R1(config)#ip host server.lab.tg 192.168.10.50<br>
R1(config)#ip host r1.lab.tg 192.168.10.254<br>

	</font><br><br>';     }   ?>





</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=DNS-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>