PC1 192.168.1.1 /24 192.168.1.254
PC2 192.168.2.1 /24 192.168.2.254


R1(config)#int f0/1
R1(config-if)#no shut
R1(config-if)#ip address 192.168.1.254 255.255.255.0


R4(config)#int f0/1
R4(config-if)#ip address 192.168.2.254 255.255.255.0
R4(config-if)#no shut


R1-R2: 10.0.0.0/30
R1-R3: 10.0.0.4/30

R2-R4: 10.0.0.8/30
R3-R4: 10.0.0.12/30


R1(config-if)#int s0/0/0
R1(config-if)#ip address 10.0.0.1 255.255.255.252
R1(config-if)#no shut

R1(config-if)#int f0/0
R1(config-if)#ip address 10.0.0.5 255.255.255.252
R1(config-if)#no shut

R2(config)#int s0/0/1
R2(config-if)#ip address 10.0.0.2 255.255.255.252
R2(config-if)#no shut

R2(config-if)#int s0/0/0
R2(config-if)#ip address 10.0.0.9 255.255.255.252
R2(config-if)#no shut


R3(config)#int f0/0
R3(config-if)#ip address 10.0.0.6 255.255.255.252
R3(config-if)#no shut

R3(config-if)#int f0/1
R3(config-if)#ip address 10.0.0.13 255.255.255.252
R3(config-if)#no shut


R4(config-if)#int s0/0/0
R4(config-if)#ip address 10.0.0.10 255.255.255.252
R4(config-if)#no shut

R4(config-if)#int f0/0
R4(config-if)#ip address 10.0.0.14 255.255.255.252
R4(config-if)#no shut