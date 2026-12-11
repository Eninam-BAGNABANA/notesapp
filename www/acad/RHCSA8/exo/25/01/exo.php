<h3>Exercise 01 : Configuring an NTP Time Client and Server</h3>

<h4>Prerequisites</h4>
panda.lab.tg 10.0.0.11/24 used as NTP Server<br>
client1.lab.tg 10.0.0.50/24 used as NTP Client<br>


<h4>Server Configuration</h4><hr>

<ol>
<li>On panda, open a root shell.<br><br>
<li>In /etc/chrony.conf file Disable the line pool 2.rhel.pool.ntp.org by putting a # sign in front of it.<br><br>
<li>Include the line allow 10.0.0.0/24 to allow access from all clients that use a local IP address starting with 10.0.0.<br><br>
<li>Also include the line stratum 8. This ensures that the local time server is going to advertise itself with a stratum of 8, which means it will be used by clients, but only if no Internet time servers are available. Next, close the configuration file.<br><br>
<li>Use systemctl restart chronyd to restart the chrony process with the new settings.<br><br>
<li>Still on panda, type firewall-cmd --add-service ntp --permanent, followed by firewall-cmd reload. This opens the firewall for time services.<br><br>
</ol>

<h4>Client Configuration</h4><hr>
<ol>
<li>Open a root shell on client1.<br><br>
<li>On client1, open the configuration file /etc/chrony.conf and disable the line pool 2.rhel.pool.ntp.org.<br><br>
<li>Add the line server server1.example.com. Make sure that name resolution to server1.example.com is configured, and if not, use the IP address of server1 instead.<br><br>
<li>Type systemctl restart chronyd to restart the chrony service with the new settings.<br><br>
<li>On client1, type the command chronyc sources. It should show the name or IP address of server1, the stratum of 8 that is advertised, and a synchronization status indicating that server2 has successfully synchronized its time.<br><br>

</ol>


<hr><hr>
<a target="_blank" href ="index.php?exo=25/01/exo&mode=on">+ </a>Correction<BR>
