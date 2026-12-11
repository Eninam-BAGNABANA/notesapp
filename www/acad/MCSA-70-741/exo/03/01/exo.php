<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCICE 01:</h3>


<ol>
<li>Citer les 3 techniques de coexistence des protocoles IPv4 et IPv6
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Dual-stack<br>
Tunneling<br>
Traduction<br>

	</font><br><br>';     }   ?>

<li>Citer les 3 principales catégories d' addresses  IPv6
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Unicast<br>
Multicast<br>
Anycast<br>
	</font><br><br>';     }   ?>


<li>Citer les 3 types d’addresses unicast

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Global unicast addresses<br>
Link-local addresses<br>
Unique local addresses<br> 

	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=03/01/exo&mode=on">+ </a>Correction<BR>