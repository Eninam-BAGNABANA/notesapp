<h3>The Internetworking Operating System (IOS) </h3>


<p>The Internetworking Operating System is a family of proprietary network operating systems used on several router and network switch models manufactured by Cisco Systems. The system is a package of routing, switching, internetworking, and telecommunications functions integrated into a multitasking operating system.</p>


<img src="/DATA/NETWORK/CISCO/IOS/IOS-01.png"><br><br>
<img src="/DATA/NETWORK/CISCO/IOS/IOS-MODES.png"><br><br>


<h4>Commands</h4>

<font color="blue">R1#show running-configuration</font> : Show active configuration<br><br>
<font color="blue">R1#copy running-config startup-config</font>: save active configuration to device startup configuration file<br><br>
<font color="blue">R1#erase startup-config</font>: erase all saved configurations<br><br>
<font color="blue">R1#erase nvram</font>: erase all saved configurations<br><br>
<font color="blue">R1#copy running-config  tftp</font> : Save active configuration on TFTP server TFTP (Trivial File Transfer Protocol) <br><br>

<font color="blue">R1#copy flash  tftp</font> : copy IOS file on tftp server<br><br>


<font color="blue">R1#copy tftp running-config</font> : Copy tftp saved configuration to active configuration<br><br>

<font color="blue">R1#show flash</font>  : Display Flash Memory Content (IOS File included)<br><br>
<font color="blue">R1#show version</font> : Details about IOS<br><br>
