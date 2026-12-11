<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>
	
<h3>Exercise 4 : Scheduling</h3>
<table border cols=1>
	<tr> <th valign="top">Processus</th>  <th valign="top">Durée d'exécution (ms) </th>  <th valign="top">Date d'exécution</th> <th valign="top">Priorité</th> </tr>
<tr> <td valign="top">P1</td>  <td valign="top">25 ms</td>  <td valign="top">10</td>  <td valign="top">1</td></tr>
<tr> <td valign="top">P2</td>  <td valign="top">30ms</td>  <td valign="top">20</td>  <td valign="top">1</td></tr>
<tr> <td valign="top">P3</td>  <td valign="top">40ms</td>  <td valign="top">0</td>  <td valign="top">2</td></tr>
<tr> <td valign="top">P4</td>  <td valign="top">25ms</td>  <td valign="top">40</td>  <td valign="top">2</td></tr>
<tr> <td valign="top">P5</td>  <td valign="top">10 ms</td>  <td valign="top">5</td>  <td valign="top">3</td></tr>
<tr> <td valign="top">P6</td>  <td valign="top">10 ms</td>  <td valign="top">30</td>  <td valign="top">3</td></tr>
</table><br><br>

<hr>
Tracer le graphe d'exécution des 3 processus et Calculer le Temps Moyen d'Attente dans chacun des ordonnancements suivants


<ol>
<li>Tourniquet + FIFO (Priorites fixe)
<li>Tourniquet + SJF (Priorites fixe)
<li>Tourniquet + FIFO (Priorités variable) <br>
Un processus augmente de priorité s'il ne s'exécute pas 5 fois le quantum<br>
Un processus diminue de priorité s'il s'execute 3 fois durant 5 fois le quantum<br>

</ol>
