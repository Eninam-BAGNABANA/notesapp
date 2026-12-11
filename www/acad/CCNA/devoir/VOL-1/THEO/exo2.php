<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>
<hr><h3>Exercice : Internet Protocol version 4  (5 Points)</h3>

<ol>
<li>Faire un tableau à 3 colonnes indiquant : les classes d'adresses IPv4, le masque par défaut et la marge des valeurs du premier octet
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quelle sont les adresses réservées?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Considérant l'adresse IP suivante: 128.130.0.0; Quelle est la classe de cette adresse et Quel est le masque associé?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Le premier octet (128) ϵ [128 - 192] donc cette adresse est de la Classe B<br>
255.255.0.0 (Masque par défaut de la classe B)<br>

	</font><br><br>';     }   ?>
<li>On veut segmenter le réseau pour avoir 100 sous-réseaux au maximum et 200 machines au maximum par sous réseaux, quel masques pouvons nous choisir?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
2<sup>n</sup> >= 100  n = 7 (bits SR)<br>
2<sup>m</sup> >= 200  m = 8 (bits Hosts)<br><br>

Masques: 255.255.254.0 , 255.255.255.0<br>
	</font><br><br>';     }   ?>
<li>Considérant l'adresse IP suivante: 128.130.0.0; On veut avoir 40 sous-réseaux , quel masque de sous-réseaux allons nous choisir?
Combien de machines aura-t-on par sous-réseau?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

2<sup>n</sup> >= 40  n = 6 (bits SR)<br>
Masque: 255.255.252.0<br>
	</font><br><br>';     }   ?>
<li>Quelles sont les adresses IP des 5 premiers sous-réseaux?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
128.130.0.0<br>
128.130.4.0<br>
128.130.8.0<br>
128.130.12.0<br>
128.130.16.0<br>


	</font><br><br>';     }   ?>



<li>Considérant l'adresse IP suivante: 192.168.230.0; 
On veut avoir 15 machines par sous réseau, quel masque de sous-réseaux allons nous choisir?
Combien de sous-réseau aura-t-on ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
2<sup>n</sup> - 2 >= 15   2<sup>n</sup>  >= 17<br>
n = 5<br>
255.255.255.224<br>

2<sup>3 </sup> = 8 SR<br>

	</font><br><br>';     }   ?>
<li>Tout en détaillant la technique, Trouvez le Summary Address des adresses ci-dessous<br>

192.168.40.0/24<br>
192.10.10.0/24<br>
192.128.0.0/24<br>
192.15.30.0/24<br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Soit les réseaux A (10 hôtes), B (257 hôtes), C (3 hôtes), D (126 hôtes), E (34 hôtes), F (12 hôtes)<br>
	Faire l'adressage en segmentant l'adresse 47.0.0.0/8 Tout d' abord avec le masque fixe et ensuite avec le masque variable
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Déterminer le nombre d'adresses d'hôtes gaspillées avec le masque fixe puis avec le masque variable et faire une comparaison
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

<a target="_blank" href ="index.php?dev=VOL-1/THEO/exo2&mode=on"><button id="sectionbutton2">Correction</button></a><BR>