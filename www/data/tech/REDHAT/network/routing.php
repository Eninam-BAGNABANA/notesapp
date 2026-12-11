<h3>Routing</h3>

<b>add a route</b><br>

<text ID="cmd">route add –net <i>netIP</i>/<i>mask</i> gw <i>gatewayIP</i> dev <i>interface</i></text><br>
<text ID="cmd">route add default gw <i>gatewayIP</i> dev <i>interface</i></text> &nbsp; &nbsp; &nbsp; for any network (0.0.0.0)<br><br>

<b>activate routage</b><br>
edit   <font color="blue">/etc/sysctl.conf</font> <br>
net.ipv4.ip_forward = 0  change  0 to 1<br>
tape command <font color="blue">sysctl –p</font> to activate settings and show settings<br><br>


<H4>Show Routing Table</h4>
<text ID="cmd">
[root@lab ~]# route –n <br>
[root@lab ~]# ip route<br>
[root@lab ~]# netstat -r<br><br>
</text>

<b>Tracing Route</b><br>
<text ID="cmd">
<font color="blue">[root@lab ~]# traceroute <i>host</i></font><br>
<font color="blue">[root@lab ~]# tracepath <i>host</i></font><br>
</text>

