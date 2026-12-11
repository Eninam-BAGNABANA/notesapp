<h3>Storage DRS and Storage I/O Control</h3>

<p><font color="red">Storage Distributed Resource System (SDRS)</font> and <font color="red">Storage Input/Output Control (SIOC)</font> are advanced VMware features that aid in the management and performance of VM storage. These features greatly reduce the amount of administrative time required to manage VM disk files and their performance.</p>

<h4>Storage Distributed Resource System (SDRS)</h4>
<p>Storage DRS is a feature that can be enabled on datastore clusters and allows you to select to have SDRS automatically perform storage actions for you or alert you so that you can do them manually. Regardless of whether you intend to use SDRS in automatic mode, it is useful to have it enabled. When enabled, it begins to collect storage metrics that are otherwise unavailable or difficult to locate within vSphere. This allows it to make more informed decisions if you decide to fully automate at a later date. SDRS runs on a schedule that can be modified based on requirements. By default, every 8 hours it analyzes the datastore cluster to evaluate whether any migrations are required.</p>

<p>SDRS also provides affinity/anti-affinity rules for VMDKs; this means you can specify disk files that should reside together or apart. In general, it is best to leave them together unless you have a specific reason to separate them.
Once enabled, many features are available to be configured for how to automate your storage environment. Those options are as follows:</p>

<font color="green">
<ul>
<li>Free space threshold
<li>Latency threshold
<li>VM affinity/anti-affinity rules
</ul></font>



<h4>Storage Input/Output Control (SIOC)</h4>

<p>Storage I/O Control enables storage traffic shaping and priority within a vSphere environment. This is feature similar to Network I/O Control (NIOC) and compute resource pools. A congestion threshold can be enabled to guarantee storage traffic priority. A latency threshold can be configured to ensure a datastore is always achieving below a configured millisecond response time. If the datastore goes above that number, vSphere attempts to limit the I/O from all hosts to that particular datastore in an effort to lessen the latency. This setting can also be set to a dynamic percent threshold to better calculate the appropriate millisecond response type dependent on the type of storage used.</p>

<p>Shares can be assigned to VM disk files that can give them higher or lower priority in the event of storage contention. As with all shares, administrators must be careful when assigning these values because incorrect settings can have a profound impact on the environment. SIOC will also evaluate all VM disk share values to assist in VM priority in times of congestion. </p>
