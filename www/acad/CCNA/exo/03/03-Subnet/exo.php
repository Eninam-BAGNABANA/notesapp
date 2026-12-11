<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercise 03 - Subnetting</h3>


<h4>PART I</h4>

Considérant l'adresse IP suivante: 128.130.0.0
<ol>
<li>Quelle est la classe de cette adresse?
<?php   if ($mode=="on") { echo'  <br><font color="blue">
Le premier octet (128) ϵ [128 - 191] donc cette adresse est de la Classe B

</font><br><br>';     }   ?>

<li>Quel est le masque associé?
<?php   if ($mode=="on") { echo'  <br><font color="blue">255.255.0.0 (Masque par défaut de la classe B)</font><br><br>';     }   ?>

<li>On veut avoir 40 sous-réseaux , quel masque de sous-réseaux allons nous choisir?
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Nous allons tout d\'abord rechercher le nombre de bits nécessaire pour adresser les 40 Sous-réseaux<br>
2<sup>n</sup> >= 40  => n=6<br>
Les 6 bits seront ensuite empruntés sur la partie Hôte<br>
Nous aurons alors 16 bits pour la partie Réseau , 6 bits pour la partie Sous réseaux et 10 bits pour la partie hôte<br>
Ce qui donne comme masque 255.255.252.0

</font><br><br>';     }   ?>


<li>Combien de machines aura-t-on par sous-réseau?
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
2<sup>10</sup> - 2 = 1024 - 2 = 1022
</font><br><br>';     }   ?>

<li>Quelles sont les adresses IP des 5 premiers sous-réseaux?

<?php
          if ($mode=="on")
     	     {
     	       echo'<font color="blue"><br>';
     	       echo'Pas = 256-252=4 (Octet significatif = Octet 3) L\'octet significatif est le dernier octet non nul du masque <br><br>';
               echo'SR 1 : 128.130.0.0<br>';
               echo'SR 2 : 128.130.4.0<br>';
               echo'SR 3 : 128.130.8.0<br>';
               echo'SR 4 : 128.130.12.0<br>';
               echo'SR 5 : 128.130.16.0<br><br>';
               echo'
               L\'adresse du SR n+1 = adresse du SR n + Pas
               </font>';
              } 
?>

</ol>

<h4>PART II</h4>

Considérant l'adresse IP suivante: 192.168.230.0
<ol>
<li>Quelle est la classe de cette adresse?
<li>Quel est le masque associé?
<li>On veut avoir 15 machines par sous réseau, quel masque de sous-réseaux allons nous choisir?
<li>Combien de sous-réseau aura-t-on ?
</ol>


<h4>PART III</h4>

Considérant l'adresse IP suivante: 128.130.0.0
<ol>
<li>Quelle est la classe de cette adresse?
<li>Quel est le masque associé?
<li>On veut avoir 100 sous-réseaux au maximum et 200 machines au maximum par sous réseaux, quel masques pouvons nous choisir?
</ol>


<hr><hr>
<a target="_blank" href ="index.php?exo=03/03-Subnet/exo&mode=on">+ </a>Correction<BR>