<h3>Firewalld Default Zones</h3>

<b>Default Zones List :</b>&nbsp; &nbsp;

<font color="green">
Block &nbsp; &nbsp; | &nbsp; &nbsp;
Dmz &nbsp; &nbsp; | &nbsp; &nbsp;
Drop &nbsp; &nbsp; | &nbsp; &nbsp;
External &nbsp; &nbsp; | &nbsp; &nbsp;
Home &nbsp; &nbsp; | &nbsp; &nbsp;
Internal &nbsp; &nbsp; | &nbsp; &nbsp;
Public &nbsp; &nbsp; | &nbsp; &nbsp;
trusted &nbsp; &nbsp; | &nbsp; &nbsp;
work
</font>


<h4>Zone name Default Settings</h4>


<p><font color="blue">Block</font> Incoming network connections are rejected with an “icmp-host-prohibited”
message. Only network connections that were initiated on this system are
allowed.</p>

<p><font color="blue">Dmz</font> For use on computers in the demilitarized zone. Only selected incoming
connections are accepted, and limited access to the internal network is
allowed.</p>

<p><font color="blue">Drop</font> Any incoming packets are dropped and there is no reply.</p>

<p><font color="blue">External</font> For use on external networks with masquerading (Network Address
Translation [NAT]) enabled, used especially on routers. Only selected
incoming connections are accepted.</p>

<p><font color="blue">Home</font> For use with home networks. Most computers on the same network are
trusted, and only selected incoming connections are accepted.</p>

<p><font color="blue">Internal</font> For use in internal networks. Most computers on the same network are
trusted, and only selected incoming connections are accepted.</p>


<p><font color="blue">Public</font> For use in public areas. Other computers in the same network are not
trusted, and limited connections are accepted. This is the default zone for
all newly created network interfaces.</p>

<p><font color="blue">trusted</font> All network connections are accepted.</p>

<p><font color="blue">work</font> For use in work areas. Most computers on the same network are trusted,
and only selected incoming connections are accepted.</p>