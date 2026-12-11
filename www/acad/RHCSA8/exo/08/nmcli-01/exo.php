<h3>Exercise 01:  Managing Network Connections with nmcli</h3>


<p>In this exercise you create a new connection and manage its status. This connection needs to be connected to a network device. In this exercise the device ens33 is used. If necessary, change this to the name of the network device in use on your computer.</p>

<ol>
<li>Create a new network connection by typing <font color="blue">nmcli con add con-name dhcp type ethernet ifname ens33 ipv4.method auto</font>.<br><br>
<li>Create a connection with the name static to define a static IP address and gateway: <font color="blue">nmcli con add con-name static ifname ens33 autoconnect no type ethernet ip4 10.0.0.10/24 gw4 10.0.0.1 ipv4.method manual</font>. The gateway might not exist in your configuration, but that does not matter.<br><br>
<li>Type <font color="blue">nmcli con show</font> to show the connections, and use <font color="blue">nmcli con up static</font> to activate the static connection. Switch back to the DHCP connection using <font color="blue">nmcli con up dhcp</font>.<br><br>
</ol>


<p>In this exercise, you created network connections using <font color="blue">nmcli con add</font>. You can also change current connection properties by using <font color="blue">nmcli con mod</font>.</p>

