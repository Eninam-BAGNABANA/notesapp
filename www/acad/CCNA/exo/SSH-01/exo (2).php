<h3>Exrecise SSH</h3>
R1 192.168.1.1
PC1 192.168.1.2

Configure SSH Server on R1


Router#conf t
Enter configuration commands, one per line.  End with CNTL/Z.
Router(config)#hostname R1
R1(config)#ip domain-name cisco.com
R1(config)#username admin password admin
R1(config)#crypto key generate rsa
The name for the keys will be: R1.cisco.com
Choose the size of the key modulus in the range of 360 to 2048 for your
  General Purpose Keys. Choosing a key modulus greater than 512 may take
  a few minutes.

How many bits in the modulus [512]: 1024
% Generating 1024 bit RSA keys, keys will be non-exportable...[OK]

R1(config)#ip ssh version 2
*Mar 1 0:8:32.509:  %SSH-5-ENABLED: SSH 1.99 has been enabled 
R1(config)#line vty 0 4
R1(config-line)#transport input ssh
R1(config-line)#login local
R1(config-line)#exit
R1(config)#enable secret cisco


PC>ssh -l admin 192.168.1.1
Open
Password: 



R1>