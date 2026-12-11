<h3>Network Address Translation (NAT) </h3>

<h4>Dynamic NAT</h4>
	Indicate network to be translated (nat)<br>
	Indicate nat IP pool (global)<br><br>

nat (interface_name) nat_ID net_IP mask<br>
global (interface_name) nat_ID begin_IP-end_IP netmask mask<br>

<h4>PAT</h4>
Method 1<br>
nat (interface_name) nat_ID net_IP mask<br>
global (interface_name) IP netmask 255.255.255.255<br><br>

Method 2<br>
<font color="blue">
 (config)#object network LAN<br>
 (config-network-object)#subnet 192.168.1.0 255.255.255.0<br>
 (config-network-object)#nat (inside,outside) dynamic interface<br><br></font>

<h4>Static NAT</h4>
<p>If an outside host wants to initiate communication to an internal host behind the firewall, this is not possible if we have only Dynamic NAT or PAT configured. To achieve this, we must use a Static NAT</p>
<font color="blue">static (DMZ,outside) <i>public_IP</i> <i>private_IP</i> netmask 255.255.255.255</font>
this statement enable bi-directional communication