

<hr>
R1(config)#access-list 1 deny host 192.168.3.4
R1(config)#access-list 1 permit any
R1(config)#int f0/0
R1(config-if)#ip access-group 1 out



R3(config)#access-list 100 deny icmp host 192.168.3.3 192.168.1.0 0.0.0.255
R3(config)#access-list 100 permit ip any any
R3(config)#int f0/0
R3(config-if)#ip access-group 100 in