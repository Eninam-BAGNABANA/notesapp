<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 1 : STP</h3>

<a href="/courses/ccna/exo/09/stp-01/STP-Topo.rar">Topologie</a>


<ol>
<li>Déterminer le root bridge
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/courses/ccna/exo/09/stp-01/show-01.jpg"><br><br>

SW1: 00E0.B078.3731<br>
SW2: 000C.856B.0213<br>
SW3: 0060.3E08.3E2B<br>
SW4: 0003.E4E5.7D9A<br>
SW5: 0060.7079.5822<br>
SW6: 0010.11DE.40B1<br><br>


SW4: MAC le plus bas SW4 Root Bridge<br><br>


  </font><br><br>';     }   ?>

<li>Déterminer les root ports

  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
<font color="blue">2. Root Ports</font><br>
SW1: Root Port: F0/1<br>
SW2: Root Port: F0/2<br>
SW3: Root Port: F0/2<br>
SW5: Gi0/1<br>
SW6: Gi0/1<br><br>

  </font><br><br>';     }   ?>

<li>Déterminer les ports désignés
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
<font color="blue">3. Designed Ports</font><br>

SW4-SW2: SW4 Fa0/1 <br>
SW4-SW5: SW4 G0/1<br>
SW4-SW6: SW4 G0/2<br>

SW2-SW1: SW2 Fa0/1<br>
SW1-SW3: SW3 Fa0/1<br>
SW3-SW6: SW6 Fa0/1<br>
SW5-SW6: SW6 Fa0/2<br><br>

  </font><br><br>';     }   ?>

<li>Déterminer les ports bloqués
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">

<font color="blue">4. Blocage des ports non-root et non-designed</font><br>
  </font><br><br>';     }   ?>


<li>Afficher la marge des priorités STP sur SW5
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
SW5(config)#spanning-tree vlan 1 priority ?<br>
  <0-61440>  bridge priority in increments of 4096
  </font><br><br>';     }   ?>

<li>Modifier sur SW5 la priorité par 23.
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/courses/ccna/exo/09/stp-01/show-02.jpg"><br><br>
  </font><br><br>';     }   ?>

<li>Toujours sur SW5 Modifier la priorité par 0
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
SW5(config)#spanning-tree vlan 1 priority 0
  </font><br><br>';     }   ?>

<li>Afficher la configuration STP
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/courses/ccna/exo/09/stp-01/show-03.jpg"><br><br>
  </font><br><br>';     }   ?>
<li>Observer la modification sur la topologie
  <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ajouter un cable entre SW1 et SW5 sur les interfaces Fa0/3
  <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Observer la topologie
  <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Construire l'arbre
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/courses/ccna/exo/09/stp-01/show-04.jpg"><br><br>
  </font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=09/stp-01/exo&mode=on">+ </a>Correction<BR>




<hr>











