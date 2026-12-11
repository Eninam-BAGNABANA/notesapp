<h3>Exercise 1 : STP</h3>

<a href="/courses/ccna/exo/stp-01/STP-Topo.rar">Topologie</a>


<h4>Part I</h4>
<h4>Part II</h4>
<h4>Part III</h4>

SW1#sh spanning-tree vlan 1

Priority    32769  (priority 32768 sys-id-ext 1)
             Address     00E0.B078.3731

SW2#sh spanning-tree vlan 1
Priority    32769  (priority 32768 sys-id-ext 1)
             Address     000C.856B.0213

SW3#sh spanning-tree vlan 1
Priority    32769  (priority 32768 sys-id-ext 1)
             Address     0060.3E08.3E2B


SW4#sh spanning-tree vlan 1

Priority    32769  (priority 32768 sys-id-ext 1)
             Address     0003.E4E5.7D9A


SW5#sh spanning-tree vlan 1
Priority    32769  (priority 32768 sys-id-ext 1)
             Address     0060.7079.5822

SW6#sh spanning-tree vlan 1
Priority    32769  (priority 32768 sys-id-ext 1)
             Address     0010.11DE.40B1



SW1: 00E0.B078.3731<br>
SW2: 000C.856B.0213<br>
SW3: 0060.3E08.3E2B<br>
SW4: 0003.E4E5.7D9A<br>
SW5: 0060.7079.5822<br>
SW6: 0010.11DE.40B1<br><br>

<font color="blue">1. Root Bridge</font><br>
SW4: MAC le plus bas SW4 Root Bridge<br><br>

<font color="blue">2. Root Ports</font><br>
SW1: Root Port: F0/1<br>
SW2: Root Port: F0/2<br>
SW3: Root Port: F0/2<br>
SW5: Gi0/1<br>
SW6: Gi0/1<br><br>


<font color="blue">3. Designed Ports</font><br>

SW4-SW2: SW4 Fa0/1 <br>
SW4-SW5: SW4 G0/1<br>
SW4-SW6: SW4 G0/2<br>

SW2-SW1: SW2 Fa0/1<br>
SW1-SW3: SW3 Fa0/1<br>
SW3-SW6: SW6 Fa0/1<br>
SW5-SW6: SW6 Fa0/2<br><br>


<font color="blue">4. Blocage des ports non-root et non-designed</font><br>


<hr>

SW5(config)#spanning-tree vlan 1 priority ?
  <0-61440>  bridge priority in increments of 4096


SW5(config)#spanning-tree vlan 1 priority 23
% Bridge Priority must be in increments of 4096.
% Allowed values are:
  0     4096  8192  12288 16384 20480 24576 28672
  32768 36864 40960 45056 49152 53248 57344 61440


SW5(config)#spanning-tree vlan 1 priority 0

SW5#sh spanning-tree vlan 1
VLAN0001
  Spanning tree enabled protocol ieee
  Root ID    Priority    1
             Address     0060.7079.5822
             This bridge is the root
             Hello Time  2 sec  Max Age 20 sec  Forward Delay 15 sec

  Bridge ID  Priority    1  (priority 0 sys-id-ext 1)
             Address     0060.7079.5822
             Hello Time  2 sec  Max Age 20 sec  Forward Delay 15 sec
             Aging Time  20

Interface        Role Sts Cost      Prio.Nbr Type
---------------- ---- --- --------- -------- --------------------------------
Fa0/1            Desg FWD 19        128.1    P2p
Gi0/1            Desg FWD 4         128.25   P2p


Observer la modification sur la topologie

Ajouter un cable entre SW1 et SW5 sur les interfaces Fa0/3

Observer la topologie


