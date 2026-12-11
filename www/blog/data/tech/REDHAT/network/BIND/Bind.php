<h3>Bind</h3>


Install the required packages:<br>
# yum install -y bind bind-utils bind-libs<br>




<h4>Services</h4>
It uses  named service

<h4>Server Types</h4>
<font color="green">
<ul>
<li>only Name server
<li>Primary Name server
<li>Secondary Name server
</ul></font>


<h4>Configuration files</h4>
/etc/named.conf<br>
/etc/named.rfc1912.zones<br>
/var/named/zone_file<br>
/var/named/reverse_zone_file<br>



<h4>Configuration steps</h4>
<li>Edit zone and reverse zone in /etc/named.conf or in /etc/named.rfc1912.zones<br>
<li>Create and edit zone and reverse defined files in /var/named/ directory<br><br>
NB: A forward zone file, used to map host names to IP addresses<br>
A reverse zone file, used to map IP addresses to host names<br>


Commands
nslookup (directly on server)
nslookup Hostname-or-IP