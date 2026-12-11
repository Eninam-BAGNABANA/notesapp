<h3>vSphere Networking Components</h3>

<p>Virtual networking has many components and configurations required to connect VMs to the network. Components and configurations depend on the types of virtual switches and the physical network topology in use. </p>

<font color="green">
<ul>
<li>Portgroup
<li>VMKernel Network Adapter
<li>Network Input/Output Control
<li>Quality of Service
<li>NetFlow
</ul></font>

<h4>Portgroup</h4>

<p>A portgroup is a construct created on the virtual switch that determines the network connectivity for the attached VM. These portgroups are created per virtual switch in the environment. A portgroup is a profile defining how a VM connects to the network. These portgroups are then assigned to the VM’s virtual network card that connects the VM to the network. The portgroup information, including case-sensitive name, must be identical across all hosts on which the VM might exist. <font color="blue">If a portgroup name is different across hosts, VMs will be unable to live migrate between hosts.</font> In large environments, the management of individual VSSes can be quite cumbersome. This is due to the fact that each portgroup must be created on each individual vSwitch on each host in the environment. Distributed virtual switches ease this administrative pain because the information is stored and configured via vCenter server and then pushed to all hosts connected to the DVS.</p>


<p>Portgroups contain information such as the name of the portgroup and VLAN information. These options differ depending on the switch type on which they are created, with the DVS having enhanced options. </p>


<h4>VMKernel Network Adapter</h4>
<p>A VMKernel network adapter (vmk) is a special network interface for use by the hypervisor itself. These vmk adapters are configured in a similar manner to a portgroup. They are created on a virtual switch in the environment with physical uplinks to the network. These vmk adapters cannot be assigned to VMs because they are for hypervisor use only. They have many of the same options as a portgroup and are configured similarly, with a few specific options particular to them.</p>


<h4>Network Input/Output Control</h4>
<p>Network Input/Output Control is a feature set that allows the prioritization and modification of VM networking. NIOC can be used to prioritize network traffic for certain VMs over others. It can also be used to limit the amount of bandwidth a particular group of VMs has access to. NIOC uses network profiles assigned to VM portgroups for its functionality. It is similar to the way resource pools for compute function. Share values are used to calculate which VM has priority over which. vSphere will detect the network traffic type and apply the appropriate NIOC profile by default when NIOC is enabled. By default, the following profiles and priorities are created:</p>


<font color="green">
<ul>
<li>NFS Traffic/Normal
<li>Management Traffic/Normal
<li>vMotion Traffic/Normal
<li>Virtual SAN Traffic/Normal
<li>vSphere Replication (VR) Traffic/Normal
<li>iSCSI Traffic/Normal
<li>Virtual Machine Traffic/High
<li>Fault Tolerance (FT) Traffic/Normal
</ul></font>


<h4>Quality of Service</h4>
<p>Quality of service is a way of prioritizing network traffic for a network environment. Whereas NIOC can control traffic only when it enters and leaves the vSphere environment, QoS tags can function throughout an entire network environment as long as it is configured end-to-end on all devices in the network. The QoS value is configured on the same network profile NIOC uses but is not honored by vSphere. vSphere uses the network share value and merely passes the tag along with the traffic to the upstream infrastructure. QoS coupled with NIOC enables end-to-end prioritization of network traffic throughout the datacenter.</p>

<h4>NetFlow</h4>
<p>NetFlow is an industry-standard feature that provides the ability to collect network traffic that ingresses or egresses a network interface. Network flow information can be sent from a DVS to a designated collector in the environment. This collector can then view valuable network information, such as the source and destination of traffic, and determine potential network bottlenecks and which protocols are in use. This information is invaluable in network troubleshooting.</p>

