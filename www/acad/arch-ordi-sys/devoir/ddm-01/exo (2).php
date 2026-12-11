<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: Conversions et Représentations des nombres et données</h3>

<h4>Part I  (10 Points)</h4>
<oL>
<li>Convertir en binaire (1 Points)<br>

<ul>
<li>15<sub>10</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">1 1 1 1<sub>2</sub></font>';     }   ?>


<li>32<sub>10</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">1 0 0 0 0 0<sub>2</sub></font>';     }   ?>


<li>256<sub>10</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">1 0 0 0 0 0 0 0 0<sub>2</sub></font>';     }   ?>


<li>127<sub>10</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">1 1 1 1 1 1 1<sub>2</sub></font>';     }   ?>

<li>98<sub>10</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">1 1 0 0 0 1 0<sub>2</sub></font><br><br>';     }   ?>

</ul>

<li>Convertir en Decimal (1 Points)

<ul>
<li>1 1 0 1 0 1 1 0<sub>2</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">214<sub>10</sub></font>';     }   ?>

<li>1 0 0 1 1 1 1 1<sub>2</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">159<sub>10</sub></font>';     }   ?>


<li>1 1 1 1 1 1 1<sub>2</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">127<sub>10</sub></font>';     }   ?>


<li>0 0 0 0 0 0 0<sub>2</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">0<sub>10</sub></font>';     }   ?>

<li>1 0 1 0 1 0 1 0 0 1<sub>2</sub>
<?php   if ($mode=="on") { echo' = <font color="blue">681<sub>10</sub></font>';     }   ?>

</ul><br><br>


<li>Combien de bits au minimum faut il pour représenter les nombres décimaux ci dessous

<?php   if ($mode=="on") { echo'<br><font color="blue">Convertir en binaire et compter les bits<br></font>';     }   ?>


<ul>
<li>540 <?php   if ($mode=="on") { echo' <font color="blue"> (10 bits)</font>';     }   ?>
<li>678 <?php   if ($mode=="on") { echo'  <font color="blue"> (10 bits)</font>';     }   ?>
<li>4055 <?php   if ($mode=="on") { echo' <font color="blue"> (12 bits)</font>';     }   ?>
<li>223 <?php   if ($mode=="on") { echo'  <font color="blue"> (8 bits)</font>';     }   ?>
<li>64 <?php   if ($mode=="on") { echo'  <font color="blue"> (7 bits)</font>';     }   ?>
</ul><br><br>

<li> Representer en DCB le nombre 8975430 (1 points)
<?php   if ($mode=="on") { echo' = <font color="blue">1000 1001 0111 0101 0100 0011 0000<sub>DCB</sub></font><br><br>';     }   ?>



<li>Ecrire "IPNET" en binaire en Utilisant le code ASCII <br>
char(65)=A<br><br>

<?php
          if ($mode=="on")
     	     {
     	       echo '<font color="blue">';
               echo'I = 73 = 0100 1001<br>';
               echo'P = 80 = 0101 0000<br>';
               echo'N = 78 = 0100 1110<br>';
               echo'E = 69 = 0100 0101<br>';
               echo'T = 84 = 0101 0100<br>';
               echo '</font><br><br>';
              } 
        ?>


<li>Un codage représente les nombres relatifs sur 2 octets. <br><br>
 ■ Combien de valeurs peut on représenter<br>

<?php   if ($mode=="on") { echo'  <font color="blue">2<sup>16</sup>= 65 536</font><br><br>';     }   ?>


 ■ Supposant que le nombre 0 est au centre des valeurs donner la marge des valeurs représentables<br><br>

<?php   if ($mode=="on") { echo'  <font color="blue">- 32768 .... 32767<br><br></font>';     }   ?>



<li>Citer 3 codages de texte, 3 codages d'images, 3 codages d audio, 3 codage de video<br><br>


<li>Soit un CPU de 2,8 GHz avec un mot de 32 bits<br><br>

■ Donner de nombre de calculs par seconde<br>
<?php   if ($mode=="on") { echo'  <font color="blue">2 800 000 000<br><br></font>';     }   ?>


■ Donner le nombre de bits manipulés par seconde<br>
<?php   if ($mode=="on") { echo'  <font color="blue">89 600 000 000<br></font>';     }   ?>
<br>


<li>Convertir les décimaux ci dessous en Hexadécimal<br>

2045 <?php   if ($mode=="on") { echo'  <font color="blue">= 7FD<sub>H</sub></font>';     }   ?><br>
4567 <?php   if ($mode=="on") { echo'  <font color="blue">= 11D7<sub>H</sub></font>';     }   ?><br>
325  <?php   if ($mode=="on") { echo'  <font color="blue">= 145<sub>H</sub></font>';     }   ?><br><br>

Convertir les hexadécimaux ci dessous en décimal<br>
 EAB3F <?php   if ($mode=="on") { echo'  <font color="blue"></font>';     }   ?><br>
 1345 <?php   if ($mode=="on") { echo'  <font color="blue"></font>';     }   ?><br>
 23CD0 <?php   if ($mode=="on") { echo'  <font color="blue"></font>';     }   ?><br><br>

<li>Faites les conversions suivantes (Usage des puissances acceptés)<br>

1 MB = .....<?php   if ($mode=="on") { echo'  <font color="blue"> = 2<sup>23</sup> = 8 388 608 </font>';     }   ?>b<br>
2 GB = .....<?php   if ($mode=="on") { echo'  <font color="blue"> = 2<sup>31</sup> = 2 147 483 648 </font>';     }   ?>B<br>
4 GB = .....<?php   if ($mode=="on") { echo'  <font color="blue"> = 2<sup>32</sup> = 4 294 967 296 </font>';     }   ?>B<br>  
4 GB = .....<?php   if ($mode=="on") { echo'  <font color="blue"> = 34 359 738,368 </font>';     }   ?>Kb<br>
5 Gb = .....<?php   if ($mode=="on") { echo'  <font color="blue"> = 596.04644775390625 </font>';     }   ?>MB<br>
</ol>