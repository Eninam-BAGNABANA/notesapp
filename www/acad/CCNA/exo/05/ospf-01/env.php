PC1 : 192.168.1.1
PC2 : 192.168.1.2
Gateway: 192.168.1.254

PC3: 192.168.2.1

Router(config)#hostname R1
R1(config)#enable secret lab
R1(config)#int f0/0
R1(config-if)#ip address 192.168.1.254 255.255.255.0
R1(config-if)#no shut

R1(config-if)#int s0/0/0
R1(config-if)#ip address 10.0.0.1 255.255.255.252
R1(config-if)#no shut

R1(config-if)#int f0/1
R1(config-if)#ip address 10.0.0.9 255.255.255.252
R1(config-if)#no shut

Router(config)#hostname R2
R2(config)#enable secret lab
R2(config)#int s0/0/0
R2(config-if)#ip address 10.0.0.2 255.255.255.252
R2(config-if)#no shut


R2(config-if)#int s0/0/1
R2(config-if)#ip address 10.0.0.5 255.255.255.252
R2(config-if)#no shut


Router(config)#hostname R3
R3(config)#enable secret lab
R3(config)#int f0/1
R3(config-if)#ip address 10.0.0.10 255.255.255.252
R3(config-if)#no shut


R3(config)#int f0/0
R3(config-if)#ip address 192.168.3.1 255.255.255.0
R3(config-if)#no shut


R3(config-if)#int s0/0/0
R3(config-if)#ip address 10.0.0.13 255.255.255.252
R3(config-if)#no shut



Router(config)#hostname R4
R4(config)#int s0/0/0
R4(config-if)#ip address 10.0.0.6 255.255.255.252
R4(config-if)#no shut


R4(config-if)#int s0/0/1
R4(config-if)#ip address 10.0.0.14 255.255.255.252
R4(config-if)#no shut


R4(config-if)#int f0/0
R4(config-if)#ip address 192.168.2.254 255.255.255.0
R4(config-if)#no shut


R4(config-if)#int f0/1
R4(config-if)#ip address 10.0.0.18 255.255.255.252
R4(config-if)#no shut




Router(config)#hostname R5
R5(config)#enable secret lab
R5(config)#int f0/0
R5(config-if)#ip address 192.168.3.2 255.255.255.0
R5(config-if)#no shut


Router(config)#hostname R6
R6(config)#int f0/0
R6(config-if)#ip address 192.168.3.3 255.255.255.0
R6(config-if)#no shut

R6(config-if)#
%LINK-5-CHANGED: Interface FastEthernet0/0, changed state to up

%LINEPROTO-5-UPDOWN: Line protocol on Interface FastEthernet0/0, changed state to up

R6(config-if)#ip address 192.168.3.3 R6(config-if)#int f0/1
R6(config-if)#ip address 10.0.0.17 255.255.255.252
R6(config-if)#no shut

R6(config-if)#
%LINK-5-CHANGED: Interface FastEthernet0/1, changed state to up

%LINEPROTO-5-UPDOWN: Line protocol on Interface FastEthernet0/1, changed state to up