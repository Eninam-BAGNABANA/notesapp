<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE: GRE TUNNELING</h3>

<a href ="/courses/ccna/exo/15/gre-01/EXERCISE - GRE TUNNELING.pka"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>

<ol>
<li>Configure IP Addresses on R1, R2 and ISP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#int s0/0/0<br>
R1(config-if)#ip address 41.0.0.1 255.255.255.252<br>
R1(config-if)#no shut<br><br>

R1(config)#int f0/0<br>
R1(config-if)#ip address 192.168.1.254 255.255.255.0<br>
R1(config-if)#no shut<br><br>

R2(config)#int s0/0/0<br>
R2(config-if)#ip address 41.0.0.5 255.255.255.252<br>
R2(config-if)#no shut<br><br>

R2(config)#int f0/0<br>
R2(config-if)#ip address 192.168.2.254 255.255.255.0<br>
R2(config-if)#no shut<br><br>


ISP(config)#int s0/0/0<br>
ISP(config-if)#no shut<br>
ISP(config-if)#ip address 41.0.0.2 255.255.255.252<br><br>

ISP(config-if)#int s0/0/1<br>
ISP(config-if)#ip address 41.0.0.6 255.255.255.252<br>
ISP(config-if)#no shut<br>

	</font><br><br>';     }   ?>




<li>Connect the 2 sites by static Routing configuration
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
    R1(config)#ip route 0.0.0.0 0.0.0.0 s0/0/0<br><br>
    R2(config)#ip route 0.0.0.0 0.0.0.0 s0/0/0<br><br>



    ISP(config)#ip route 192.168.1.0 255.255.255.0 s0/0/0<br>
    ISP(config)#ip route 192.168.2.0 255.255.255.0 s0/0/1<br>
	</font><br><br>';     }   ?>

<li>Tracert PC2 from PC4
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<li>Configure GRE Tunneling between R1 and R2
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#int tunnel 0<br>
R1(config-if)#tunnel mode gre ip<br>
R1(config-if)#ip address 10.0.0.1 255.255.255.252<br>
R1(config-if)#tunnel source s0/0/0<br>
R1(config-if)#tunnel destination 41.0.0.5<br><br>

R1(config)#ip route 192.168.2.0 255.255.255.0 10.0.0.2<br><br>

R2(config)#int tunnel 0<br>
R2(config-if)#tunnel mode gre ip<br>
R2(config-if)#ip address 10.0.0.2 255.255.255.252<br>
R2(config-if)#tunnel source s0/0/0<br>
R2(config-if)#tunnel destination 41.0.0.1<br><br>


R2(config)#ip route 192.168.1.0 255.255.255.0 10.0.0.1<br>

	</font><br><br>';     }   ?>



<li>Tracert PC2 from PC4
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Compare the first tracert with second
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>





</ol>

  <hr><hr>
<a target="_blank" href ="index.php?exo=15/gre-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>