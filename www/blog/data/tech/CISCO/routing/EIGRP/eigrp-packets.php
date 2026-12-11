

<h3>EIGRP Packets</h3>

5 different types of packets used by EIGRP<BR><BR>

<p><font color="blue">Update</font> An Update packet contains route information. When these are sent in response to
metric or topology changes, they use reliable multicasts. In the event that only one router
needs an update, like when a new neighbor is discovered, it’s sent via unicasts. Keep in mind
that the unicast method still requires an acknowledgment, so updates are always reliable
regardless of their underlying delivery mechanism.</p>

<font color="blue">Query</font> A Query packet is a request for specific routes and always uses the reliable multicast
method. Routers send queries when they realize they’ve lost the path to a particular network
and are searching for alternatives.<BR><BR>

<font color="blue">Reply</font> A Reply packet is sent in response to a query via the unicast method. Replies either
include a specific route to the queried destination or declare that there’s no known route.<BR><BR>

<font color="blue">Hello</font> A Hello packet is used to discover EIGRP neighbors and is sent via unreliable
multicast, meaning it doesn’t require an acknowledgment.<BR><BR>

<font color="blue">ACK</font> An ACK packet is sent in response to an update and is always unicast. ACKs are never
sent reliably because this would require another ACK sent for acknowledgment, which would
just create a ton of useless traffic!<BR><BR>