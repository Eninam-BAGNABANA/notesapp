<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<hr><h3>Exercise <?php $i++; echo "$i"   ?>: Hardware (5 Points)</h3>

<ol>
<li>Quels sont les rôles joués par le Northbridge et le southbridge?
<li>Faire le schéma de l'ordinateur de Von Neumann
<li>Citer les gammes d'ordinateurs qui existent et donner un exemple de Système d'exploitation de chacune des gammes
<li>Définir "Un bus" et citer les différents types de bus
<li>Dans le tableau ci-dessous, nous avons des combinaisons de différentes architectures basées sur le mot du CPU en bits . Complèter la dernière colonne du tableau par "OUI" ou "NON" . "OUI" pour dire que le logiciel peut s'exécuter et "NON" sinon.<br><br>

<table border="1">
<tr><th>Mot du CPU (bits)</th><th>Architecture du SE (bits)</th><th>Architecture du Logiciel (bits)</th><th>Exécution</th></tr>
<tr><td>32</td><td>x86</td><td>x86</td><td><?php   if ($mode=="on") { echo'  <font color="blue">OUI</font>';     }   ?></td></tr>
<tr><td>32</td><td>x86</td><td>64</td><td><?php   if ($mode=="on") { echo'  <font color="red">NON</font>';     }   ?></td></tr>
<tr><td>32</td><td>32</td><td>64</td><td><?php   if ($mode=="on") { echo'  <font color="red">NON</font>';     }   ?></td></tr>
<tr><td>x86</td><td>64</td><td>64</td><td><?php   if ($mode=="on") { echo'  <font color="blue">OUI</font>';     }   ?></td></tr>
<tr><td>x86</td><td>32</td><td>64</td><td><?php   if ($mode=="on") { echo'  <font color="red">NON</font>';     }   ?></td></tr>
<tr><td>x86</td><td>64</td><td>x86</td><td><?php   if ($mode=="on") { echo'  <font color="blue">OUI</font>';     }   ?></td></tr>
<tr><td>64</td><td>x86</td><td>x86</td><td><?php   if ($mode=="on") { echo'  <font color="blue">OUI</font>';     }   ?></td></tr>
<tr><td>64</td><td>32</td><td>32</td><td><?php   if ($mode=="on") { echo'  <font color="red">NON</font>';     }   ?></td></tr>
<tr><td>64</td><td>x86</td><td>64</td><td><?php   if ($mode=="on") { echo'  <font color="red">NON</font>';     }   ?></td></tr>
</table>

</ol>