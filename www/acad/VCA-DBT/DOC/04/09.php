<h3>Storage Policies</h3>

<p>Storage policies are policies that can be applied to VMs to ensure the VM is placed in the correct storage. These policies can be derived using vSphere Storage API for Storage Awareness (VASA), which polls the storage device for its capabilities, or custom profiles can be created. After these profiles are created, they are assigned to datastores. When deploying VMs, the storage policy is selected to ensure they are placed in appropriate datastores.</p>

<p>Storage policies are also leveraged by other VMware products such as vCloud Director. vCloud Director uses storage policies to ensure vApps are placed in the proper datastores at the vSphere level. This also enables tiering of storage services within a cloud environment. </p>

