<h3>Firewalld Services</h3>
<p>The second key element while working with firewalld is the service. Note that a
service in firewalld is not the same as a service in systemd. In firewalld, some default
services are defined, which allows administrators to easily allow or deny access to
specific ports on a server.</p>

<p>Behind each service is a configuration file that explains which UDP or TCP ports
are involved, and if so required, which kernel modules must be loaded. To get a list
of all services available on your computer, you can use the command <text ID="stdbluelink"><font color="red">   <a target="_blank" href="index.php?fdoc=/DATA/tech/redhat/Security/Firewall/cmd-firewall-cmd">firewall-cmd
--get-services</a></font></text> .<br></p>


<hr>
<br>
✔ List of All Available Services<br><br>
<text ID="cmd">[root@redhat ~]# firewall-cmd --get-services</text> <br><br>


✔ Allow Traffic for a service<br><br>
<text ID="cmd">[root@redhat ~]# firewall-cmd --add-service <i>service_name</i> --permanent</text>   <br>
<text ID="cmd">[root@redhat ~]# firewall-cmd --add-service ftp --permanent</text> <br>
<text ID="cmd">[root@redhat ~]# firewall-cmd --add-service ftp --zone=public --permanent</text><br>
<text ID="cmd">[root@redhat ~]# firewall-cmd --add-service=ssh --zone=public</text> <br>
<text ID="cmd">[root@redhat ~]# firewall-cmd --reload</text><br><br>



<h4>Services Files</h4>

<p>Service files are stored in the directory <font color="blue">/usr/lib/firewalld/services</font> or 
	<font color="blue">/etc/firewalld/services</font>. </p>


Contents of the ftp Service File<br>
<img src="/DATA/tech/REDHAT/Security/Firewall/ftp-xml.png"><br><br>


Firewalld Services<br>


Change runtime settings and then make them permanent as follows:<br>
<font color="blue">~]# firewall-cmd <other options></font><br>
<font color="blue">~]# firewall-cmd --runtime-to-permanent</font><br>


<p>It is possible, especially on remote systems, that an incorrect setting results in a user locking themselves out of a machine. To prevent such situations, use the --timeout option. After a specified amount of time, any change reverts to its previous state. Using this options excludes the --permanent option.</p>

For example, to add the SSH service for 15 minutes:<br>
<font color="blue">~]# firewall-cmd --add-service=ssh --timeout 15m</font><br><br>


<font color="blue">[root@localhost user1]# firewall-cmd --list-all</font><br>
public (active)<br>
  target: default<br>
  icmp-block-inversion: no<br>
  interfaces: ens33<br>
  sources: <br>
  services: ssh dhcpv6-client<br>

<font color="blue">[root@lab ~]#  firewall-cmd --list-all --zone=home</font><br>
<font color="blue">[root@lab ~]#  firewall-cmd –help</font><br>
<font color="blue">[root@lab ~]#  firewall-cmd --list-services</font><br>
<font color="blue">[root@lab ~]#  firewall-cmd --list-services --zone=public</font><br>

<h4>Disabling All Traffic in Case of Emergency using CLI</h4>
<p>In an emergency situation, such as a system attack, it is possible to disable all network traffic and cut off the attacker.</p>

<font color="blue">[root@lab ~]# firewall-cmd --panic-on </font>
To immediately disable networking traffic, switch panic mode on<br><br>

<font color="blue">[root@lab ~]# firewall-cmd --panic-off </font>
Switching off panic mode reverts the firewall to its permanent settings. <br><br>

<font color="blue">[root@lab ~]# firewall-cmd --query-panic </font> To see whether panic mode is switched on or off<br><br>


<h4>Allow Traffic on  ports:</h4>
✔  List all allowed ports<br><br>
<font color="blue"><text ID="cmd">[root@lab ~]# firewall-cmd --list-ports</text> </font><br><br>


✔  Add a port to the allowed ports to open it for incoming traffic:Allow traffic on a port<br><br>
<text ID="cmd">[root@lab ~]# firewall-cmd --add-port=<i>port_number</i>/<i>port_type</i></text><br>
<font color="blue"><text ID="cmd">[root@lab ~]# firewall-cmd --add-port=80/tcp</text> </font><br>
<font color="blue"><text ID="cmd">[root@lab ~]# firewall-cmd --add-port=53/udp</text> </font><br><br>


<font color="blue"><text ID="cmd">[root@lab ~]# firewall-cmd --runtime-to-permanent</text> </font>Make the new settings persistent<br><br>
The port types are either tcp, udp, . The type must match the type of network communication.<br><br>








