<?php if (isset($i)) ; else $i=2;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>:  Firewalling (5 Points)</h3>

<ol>
<li>Quel est la zone par défaut dans la configuration du firewalld?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">public</font><br><br>';     }   ?>
<li>A quoi sert le mode panic et décrire son fonctionnement.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Couper toute connectivité réseau suite à une menace
	</font><br><br>';     }   ?>
<li>Quel est le nom du démon du firewalld?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">firewalld.service</font><br><br>';     }   ?>
<li>Quel autre ancien service permettait de faire du firewalling avant la firewalld?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">iptables</font><br><br>';     }   ?>
<li>Quelle commande affiche la liste complète des services disponibles sur le système
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">firewall-cmd --get-services</font><br><br>';     }   ?>


</ol>