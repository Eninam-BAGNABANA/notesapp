<h3>Devices</h3>

<h4>Device Interfaces </h4>

Each device you connect to your Linux system uses some type of standard protocol to communicate with the system hardware. The Linux kernel software must know how to send data to and receive data from the hardware device using those protocols. There are currently three popular standards used to connect devices. 

<font color="green">
<ul>
<li>PCI Boards <a target="_blank" href="index.php?fdoc=/DATA/IT/DEVICES/PCI"> [+]</a><br>
<li>The USB Interface <a target="_blank" href="index.php?fdoc=/DATA/IT/DEVICES/USB"> [+]</a><br>
<li>The GPIO Interface <a target="_blank" href="index.php?fdoc=/DATA/IT/DEVICES/GPIO"> [+]</a><br>
</ul></font>

<h4>Commands</h4>

<font color="blue">[root@lab ~]# free </font> : Display RAM Usage<br>
<font color="blue">[root@lab ~]# free -m</font> : Display RAM Usage in MB<br>
<font color="blue">[root@lab ~]# free -g</font> : Display RAM Usage in GB<br>
<font color="blue">[root@lab ~]# free -h</font> : Display Human View of RAM Usage<br>
<font color="blue">[root@lab ~]# lspci</font> : To view all of the devices connected by the PCI bus
<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/DEVICES/cmd-lspci"> [+]</a><br>
	
<font color="blue">[root@lab ~]# lsusb</font>: To display the devices connected to the system via USB 
<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/DEVICES/cmd-lsusb"> [+]</a><br>
<font color="blue">[root@linux ~]# lscpu</font> : display your CPU architecture information<br><br>
<font color="blue">[root@linux ~]# lsscsi </font> : display SCSI Connected Devices<br><br>