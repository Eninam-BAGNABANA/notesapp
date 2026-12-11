<h3>SSH Configuration</h3>


<h4>Setting Up Secure Shell (SSH)</h4>

<p>I strongly recommend using Secure Shell (SSH) instead of Telnet because it creates a more secure session. The Telnet application uses an unencrypted data stream, but SSH uses encryption keys to send data so your username and password aren’t sent in the clear, vulnerable to anyone lurking around!
Here are the steps for setting up SSH:</p>

1. Set your hostname:<br>
<font color="blue">Router(config)#hostname Todd</font><br><br>

2. Set the domain name—both the hostname and domain name are required for the encryption keys to be generated:<br>
<font color="blue">Todd(config)#ip domain-name Lammle.com</font><br><br>

3. Set the username to allow SSH client access:<br>
<font color="blue">Todd(config)#username Todd password Lammle</font><br><br>

4. Generate the encryption keys for securing the session:<br>
<font color="blue">Todd(config)#crypto key generate rsa</font><br>
The name for the keys will be: Todd.Lammle.com<br>
Choose the size of the key modulus in the range of 360 to<br>
4096 for your General Purpose Keys. Choosing a key modulus<br>
Greater than 512 may take a few minutes.<br>
How many bits in the modulus [512]: 1024<br>
% Generating 1024 bit RSA keys, keys will be non-exportable...<br>
[OK] (elapsed time was 6 seconds)<br>
Todd(config)#<br>
1d14h: %SSH-5-ENABLED: SSH 1.99 has been enabled*June 24<br>
19:25:30.035: %SSH-5-ENABLED: SSH 1.99 has been enabled<br><br>

5. Enable SSH version 2 on the router—not mandatory, but strongly suggested:<br>
<font color="blue">Todd(config)#ip ssh version 2</font><br><br>

6. Connect to the VTY lines of the switch:<br>
<font color="blue">Todd(config)#line vty 0 15</font><br><br>

7. Configure your access protocols:<br>
<font color="blue">Todd(config-line)#transport input ssh</font><br><br>




<h4>Remote using ssh client</h4>


<font color="blue">ssh -l username IP</font> (on packet tracer)<br>
Example<br>
<font color="blue">ssh –l  user1 192.168.1.1</font><br>



<h4>Other Configurations</h4>

<font color="blue">LAB-R2(config)# ip ssh ?</font><br>
<font color="blue">LAB-R2(config)# ip ssh   authentication-retries <i>number</i></font>  Specify number of authentication retries<br>
<font color="blue">LAB-R2(config)# ip ssh   time-out <i>n seconds</i></font>               Specify SSH time-out interval<br>
<font color="blue">LAB-R2(config)# ip ssh  version <i>version</i></font>                Specify protocol version to be supported<br>


<h4>Display Settings</h4>
show ip ssh

