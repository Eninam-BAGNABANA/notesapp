<h3>Cisco Authentication Methods</h3>

<font color="green">
<ul>
<li>Passwords and Encryption
<li>Local Users Accounts
<li>Authentication Server
</ul></font>







<h4>Local Users Accounts</h4>
<font color="blue">Router(config)# username <i>name</i> password <i>password</i> </font>(global)<br><br>
<font color="blue">Router(config)# username <i>name</i> secret <i>password</i> </font><br><br>



<h4>Authentication Server</h4>

The ultimate way to protect passwords in Cisco IOS devices is to not store passwords in IOS devices. That is, for any functions that can use an external authentication, authorization, and accounting (AAA) server, use it. 