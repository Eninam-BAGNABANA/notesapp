<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercise: BGP</h3>


<img src="/Courses/CCNA/exo/BGP-01/Topo.png"><br><br>

<ol>

   <li>Réalisez la Topologie ci-dessus
      <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Assurer la connectivité Réseau via le routage BGP (AS: R1=100, R2=200, RA=300, RB=400)
   <?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configuration on R1 <br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#router bgp 100<br>
R1(config-router)#neighbor 10.0.0.2 remote-as 200<br>
R1(config-router)#neighbor 10.0.0.5 remote-as 300<br>
R1(config-router)#network 10.0.0.4 mask 255.255.255.252<br>
R1(config-router)#network 10.0.0.0 mask 255.255.255.252<br><br>
</font><br><br>';     }   ?>


<li>Configuration on R2<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R2(config)#router bgp 200<br>
R2(config-router)#neighbor 10.0.0.1 remote-as 100<br>
R2(config-router)#neighbor 10.0.0.10 remote-as 400<br>
R2(config-router)#network 10.0.0.0 mask 255.255.255.252<br>
R2(config-router)#network 10.0.0.8 mask 255.255.255.252<br><br>
</font><br><br>';     }   ?>

<li>Configuration on RA<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
RA(config)#router bgp 300<br>
RA(config-router)#neighbor 10.0.0.6 remote-as 100<br>
RA(config-router)#network 10.0.0.4 mask 255.255.255.252<br>
RA(config-router)#network 192.168.1.0 mask 255.255.255.0<br>
RA(config-router)#network 192.168.2.0 mask 255.255.255.0<br><br>
</font><br><br>';     }   ?>


<li>Configuration on RB<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
RB(config)#router bgp 400<br>
RB(config-router)#neighbor 10.0.0.9 remote-as 200<br>
RB(config-router)#network 10.0.0.8 mask 255.255.255.252<br>
RB(config-router)#network 25.34.56.0 mask 255.255.255.0<br>

</font><br><br>';     }   ?>




<li>Show BGP routing table and Settings<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/Courses/CCNA/exo/BGP-01/Pic-show.png"><br><br>
</font><br><br>';     }   ?>



RA#sh ip bgp neighbors <br>

R1#sh ip bgp summary<br>


</ol>


<a target="_blank" href ="index.php?exo=BGP-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>