<h3>Network Interfaces</h3>



<h4>Usual Commands</h4>
<font color="blue"><text ID="cmd">[root@lab ~]# ifconfig</text></font> active interfaces list and settings<br>
<font color="blue"><text ID="cmd">[root@lab ~]# ifconfig <i>interface-name</i></text></font> display an interface settings.<br>
<font color="blue"><text ID="cmd">[root@lab ~]# ifconfig -a </text></font> active & inactive interfaces list and their properties<br>
<font color="blue"><text ID="cmd">[root@lab ~]# ifup <i>interface</i></text></font> activate an interface<br>
<font color="blue"><text ID="cmd">[root@lab ~]# ifconfig <i>interface-name</i> up</text></font> activate an interface<br>
<font color="blue"><text ID="cmd">[root@lab ~]# ifconfig <i>interface-name</i> down</text></font> deactivate an interface<br>
<font color="blue"><text ID="cmd">[root@lab ~]# ifconfig <i>interface-name</i> <i>IPaddress</i> netmask <i>mask</i></text></font> attribute temporary an IP address to an interface<br><br>

<font color="blue"><text ID="cmd">[root@lab ~]# ip addr</text></font> Show all Devices and address information<br>
<font color="blue"><text ID="cmd">[root@lab ~]# ip addr show <i>interface</i></text></font> Show Device and address information<br>
<font color="blue"><text ID="cmd">[root@lab ~]# ip -s link show <i>interface</i></text></font> Show statistics about network performance<br><br>


<h4>Static Addressing</h4>

<font color="red">Method 1 : nmstate (RHEL 9) </font><br><br>

Install nmsate package: <br>
<img src="/data/tech/REDHAT/NETWORK/nmstate-01.png"><br><br>

Create YAML format of network cards profile file<br>
<img src="/data/tech/REDHAT/NETWORK/netyaml-01.png"><br><br>


Edit YAML file<br>

<img src="/data/tech/REDHAT/NETWORK/netyamlstatic-01.png"><br><br>


Apply Profile<br>
<img src="/data/tech/REDHAT/NETWORK/nmstatectl-01.png"><br><br>

