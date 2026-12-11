<h3>EXERCISE-HSRP</h3>

<a href ="/courses/ccna/exo/exo-hsrp/topo.rar">TELECHARGER LA TOPOLOGIE </a> <BR><BR>


<ol>
<li>Configurer HSRP sur R1 avec la priorite 10<br>
<font color="blue">
R1(config)#int f0/0<br>
R1(config-if)#standby 1 ip 192.168.1.254<br>
R1(config-if)#standby 1 priority 10<br><br></font>



<li>Configurer HSRP sur R2 avec la priorite 2<br>

<font color="blue">
R2(config)#int f0/0<br>
R2(config-if)#standby 1 ip 192.168.1.254<br>
R2(config-if)#standby 1 priority 2<br><br></font>



<li>Verifier l'etat HSRP sur R1 puis sur R2<br>
<font color="blue">
R1#sh standby<br>
R2#sh standby<br><br>
</font>



<li>Quel est le router en mode "active"?
<li>Modifier la priorite sur R2 par 100
<li>Verifier le nouvel etat sur R1 et R2
<li>Faire un ping puis un tracert sur 8.8.8.8 depuis les PC1 et PC2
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

<font color="blue">
R2#sh standby</font><br>
FastEthernet0/0 - Group 1 (version 2)<br>
  State is Standby<br>
    3 state changes, last state change 00:12:18<br>
  Virtual IP address is 192.168.1.254<br>
  Active virtual MAC address is unknown<br>
    Local virtual MAC address is 0000.0C9F.F001 (v2 default)<br>
  Hello time 3 sec, hold time 10 sec<br>
    Next hello sent in 1.587 secs<br>
  Preemption disabled<br>
  Active router is unknown<br>
  Standby router is local<br>
  Priority 20 (configured 20)<br>
  Group name is hsrp-Fa0/0-1 (default)<br><br>


 <font color="blue">R1#sh standby</font><br>
FastEthernet0/0 - Group 1 (version 2)<br>
  State is Active<br>
    5 state changes, last state change 00:08:20<br>
  Virtual IP address is 192.168.1.254<br>
  Active virtual MAC address is 0000.0C9F.F001<br>
    Local virtual MAC address is 0000.0C9F.F001 (v2 default)<br>
  Hello time 3 sec, hold time 10 sec<br>
    Next hello sent in 0.562 secs<br>
  Preemption disabled<br>
  Active router is local<br>
  Standby router is unknown<br>
  Priority 10 (configured 10)<br>
  Group name is hsrp-Fa0/0-1 (default)<br><br>


  R1#sh standby brief<br>
                     P indicates configured to preempt.<br><br>
                     |
Interface   Grp  Pri P State    Active          Standby         Virtual IP<br>
Fa0/0       1    10    Active   local           192.168.1.252   192.168.1.254<br>