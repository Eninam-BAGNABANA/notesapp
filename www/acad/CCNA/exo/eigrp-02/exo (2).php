<h3>Exercise: EIGRP</h3>

<a href="/courses/ccna/exo/exo-eigrp-02/topo-eigrp-02.rar">Telecharger la Topologie</a><br><br>

<ol>
<li>Configure EIGRP Routing on R1, R2, R3, R4<br><br>

R1(config)#router eigrp 1<br>
R1(config-router)#network 192.168.1.0<br>
R1(config-router)# network 10.0.0.0<br>
R1(config-router)# network 10.0.0.4<br>
R1(config-router)#no auto-summary <br><br>

R2(config)#router eigrp 1<br>
R2(config-router)#network 10.0.0.0<br>
R2(config-router)#network 10.0.0.8<br>
R2(config-router)#no auto-summary <br><br>

R3(config)#router eigrp 1<br>
R3(config-router)#network 10.0.0.4<br>
R3(config-router)#network 10.0.0.12<br>
R3(config-router)#no auto-summary<br><br>


R4(config)#router eigrp 1<br>
R4(config-router)#network 192.168.2.0<br>
R4(config-router)#network 10.0.0.8<br>
R4(config-router)#network 10.0.0.12<br>
R4(config-router)#no auto-summary <br><br>



<li>Display Eigrp Topology on R1<br><br>

<img src="/courses/ccna/exo/exo-eigrp-02/R1-Topology-table.jpg"  height="500" width="900"><br><br>


<li>Calcul Of Metric<br><br>

	M= [(10<sup>7</sup>/100 000)+30 usec] * 256<br><br>

	NB: Delay in ten usec 300 usec = 30 ten of usec<br>



<li>Display Eigrp Topology for 192.168.2.0 on R1<br><br>

<img src="/courses/ccna/exo/exo-eigrp-02/R1-Topology-192.168.2.0.jpg"  height="500" width="900"><br><br>




R1#sh ip route 192.168.2.0<br><br>




R1#sh ip route 192.168.2.0<br><br>
Routing entry for 192.168.2.0/24
Known via "eigrp 1", distance 90, metric 33280, type internal
  Redistributing via eigrp 1
  Last update from 10.0.0.6 on FastEthernet0/0, 01:05:42 ago
  Routing Descriptor Blocks:
  * 10.0.0.6, from 10.0.0.6, 01:05:42 ago, via FastEthernet0/0
      Route metric is 33280, traffic share count is 1
      Total delay is 300 microseconds, minimum bandwidth is 100000 Kbit
      Reliability 255/255, minimum MTU 1500 bytes
      Loading 1/255, Hops 2



 [(10<sup>7</sup>/100 000 kbit)+300 microseconds]*256


</ol>