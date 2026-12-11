<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 2 : Scheduling</h3>

<table border cols=1>
	<tr> <th valign="top">Processus</th>  <th valign="top">Durée d'exécution (ms) </th>  <th valign="top">Date d'exécution</th>  </tr>
	<tr> <td valign="top">P1</td>  <td valign="top">13ms</td>  <td valign="top">t = 5ms</td>  </tr>
	<tr> <td valign="top">P2</td>  <td valign="top">29ms</td>  <td valign="top">t = 0ms</td>  </tr>
	<tr> <td valign="top">P3</td>  <td valign="top">33ms</td>  <td valign="top">t = 2ms</td>  </tr>
	<tr> <td valign="top">P4</td>  <td valign="top">21ms</td>  <td valign="top">t = 13ms</td>  </tr>
</table><br><br>

Politique d'ordonnancement : Tourniquet (Quantum 5 ms) + FIFO

<ol>
<li>Tracer le graphe d'exécution des 4 processus
<li>Calculer le Temps Moyen d'Attente
</ol><br><br>



Politique d'ordonnancement : Tourniquet (Quantum 5 ms) + SJF

<ol>
<li>Tracer le graphe d'exécution des 4 processus
<li>Calculer le Temps Moyen d'Attente
</ol>