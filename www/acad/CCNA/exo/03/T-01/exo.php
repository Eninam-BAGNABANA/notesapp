<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>TEST 01:</h3>

<ol>
<li>Quel est le masque associé à cette adresse IP : 10.0.34.18/30 (Ecrivez juste la valeur)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	255.255.255.252
	</font><br><br>';     }   ?>
<li>Donnez l'adresse IP du réseau auquel appartient l'adresse 10.0.34.18/30 (Ecrivez juste la valeur)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    10.0.34.16 or 10.0.34.18/30
	</font><br><br>';     }   ?>
<li>L'adresse 10.0.34.18/30 est une adresse:<br><br>
	A - de Réseau<br>
	B - de broadcast<br>
	C - d'hôte<br>
	D - Réservée<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    C
	</font><br><br>';     }   ?>

<li>L'adresse 10.0.34.19/30 est une adresse:<br><br>
	A - de Réseau<br>
	B - de broadcast<br>
	C - d'hôte<br>
	D - Réservée<br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
     B
	</font><br><br>';     }   ?>


<li>Soit les adresses IP ci-dessous, Donner le summary address<br><br>
172.16.3.0/24<br>
172.16.4.0/24<br>
172.16.5.0/24<br>
172.16.6.0/24<br>
172.16.7.0/24<br>
172.16.8.0/24<br>
172.16.9.0/24<br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    172.16.0.0/20
	</font><br><br>';     }   ?>

<li>Diane tente d'adresser sa machine avec l'adresse 192.168.30.100/20.<br>
	Cette configuration marchera?<br><br>

	A - OUI<br>
	B - NON<br><br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    B
	</font><br><br>';     }   ?>

<li>Donnez l'adresse broadcast du réseau auquel appartient cette l'adresse 130.0.34.10/24
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	130.0.34.255
	</font><br><br>';     }   ?>

<li>Donnez l'adresse du réseau auquel appartient cette l'adresse 130.0.34.10/24
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	130.0.34.0 or 130.0.34.0/24
	</font><br><br>';     }   ?>

<li>Considérant l'adresse IP suivante: 128.130.0.0 et le masque de sous réseau 255.255.252.0,
	Donnez l'adresse IP du 4ème sous réseau

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
	128.130.12.0 or 128.130.12.0/22
	</font><br><br>';     }   ?>


<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li><?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=03/T-01/exo&mode=on">+ </a>Correction<BR>