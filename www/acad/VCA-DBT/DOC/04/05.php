<h3>vSphere Datastores</h3>

<p>vSphere datastores are logical units of storage available for VMs, VM templates, ISOs, and floppy images. </p>

<p>Datastores utilize either the VMFS or NFS filesystem dependent on the background storage. </p>

<p>These datastores can be shared with multiple hosts to a limit of 64 for VMFS and 256 for NFS (ESX5+), or they can be created locally on a single host. </p>

<p>The accepted best practice is to share datastores to all hosts in a compute cluster. This enables VMs to move between all hosts easily and increases availability in the event of a host failure.</p> 


