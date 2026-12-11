<h3>Firewalld Zones</h3>

/usr/lib/firewalld/zones/<br>
/etc/firewalld/zones/<br>


<h4>Listing Zones</h4>

To see which zones are available on your system:<br><br>

<font color="blue">[root@lab ~]#  firewall-cmd --get-zones</font><br>
 displays all zones that are available on the system, but it does not show any details for particular zones.<br><br>


<font color="blue">[root@lab ~]#  firewall-cmd --list-all-zones</font> To see detailed information for all zones<br><br>

<font color="blue">[root@lab ~]# firewall-cmd --zone=<i>zone-name</i> --list-all</font> To see detailed information for a specific zone<br>


<h4>The Default Zone</h4>
<p>The Default Zone is the zone affected to unconfigured interfaces. By default, the default zone is "<font color="red">public</font>". It's possible to change the default zone.</p>



<font color="blue">[root@lab ~]#  firewall-cmd --get-default-zone</font> Display the current default zone<br><br>

<font color="blue">[root@lab ~]#  firewall-cmd --set-default-zone <i>zone-name</i></font> Set up the default zone<br><br>



<h4>Assigning a Network Interface to a Zone</h4>

To assign the zone to a specific interface:<br>
1.	List the active zones and the interfaces assigned to them:<br>
<font color="blue">[root@lab ~]#  firewall-cmd --get-active-zones</font><br><br>

2.	Assign the interface to a different zone:<br>
<font color="blue">[root@lab ~]#  firewall-cmd --zone=<i>zone-name</i> --change-interface=<i>interface-name</i></font><br>

<h4>Assigning a Default Zone to a Network Connection</h4>

To set a default zone for an Internet connection, use either the NetworkManager GUI or edit the /etc/sysconfig/network-scripts/ifcfg-connection-name file and add a line that assigns a zone to this connection:<br><br>

ZONE=zone-name<br>




<h4>Creating a New Zone</h4>
To create a new zone:<br><br>

<font color="blue">[root@lab ~]#  firewall-cmd --new-zone=<i>zone-name</i> --permanent</font><br>
<font color="blue">[root@lab ~]#  systemctl restart firewalld.service</font><br>
<font color="blue">[root@lab ~]#  firewall-cmd --get-zones</font><br><br>



