<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01:</h3>



<ol>
<li>Sélectionnez le masque de sous-réseau pour créer les plus petits réseaux qui permettent à 172.168.32.223 et 172.168.35.19 d’être sur le même réseau.<br><br>

Option 1 : /20<br>
Option 2 : /21<br>
Option 3 : /22<br>
Option 4 : /23<br>
Option 5 : /24<br><br>


	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
(√)	Option 3 : /22

	</font><br><br>';     }   ?>


<li>Quel est l’équivalent décimal du masque de sous-réseau correct pour la question précédente ?<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
255.255.252.0
	</font><br><br>';     }   ?>


<li>Pour le réseau dans lequel chacune de ces adresses réside, identifiez la première adresse utilisable et l’adresse de diffusion.<br><br>
10.25.12.100/24 ;<br>
10.25.12.100/16 ;<br>
172.168.20.66/24 ;<br>
172.168.20.66/26 ;<br>
192.168.52.98	masque de sous-réseau 255.255.255.0 ;<br>
192.168.52.98	masque de sous-réseau 255.255.255.240.<br><br>


	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

10.25.12.100/24 (première adresse utilisable 10.25.12.1, adresse de diffusion 10.25.12.255) ;<br>
10.25.12.100/16 (première adresse utilisable 10.25.12.1, adresse de diffusion 10.25.255.255) ;<br>
172.168.20.66/24 (première adresse utilisable 172.168.20.1, adresse de diffusion 172.168.20.255) ;<br>
172.168.20.66/26 (première adresse utilisable 172.168.20.65, adresse de diffusion 172.168.20.127) ;<br>
192.168.52.98   masque de sous-réseau 255.255.255.0 (première adresse utilisable 192.168.52.1, adresse de diffusion 192.168.52.255) ;<br>
192.168.52.98          masque de sous-réseau 255.255.255.240 (première adresse utilisable 192.168.52.97, adresse de diffusion 192.168.52.111).<br>

	</font><br><br>';     }   ?>





<li>Identifier l’ID réseau pour chacune des adresses suivantes.<br><br>
10.25.12.100/24;<br>
10.25.12.100/16<br>
172.168.20.66/24 ;<br>
172.168.20.66/26 ;<br>
192.168.52.98	masque de sous-réseau 255.255.255.0 ;<br>
192.168.52.98	masque de sous-réseau 255.255.255.240.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Réponse
10.25.12.100/24 (ID réseau 10.25.12.0) ;
10.25.12.100/16 (ID réseau 10.25.0.0) ;
172.168.20.66/24 (ID réseau 172.168.20.0) ;
172.168.20.66/26 (ID réseau 172.168.20.64) ;
192.168.52.98	masque de sous-réseau 255.255.255.0 (ID réseau 192.168.52.0) ;
192.168.52.98	masque de sous-réseau 255.255.255.240 (ID réseau 192.168.52.96).
	</font><br><br>';     }   ?>



</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=01/01/exo&mode=on">+ </a>Correction<BR>