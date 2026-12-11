<h3>Other vSphere Storage Technologies</h3>

<p>VMware has many storage technologies for many different use cases. This creates a large storage ecosystem to ensure VMs get the storage performance and availability required. These technologies range from small business to enterprise-level functionality.</p>

<font color="green">
<ul>
<li>vSphere Storage Appliance (VSA)
<li>Virtual SAN (VSAN)
<li>vSphere Flash Read Cache (vFRC)
<li>Virtual Volumes (VVOL)
</ul></font>


<h4>vSphere Storage Appliance</h4>
<p>VSA is a software-based shared storage solution. An administrator installs an appliance provided by VMware into the vSphere environment. This appliance then aggregates the local disk drives of the servers together into a logical datastore or datastores and replicates data from one host to another. This ensures that in the event of a host failure, the VM data exists on another host. This enables vSphere high availability (HA) to properly bring the machine back online. VSA is limited in the number of hosts it supports—either three or five. This is primarily targeted at small or branch offices. It is useful for when no shared storage devices are available or feasible for the environment.</p>


<h4>Virtual SAN</h4>
<p>A virtual storage area network is an object-based storage solution that aggregates local disks into a policy-driven storage cluster. It is much more robust than the VSA and offers support for up to 32 hosts in a cluster. Multiple types of storage profile can be created to ensure performance that scales with a cluster. Multiple redundancy options and cache percentages can be configured to provide very specific requirements to the storage platform. These profiles are then applied to VMs to ensure they are placed in adequate storage for their requirements.</p>

<p>VSAN uses a combination of SSD and SATA/SAS hard drives to offer high performance as well as capacity. VSAN is compatible with all vSphere features such as vMotion, HA, and DRS. This product enables the functionality of a robust shared storage platform utilizing the local capacity on the compute platform.</p>

<h4>vSphere Flash Read Cache</h4>
<p>vSphere Flash Read Cache (vFRC), formerly known as vFlash, allows a vSphere host to use local SSDs as a high-performance read cache layer. vFRC pools together the configured local SSDs in a cluster into one logical virtual flash resource. It then puts a filesystem called the Virtual Flash File System (VFFS) on to that flash pool. What this accomplishes is offloading read I/O from your storage devices. This enables more storage bandwidth and cycles to process writes and non-cached reads and improves performance.</p>


<h4>Virtual Volumes</h4>
<p>Virtual Volumes (VVOLs) is a technology that extends VM-centric storage to storage devices. Currently, a storage administrator creates a LUN or volume on a storage device and presents it to a host, which then consumes this as a datastore. After the datastore is created, VMs are placed on it. VVOLs changes this to a different process: the virtualization administrator creates a VM, and this sends a command to the storage device to create the VM’s disk file. Included in these commands are requirements for the capacity and performance of the disk. The storage device then creates and places the disk according to the requirements. This greatly simplifies storage management and is another way to ensure that the VMs policies are adhered to.</p>

