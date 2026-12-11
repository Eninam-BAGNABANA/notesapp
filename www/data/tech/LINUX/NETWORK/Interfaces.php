<h3>Network Interfaces</h3>

<font color="red">Sample Debian network static configuration settings auto eth0</font> <br><br>

<font color="blue">

iface eth0 inet static    address 192.168.1.77    netmask 255.255.255.0    gateway 192.168.1.254 <br><br>

iface eth0 inet6 static    address 2003:aef0::23d1::0a10:00a1   netmask 64   gateway 2003:aef0::23d1::0a10:0001<br><br>
</font>

The example assigns both an IP and an IPv6 address to the wired network interface designated as eth0.<br><br>



<font color="red">Sample Debian network DHCP configuration settings auto eth0 </font><br><br>

<font color="blue">iface eth0 inet dhcp <br><br>
iface eth0 inet6 dhcp<br><br></font>


The example shows how to define the IP network settings automatically using a DHCP server on the network.<br><br>


<p>If you just want to assign an IPv6 link local address, which uniquely identifies the device on the local network, but not retrieve an IPv6 address from a DHCP server, replace the inet6 line with this: </p>

<font color="blue">iface eth0 inet6 auto</font><br><br>

 <p>The  auto attribute tells Linux to assign the link local address, which allows the Linux system to communicate with any other IPv6 device on the local network but not a global address. </p>