
<h3>Inter VLANs Routing</h3>


1<sup>st</sup> Method : Use Layer 3 Switch  (Layer 3 Switching)<br>
<font color="blue"> Switch(config)#ip routing</font><br><br>


2<sup>nd</sup> Method : Use DTP (dot1q) on router interface - Router on a stick (ROAS)  <br><br>

<font color="green">
<ol>
<li>Select network interface
<li>Activate vlan subinterface
<li>Activate dot1q on subinterface
<li>Address IP on subinterface
</ol></font>


<img height="400" width="700" src="/DATA/NETWORK/CISCO/Switching/ROAS.gif">

<fieldset><legend><font color="red">Example</font></legend>


<font color="blue"> 
Router(config)#int f0/0<br>
Router(config-if)#no shutdown<br><br></font>

VLAN 10 Subinterface Configuration<br><br>

<font color="blue">
Router(config-if)#int f0/0.10<br>
Router(config-subif)#encapsulation dot1q 10<br>
Router(config-subif)#ip address 192.168.1.254 255.255.255.0<br><br>
</font>

VLAN 20 Subinterface Configuration<br><br>

<font color="blue">
Router(config-subif)#int f0/0.20<br>
Router(config-subif)#encapsulation dot1q 20<br>
Router(config-subif)#ip address 192.168.2.254 255.255.255.0<br><br>
</font>

Switch Interface Configuration<br><br>

<font color="blue">
Switch(config)#int f0/1<br>
Switch(config-if)#switchport mode trunk<br>
</font>

</fieldset>

