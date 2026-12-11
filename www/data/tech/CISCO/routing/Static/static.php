

<h3>Static Routing</h3>
<h4>Principe</h4>
<p>Indicate on which interface or IP, packets can be sent to arrive safely at destination</p>

<h4>Configuration Syntax</h4>

<font color="blue">LAB(config)# ip route <i>network-IP</i> <i>mask</i> <i>interface</i></font>  add a network route<BR>  <BR>
<font color="blue">LAB(config)# ip route <i>network-IP</i> <i>mask</i> <i>next-hope-IP</i></font>  add a network route<BR><br>
<font color="blue">LAB(config)# ip route <i>Host-IP</i> 255.255.255.255 <i>interface</i></font>  Add Host Route<BR><br>
<font color="blue">LAB(config)# ip route <i>Host-IP</i> 255.255.255.255 <i>next-hope-IP</i></font>  Add Host Route<BR><br>
<font color="blue">LAB(config)# ip route 0.0.0.0 0.0.0.0 <i>interface</i></font>  add a default route  <BR>

<h4>Examples</h4>

R1(config)#ip route 0.0.0.0 0.0.0.0 s0/0/0<br>
R2(config)#ip route 192.168.1.0 255.255.255.0 s0/0/0<br>
R2(config)#ip route 192.168.1.1 255.255.255.255 s0/0/0<br>

