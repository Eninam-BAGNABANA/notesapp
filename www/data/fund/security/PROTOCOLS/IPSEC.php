<h3>IP security (IPsec)</h3>

<p>IPsec (IP security) is a suite of protocols developed to ensure <font color="blue">the integrity, confidentiality and authentication of data communications over an IP network</font>.</p>

IPsec may be used in three different security domains: 
<font color="green">
<ol>
<li>Virtual private networks
<li>Application-level security 
<li>Routing security
</ol></font>

<p>At this time, IPsec is predominately used in VPNs. When used in application-level security or routing security, IPsec is not a complete solution and must be coupled with other security measures to be effective, hindering its deployment in these domains</p>


<h4>IPsec operation</h4>

IPsec has two modes of operation, 

<font color="green">
<ol>
<li>Transport mode
<li>Tunnel mode
</ol></font>



 <p><font color="red">When operating in transport mode,</font> the source and destination hosts must directly perform all cryptographic operations. Encrypted data is sent through a single tunnel that is created with L2TP (Layer 2 Tunneling Protocol). Data (ciphertext) is created by the source host and retrieved by the destination host. This mode of operation establishes end-to-end security.</p>

<p><font color="red">When operating in tunnel mode,</font> special gateways perform cryptographic processing in addition to the source and destination hosts. Here, many tunnels are created in series between gateways, establishing gateway-to-gateway security. When using either of these modes, it's important to provide all gateways with the ability to verify that a packet is real and to authenticate the packet at both ends. Any invalid packets must be dropped.</p>




<p>The IP Security protocol, which includes encryption and authentication technologies, is a common element of VPNs (Virtual Private Networks) running over the internet.</p>


<h4>IPsec Components</h4>

IPSec has three major components:

<font color="green">
<ul>
<li>IP Authentication Header (AH)
<li>IP Encapsulating Security Payload (ESP)
<li>Internet Key Exchange (IKE)
</ul></font>