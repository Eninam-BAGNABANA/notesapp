  <p><font color="red">Amount of available bandwidth</font>—Available bandwidth problems cannot be mitigated other than by getting more of it. This being said, using a technology such as <font color="blue">QoS on a DVS</font> can help to ensure that the traffic for high-priority VMs is given preference. This might be a bigger problem for larger environments and as such ensure that it is taken into account when designing.</p>


  <p><font color="red">Backup strategy</font>—<font color="blue">vSphere Replication and vSphere Data Protection</font> offer different ways to replicate or backup the environment to take into account the recovery time and recovery point objectives. They might not, however, provide everything a large business would require over the needs of a small business. Thus, a review of the configuration to ensure that either these products or others meet the backup requirements of the environment is a must.</p>

  <p><font color="red">Availability strategy</font>—Availability is a complex topic; however, <font color="blue">VMware HA, VMware FT, App HA, VMware SRM, and vSphere Replication</font> all provide varying levels of availability that can fit into the environment. Resource constraints, replication bandwidth, and/or site limitations might be bigger problems when looking at the size of the environment, and thus an appropriate strategy needs to be designed to meet the requirements of the business.</p>

  <p><font color="red">Centralized management</font>—<font color="blue">VMware vCenter Server</font> is the centralized management platform used to manage an environment. With larger businesses, multiple vCenter servers can even be linked together to provide a single-pane-of-glass view of the environment.</p>


<p><font color="red">Compliance and configuration management</font>—In the enterprise, software such as <font color="blue">vSphere Configuration Manager (VCM)</font> are a must because with thousands of hosts and VMs, it is next to impossible to quickly ensure that you are in compliance.
Regardless of the technologies being used, these are the types of challenges that can impact the design based on the size of the business. Enterprises can often have very unique requirements that lead to larger expenses or a completely different solution being required.</p>
