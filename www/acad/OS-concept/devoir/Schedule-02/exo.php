<hr><h3>Exercise <?php $i++; echo "$i"   ?>: Ordonnancement  (5 Points)</h3>

<table border="1">
	<tr> <th valign="top">Processus</th><th valign="top">Temps d'exécution (ms)</th><th valign="top">Date de naissance (ms)</th><th valign="top">Priorité</th>  </tr>

	<tr> <td valign="top">P1</td>  <td valign="top">25</td>  <td valign="top">0</td>   <td valign="top">1</td></tr>
	<tr> <td valign="top">P2</td>  <td valign="top">10</td>  <td valign="top">20</td>  <td valign="top">2</td></tr>
	<tr> <td valign="top">P3</td>  <td valign="top">30</td>  <td valign="top">15</td>  <td valign="top">1</td></tr>
	<tr> <td valign="top">P4</td>  <td valign="top">15</td>  <td valign="top">30</td>  <td valign="top">3</td></tr>
	<tr> <td valign="top">P5</td>  <td valign="top">20</td>  <td valign="top">0</td>  <td valign="top">3</td></tr>
	<tr> <td valign="top">P6</td>  <td valign="top">15</td>  <td valign="top">10</td>  <td valign="top">2</td></tr>
	<tr> <td valign="top">P7</td>  <td valign="top">35</td>  <td valign="top">100</td>  <td valign="top">0</td></tr>
</table>

<p>Le SE Red Hat Enterprise Linux (RHEL7) dispose de 40 niveaux de priorités NI de processus  allant de -20 ..... à ..... 19 et se base sur
l' "inverse relationship" c'est-à-dire la priorité s'élève lorsque la valeur diminue (-20 plus prioritaire que 0 et est le niveau le plus prioritaire )
(La commande "top" vous affiche les processus actifs avec leur priorités)</p>

Utilisant l'ordonnancement FIFO + Tourniquet à priorité variable avec un quantum de 5 ms.<br>
Un processus qui s'exécute durant 3 quantums successifs diminue de 1 sa priorité<br>
Un processus qui fait 4 quantums successifs sans exécution augmente de 1 sa priorité<br>

<ol>
<li>Etablir le graphe d'exécution des processus du tableau ci-dessus	
<li>Calculer le Temps Moyen d'Attente (TMA)	
</ol>