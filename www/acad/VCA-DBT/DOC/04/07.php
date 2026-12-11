<h3>Virtual Machine Disk Types</h3>

vSphere VMs can be stored in two kinds of virtual disk type: 

<font color="green">
<ul>
<li>Virtual Machine Disk (VMDK) or 
<li>Raw Device Mapping (RDM). 
</ul></font>

<h4>Virtual Machine Disk (VMDK)</h4>

<p>VMDK is recommended for all workloads unless a special use case requires an RDM. VMDK disk files are compatible with all vSphere functions and features.</p>

<p>A VMDK is essentially the hard disk drive of a VM. All data written and read for a VM resides in the VMDK file. This VMDK file is stored on a vSphere datastore and can be accessed by multiple hosts. A VMDK can be stored on any supported type of storage device or filesystem. It is the standard building block of virtual storage.</p>

<p>A VMDK file can be provisioned in three ways:</p>

<font color="green">
<ul>
<li>Thin
<li>Lazy-zeroed thick
<li>Eager-zeroed thick
</ul></font>

<p><font color="red">Thin-provisioned</font> VMDKs allocate only the amount of space required for actual data on a datastore. That means if you have a 20 GB C: drive but are using only 10 GB, it will consume only 10 GB of storage on the datastore. This type of provisioning uses the least amount of storage and allows you to over-allocate datastores. It does introduce some risk because if rapid data changes occur and you fill up a datastore, the VMs on that datastore will cease to function. When new data is written, the disk must first be grown, then a zero written, then the actual data. This incurs the highest performance penalty of all the options but consumes the least amount of space.</p>

<p><font color="red">Lazy-zeroed</font> thick provisioning reserves the entire 20 GB of space you have specified, but it does not write any data to the “empty” space. When new data is written, a zero must be written first, then the actual data bit. This does incur a very small performance penalty.</p>

<p><font color="red">Eager-zeroed</font> thick provisioning reserves the entire space allocated and proactively writes zeroes for every block in the allocation. Eager-zeroed provisioning is recommended for high I/O workloads such as SQL servers but consumes the most disk space.</p>

<h4>Raw Device Mapping (RDM)</h4>

<p>An RDM is a mechanism that enables vSphere VMs to access raw physical storage. vSphere uses a VMFS volume with a mapping file to proxy commands to the raw storage device; this allows for some vSphere features to be available (vMotion, HA) while still offering direct access.</p>

<p>While not usually recommended, in certain use cases RDMs become advantageous. Examples of this are when a cluster is created between a VM and a physical machine, or when a specialized snapshot utility is required for backups.</p>



