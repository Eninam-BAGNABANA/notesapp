<h3>OSPFv3</h3>

<h4>Configuration Example</h4>
Router(config)#ipv6 router ospf 10<BR>
Router(config-rtr)#router-id 1.1.1.1<BR>
Router(config-if)#ipv6 ospf 10 area 0.0.0.0<BR>
I configured the area as 0.0.0.0, which is the same thing as just typing area 0<BR><BR>

Corp#config t<BR>
Corp(config)#int g0/0<BR>
Corp(config-if)#ipv6 ospf 1 area 0<BR>
Corp(config-if)#int g0/1<BR>
Corp(config-if)#ipv6 ospf 1 area 0<BR>
Corp(config-if)#int s0/0/0<BR>
Corp(config-if)#ipv6 ospf 1 area 0<BR>
Corp(config-if)#int s0/0/1<BR>
Corp(config-if)#ipv6 ospf 1 area 0<BR><BR>

<h4>Displaying</h4>
Corp#sh ipv6 route ospf<BR>
Corp#sh ipv6 protocols<BR>
Corp#sh ipv6 ospf int g0/0<BR>
Corp#sh ipv6 ospf neighbor<BR>
Corp#sh ipv6 ospf<BR>
