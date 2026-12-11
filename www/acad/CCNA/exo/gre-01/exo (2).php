R1(config)#int s0/0/0
R1(config-if)#ip address 41.0.0.1 255.255.255.0
R1(config-if)#no shut

R1(config)#int f0/0
R1(config-if)#ip address 192.168.1.254 255.255.255.0
R1(config-if)#no shut


R2(config)#int s0/0/0
R2(config-if)#ip address 41.0.0.2 255.255.255.252
R2(config-if)#no shut

R2(config)#int f0/0
R2(config-if)#ip address 192.168.2.254 255.255.255.0
R2(config-if)#no shut




R1(config)#int tunnel 0
R1(config-if)#tunnel mode gre ip
R1(config-if)#ip address 10.0.0.1 255.255.255.252
R1(config-if)#tunnel source s0/0/0
R1(config-if)#tunnel destination 41.0.0.2



R2(config)#int tunnel 0
R2(config-if)#tunnel mode gre ip
R2(config-if)#ip address 10.0.0.2 255.255.255.252
R2(config-if)#tunnel source s0/0/0
R2(config-if)#tunnel destination 41.0.0.1


R1(config)#ip route 192.168.2.0 255.255.255.0 10.0.0.2
R2(config)#ip route 192.168.1.0 255.255.255.0 10.0.0.1

<hr>
TOPO 2
R2(config)#int s0/0/0
R2(config-if)#no ip address
R2(config-if)#ip address 41.0.0.6 255.255.255.252

R1(config)#int tunnel 0
R1(config-if)#tunnel destination 41.0.0.6


ISP(config-if)#ip route 192.168.1.0 255.255.255.0 s0/0/0
ISP(config)#ip route 192.168.2.0 255.255.255.0 s0/0/1

ISP(config)#int s0/0/0
ISP(config-if)#no shut

ISP(config-if)#
%LINK-5-CHANGED: Interface Serial0/0/0, changed state to up

ISP(config-if)#ip adddress 4
%LINEPROTO-5-UPDOWN: Line protocol on Interface Serial0/0/0, changed state to up
                     ^
% Invalid input detected at '^' marker.
	
ISP(config-if)#ip address 41.0.0.2 255.255.255.252
ISP(config-if)#int s0/0/1
ISP(config-if)#ip address 41.0.0.5 255.255.255.252
ISP(config-if)#no shut


PC3 tracerting PC3
le tracert indique que l'on traverse juste 2 routeurs au lieu de 3

PC>tracert 192.168.2.3

Tracing route to 192.168.2.3 over a maximum of 30 hops: 

  1   0 ms      0 ms      0 ms      192.168.1.254
  2   2 ms      2 ms      2 ms      10.0.0.2
  3   3 ms      3 ms      12 ms     192.168.2.3