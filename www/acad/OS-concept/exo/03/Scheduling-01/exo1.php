<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 1 : Scheduling</h3>


<table border cols=1>
	<tr> <th valign="top">Processus</th>  <th valign="top">Durée d'exécution (ms) </th>  <th valign="top">Date d'exécution</th>  </tr>
	<tr> <td valign="top">P1</td>  <td valign="top">50 ms</td>  <td valign="top">0 ms</td>  </tr>
	<tr> <td valign="top">P2</td>  <td valign="top">17 ms</td>  <td valign="top">0 ms</td>  </tr>
	<tr> <td valign="top">P3</td>  <td valign="top">25 ms</td>  <td valign="top">0 ms</td>  </tr>
</table>

 
 <br><br>

Tracer le graphe d'exécution des 3 processus et 

Calculer le Temps Moyen d'Attente dans chacun des ordonnancements suivants

<ol>
<li>FIFO

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
TA P1: 0 ms<br>
TA P2: 50 ms<br>
TA P3: 50+17=67 ms<br><br>

TMA= (0+50+67)/3 = 39 ms

</font><br><br>';     }   ?>


<li>SJF

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
TA P1: 17+25=42 ms<br>
TA P2: 0 ms<br>
TA P3: 17 ms<br><br>

TMA= (42+0+17)/3 = 19,67 ms<br>
</font><br><br>';     }   ?>


<li>Tourniquet + FIFO (Quantum 5 ms)

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
TA P1: 42 ms<br>
TA P2: 35 ms<br>
TA P3: 42 ms<br><br>

TMA= (42+35+42)/3 = 39.67 ms



</font><br><br>';     }   ?>



<li>Tourniquet (Quantum 5 ms) + SJF
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

Quelle Politique d'ordonnancement nous fournit le meilleur TMA ?


<hr><hr>
<a target="_blank" href ="index.php?exo=03/Scheduling-01/exo1&mode=on">+ </a>Correction<BR>
