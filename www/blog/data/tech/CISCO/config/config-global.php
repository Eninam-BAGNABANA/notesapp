<h3>Global Configurations</h3>


<font color="blue">Switch(config)#hostname <i>newname</i></font> Rename Device<br><br>

<font color="blue">Switch(config)#hostname Lab-Switch</font><br>
<font color="blue">Lab-Switch(config)#</font><br><br>

<font color="blue">banner motd #<i> mon mot de bienvenue</i>#</font> Display message fefore CLI access<br><br>


Display time<br>

<font color="blue">Switch#sh clock</font><br>
*0:0:19.387 UTC Mon Mar 1 1993<br><br>


<font color="blue">Lab-CCNA#clock set <i>hh</i>:<i>mm</i>:<i>ss</i> <i>month</i> <i>dd</i> <i>yyyy</i></font> Set Time<br><br>  

<font color="blue">Lab-CCNA#clock set 20:10:30 October 12 2023</font><br><br>


Set a gateway on Switch<br>

<font color="blue">S2(config)#ip default-gateway 192.168.1.1</font><br><br>


Create Local Users<br>
<font color="blue">username <i>name</i> password <i>pass</i></font><br><br>
<font color="blue">username <i>name</i> privilege 15 secret <i>pass</i></font><br>
create a local user with level 15 privilege which allow him direct access in privilege mode<br><br>


<h4>Privileged Mode Security</h4>

Secure privileged mode access: <br>
<font color="blue">enable password <i>passname</i></font>  or<br>
<font color="blue">enable secret <i>passname</i></font>  (more secured than the first)<br><br>


<font color="blue">service password-encryption</font> Encrypt all passwords on device<br><br>


<font color="blue">show history</font> Shows last 20 commands entered by default<br><br>


<font color="blue">show terminal</font> Shows terminal configurations and history buffer size<br><br>


<font color="blue">Lab-Switch#terminal history size 256</font> Changes buffer size (max 256)<br><br>










