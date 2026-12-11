<h3>Network Interfaces</h3>



<h4>Usual Commands</h4>
<font color="blue">[root@lab ~]# ifconfig</font> active interfaces list and settings<br>
<font color="blue">[root@lab ~]# ifconfig <i>interface-name</i></font> display an interface settings.<br>
<font color="blue">[root@lab ~]# ifconfig -a </font> active & inactive interfaces list and their properties<br>
<font color="blue">[root@lab ~]# ifup <i>interface</i></font> activate an interface<br>
<font color="blue">[root@lab ~]# ifconfig <i>interface-name</i> up</font> activate an interface<br>
<font color="blue">[root@lab ~]# ifconfig <i>interface-name</i> down</font> deactivate an interface<br>
<font color="blue">[root@lab ~]# ifconfig <i>interface-name</i> <i>IPaddress</i> netmask <i>mask</i></font> attribute temporary an IP address to an interface<br><br>

<font color="blue">[root@lab ~]# ip addr</font> Show all Devices and address information<br>
<font color="blue">[root@lab ~]# ip addr show <i>interface</i></font> Show Device and address information<br>
<font color="blue">[root@lab ~]# ip -s link show <i>interface</i></font> Show statistics about network performance<br><br>


<h4>Static Addressing</h4>

<font color="red">Method 1 : nmstate (RHEL 9) </font><br><br>

Install nmsate package: <br>
<img src="/DATA/OS/REDHAT/NETWORK/nmstate-01.png"><br><br>

Create YAML format of network cards profile file<br>
<img src="/DATA/OS/REDHAT/NETWORK/netyaml-01.png"><br><br>


Edit YAML file<br>

<img src="/DATA/OS/REDHAT/NETWORK/netyamlstatic-01.png"><br><br>


Apply Profile<br>
<img src="/DATA/OS/REDHAT/NETWORK/nmstatectl-01.png"><br><br>

