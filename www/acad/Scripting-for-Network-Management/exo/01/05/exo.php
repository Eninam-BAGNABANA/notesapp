<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercice 05 : Table de Multiplication</h3>

<ol>

<li>Ecrire un script "table-1.sh" qui affiche la table de multiplication par 7
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Ecrire un script "table-2.sh" qui demande a l'utilisateur de saisir la valeur de la table puis affiche la table de multiplication correspondante<br>




<?php   if ($mode=="on") { echo'<br>  <font color="blue">

<hr>
<table><tr> <td valign="top" width="60%" >

# !/bin/bash<br>
echo "Saisir la table que vous voulez:"<br>
read a<br><br>

echo "TABLE DE MULTIPLICTION PAR $a"<br>
for b in 0 1 2 3 4 5 6 7 8 9 10 11 12<br>
do<br>
c=`expr $a \* $b`<br>
echo "$a x $b = $c"<br>
done<br>

</td> 

<td valign="top">

# !/bin/bash<br>
echo "Saisir la table que vous voulez:"<br>
read a<br><br>

echo "TABLE DE MULTIPLICTION PAR $a"<br>
for b in $(seq 12)<br>
do<br>
c=`expr $a \* $b`<br>
echo "$a x $b = $c"<br>
done<br>

</td> 

<tr></table>

<hr>


</font><br><br>';     }   ?>

</ol>

<hr><hr>
<a target="_blank" href ="index.php?exo=01/05/exo&mode=on">+ </a>Correction<BR>