<h3>Exercise SSH</h3>

<a href ="/courses/ccna/exo/SSH-01/Topo-ssh-01"><button id="morebutton">Télécharger la Topologie</button> </a> <BR><BR>

R1 192.168.1.1<br>
PC1 192.168.1.2<br><br>

Configure SSH Server on R1<br>


Router#conf t<br>
Enter configuration commands, one per line.  End with CNTL/Z.<br>
Router(config)#hostname R1<br>
R1(config)#ip domain-name cisco.com<br><br>
R1(config)#username admin password admin<br><br>
R1(config)#crypto key generate rsa<br>
The name for the keys will be: R1.cisco.com<br>
Choose the size of the key modulus in the range of 360 to 2048 for your<br>
  General Purpose Keys. Choosing a key modulus greater than 512 may take<br>
  a few minutes.<br>

How many bits in the modulus [512]: 1024<br>
% Generating 1024 bit RSA keys, keys will be non-exportable...[OK]<br><br>

R1(config)#ip ssh version 2<br>
*Mar 1 0:8:32.509:  %SSH-5-ENABLED: SSH 1.99 has been enabled<br> 
R1(config)#line vty 0 4<br>
R1(config-line)#transport input ssh<br>
R1(config-line)#login local<br>
R1(config-line)#exit<br>
R1(config)#enable secret cisco<br><br>


PC>ssh -l admin 192.168.1.1<br>
Open<br>
Password: <br><br>



R1>