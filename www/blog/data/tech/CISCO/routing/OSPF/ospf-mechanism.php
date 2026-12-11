
<h3>OSPF Operation</h3>
Fully equipped with your newly acquired knowledge of the terms and technologies we just
covered, it’s now time to delve into how OSPF discovers, propagates, and ultimately chooses
routes. Once you know how OSPF achieves these tasks, you’ll understand how OSPF operates
internally really well.
OSPF operation is basically divided into these three categories:
<font color="green">
<ol>
<li>Neighbor and adjacency initialization
<li>LSA flooding
<li>SPF tree calculation
</ol>
</font>

Mechanism<BR>
<p>Lorsque OSPF est actif sur une interface il envoie un message « hello » à ses voisins (découverte de voisins) puis communiqué à ses voisins les réseaux qu’il connait</p>

<h4>Neighbor and adjacency initialization</h4>
<p>The beginning neighbor/adjacency formation stage is a very big part of OSPF operation.
When OSPF is initialized on a router, the router allocates memory for it, as well as for the
maintenance of both neighbor and topology tables. Once the router determines which
interfaces have been configured for OSPF, it will then check to see if they’re active and begin
sending Hello packets</p>

<p>The Hello protocol is used to discover neighbors, establish adjacencies, and maintain
relationships with other OSPF routers. Hello packets are periodically sent out of each enabled
OSPF interface and in environments that support multicast.</p>

<p>The address used for this is 224.0.0.5, and the frequency with which Hello packets are sent
out depends upon the network type and topology. <br><br>

- Broadcast and point-to-point networks send Hellos <font color="blue">every 10 seconds</font>, <br><br>

- whereas non-broadcast and point-to-multipoint networks send them <font color="blue">every 30 seconds</font>.</p>


<h4>LSA Flooding</h4>
<p>LSA flooding is the method OSPF uses to share routing information. Via Link State Updates
(LSU’s) packets, LSA information containing link-state data is shared with all OSPF routers
within an area. The network topology is created from the LSA updates, and flooding is used so
that all OSPF routers have the same topology map to make SPF calculations with.</p>


<p>Efficient flooding is achieved through the use of a reserved multicast address: 224.0.0.5
(AllSPFRouters). LSA updates, which indicate that something in the topology has changed,
are handled a bit differently. The network type determines the multicast address used for
sending updates. Table 18.2 contains the multicast addresses associated with LSA flooding.
Point-to-multipoint networks use the adjacent router’s unicast IP address.</p>

LSA update multicast addresses<BR><BR>
<table>
<tr><td>Network Type</td>          <td>Multicast Address</td>    <td>Description</td></tr>
<tr><td>Point-to-point</td>        <td>224.0.0.5</td>            <td>All SPF Routers</td></tr>
<tr><td>Broadcast</td>             <td>224.0.0.6 </td>           <td>All D Routers</td></tr>
<tr><td>Point-to-multipoint</td>   <td>NA </td>                  <td>NA</td></tr>
</table><BR><BR>


<h4>Shortest Path First (SPF) Tree Calculation</h4>
<p>Within an area, each router calculates the best/shortest path to every network in that same
area. This calculation is based upon the information collected in the topology database and an
algorithm called shortest path first (SPF). Picture each router in an area constructing a tree—
much like a family tree—where the router is the root and all other networks are arranged
along the branches and leaves. This is the shortest-path tree used by the router to insert OSPF routes into the routing table.</p>

<p>It’s important to understand that this tree contains only networks that exist in the same area
as the router itself does. If a router has interfaces in multiple areas, then separate trees will
be constructed for each area. One of the key criteria considered during the route selection
process of the SPF algorithm is the metric or cost of each potential path to a network. But this
SPF calculation doesn’t apply to routes from other areas.</p>


<h4>les intervalles Hello et Dead</h4>

<p>Les paquets OSPFv2 Hello sont transmis à l'adresse de multidiffusion 224.0.0.5 (tous les routeurs OSPF) <font color="blue">toutes les 10 secondes</font>. Il s'agit de la valeur du minuteur par défaut sur les réseaux à accès multiple et point à point.</p>

<p>Remarque: Les paquets Hello ne sont pas envoyés sur les interfaces définies sur passive par la commande passive-interface .</p>

<p><font color="red">L'intervalle Dead</font> est la période pendant laquelle le routeur attend de recevoir un paquet Hello avant de déclarer le voisin en panne. Si l'intervalle Dead expire avant que les routeurs ne reçoivent un paquet Hello, le protocole OSPF supprime le voisin de sa LSDB. Le routeur diffuse vers la LSDB les informations concernant le voisin hors service vers toutes les interfaces compatibles OSPF. Cisco utilise par défaut le quadruple de l'intervalle Hello. Ce délai est de <font color="blue">40 secondes</font> sur les réseaux multi-accès et point à point.</p>

<p>Les intervalles Hello et Dead OSPF sont configurables par interface. 
Si les intervalles OSPF ne correspondent pas, la contiguïté de voisinage ne peut pas s'établir. </p>

<p>Pour vérifier les intervalles de l'interface OSPFv2 qui ont été configurés, utilisez la commande show ip ospf interface . Les intervalles Hello et Dead 0/0/0 Gigabit Ethernet sont réglés par défaut à 10 secondes et 40 secondes respectivement.</p>

<p>Utilisez la commande show ip ospf neighbor pour voir le délai Dead amorce un compte à rebours de 40 secondes. Par défaut, cette valeur est réactualisée toutes les 10 secondes lorsque R1 reçoit un Hello de son voisin.</p>

<img src="/DATA/NETWORK/CISCO/Routing/OSPF/Hello-01.png">