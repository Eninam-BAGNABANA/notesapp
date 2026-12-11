<h3>VMware Virtual Switches</h3>

<p>In this section, we discuss the various types of virtual switches available with the vSphere platform.
The types of virtual switches are the following:</p>

<font color="green">
<ul>
<li>vSphere Standard Switch (VSS)
<li>Distributed virtual switch
<li>Third-party switches
</ul></font>

Each switch type has differing feature sets and use cases, as well as different cost and skills required to administer.

<h4>vSphere Standard Switch (VSS)</h4>
<p>The virtual standard switch (VSS) is a virtual switch located on each ESXi host. This virtual switch uses the physical network cards in the host server as uplinks to the physical network infrastructure. Internally, VMs connect to virtual ports using the VM’s virtual network card. This is similar to the physical world, except the wires and switch are created entirely in software.</p> 


<h4>Distributed virtual switch</h4>

<p>Distributed virtual switches (DVSes) are virtual switches similar in concept to a virtual standard switch, but they offer much greater functionality. In the same manner as a VSS, a DVS uses the physical uplinks of a vSphere host to uplink to the network.</p> 

<p>The core difference between a VSS and a DVS is where the switch is created and its configuration stored. A DVS is created and managed by vCenter Server. vCenter then sends the configuration to each host that has been added to the DVS. All changes to the DVS are done through vCenter—not individual hosts. </p>

<p>This greatly reduces the management complexity and reduces the risk of host networking configuration not matching across a number of hosts.</p>

<p>As well as being centrally managed, many other features are offered in the DVS that are absent in a VSS. A DVS offers Network Input Output control (NIOC), support for LACP, backup and restore functions, NetFlow support, private VLANs (PVLAN), and Link Layer Detection Protocol (LLDP). These features extend many commonly used enterprise network principles in to the virtual world.</p> 

<h4>Third-party switches</h4>

<p>VMware offers extensibility to partners to create their own virtual switches to be used with VMware. To date, only two partners have created custom virtual switches: Cisco and IBM. Cisco created the Nexus 1000v, which replaces a VMware DVS switch.</p> 

<p>The 1000v is managed in the same manner as all other Nexus network devices. It gives network administrators in a Cisco environment end-to-end visibility to the network stack. However, the Cisco 1000v is not a common addition in vSphere environments because it adds complexity to the vSphere environment and requires a network administrator to manage it. Less common is the IBM 5000V virtual switch, which offers the same common management plane as the Cisco 1000V but for IBM environments.</p>

<p>All third-party switches replace a distributed virtual switch, not a vSphere standard switch, thus requiring higher license requirements plus the additional cost charged by the third party.</p>


