<h3>Link Layer Discovery Protocol (LLDP)</h3>

<p>The link layer discovery protocol (LLDP) is an open and extendable part of the Internet protocol suite used in IEEE 802 to advertise a device’s identity and abilities, as well as other devices connected within the same network.</p>

<p>LLDP is mainly used in wired Ethernet-connected devices to facilitate management of network resources and simplify networking tasks for administrators in a multi-vendor network. The protocol’s multi-vendor support enables network discovery of devices and management tools like Simple Network Management Protocol (SNMP) in a network made up of devices from different manufacturers. LLDP makes it unnecessary to use a larger number of proprietary protocols to support a multi-vendor network or, on the other hand, limit oneself to the hardware of a single vendor.</p>

<p>On an interval schedule, an LLDP device sends its information in Ethernet frames. A frame starts with the required TLVs of Chassis ID, Port ID, and time-to-live (TTL). The frame contains the device’s destination MAC address as a multicast address that is not forwarded outside a network, assuming 802.1D compliance.</p>

<p>LLDP is also known as <font color="red">Station and Media Access Control Connectivity Discovery</font>, as specified in <font color="blue">
IEEE 802.1AB</font>. Similar proprietary protocols include</p> 

<font color="green">
<ul>
<li>Cisco Discovery Protocol (CDP), 
<li>Extreme Discovery Protocol, 
<li>Foundry Discovery Protocol (FDP), 
<li>Microsoft's Link Layer Topology Discovery 
<li>Nortel Discovery Protocol (AKA SONMP).
</ul></font>


<h4>LLDP Configuration:</h4>

LLDP is disabled globally by default (May vary platform wise), and need to be activated with command lldp run.<br><br>



<font color="blue">(config)# lldp run </font> Enables LLDP globally on device.<br><br>
<font color="blue">(config)# no lldp run</font> Disables LLDP globally on device.<br><br>
<font color="blue">(config-if)# lldp {med-tlv-select tlv | receive | transmit}</font><br>
Enables an LLDP-MED TLV or LLDP packet transmit/receive on an interface. Enabled all default.<br><br>

<font color="blue">(config-if)# no lldp {med-tlv-select tlv | receive | transmit}</font><br>
Disables an LLDP-MED TLV or LLDP packet transmit/receive on an interface.<br><br>

<font color="blue">(config-if)# lldp med-tlv-select <med-tlv-name></font><br>
Enables specific LLDP-MED TLV on an interface<br><br>

 
<font color="blue">(config)# lldp holdtime <seconds></font><br>
Specifies the hold time, device level; range is 0 to 65535 seconds.<br><br>

<font color="blue">(config)# lldp timer <i>Time (seconds)</i></font><br>
Specifies the rate at which LLDP packets are sent; range is 5 to 65535 seconds.<br><br>

<font color="blue">(config)# lldp reinit <seconds></font><br>
Specify the initialization time on any interface; range is 2 to 5 seconds.<br><br>



<h4>LLDP Monitoring and Maintenance Commands</h4>



Command<br>

Description<br>

<font color="blue">clear lldp counters</font><br>
Reset the traffic counters to zero<br><br>

<font color="blue">clear lldp table</font><br>
Delete LLDP information about neighbors.<br><br>

<font color="blue">show lldp</font><br>
LLDP global configuration information<br><br>

<font color="blue">show lldp entry <* | entry-name></font><br>
Information about a specific neighbor. Asterisk (*) to display all neighbors.<br><br>

<font color="blue">show lldp interface [interface-id]</font><br>
Information about interfaces where LLDP is enabled.<br><br>

<font color="blue">show lldp neighbors [interface-id] [detail]</font><br>
Display information about neighbors / specific interface or more detailed information.<br><br>

<font color="blue">show lldp traffic</font><br>
Display LLDP counters, including the number of packets sent and received, number of packets discarded, and number of unrecognized TLVs.<br>