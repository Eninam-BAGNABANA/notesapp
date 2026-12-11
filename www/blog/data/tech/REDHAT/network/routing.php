<h3>ROUTING</h3>

default via X.X.X.X dev interface<br>
X.X.X.X/Y via X.X.X.X dev interface<br>
default via 192.168.0.1 dev eth0<br>
10.10.10.0/24 via 192.168.0.1 dev eth0<br>
172.16.1.0/24 via 192.168.0.1 dev eth0<br><br>


<b>add a route</b><br>

<font color="blue">route add –net <i>netIP</i>/<i>mask</i> gw <i>gatewayIP</i> dev <i>interface</i></font><br>
<font color="blue">route add default gw <i>gatewayIP</i> dev <i>interface</i></font> for any network (0.0.0.0)<br><br>

<b>activate routage</b><br>
edit   <font color="blue">/etc/sysctl.conf</font> <br>
net.ipv4.ip_forward = 0  change  0 to 1<br>
tape command <font color="blue">sysctl –p</font> to activate settings and show settings<br><br>


<H4>Show Routing Table</h4>
<font color="blue">[root@lab ~]# route –n</font> <br>
<font color="blue">[root@lab ~]# ip route</font><br>
<font color="blue">[root@lab ~]# netstat -r</font><br><br>

<b>Tracing Route</b><br>
<font color="blue">[root@lab ~]# traceroute <i>host</i></font><br>
<font color="blue">[root@lab ~]# tracepath <i>host</i></font><br>


