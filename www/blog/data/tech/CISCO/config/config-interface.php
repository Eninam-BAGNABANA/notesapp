<h3>Interfaces Configuration</h3>


<h4>Types of interfaces</h4>

FastEthernet: FastEthernet0/0<br>
GigabitEthernet: GigabitEthernet0/0<br>
Serial: Serial0/0/0<br><br>


<h4>Display Settings</h4>
<font color="blue">Switch#sh ip interface brief</font> : Display Interfaces IP Configuration<br><br>
<font color="blue">Switch#sh interfaces</font> : Display Interfaces detailed Informations<br><br>



<h4>Configurations</h4>
<font color="blue">LAB(config)# interface <i>interface-name</i></font> : Access to interface specific Configuration mode<br><br>
<font color="blue">LAB(config)# interface FastEthernet 0/1</font><br><br>

<font color="blue">LAB(config-if)# no shutdown</font> : Set interface status to up <br><br>
<font color="blue">LAB(config-if)# shutdown</font> : Set interface status to down<br>
NB: By default, Routers interfaces are down and Switches interfaces are up<br><br>

<font color="blue">LAB(config-if)# speed 100</font> : Setting the speed to 100 Mbps for interface<br><br>

<font color="blue">LAB(config-if)# ip address <i>ip</i> <i>mask</i> </font> :(assign IP and mask) Assign IP address to an interface<br><br>


<fieldset><legend><font color="red">Example</font></legend>
<font color="red">Router(config)#</font><font color="blue">int f0/0</font><br>
<font color="red">Router(config-if)#</font><font color="blue">ip address 192.168.1.1 255.255.255.0</font>
</fieldset>


<br>



<h4>Assign a secondary IP address</h4>
<font color="blue">Todd(config-if)#ip address 172.16.20.2 255.255.255.0 secondary</font><br>


<h4>give a description name to an interface</h4>
#description  name <br>
<font color="blue">Lab-Switch(config)#int f0/1<br>
Lab-Switch(config-if)#description LIEN VERS INTERNET</font><br>


<h4>Configure duplex mode</h4>
<font color="blue">Lab-Switch01(config)#int f0/1<br>
Lab-Switch01(config-if)#duplex ?</font><br>
  auto  Enable AUTO duplex configuration<br>
  full  Force full duplex operation<br>
  half  Force half-duplex operation<br>
<font color="blue">Lab-Switch01(config-if)#duplex full</font><br>


<hr><h4>Clock rate on DCE serial interface</h4>
<p>The clock rate command is set in bits per second
By default, Cisco router serial interfaces are all data terminal equipment (DTE) interfaces, which
means that you must configure an interface to provide clocking if you need it to act like a DCE
device. Again, you would not provide clocking on a production WAN serial connection because you
would have a CSU/DSU connected to your serial interface</p>

<font color="blue">Router(config-if)#clock rate 1000000</font><br>



<h4>Verify if your interface is DCE or DTE</h4>
<font color="blue">Router#sh controllers s0/2/0</font><br>
Interface Serial0/2/0<br>
Hardware is GT96K<br>
DCE V.35, clock rate 1000000<br>


<h4>Configure  bandwidth</h4>

<font color="blue">Router(config)#int s0/0/0<br>
Router(config-if)#bandwidth ?</font><br>
<1-10000000> Bandwidth in kilobits<br>
inherit Specify that bandwidth is inherited<br>
receive Specify receive-side bandwidth<br>
<font color="blue">Router(config-if)#bandwidth 1000</font><br>


<hr><h4>Interface Loopback</h4>

<font color="blue">Todd(config)#interface loopback ?</font><br>
<0-2147483647> Loopback interface number<br>
<font color="blue">Todd(config)#interface loopback 0</font><br>
*May 19 03:06:42.697: %LINEPROTO-5-UPDOWN: Line prot<br>
changed state to ups<br>
<font color="blue">Todd(config-if)#ip address 20.20.20.1 255.255.255.0</font><br>


<h4>Interfaces Selection</h4>
<font color="blue">Switch(config)#int range f0/1-18<br>
Switch(config-if-range)#</font><br>