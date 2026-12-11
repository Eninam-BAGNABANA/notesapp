<h3>EXERCISE-SNMP</h3>

<a href ="/courses/Scripting-for-Network-Management/snmp-cisco-01/topo.rar">Telecharger la topologie </a> <BR>


enable secret lab<BR><BR>


R1(config)#snmp-server community training rw<BR>
%SNMP-5-WARMSTART: SNMP agent on host R1 is undergoing a warm start<BR><BR>

S1(config)#snmp-server community training rw<BR><BR>
ISP(config)#snmp-server community training rw<BR><BR>

Open MIB on PC1<BR>
search Router R1 name and observe other options<BR>
search Switch S1 name and observe other options<BR>
Modify Switch S1 name to MIB-S1 from MIB Browser with set Operation, octetstring of type value and click "go"<br>
Verify name on Switch<br>
Explore ISP Router settings in MIB Browser<br>




PArt II
Topo2

R1(config)#snmp-server community CISCO rw
%SNMP-5-WARMSTART: SNMP agent on host R1 is undergoing a warm start