<h3>Intrusion Detection Systems (IDS)</h3>

Intrusion Detection is the art of detecting inappropriate, incorrect, or anomalous activity.<br><br>

Security = visibility + control<br><br>

IDS technology provides the visibility and offers many other benefits directly related to monitoring our networks. These include the active visibility of what is happening on our networks as it takes place as well as the ability to store this information for analysis and reporting at a later date. Visibility is paramount to decision making.
Visibility makes it possible to create a security policy based on quantifiable, realworld data<br><br>



<h4>Host-based Intrusion Detection System (HIDS)</h4>
A host IDS needs to be deployed on each protected machine (server or workstation). It analyzes data local to that machine such as system log files, audit
trails and file system changes, and sometimes processes and system calls. HIDS alerts the administrator in case a violation of the preset rules occurs. Host IDS
might use pattern matching in the observed audit trails or generate a normal behavior profile and then compare current events with this profile.<br><br>


<h4>IDS deployment</h4>
<p>First we look at the traditional IDS deployment. Most companies that have IDS installed have placed these devices in the perimeter either between the border
router and the firewall or they have placed the IDS outside of the border router.<br>
The companies that have gone the extra mile to install an IDS outside of the firewall and border router have done this so that they might see the full breadth of attempted attacks against their organization. When deploying an IDS both outside perimeter devices and inside of perimeter devices a company can confirm weather or not a potential attack seen outside of the perimeter has successfully made it past border routers and firewalls inside.</p>


<p>The most important concept in the deployment of an IDS is that an IDS is a tool used to capture and provide visibility into a corporate network. For larger
companies and companies that have an added need for full visibility into network traffic, a common deployment method is to install IDS devices at all primary
network points to provide visibility internally as well as externally. This type of deployment provides data needed to track down potential internal threats as well
as those being posed against the company from outside. Still today the greatest risk comes from insider threats. Disgruntled employees, curious employees,
outsourced services, and the trends of greater volumes of contracted services provide a higher level of vulnerability from within the network. As a result, the
importance of deploying a mechanism to monitor internal traffic is paramount. The key being stressed at this point is visibility.</p>

<p>One concern of IDS deployments is the performance factor. The IDS solutions offered today have come a long way in design and the use of high-performance
components that help to ensure the greatest amount data capture. Even with the higher performance components and updated software, a known fact is that
current IDS implementations have a tendency to drop packets due to the high throughput of today’s high bandwidth network devices. Performance is a key
issue in both IDS and IPS deployments. Another concern with IDS deployments is encryption. Currently, most IDS solutions do not have the ability to decrypt
packets inbound or outbound and this blinds security administrators as to what is coming into and going out of corporate networks. With the explosive growth of
VPN and other encrypted data streams the need to have a solution like IPS at the perimeter is becoming more and more necessary</p><br><br>