
<h3>EIGRPv6</h3>

<h4>Configuration Example</h4>
<font color="blue">
Corp(config)#ipv6 unicast-routing<BR>
Corp(config)#ipv6 router eigrp 10<BR><BR>

Corp#config t<BR>
Corp(config)#ipv6 router eigrp 10<BR>
Corp(config-rtr)#no shut<BR>
Corp(config-rtr)#router-id 1.1.1.1<BR>
Corp(config-rtr)#int s0/0/0<BR>
Corp(config-if)#ipv6 eigrp 10<BR>
Corp(config-if)#int s0/0/1<BR>
Corp(config-if)#ipv6 eigrp 10<BR>
Corp(config-if)#int g0/0<BR>
Corp(config-if)#ipv6 eigrp 10<BR>
Corp(config-if)#int g0/1<BR>
Corp(config-if)#ipv6 eigrp 10<BR><br>
</font>

<h4>Commands</h4>
<font color="blue">
LAB-R2#sh ipv6 eigrp interfaces<BR>
LAB-R2#sh ipv6 eigrp neighbors<BR>
LAB-R2#sh ipv6 protocols<BR>
LAB-R2#sh ipv6 eigrp topology<BR>
LAB-R2#sh ipv6 route eigrp<BR>
</font>