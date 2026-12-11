<h3>Port Aggregation Protocol (PAgP)</h3>

<p>PAgP est un protocole propriétaire Cisco, de ce fait disponible sur les commutateurs Cisco ainsi que sur les équipements disposant de la licence adéquate. Son utilisation permet de faciliter et d'automatiser la configuration des agrégats de liens (EtherChannel chez Cisco) en échangeant les informations nécessaires entre les ports Ethernet, à la manière de LACP.</p>
Un équipement configuré pour utiliser PAgP peut fonctionner en trois modes :<br><br>

•	<font color="blue">auto</font> : négociation passive avec le second équipement<br>
•	<font color="blue">desirable</font> : négociation active avec le second équipement<br>
•	<font color="blue">on</font> : aucun protocole n'est utilisé, on suppose que le second équipement est configuré pour utiliser l'agrégation de liens.<br>


<h4>Configuration</h4>
	
<p>EtherChannel is a port link aggregation technology developed by Cisco, which provides fault-tolerant high-speed links between Switches, Routers, and Servers. EtherChannel technology allows multiple physical Ethernet links (Fast EtherNet or Gigabit Ethernet) to combine into one logical channel.</p>

<p>There are two protocols used for negotiating EtherChannel and Link Aggregation. We can configure EtherChannel in three ways in Cisco Switches.</p>


<font color="green">
1.	Port Aggregation Protocol (PAgP) - Cisco Proprietary protocol<br>
2.	IEEE Link Aggregation Control Protocol (LACP) - Industry Standard<br>
3.	Manual Etherchannel Configuration - Without using any negotiation protocol listed above<br>
</font>

<p>Port Aggregation Protocol (PAgP) is a Cisco proprietary protocol. Therefore Port Aggregation Protocol (PAgP) can be used to negotiate EtherChannels only between Cisco switches.</p>
 
<p>Follow these steps to configure EtherChannel using Port Aggregation Protocol (PAgP) in Cisco Switches. The ports which are going to be in EtherChannel must be in the shutdown state while configuring the EtherChannel to prevent loops and other related problems.</p>

<hr>
Switch SW1<br><br>
<font color="blue">
SW1(config)#interface range gigabitEthernet 0/1 - 2<br>
SW1(config-if-range)#channel-group 1 mode desirable<br>
SW1(config-if-range)#channel-protocol pagp <br>
</font>
<hr>
Switch SW2<br><br>
<font color="blue">
SW2(config)#interface range gigabitEthernet 0/1 - 2<br>
SW2(config-if-range)#channel-group 1 mode desirable<br>
SW2(config-if-range)#channel-protocol pagp<br>
</font>
<hr>
SW2#
<font color="blue">SW1(config-if-range)#channel-group 1 mode desirable</font> specifies the EtherChannel Group Number as 1 and the Port Aggregation Protocol (PAgP) Channel mode as Desirable<br><br>

Run "show ip interface brief" from Global Configuration mode to find the new EtherChannel virtual interface, Port-channel 1 as shown below.<br><br>


SW2#show ip interface brief <br>
Interface              IP-Address      OK? Method Status                Protocol<br>
 
<output_omitted>
GigabitEthernet0/1     unassigned      YES unset  up                    up<br>
GigabitEthernet0/2     unassigned      YES unset  up                    up<br>
Vlan1                  unassigned      YES unset  administratively down down<br>
Port-channel 1         unassigned      YES unset  up                    up<br>

SW2#



<hr><hr>           

SW2#sh etherchannel <br><br>

SW2#sh etherchannel summary <br>

