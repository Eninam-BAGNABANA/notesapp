<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>
	
<h3>Exercise 3 : Scheduling</h3>
<table border cols=1>
	<tr> <th valign="top">Processus</th>  <th valign="top">Durée d'exécution (ms) </th>  <th valign="top">Date d'exécution</th> <th valign="top">Priorité</th> </tr>
	<tr> <td valign="top">P1</td>  <td valign="top">25 ms</td>  <td valign="top">0</td>  <td valign="top">3</td></tr>
	<tr> <td valign="top">P2</td>  <td valign="top">30ms</td>  <td valign="top">5</td>  <td valign="top">2</td></tr>
	<tr> <td valign="top">P3</td>  <td valign="top">40ms</td>  <td valign="top">5</td>  <td valign="top">1</td></tr>
	<tr> <td valign="top">P4</td>  <td valign="top">25ms</td>  <td valign="top">10</td>  <td valign="top">1</td></tr>
	<tr> <td valign="top">P5</td>  <td valign="top">10 ms</td>  <td valign="top">0</td>  <td valign="top">2</td></tr>
</table><br><br>	

Politique d'Ordonnancement : Tourniquet Quantum 5ms + FIFO + Priorité fixe

<ol>
<li>Tracer le graphe d'exécution des 5 processus
<li>Calculer le Temps Moyen d'Attente
</ol><br><br>



Politique d'Ordonnancement : Tourniquet Quantum 5ms + SJF + Priorité fixe

<ol>
<li>Tracer le graphe d'exécution des 5 processus
<li>Calculer le Temps Moyen d'Attente
</ol><br><br>


<?php   if ($mode=="on") { echo'<br>  <font color="blue">

</font><br><br>';     }   ?>