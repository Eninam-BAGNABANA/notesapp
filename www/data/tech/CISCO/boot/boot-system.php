<h3>Booting System</h3>


<h4>Booting from Flash memory</h4>
Syntax<br>
<font color="blue">Router(config)#boot system flash <i>IOS-Filename</i></font><br><br>


Examples<br>
<font color="blue">Router(config)#boot system flash c2800nm-advsecurityk9-mz.151-4.M6.bin</font><br>
<font color="blue">LAB-R1(config)#boot system flash c1841-advipservicesk9-mz.124-15.T1.bin</font><br>


<h4>Booting from tftp server</h4>
Syntax<br>
<font color="blue">LAB-R1(config)#boot system tftp <i>IOS-filename</i> <i>Host</i></font><br><br>
 
Examples<br>
<font color="blue">LAB-R1(config)#boot system tftp asa842-k8.bin 10.0.0.1</font><br>
