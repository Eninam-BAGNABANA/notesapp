<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: PAgP</h3>


<ol>
<li>Relier deux Switchs SW1 et SW2 par 5 cables sur les interfaces f0/1-5<br><br>
<li>Configurer l'aggregation de liens PAgP entre SW1 et SW2 avec les 5 liaisons<br><br>
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">

SW1(config)#int range fastEthernet 0/1-5<br>
SW1(config-if-range)#channel-group 1 mode desirable<br>
SW1(config-if-range)#channel-protocol pagp<br><br>

SW2(config)#int range f0/1-5<br>
SW2(config-if-range)#channel-group 1 mode desirable<br>
SW2(config-if-range)#channel-protocol pagp<br><br>

  </font><br><br>';     }   ?>



<li>Afficher les paramètres PAgP sur chacun des 2 Switchs<br><br>
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">

<img src="/Courses/CCNA/exo/09/PAGP-01/PAgP-01.png"><br><br>


SW2#sh etherchannel summary <br>
  </font><br><br>';     }   ?>


</ol>

<hr>
<a target="_blank" href ="index.php?exo=09/PAGP-01/exo&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>