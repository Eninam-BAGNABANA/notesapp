<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<hr><h3>Exercise <?php $i++; echo "$i"   ?>: Data Representation (5 Points)</h3>

<ol>
<li>Convertir en binaire les décimaux 115<sub>10</sub>, 897<sub>10</sub>, 92<sub>10</sub> et 37<sub>10</sub> (0,5 Point)

        <?php
          if ($mode=="on")
     	     {
               echo '<br><font color="blue">';
               echo'115<sub>10</sub> = 111 0011<sub>2</sub><br>';
               echo'897<sub>10</sub> = 11 1000 0001<sub>2</sub><br>';
               echo'92<sub>10</sub> = 101 1100<sub>2</sub><br>';
               echo'37<sub>10</sub> = 10 0101<sub>2</sub>';
               echo '</font><br><br>';
              } 
        ?>



<li>Convertir en base 2 les valeurs suivantes 135,32<sub>10</sub> et 34,125<sub>10</sub> (0,5 Point)
<li>Convertir en décimal les binaires 001100<sub>2</sub>, 01010101<sub>2</sub>, 11111<sub>2</sub>, 10000100<sub>2</sub> (0,5 Point)

        <?php
          if ($mode=="on")
     	     {
     	       echo '<br><font color="blue">';
               echo'001100<sub>2</sub> = 12<sub>10</sub><br>';
               echo'01010101<sub>2</sub> = 85<sub>10</sub><br>';
               echo'11111<sub>2</sub> = 31<sub>10</sub><br>';
               echo'10000100<sub>2</sub> = 132<sub>10</sub><br>';
               echo '</font><br><br>';
              } 
        ?>




<li>Représenter en binaire les entiers relatifs -23 et -79 en utilisant la représentation en complément vrai (0,5 Point)

<?php
          if ($mode=="on")
     	     {
               echo '<br><font color="blue">';
               echo' 23 = 10 111';
               echo'Complement restreint 01 000 + 1 = 01 001<br>';
               echo'-23 = 01 001<br><br>';
               echo'79 = 100 1111';
               echo'Complement restreint 011 0000 +1 = 011 0001<br>';
               echo'-79 = 011 0001';
               echo '</font><br><br>';
              } 
        ?>


	
<li>Réprésenter le texte "IPNET" en binaire en Utilisant le code ASCII étendu (Codage sur 8 bits); char(65)=A (1 Point)

<?php
          if ($mode=="on")
     	     {
     	       echo '<br><br><font color="blue">';
               echo'I = 73 = 0100 1001<br>';
               echo'P = 80 = 0101 0000<br>';
               echo'N = 78 = 0100 1110<br>';
               echo'E = 69 = 0100 0101<br>';
               echo'T = 84 = 0101 0100<br>';
               echo '</font><br><br>';
              } 
        ?>


<li>Citer les types de langages de programmation et donner 2 exemples de chaque type (0,5 Point)
<li>Citer et expliquer les formes de compression de données (0,5 Point)
<li>Il y a deux types notation des nombres entiers négatifs, lesquels ? (0,5 Point)
<li>Citez trois codes utilisés pour représenter les caractères dans un ordinateur(0,5 Point)

</ol>