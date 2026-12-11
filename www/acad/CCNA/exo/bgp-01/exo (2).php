<h3>Exercise: BGP</h3>

<font color="blue">Configuration on R1</font><br>
R1(config)#router bgp 100<br>
R1(config-router)#neighbor 10.0.0.2 remote-as 200<br>
R1(config-router)#neighbor 10.0.0.5 remote-as 300<br>
R1(config-router)#network 10.0.0.4 mask 255.255.255.252<br>
R1(config-router)#network 10.0.0.0 mask 255.255.255.252<br><br>



<font color="blue">Configuration on R2</font><br>
R2(config)#router bgp 200<br>
R2(config-router)#neighbor 10.0.0.1 remote-as 100<br>
R2(config-router)#network 10.0.0.0 mask 255.255.255.252<br><br>


<font color="blue">Configuration on RA</font><br>
RA(config)#router bgp 300<br>
RA(config-router)#neighbor 10.0.0.6 remote-as 100<br>
RA(config-router)#network 10.0.0.4 mask 255.255.255.252<br>
RA(config-router)#network 192.168.1.0 mask 255.255.255.0<br>
RA(config-router)#network 192.168.2.0 mask 255.255.255.0<br><br>


<font color="blue">Show Settings</font><br>
R2#sh ip route bgp
B    10.0.0.4 [20/0] via 10.0.0.1, 00:24:40



R2#sh ip route bgp
B    10.0.0.4 [20/0] via 10.0.0.1, 00:31:24
B    192.168.1.0/24 [20/0] via 10.0.0.1, 00:31:24
B    192.168.2.0/24 [20/0] via 10.0.0.1, 00:31:24


RA#sh ip bgp
BGP table version is 4, local router ID is 192.168.2.254
Status codes: s suppressed, d damped, h history, * valid, > best, i - internal,
              r RIB-failure, S Stale
Origin codes: i - IGP, e - EGP, ? - incomplete

   Network          Next Hop            Metric LocPrf Weight Path
*> 10.0.0.4/30       0.0.0.0                  0     0 32768 i
*> 192.168.1.0/24    0.0.0.0                  0     0 32768 i
*> 192.168.2.0/24    0.0.0.0                  0     0 32768 i


RA#sh ip bgp neighbors 

R1#sh ip bgp summary