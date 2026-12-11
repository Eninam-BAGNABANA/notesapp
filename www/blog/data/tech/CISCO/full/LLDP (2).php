link layer discovery protocol (LLDP)

The link layer discovery protocol (LLDP) is an open and extendable part of the Internet protocol suite used in IEEE 802 to advertise a device’s identity and abilities, as well as other devices connected within the same network.

LLDP is mainly used in wired Ethernet-connected devices to facilitate management of network resources and simplify networking tasks for administrators in a multi-vendor network. The protocol’s multi-vendor support enables network discovery of devices and management tools like Simple Network Management Protocol (SNMP) in a network made up of devices from different manufacturers. LLDP makes it unnecessary to use a larger number of proprietary protocols to support a multi-vendor network or, on the other hand, limit oneself to the hardware of a single vendor.

On an interval schedule, an LLDP device sends its information in Ethernet frames. A frame starts with the required TLVs of Chassis ID, Port ID, and time-to-live (TTL). The frame contains the device’s destination MAC address as a multicast address that is not forwarded outside a network, assuming 802.1D compliance.

LLDP is also known as Station and Media Access Control Connectivity Discovery, as specified in IEEE 802.1AB. Similar proprietary protocols include Cisco Discovery Protocol (CDP), Extreme Discovery Protocol, Foundry Discovery Protocol (FDP), Microsoft's Link Layer Topology Discovery and Nortel Discovery Protocol (AKA SONMP).


LLDP Configuration:

LLDP is disabled globally by default (May vary platform wise), and need to be activated with command lldp run.



(config)# lldp run  Enables LLDP globally on device.
(config)# no lldp run Disables LLDP globally on device.

(config-if)# lldp {med-tlv-select tlv | receive | transmit}

Enables an LLDP-MED TLV or LLDP packet transmit/receive on an interface. Enabled all default.

(config-if)# no lldp {med-tlv-select tlv | receive | transmit}

Disables an LLDP-MED TLV or LLDP packet transmit/receive on an interface.

(config-if)# lldp med-tlv-select <med-tlv-name>

Enables specific LLDP-MED TLV on an interface

 

(config)# lldp holdtime <seconds>

Specifies the hold time, device level; range is 0 to 65535 seconds.

(config)# lldp timer <seconds>

Specifies the rate at which LLDP packets are sent; range is 5 to 65535 seconds.

(config)# lldp reinit <seconds>

Specify the initialization time on any interface; range is 2 to 5 seconds.







LLDP Monitoring and Maintenance Commands



Command

Description

clear lldp counters

Reset the traffic counters to zero

clear lldp table

Delete LLDP information about neighbors.

show lldp

LLDP global configuration information

show lldp entry <* | entry-name>

Information about a specific neighbor. Asterisk (*) to display all neighbors.

show lldp interface [interface-id]

Information about interfaces where LLDP is enabled.

show lldp neighbors [interface-id] [detail]

Display information about neighbors / specific interface or more detailed information.

show lldp traffic

Display LLDP counters, including the number of packets sent and received, number of packets discarded, and number of unrecognized TLVs.