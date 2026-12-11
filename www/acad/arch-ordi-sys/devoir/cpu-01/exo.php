<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<hr><h3>Exercise <?php $i++; echo "$i"   ?>: Ordinateur Ternaire (ou Trinaire)  (5 Points)</h3>

Nous allons concevoir un ordinateur qui va fonctionner sur la base 3 au lieu de la base 2. De ce fait les bits seront remplacés par les trits et ne pourront prendre comme valeurs que 0,1,2.<br>
NB : 1 octet = 8 trits  et  1Ko= 3<sup>10</sup> o

<ol>
<li>	Combien de valeurs pouvons-nous représenter avec 1 octet ?  1 Point
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">3<sup>8</sup> = 6 561</font><br><br>';     }   ?>
<li>	Soit le nombre décimal 897. Sur combien de bits peut-il être représenté ? 0.5 Point
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">10 bits</font><br><br>';     }   ?>
<li>	Sur combien de trits peut-il être représenté ? 1 Point
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">7 trits</font><br><br>';     }   ?>
<li>	Gagnons-nous en espace de stockage avec notre nouvel ordinateur ? Expliquez. 0.5 Point
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Oui Pour la meme valeur on peut la representer sur 7 trits au lieu de  10 bits
</font><br><br>';     }   ?>

<li>	Soit un fichier de 2Ko (base 2). En supposant que tous les bits de ce fichier sont à 1, trouvez sa taille sur l’ordinateur ternaire (1 Points)
<li> Nous disposons d'un CPU de 16 trits avec une fréquence de 2,8 GHz. Combien de calculs le CPU peut opérer par seconde?(1 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">2 800 000 000</font><br><br>';     }   ?>
</ol>