<h3>Remote Access</h3>

<h4>Configure telnet server with local users database</h4>
<font color="blue">aaa authentication telnet console local<br>
telnet client_netIP  mask interface name<br></font>
Example<br>
<font color="blue">ASA-FIREWALL(config)#aaa authentication telnet console local<br>
ASA-FIREWALL(config)#telnet 192.168.1.0 255.255.255.0 inside<br><br></font>

<h4>Configure SSH server with local users database</h4>
<font color="blue">crypto key generate rsa modulus 1024<br>
aaa authentication ssh console local<br>
ssh client_netIP  mask interface name<br>
ssh timeout 5<br><br></font>