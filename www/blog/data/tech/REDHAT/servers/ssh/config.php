<h3>Customizing SSH Service Configuration</h3>

<font color="red">The OpenSSH server configuration file</font><br><br>
While Open SSH server configuration usually does not require modification, additional security measures are available.<br>
Various aspects of the Open SSH server can be modified in the configuration file <font color="blue">/etc/ssh/sshd_config</font>.<br><br>


<h4>Prohibit the root user from logging in using SSH</h4>
From a security stand point. It is advisable to prohibit the root user from directly logging in to the system with ssh.<br>
The user name root exists on every Linux system by default, so a potential attacker only has to guess the password, instead of a valid username and password combination.<br>
The root user has unrestricted privileges.<br><br>

#<font color="blue">PermitRootLogin yes</font><br>
Change to<br>
<font color="blue">PermitRootLogin no</font><br>

and restart sshd service<br><br>