<h3>Disaster Recovery</h3>

<p>Disasters occur and take many forms—a datacenter fire, data corruption, or even administrator error. Ensuring the integrity and availability of VM data is of paramount importance in a datacenter. Without the data, there are no applications or services. VMware uses various technologies to prevent data loss and minimize the impact of a disaster.</p>

<font color="green">
<ul>
<li>vSphere Data Protection
<li>vSphere Replication
</ul></font>

<h4>vSphere Data Protection</h4>
<p>vSphere Data Protection (VDP) creates image-level backups of VMs within your environment. It essentially captures the entire VM entity and stores it in a specified location. It accomplishes this by first taking a snapshot of a VM. A snapshot creates a point-in-time capture of a VM. Essentially, the snapshot process stops the writing of data to the VMDK file and instead writes all changes to a -delta file. </p>

<p>This enables VDP to make a clean copy of all the VM data. Snapshots themselves are not meant as a backup mechanism. When a snapshot is removed, the hypervisor writes all the data from the -delta file back into the VMDK and removes the -delta. The VDP uses an appliance to offload the backup processing away from the VM. The appliance also de-duplicates the data before storing it. De-duplication is a process that replaces identical pieces of data with a pointer file that can save significant storage space. vSphere Data Protection also uses a technology called Changed Block Tracking (CBT). This increases the efficiencies of backups by copying only the blocks that have changed since the last backup. CBT can reduce backup times and increase the number of VMs backed up within a specified timeframe.</p>

<b>Illustration of a VM recovery using vSphere Data Recovery.</b><br><br>
<img src="/DATA/PICS/VMWARE/VDR-01.jpg">

<h4>vSphere Replication</h4>
<p>vSphere Replication (VR) is a vSphere feature that copies VM information from one location to another. These locations can be within the same cluster, a different cluster, a different vCenter, or even a different datacenter. It is a continual copy of a VMs state performed on a defined interval. As with VADP, it replicates only the changes made since the last interval to reduce network bandwidth and increase copy times.</p>

<p>Administrators can choose up to a maximum of 24 points in time to be able to recover to; this can be configured as 1 a day for 24 days or 1 an hour for 24 hours. This is dependent on your requirements for recovery. vSphere replication is a per-VM technology and can back up a maximum of 500 VMs. The number of VMs that can be backed up might be significantly lower depending on your available network bandwidth and storage capacity.</p>

<p>vSphere Replication operates at the hypervisor level and is the only true hypervisor-level replication technology today. VR via the hypervisor copies VM data from the host to a specified appliance in another location. The appliance caches the data until all the data has been received. It then applies this to the VM disks of the protected copy at the remote site.</p>

<p>In the event of a failure at the primary site, the VM’s protected copy can be recovered in the remote virtual center via the vSphere web client. This cannot be performed if the original VM is still accessible. This is a per-VM activity. VMware has a product called Site Recovery Manager (SRM) that can automate the recovery of VMs in the event of a disaster. SRM is an additional purchase and is not included with vSphere Replication.</p>


<h4></h4>
