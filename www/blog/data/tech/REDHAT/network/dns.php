<h3>Resolving Names</h3>

<h4>Changing System Host name</h4>
<font color="blue">[root@lab ~]# hostname</font> Display System Host name<br>
<font color="blue">[root@lab ~]# hostnamectl set-hostname <i>hostname</i></font> Change System Host name stored in /etc/hostname<br>
<font color="blue">[root@lab ~]# hostnamectl status</font><br><br>

The static host name is stored in <font color="red">/etc/hostname</font>. Previous of Red Hat Enterprise Linux stored the host name as a variable in the <font color="red">/etc/sysconfig/network</font> file.<br><br>



<h4>Name Resolving</h4>

Red hat uses 2 ways to resolv addresses <br>
<font color="green">
<ol>
<li>Configuration in <font color="red">/etc/hosts</font> file<br>
<li>Using DNS server<br>
</ol>
</font>


<h4>1 - Configuration in /etc/hosts File</h4>
<i>IP Address</i> <i>hostname</i><br><br>

<font color="red">Example </font><br>

10.0.0.11 redhat.lab.tg<br>



<h4>2 - Using DNS server</h4>
We must define DNS server address. We have 2 ways for that:<br><br>

2.1 - in /etc/resolv.conf<br>
<font color="blue">
nameserver <i>DNS Server IP Address</i><br>
nameserver 8.8.8.8<br>
nameserver 4.4.4.4<br><br></font>

NB: /etc/resolv.conf editing is temporary. It may change when network service restart<br><br>


Au démarrage le service network configure /etc/resolv.conf avec les infos enregistrées /etc/sysconfig/network-scripts/interfacefile s’il y en a
Sinon nous pouvons  éditer /etc/resolv.conf mais la configuration se perd à l’arrêt du service network<br><br>


2.2 - in <font color="blue">/etc/sysconfig/network-scripts/<i>interfacefile</i></font><br>
<font color="blue">
DNS1=IP<br>
DNS2=IP<br>
DOMAIN=domain_name<br><br>


DNS1=8.8.8.8<br>
DNS2=4.4.4.4<br>
DOMAIN=lab.bg<br><br></font>


<h4>Files</h4>
<font color="blue">/etc/nsswitch.conf</font> DNS order file<br>
<font color="blue">/etc/resolv.conf</font> DNS client file<br><br>



We can define their priorities in /etc/nsswitch.conf<br>
<ul>
<li>hosts: files dns /etc/hosts have priority<br>
<li>hosts: dns files DNS server have priority<br>
</ul>
<br>






<h4>Commands</h4>
<font color="blue">[root@lab ~]# host <i>Hostname</i></font> Resolve name to IP<br>
<font color="blue">[root@lab ~]# host <i>IP</i></font> Resolve IP to name<br>