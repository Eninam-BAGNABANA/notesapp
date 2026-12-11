

<h4>Prohibit password authentication using SSH</h4>
<p>Only allowing key-based logins to the remote command line has various advantages:</p>
<font color="green">
<ul>
<li>SSH keys are longer than an average password, which adds security.<br>
<li>Less effort to initiate remote shell access after the initial setup.
</ul></font>


To prevent password authentication, the PasswordAuthentication option has to be set to no and the ssh service needs to be restarted<br>
<font color="blue">PasswordAuthentication no</font><br><br>

