<h3>Multiprotocol Label Switching (MPLS)</h3>

<p>Multiprotocol Label Switching, or MPLS, is a networking technology that routes traffic using the shortest path based on "labels", rather than network addresses, to handle forwarding over private wide area networks.</p>


<p>Dans les les réseaux informatiques et des télécommunications. Le MultiProtocol Label Switching (MPLS) est un mécanisme de transport de données basé sur la commutation de labels (des «étiquettes»), qui sont insérés à l'entrée du réseau MPLS MPLS et retirés à sa sortie.</p>


<p>À l'origine, cette insertion s'opère entre la couche de liaison de données (niveau 2) et la couche réseau (niveau 3) afin de transporter des protocoles comme IP .C'est pourquoi MPLS est qualifié de protocole de couche «2,5» ou «2/3».</p>

<p>Ce protocole a évolué pour fournir un service unifié de transport de données données pour les lesclients clients clients clientsen utilisant une technique de commutation de paquets .MPLS peut peut être être utilisé pour transporter pratiquement tout type de trafic, par exemple la voix ou des paquets IPv4, IPv6 et même des trames Ethernet ou ATM. Ainsi,  MPLS permet d'acheminer sur une unique infrastructure différents types de trafic tout en les isolant.</p>

<img src="/DATA/NETWORK/FUND/WAN/MPLS-Arch.png"><br><br>


<p>MPLS VPN is a family of methods for using Multiprotocol Label Switching (MPLS) to create virtual private networks (VPNs). MPLS VPN is a flexible method to transport and route several types of network traffic using an MPLS backbone.</p>

There are three types of MPLS VPNs deployed in networks today: <br><br>

1. Point-to-point (Pseudowire) <br>
2. Layer 2 (VPLS) <br>
3. Layer 3 (VPRN)<br><br>


<h4>Point-to-point (pseudowire)</h4>
Point-to-point MPLS VPNs employ VLL (virtual leased lines) for providing Layer 2 point-to-point connectivity between two sites. Ethernet, TDM, and ATM frames can be encapsulated within these VLLs.

Some examples of how point-to-point VPNs might be used by utilities include:<br>

encapsulating TDM T1 circuits attached to Remote Terminal Units<br>
forwarding non-routed DNP3 traffic across the backbone network to the SCADA master controller.<br>


<h4>Layer 2 VPN (VPLS)</h4>

Logical View of a Layer 2 MPLS VPN.
Layer 2 MPLS VPNs, or VPLS (virtual private LAN service), offers a “switch in the cloud” style service. VPLS provides the ability to span VLANs between sites. L2 VPNs are typically used to route voice, video, and AMI traffic between substation and data center locations.


<h4>Layer 3 VPN (VPRN)</h4>

Logical View of a Layer 3 MPLS VPN.
Layer 3, or VPRN (virtual private routed network), utilizes layer 3 VRF (VPN/virtual routing and forwarding) to segment routing tables for each customer utilizing the service. The customer peers with the service provider router and the two exchange routes, which are placed into a routing table specific to the customer. Multiprotocol BGP (MP-BGP) is required in the cloud to utilize the service, which increases complexity of design and implementation. L3 VPNs are typically not deployed on utility networks due to their complexity; however, a L3 VPN could be used to route traffic between corporate or datacenter locations.