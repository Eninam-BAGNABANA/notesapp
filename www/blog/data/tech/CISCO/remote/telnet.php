<h3>Configuring Telnet</h3>

Remote lines are called line vty. We have 16 lines from 0  to 15

<h4>Configuring Telnet server</h4>
<font color="blue">line vty 0 <i>n</i></font><br>
<font color="blue">password <i>pass</i></font> Secure access with a password<br>
<font color="blue">login</font> Activate remote access with password authentication<br>
<font color="blue">login local</font> Activate remote access with local users accounts authentication<br><br>

NB:<br>
n= maximum number of simultaneous access<br>
NB : telnet exige la sécurité en mode privilégié<br><br>


Un switch étant un équipement de niveau 2, i n’a pas d’adresse IP mais on peut créer une interface de niveau 3 sur un switch par :
int vlan 1<br>
ip address <i>IP</i> <i>mask</i><br>
no shutdown<br>



<h4>Using command line</h4>
telnet IP telnet access
telnet IP port access a machine on a port


<h4>Telnetting into Multiple Devices Simultaneously</h4>
If you telnet to a router or switch, you can end the connection by typing exit at any time.
But what if you want to keep your connection to a remote device going while still coming
back to your original router console? To do that, you can press the Ctrl+Shift+6 key
combination, release it, and then press X.
Here’s an example of connecting to multiple devices from my SW-1 console:<br><br>

SW-1#10.100.128.8<br>
Trying 10.100.128.8... Open<br>
User Access Verification<br>
Password:<br>
SW-3>Ctrl+Shift+6<br>
SW-1#<br>

<p>Here you can see that I telnetted to SW-1 and then typed the password to enter user mode.
Next, I pressed Ctrl+Shift+6, then X, but you won’t see any of that because it doesn’t show on
the screen output. Notice that my command prompt now has me back at the SW-1 switch.
Now let’s run through some verification commands.</p>


<h4>Checking Telnet Connections</h4>
<p>If you want to view the connections from your router or switch to a remote device, just use
the show sessions command. In this case, I’ve telnetted into both the SW-3 and SW-2 switches from SW1:</p>

<font color="blue">SW-1#sh sessions</font><br>
Conn Host Address Byte Idle Conn Name<br>
1 10.100.128.9 10.100.128.9 0 10.100.128.9<br>
* 2 10.100.128.8 10.100.128.8 0 10.100.128.8<br>
SW-1#<br>



<h4>Checking Telnet Users</h4>
You can reveal all active consoles and VTY ports in use on your router with the show users command:<br><br>

<font color="blue">SW-1#sh users</font><br>
Line User Host(s) Idle Location<br>
* 0 con 0 10.100.128.9 00:00:01<br>
10.100.128.8 00:01:06<br>


<h4>Closing Telnet Sessions</h4>
You can end Telnet sessions a few different ways. Typing exit or disconnect are probably
the two quickest and easiest.
To end a session from a remote device, use the exit command:<br><br>
<font color="blue">SW-3>exit</font><br>
[Connection to 10.100.128.8 closed by foreign host]<br>
<font color="blue">SW-1#</font><br><br>

To end a session from a local device, use the disconnect command:<br><br>

<font color="blue">SW-1#sh session</font><br>
Conn Host Address Byte Idle Conn Name<br>
*2 10.100.128.9 10.100.128.9 0 10.100.128.9<br><br>

<font color="blue">SW-1#disconnect ?</font><br>
<2-2> The number of an active network connection<br>
qdm Disconnect QDM web-based clients<br>
ssh Disconnect an active SSH connection<br><br>

<font color="blue">SW-1#disconnect 2</font><br>
Closing connection to 10.100.128.9 [confirm][enter]<br>

<p>In this example, I used session number 2 because that was the connection I wanted to
conclude. As demonstrated, you can use the show sessions command to see the connection number.</p>



