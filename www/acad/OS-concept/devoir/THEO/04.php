<?php if (isset($i)) ; else $i=0;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Ordonnancement  (5 Points)</h3>

<table border="1">
	<tr> <th valign="top">Processus</th><th valign="top">Temps d'exécution (ms)</th><th valign="top">Date de naissance (ms)</th><th valign="top">Priorité</th>  </tr>

	<tr> <td valign="top">P1</td>  <td valign="top">25</td>  <td valign="top">0</td>   <td valign="top">-7</td></tr>
	<tr> <td valign="top">P2</td>  <td valign="top">10</td>  <td valign="top">20</td>  <td valign="top">0</td></tr>
	<tr> <td valign="top">P3</td>  <td valign="top">30</td>  <td valign="top">15</td>  <td valign="top">7</td></tr>
	<tr> <td valign="top">P4</td>  <td valign="top">15</td>  <td valign="top">30</td>  <td valign="top">-9</td></tr>
	<tr> <td valign="top">P5</td>  <td valign="top">20</td>  <td valign="top">0</td>  <td valign="top">8</td></tr>
	<tr> <td valign="top">P6</td>  <td valign="top">15</td>  <td valign="top">10</td>  <td valign="top">0</td></tr>
	<tr> <td valign="top">P7</td>  <td valign="top">35</td>  <td valign="top">100</td>  <td valign="top">-20</td></tr>
</table>

<p>Le SE Red Hat Enterprise Linux (RHEL7) dispose de 40 niveaux de priorités NI de processus  allant de -20 ..... à ..... 19 et se base sur
l' "inverse relationship" c'est-à-dire la priorité s'élève lorsque la valeur diminue (-20 plus prioritaire que 0 et est le niveau le plus prioritaire )
(La commande "top" vous affiche les processus actifs avec leur priorités)</p>

Utilisant l'ordonnancement FIFO + Tourniquet à priorité fixe avec un quantum de 5 ms.

<ol>
<li>Etablir le graphe d'exécution des processus du tableau ci-dessus	
<li>Calculer le Temps Moyen d'Attente (TMA)	

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">TMA= (0+30+50+0+130+40+0)/7 = 35,71</font>';     }   ?>
</ol>