R1 192.168.1.1/24
SERVER 192.168.1.70/24

Configure Server to DNS Server
Add R1 and Server Entries


R1(config)#ip name-server 192.168.1.70

R1#ping facebook
Translating "facebook"...domain server (192.168.1.70)
% Unrecognized host or address or protocol not running.

R1(config)#ip host facebook 192.168.1.70

R1#ping facebook

Type escape sequence to abort.
Sending 5, 100-byte ICMP Echos to 192.168.1.70, timeout is 2 seconds:
!!!!!
Success rate is 100 percent (5/5), round-trip min/avg/max = 0/0/1 ms