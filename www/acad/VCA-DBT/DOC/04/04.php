<h3>Filesystem Types</h3>

<p>A filesystem is the manner in which a host creates a layout on which to store data. Two primary types of filesystem are available to vSphere: <font color="red">VMFS</font> and <font color="red">NFS</font>. </p>

<p>VMware created VMFS for the sole use of vSphere, beginning with ESX, to store VMs. NFS is a distributed filesystem protocol in use by many types of operating systems and hypervisors. There are advantages and design considerations to each.</p>


<h4>NFS</h4>
<p>NFS is a distributed filesystem protocol created and maintained on the network attached storage device itself. The hypervisor does not control the filesystem of the storage, nor does it need to. The storage device manages the filesystem and the placement of data on it.</p>

<p>NFS provides many advantages in virtual datacenter design, such as the ability to mount the filesystem on multiple operating system (OS) types concurrently. This can aide in certain tasks such as backup and recovery. NFS has historically provided larger datastores and more data visibility compared to older versions of VMFS. VMFS has significantly closed that gap as of VMFS-5.</p>


<h4>VMFS</h4>
<p>Virtual Machine Filesystem (VMFS) was created by VMware to efficiently store and access VMs. VMFS is written on block-based directly attached or shared storage devices. VMFS is VMware’s cluster filesystem that allows multiple hosts to access the same filesystem at the same time. It enables vSphere hosts to write and read from the datastore simultaneously by using an advanced file-locking mechanism.</p>

<p>VMFS has undergone several version revisions, each with new functionality. Currently, VMFS is at version 5; today’s vSphere platform supports VMFS-3 and VMFS-5. VMFS-3 should be used for compatibility only with ESXi hosts under version 5.0. VMFS-5 allows for a unified 1MB block size as well as a 64TB maximum datastore size.</p>