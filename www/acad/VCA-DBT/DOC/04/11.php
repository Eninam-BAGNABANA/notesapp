<h3>Availability</h3>

<p>Availability of storage is of paramount importance in a virtual datacenter. When storage is offline, the VM is offline. In circumstances such as a host failure or network device failure, the guest VM can in most cases be brought back online in very short order. To minimize the impact of device or cable failure, vSphere enables multiple paths to shared storage devices. A storage device failure has a much larger impact because all VMs on that device will be unavailable until the storage device is brought back online.</p>

<p>VMware has many technologies that can minimize the effect of storage failures and storage maintenance. Storage vMotion enables VM disks to be moved from one datastore to another while the VM is online. This can occur between VMFS and NFS datastores regardless of the backend storage type. It truly frees the VM from a physical storage device. Enhanced vMotion is a new vSphere feature available in the web client that allows you to change a VM’s host and datastore at the same time. It is vMotion and Storage vMotion combined into a single operation.</p>

<p>Products such as VMware Virtual SAN and the VSA are designed to make local storage devices as redundant as shared storage devices. These technologies replicate the data from local datastores across multiple hosts. This enables servers with only local disks to provide a highly available platform for running VMs.</p> 

