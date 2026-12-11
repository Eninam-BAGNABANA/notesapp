<h4>Hardware Availability</h4>

 <font color="blue"> “My company needs to minimize the downtime caused by a host failing in the environment.”</font>—vSphere HA will restart VMs in the case that there is a failed host in the environment, therefore minimizing downtime.</p>


  <font color="blue">  “My company has a service level agreement that calls for a very quick response to a host failing. Therefore, I have to be sure that VMs are up and running as quickly as possible after a failure.”</font>—vSphere HA automatically monitors for network connectivity and datastore heartbeats. As a result, as soon as a failure occurs, VMs will be failed over.</p>


   <font color="blue">   “I need to ensure that if a host loses access temporarily, appropriate action is taken.”</font>—vSphere HA monitors network availability for isolations and acts only if a host is truly isolated and configured to failover in that condition.</p>

<h4>Application Availability</h4>

<font color="blue">“We have an application that cannot be interrupted by hardware failures.”</font>

—vSphere FT creates a shadow VM and will immediately switch over in the case that a host failure is detected to ensure that there is no downtime for the application.</p>

<font color="blue">“I need to ensure that if my application stops responding, action is automatically taken to try to resolve the problem.”</font>

—vSphere App HA monitors common business applications using VMware Hyperic application monitoring. It detects and corrects problems with the service by restarting the service or server as configured in the policy created by the administrator.</p>

<font color="blue">“My company requires that if an operating system stops responding for a period of time, action is automatically taken to try to resolve the problem.”</font>

—vSphere HA – VM Monitoring uses VMware Tools heartbeats to validate whether the guest OS is running. If a heartbeat is not received within a defined period, the VM will be restarted.</p>


<h4>Maintenance</h4>

<font color="blue">“I need to be able to perform hardware maintenance at any time without impacting the availability of services.”</font>—vSphere vMotion enables VMs to be live migrated to different ESXi hosts to allow hosts to be placed into maintenance mode and taken offline.</p>

<font color="blue">“We need to avoid taking multiple servers down to apply hotfixes.”</font>—vSphere vMotion enables VMs to be live migrated to different ESXi hosts to allow hosts to be placed into maintenance mode.</p>

<font color="blue">“My company needs to perform hardware updates at any time of the day without impacting users who are working.”</font>—vSphere vMotion enables VMs to be live migrated to different ESXi hosts to allow hosts to be placed into maintenance mode.</p>


<h4>Environmental Availability</h4>
<font color="blue">“Our process to back up servers is difficult. It is hard to test for validity to ensure that they are recoverable, and it is hard to restore an entire server quickly.”</font>—VMware Data Protection enables backups to be taken of entire VMs, which are easy to test and recoverable very quickly.</p>

<font color="blue">“My company has mission-critical applications that must be available even if environmental conditions cause problems at the datacenter. We would like a solution for this that will also enable us to easily test the environment to ensure that any action that is taken will be successful if we do have a disaster.”</font>—VMware Site Recovery Manager allows an administrator to configure a plan to failover an entire site to a backup location. It accomplishes this by using backend array replication (or vSphere Replication) to replicate changes that are applied based on the configured recovery point and recovery time objectives.</p>


<font color="blue">“We would like to replicate server data to another site but have different types of storage array at each site.”</font>—vSphere Replication is a technology built in to the ESXi architecture that enables VMs to be migrated between datastores regardless of the underlying storage technology.</p>