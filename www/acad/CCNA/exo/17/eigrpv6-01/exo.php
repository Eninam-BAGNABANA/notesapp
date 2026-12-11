<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise- EIGRPv6 Configuration</h3>

<a href ="/courses/ccna/exo/17/eigrpv6-01/TOPO-eigrpv6-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>

<ol>

<li> Configurer EIGRPv6 sur R1<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-R1(config)#ipv6 router eigrp 10<br>
LAB-R1(config-rtr)#no shut<br>
LAB-R1(config-rtr)#eigrp router-id 1.1.1.1<br>
LAB-R1(config-rtr)#int f0/0<br>
LAB-R1(config-if)#ipv6 eigrp 10<br>
LAB-R1(config-if)#int s0/0/0<br>
LAB-R1(config-if)#ipv6 eigrp 10<br>
LAB-R1(config-if)#int s0/0/1<br>
LAB-R1(config-if)#ipv6 eigrp 10<br><br>
</font><br><br>';     }   ?>



<li> Configurer EIGRPv6 sur R2<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-R2(config)#ipv6 router eigrp 10<br>
LAB-R2(config-rtr)#no shut<br>
LAB-R2(config-rtr)#eigrp router-id 2.2.2.2<br>
LAB-R2(config-rtr)#int f0/0<br>
LAB-R2(config-if)#ipv6 eigrp 10<br>
LAB-R2(config-if)#int s0/0/0<br>
LAB-R2(config-if)#ipv6 eigrp 10<br><br>
</font><br><br>';     }   ?>



<li> Afficher sur R1 les interfaces EIGRPv6<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/eigrpv6-01/Q3.png">
</font><br><br>';     }   ?>



<li> Afficher sur R1 les voisins EIGRPv6<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/eigrpv6-01/Q4.png">
</font><br><br>';     }   ?>


<li> Afficher sur R1 les protocols de routage ipv6<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/eigrpv6-01/Q5.png">
</font><br><br>';     }   ?>




<li> Afficher sur R1 la topologie EIGRPv6<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/eigrpv6-01/Q6.png">
</font><br><br>';     }   ?>






<li> Ping PC4 from PC1<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/eigrpv6-01/Q7.png">

</font><br><br>';     }   ?>





<li> tracert PC4 from PC1<br><br>

  <?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="exo/17/eigrpv6-01/Q8.png">
</font><br><br>';     }   ?>





</ol>


<a target="_blank" href ="index.php?exo=17/eigrpv6-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>