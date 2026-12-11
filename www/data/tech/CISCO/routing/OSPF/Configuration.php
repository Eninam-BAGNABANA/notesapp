<h3>Single Area OSPF Configuration</h3>

<h4>Steps</h4>

<font color="green">
<ol>
<li>OSPF Global Activation
<li>OSPF Interfaces Activation
</ol></font>

<font color="red">OSPF Global Activation</font><br>
<font color="blue">LAB-R1(config)#router ospf <i>Process-ID</i>  <BR><br></font>

Process ID<BR>
Values: 1-65535<BR><BR>

<font color="blue">
R1(config)#router ospf ?    <BR>
<1-65535> Process ID   <BR><BR>
</font><br><br>



<font color="red">OSPF Interfaces Activation</font><br><br>
<font color="blue">LAB-R1(config-router)#network <i>net1-IP</i> <i>wildcard-mask</i> area 0 <BR></font>
or<br>
<font color="blue">LAB-R1(config)# interface <i>Interface-ID</i> <br>
LAB-R1(config-if)# ip ospf <i>process-id</i> area 0<br></font>



<h4>Syntax </h4>
<font color="blue">
LAB-R1(config)#router ospf <i>Process-ID</i>  <BR>
LAB-R1(config-router)#network <i>net1-IP</i> <i>wildcard-mask</i> area 0 <BR>
LAB-R1(config-router)#network <i>net2-IP</i> <i>wildcard-mask</i> area 0 <BR>  <BR>
</font>



Example     <BR>
<font color="blue">
R1(config)#router ospf 1   <BR>
R1(config-router)#network 192.168.1.0 0.0.0.255 area 0   <BR>
R1(config-router)#network 192.168.2.0 0.0.0.255 area 0   <BR>
R1(config-router)#network 10.0.0.0 0.0.0.3 area 0   <BR>   <BR>
</font>




<h4>Other Configurations </h4>
<font color="blue">router ospf <i>PID</i></font> activate OSPF on router  <BR>
<font color="blue">LAB-R1(config-router)# passive <i>interface-ID</i></font> tell to interface to not send hello message. Do it for interface which aren’t connected to routers<BR>
<font color="blue">LAB-R1(config-router)# passive default</font> tell to all interfaces to not send hello message.in this case we can do no command  for interfaces to be active  <BR>
<font color="blue">default information-originate</font> dire aux autres routers de la zone que s’ils veulent aller vers un réseau inconnu passer par moi<BR><br>

<font color="blue">LAB-R1(config-if)# ip ospf network point-to-point</font> : Configurer l'interface pour fonctionner en mode Point-To-Point (Pas d' élection de DR et BDR)<br><br>


Examples<br>
LAB-R1(config-router)# passive g0/0<br>
