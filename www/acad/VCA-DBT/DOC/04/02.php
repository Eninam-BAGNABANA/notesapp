<h3>Storage Types</h3>

<p>In this section, we discuss the types of storage used by the vSphere platform.
The types of storage are the following:</p>

<font color="green">
<ul>
<li>Direct attached storage
<li>Network attached storage
<li>Storage area network
</ul></font>

<h4>Direct attached storage</h4>
<p>Direct attached storage (DAS) is, as the name suggests, storage connected directly to a host computer. </p>

<p>This is most commonly found in the form of hard disk drives (HDDs) plugged directly into a RAID controller on the host system. </p>

<p>Other technologies allow direct connection of storage to a host system, but the principle remains the same. </p>

<p>DAS storage is presented as raw blocks of storage to the hypervisor; this must then be formatted as VMFS to enable VM storage.</p>


<h4>Network attached storage</h4>
<p>Network attached storage (NAS) is a file-level storage device connected to the network. The storage device makes the storage available via ethernet and can connect to many devices at once. NAS storage is common in datacenters that want to employ a “one wire” type of architecture. This can greatly simplify the architecture of a datacenter but can introduce some risk if not architected correctly. Many filesystems are available on NAS storage, with the most common being NFS and CIFS.</p>


<h4>Storage area network</h4>
<p>A storage area network array is a block-based storage device connected to devices via Fibre Channel (FC) or Ethernet. </p>

<p>Fibre Channel uses traditional SCSI-based commands to provide multiple hosts with block access to its storage in the form of logical drives called logical units (LUs). </p>

<p>In SCSI, each LU is assigned a reference number, referred to as a logical unit number (LUN). </p>

<p>It has become common practice for administrators to refer to the drives themselves as “LUNs.” The host systems must then format the logical disks with whatever filesystem they require. A Fibre Channel SAN is an independent network exclusive for block-based storage and thus isolates storage traffic away from other forms of traffic. This might add complexity to the architecture and support of an environment but reduces some risk around shared devices for multiple purposes.</p>
