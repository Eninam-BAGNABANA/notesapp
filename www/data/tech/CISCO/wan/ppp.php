<h3>Point to Point (PPP) </h3>

<h4>PPP Authentication Methods</h4>

There are two methods of authentication that can be used with PPP links:

<font color="green">
<ul>
<li>Password Authentication Protocol (PAP) 
<li>Challenge Handshake Authentication Protocol (CHAP)
</ul></font>

<p><font color="red">Password Authentication Protocol (PAP)</font> The Password Authentication Protocol (PAP)
is the less secure of the two methods. Passwords are sent in clear text and PAP is performed
only upon the initial link establishment. When the PPP link is first established, the remote
node sends the username and password back to the originating target router until
authentication is acknowledged. Not exactly Fort Knox!</p>

<p><font color="red">Challenge Handshake Authentication Protocol (CHAP)</font> The Challenge Handshake
Authentication Protocol (CHAP) is used at the initial startup of a link and at periodic
checkups on the link to ensure that the router is still communicating with the same host.
After PPP finishes its initial link-establishment phase, the local router sends a challenge
request to the remote device. The remote device sends a value calculated using a one-way
hash function called MD5. The local router checks this hash value to make sure it matches. If
the values don’t match, the link is immediately terminated.</p>



<h4>Configuring PPP on Cisco Routers</h4>
<p>Configuring PPP encapsulation on an interface is really pretty straightforward. To configure it
from the CLI, use these simple router commands:</p>

<font color="blue">
Router(config)#int s0<br>
Router(config-if)#encapsulation ppp<br>
</font>

<p>If both methods are configured on the same line as I’ve demonstrated here, then only the
first method will be used during link negotiation. The second acts as a backup just in case the
first method fails.</p>

<p>There is yet another command you can use if you’re using PAP authentication for some
reason. The ppp pap sent-username <i>username</i> password <i>password</i> command
enables outbound PAP authentication. The local router uses the username and password that
the ppp pap sent-username command specifies to authenticate itself to a remote device.
The other router must have this same username/password configured as well.</p>