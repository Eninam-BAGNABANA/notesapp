<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - DHCP Server Configuration</h3>



<h4>Configure DHCP Server role on Cisco Router</h4>

<font color="blue">enable</font><br>
<font color="blue">configure terminal</font><br><br>

<font color="blue">ip address 192.168.1.1 255.255.255.0</font><br>
<font color="blue">ip dhcp excluded-address 192.168.1.1 192.168.1.10</font> <br><br>

<font color="blue">ip dhcp pool networkname</font><br>
<font color="blue">network 192.168.1.0 255.255.255.0</font><br>
<font color="blue">default-router 192.168.1.1</font><br>
<font color="blue">dns-server 8.8.8.8</font><br>
<font color="blue">dns-server 4.2.2.2</font><br>


<h4>Configure DHCP Server role on Cisco Switch</h4>

<font color="blue">enable</font><br>
<font color="blue">configure terminal</font><br>

<font color="blue">ip dhcp excluded-address 192.168.2.10 (router interface IP)</font><br>
<font color="blue">ip dhcp excluded-address 192.168.2.50 (vlan IP)</font><br><br>

<font color="blue">ip dhcp pool networkname</font><br>
<font color="blue">dns-server 8.8.8.8</font><br>
<font color="blue">dns-server 4.2.2.2</font><br>
<font color="blue">network 192.168.2.0 255.255.255.0</font><br>
<font color="blue">default-router 192.168.2.10</font><br><br>

<font color="blue">int vlan1</font><br>
<font color="blue">no shu</font><br>
<font color="blue">ip address 192.168.2.50 255.255.255.0</font><br>


<a target="_blank" href ="index.php?exo=04/DHCP-01&mode=on"><button id="sectionbutton2">Correction</button></a><BR>