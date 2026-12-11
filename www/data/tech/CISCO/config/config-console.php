<h3>Line console Configuration</h3>

<h4>Line Console Channels</h4>

<font color="green">
<ul>
<li>line console 0 (Direct Access)
<li>line vty 0-15 (16 Remote access Channels)
</ul></font>

<img src="/DATA/NETWORK/CISCO/Config/line.png"><br><br>




<h4>Console Settings</h4>

<font color="blue">Lab-Switch(config)#line console 0</font> Access line console 0 specific Configuration<br><br>
<font color="blue">Lab-Switch(config-line)#exec-timeout <i>min</i> <i>secondes</i></font><br>
You can set the console to go from never timing out (0 0) to timing out in 35,791 
minutes and 2,147,483 seconds. Remember that the default is 10 minutes.<br><br>

<font color="blue">Lab-Switch(config-line)# logging synchronous</font> <br>
Synchroniser la sortie du terminal et la ligne de commande pour éviter que les messages syslog dérangent la commande en cours<br><br>


<font color="blue">Lab-Switch(config-line)#password <i>password</i></font>
Set console access password<br><br>


<font color="blue">Lab-Switch(config-line)#login</font> Set console Access by password authentication<br><br>

<font color="blue">Lab-Switch(config-line)#login local </font>Set console Access by local user account authentication<br><br>

<fieldset><legend><font color="red">Example</font></legend>
<font color="blue">Lab-Switch(config)#line console 0</font><br>
<font color="blue">Lab-Switch(config-line)#exec-timeout 0 0</font><br>
</fieldset><br><br>




<h4>Console Access</h4>

<font color="red">Setting Console Access with local user account Authentication</font><br><br>

<img src="/DATA/NETWORK/CISCO/Config/line-access-02-1.png"><br><br>
<img src="/DATA/NETWORK/CISCO/Config/line-access-02-2.png"><br><br>




<font color="red">Setting Console Access (Simple Authentication with a password)</font><br><br>
<font color="blue">Lab-Switch(config)#line console 0</font><br>
<font color="blue">Lab-Switch(config-line)#password <i>password</i></font><br>
<font color="blue">Lab-Switch(config-line)#login</font><br>




<h4>Telnet</h4>

<font color="red">Setting Telnet (Simple Authentication with a password)</font><br><br>
<font color="blue">line vty 0 <i>n</i></font><br>
<font color="blue">password <i>passname</i></font><br>
<font color="blue">login</font><br><br>

<font color="red">Setting Telnet with local user account Authentication</font><br><br>
<font color="blue">line vty 0 <i>n</i></font><br>
<font color="blue">login local</font><br>