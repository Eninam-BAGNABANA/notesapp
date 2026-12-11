<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise : IPv4</h3>

Complèter le Tableau ci-dessous.<br><br>

<table border cols=1>
  <tr style="background-color:lightgrey;"> 
  	<th> N </th>
  	<th> IP </th> 
  	<th> Classe </th>
  	<th>Default Mask  </th>
  	<th>Private or Public  </th>
  	<th> Network Address </th>
  	<th>Hosts Number  </th>

  </tr>
  
  <tr> <td> 1 </td><td>129.8.0.1  </td> 
  	<td><?php   if ($mode=="on") { echo'<font color="blue">B</font>';     }   ?>  </td>
  	<td><?php   if ($mode=="on") { echo'<font color="blue">255.255.0.0</font>';     }   ?>  </td>
  	<td><?php   if ($mode=="on") { echo'<font color="blue">Public</font>';     }   ?>  </td>
  	<td><?php   if ($mode=="on") { echo'<font color="blue">129.8.0.0</font>';     }   ?>  </td>
  	<td><?php   if ($mode=="on") { echo'<font color="blue">65 534</font>';     }   ?>  </td></tr>

  <tr> <td> 2 </td><td>7.9.13.0  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  <tr> <td> 3 </td><td>143.10.500.10  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  <tr> <td> 4 </td><td>192.168.3.15  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  <tr> <td> 5 </td><td>145.10.14.2  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  <tr> <td> 6 </td><td>10.200.12.5  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  <tr> <td> 7 </td><td>192.2.4.8  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  <tr> <td> 8 </td><td>130.23.43.8  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  <tr> <td> 9 </td><td>8.8.5.9  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  <tr> <td> 10 </td><td>194.200.34.12  </td> <td>  </td><td>  </td><td>  </td><td>  </td><td>  </td></tr>
  
</table>

<br><br>


<?php   if ($mode=="on") { echo'<font color="blue"></font>';     }   ?>

<a target="_blank" href ="index.php?exo=IPv4-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>