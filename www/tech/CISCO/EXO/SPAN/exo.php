<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Switched Port Analyzer (SPAN)</h3>
<a href ="/DOCIT/CISCO/exo/SPAN/Exercise - Switched Port Analyzer (SPAN).pka"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Faire l'adressage de la Topologie
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer l'analyse du traffic de telle sorte que le Snifleur recoive les trames des interfaces f0/2 et f0/3 de SW-1
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
SW-1(config)#monitor session 1 source interface f0/2<br>
SW-1(config)#monitor session 1 source interface f0/3<br>
SW-1(config)#monitor session 1 dest interface f0/1<br>

	</font><br><br>';     }   ?>
<li>L'interface f0/2 est connectée à USER1 f0/3 à USER2 et f0/1 au Sniffleur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la configuration SPAN sur le switch
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
SW-1(config)#do sh monitor
	</font><br><br>';     }   ?>
<li>Depuis le Sniffleur observez le traffic ICMP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=SPAN/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>