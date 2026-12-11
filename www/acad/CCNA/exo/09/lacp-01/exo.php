<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE-LACP</h3>
enable secret :lab

<a href ="/courses/ccna/exo/09/lacp-01/TOPO-LACP-01.rar"><button id="morebutton">Télécharger la topologie</button> </a> <BR><BR>

LACP Configuration<BR><BR>
<p>Link Aggregation Control Protocol (LACP) est un protocole de la couche 2 d'aggrégation de liens qui consiste à utiliser plusieurs interfaces physiques pour jouer le rôle d'une seule interface logique. Cette configuration nous donne 2 grands avantages</p>
- Continuité de la transmission en cas de défaillance d'une liaison<BR>
- Augmentation de la vitesse de transmission. Répartition des données sur les différentes liaisons avec un mécanisme d'équilibrage des charges.<BR>



<ol>
<li>Configure LACP between S1 and S2<BR><BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

LAB-S1(config)#int range f0/1-3<BR>
LAB-S1(config-if-range)#channel-group 1 mode active<BR>
LAB-S1(config-if-range)#exit<BR><BR>


LAB-S2(config)#int range f0/1-3<BR>
LAB-S2(config-if-range)#channel-group 1 mode passive<BR>
LAB-S2(config-if-range)#exit<BR><BR>

	</font><br><br>';     }   ?>

<li>Configure DTP on Links Aggregation to authorize Vlans 10,20 Traffic and redirect untagged frames into Vlan 99<BR><BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

LAB-S1(config)#int port-channel 1<BR>
LAB-S1(config-if)#switchport mode trunk<BR>
LAB-S1(config-if)#switchport trunk allowed vlan 10,20<BR>
LAB-S1(config-if)#switchport trunk native vlan 99<BR><BR>
	

LAB-S2(config)#int port-channel 1<BR>
LAB-S2(config-if)#switchport mode trunk<BR>
LAB-S2(config-if)#switchport trunk allowed vlan 10,20<BR>
LAB-S2(config-if)#switchport trunk native vlan 99<BR><BR>

	</font><br><br>';     }   ?>


<li>Display Port-Channel Configuration on both Swithes<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-S1#sh etherchannel<BR>
LAB-S2#sh etherchannel<BR><BR>

	</font><br><br>';     }   ?>


<li>Test intra-Vlan 10 communication by Pinging PC4 from PC1<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

<BR>
PC>ping 192.168.1.2<BR><BR>

Pinging 192.168.1.2 with 32 bytes of data:<BR><BR>

Reply from 192.168.1.2: bytes=32 time=5ms TTL=128<BR>
Reply from 192.168.1.2: bytes=32 time=0ms TTL=128<BR>
Reply from 192.168.1.2: bytes=32 time=1ms TTL=128<BR>
Reply from 192.168.1.2: bytes=32 time=0ms TTL=128<BR><BR>
	</font><br><br>';     }   ?>


<li>Test intra-Vlan 20 communication by Pinging PC5 from PC2<BR><BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<BR>
PC>ping 192.168.2.2<BR><BR>

Pinging 192.168.2.2 with 32 bytes of data:<BR><BR>

Reply from 192.168.2.2: bytes=32 time=0ms TTL=128<BR>
Reply from 192.168.2.2: bytes=32 time=0ms TTL=128<BR>
Reply from 192.168.2.2: bytes=32 time=0ms TTL=128<BR>
Reply from 192.168.2.2: bytes=32 time=0ms TTL=128<BR><BR>

	</font><br><br>';     }   ?>






<li>Test intra-Vlan 30 communication by Pinging PC6 from PC3 (Fails normally beacause Vlan 30 traffic isn't authorized) <BR><BR>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<BR>
PC>ping 192.168.3.2<BR><BR>

Pinging 192.168.3.2 with 32 bytes of data:<BR><BR>

Request timed out.<BR>
Request timed out.<BR>
Request timed out.<BR>
Request timed out.<BR>

	</font><br><br>';     }   ?>



</ol>

<hr><hr>
<a target="_blank" href ="index.php?exo=09/lacp-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a>