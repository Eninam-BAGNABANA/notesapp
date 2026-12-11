<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE-HSRP</h3>

<a href ="/courses/ccna/exo/14/hsrp-01/topo-HSRP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


<ol>
<li>Configurer HSRP sur R1 avec la priorité 10
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#int f0/0<br>
R1(config-if)#standby 1 ip 192.168.1.254<br>
R1(config-if)#standby 1 priority 10<br><br>
</font><br><br>';     }   ?>


<li>Configurer HSRP sur R2 avec la priorité 2
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R2(config)#int f0/0<br>
R2(config-if)#standby 1 ip 192.168.1.254<br>
R2(config-if)#standby 1 priority 2<br><br>
</font><br><br>';     }   ?>


<li>Verifier l'etat HSRP sur R1 puis sur R2
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

<img src="/courses/CCNA/exo/14/hsrp-01/pic-01.png"><br><br>
<img src="/courses/CCNA/exo/14/hsrp-01/pic-02.png">

</font><br><br>';     }   ?>


<li>Quel est le router en mode "active"?
  <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Modifier la priorité sur R2 par 100 puis redémarrer R1 et R2
  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
Tant que le routeur actif est actif il demeure le active routeur c est pourquoi nous redemarrons pour forcer un nouveau choix
  </font><br><br>';     }   ?>
<li>Verifier le nouvel état sur R1 et R2
  <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire un ping puis un tracert sur 8.8.8.8 depuis les PC1 et PC2
  <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>



<hr><hr>
<font color="blue">R1(config-if)#standby ?</font><br>
  <0-4095>  group number<br>
  ip        Enable HSRP and set the virtual IP address<br>
  ipv6      Enable HSRP IPv6<br>
  preempt   Overthrow lower priority Active routers<br>
  priority  Priority level<br>
  timers    Hello and hold timers<br>
  track     Priority Tracking<br><br>

<font color="blue">R1(config-if)#standby 1 ip 192.168.1.254</font><br>
<font color="blue">R1(config-if)#</font><br>
%HSRP-6-STATECHANGE: FastEthernet0/0 Grp 1 state Speak -> Standby<br><br>

%HSRP-6-STATECHANGE: FastEthernet0/0 Grp 1 state Standby -> Active<br><br>

<font color="blue">R1(config-if)#standby 1 priority ?</font><br>
  <0-255>  Priority value<br><br>

<font color="blue">R1(config-if)#standby 1 priority 10</font><br><br>


<font color="blue">
R2(config)#int f0/0<br>
R2(config-if)#standby 1 ip 192.168.1.254<br>
R2(config-if)#standby 1 priority 20<br>
R2(config-if)#<br>
</font>
%HSRP-6-STATECHANGE: FastEthernet0/0 Grp 1 state Speak -> Standby<br><br>


R1#sh standby brief<br>
                     P indicates configured to preempt.<br><br>
                     |
Interface   Grp  Pri P State    Active          Standby         Virtual IP<br>
Fa0/0       1    10    Active   local           192.168.1.252   192.168.1.254<br>




<hr><hr>
<a target="_blank" href ="index.php?exo=14/hsrp-01/exo&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>