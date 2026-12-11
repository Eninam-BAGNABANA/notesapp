<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<hr><h3>Exercise <?php $i++; echo "$i"   ?>: Data and network communication technology  (7 Points)</h3>

<ol>
<li>Définir "Un message". (0,5 Points)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
A message is a unit of data or information transmitted from a sender to a recipient.
</font><br><br>';     }   ?>


<li>Quels sont les 2 catégories de messages (0,5 Points)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
data messages<br>
command messages.
</font><br><br>';     }   ?>


<li>Faire le Schéma des composantes d'un protocole de communication	(2 Points)

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/data/PICS/Communication-Protocols.jpg">
</font><br><br>';     }   ?>

<li>Quelles sont les 3 caractéristiques d'une onde sinusoïdale qui peuvent être manipulées pour représenter une donnée?(1 Points)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Amplitude<br>
Phase<br>
Frequency<br>
</font><br><br>';     }   ?>


<li>Donner les noms des méthodes de Modulation d'ondes représentées par les schémas ci-dessous (1 Points)<br>
<img height="300" width="400" src="/courses/arch-ordi-sys/devoir/data-Network-Com-01/AM-Wave.jpg">
<img height="300" width="400" src="/courses/arch-ordi-sys/devoir/data-Network-Com-01/Carrier-Wave.jpg">
<img height="300" width="400" src="/courses/arch-ordi-sys/devoir/data-Network-Com-01/FM-Wave.jpg"><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Schéma A: AM Wave<br>
Schéma B: Carrier Wave<br>
Schéma C: FM Wave
</font><br><br>';     }   ?>


<li> Ci-dessous Nous avons le schéma des composantes d'un canal de communication. Donner les noms des composantes A, B et C (0,5 Points)<br>
<img height="300" width="400" src="/courses/arch-ordi-sys/devoir/data-Network-Com-01/Communication-Channel.jpg"><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
A: Sender<br>
B: Receiver<br>
C: Transmission Medium
</font><br><br>';     }   ?>

<li>Citer les 4 caractéristiques d'un média de transmission qui évaluent sa capacité à transmettre efficacement (1 Points)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Speed and capacity<br>
Frequency<br>
Bandwidth<br>
Noise, distortion, and susceptibility to external interference
</font><br><br>';     }   ?>


<li>Comment calcule t'on la Bande passante? Donner un exemple.	(0,5 Points)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
The difference between a signal s maximum and minimum frequencies is called the signal bandwidth<br><br>
A similar calculation for an optical fiber carrying visible light is approximately<br>

790 THz - 400 THz = 390 THz.
</font><br><br>';     }   ?>


</ol>