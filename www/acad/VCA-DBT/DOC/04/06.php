<h3>vSphere Datastore Clusters</h3>

<p>vSphere datastore clusters are a logical grouping of vSphere datastores. Datastores of the same filesystem type can be aggregated together to create a single logical entity. You cannot mix VMFS and NFS datastores in the same datastore cluster.</p>

<p>Datastore clusters allow for Storage DRS to be enabled, greatly reducing management tasks for the storage layer. </p>

<p>If more storage is required, a datastore can be created and simply added to the cluster. This process allows the new datastore to inherit all the settings of the cluster and allows Storage DRS to relocate VM storage as necessary.</p> 

<p>Storage DRS is covered in more depth later in this chapter.</p> 



