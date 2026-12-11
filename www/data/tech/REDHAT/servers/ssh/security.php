

<h4>Prohibit password authentication using SSH</h4>
<p>Only allowing key-based logins to the remote command line has various advantages:</p>
<font color="green">
<ul>
<li>SSH keys are longer than an average password, which adds security.<br>
<li>Less effort to initiate remote shell access after the initial setup.
</ul></font>

There is an option in the <font color="blue">/etc/ssh/sshd_config</font> configuration file which turns on password authentication by default:<br>

<font color="blue">PasswordAuthentication yes</font><br><br>
To prevent password authentication, the PasswordAuthentication option has to be set to no and the ssh service needs to be restarted<br>
<font color="blue">PasswordAuthentication no</font><br><br>
<font color="blue">systemctl restart sshd.service</font><br>
