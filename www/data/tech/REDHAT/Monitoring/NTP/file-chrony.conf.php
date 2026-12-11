<h3>/etc/chrony.conf</h3>

# Same file used by client and Server<br><br>

<font color="blue">pool <i>ntp-server-name-or-ip</i></font> # Configured only on Client to set NTP Server <br><br>
<font color="blue">pool panda.lab.bg</font><br>
<font color="blue">pool 10.0.0.11</font><br><br>



<font color="blue">allow <i>Network-IP/cidr-mask</i></font> # Allow NTP client access from local network<br><br>
<font color="blue">allow 192.168.0.0/16</font> #<br>
<font color="blue">allow 10.0.0.0/24</font> #<br><br>

<font color="blue">local stratum 8</font>

