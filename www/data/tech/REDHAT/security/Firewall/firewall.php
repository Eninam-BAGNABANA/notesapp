

<h3>Red hat firewall</h3>


<p>If a server is connected to the Internet, it needs to be protected against unauthorized
access. SELinux is one part of this protection, and a firewall is the
second part. The Linux kernel implements firewalling via the netfilter framework.
To configure which packets are allowed and which are not, firewalld
is the default solution in RHEL 7.</p>


<p>Firewalld was developed as a complete new solution for managing Linux firewalls.
It uses the firewalld service to manage the netfilter firewall configuration. The firewalld
service is incompatible with the iptables service. Do not ever use firewalld and
iptables on the same system; they are mutually exclusive.</p>


<img src="/DATA/tech/REDHAT/security/firewall/Firewall-01.jpg">


<p>The RHCSA objective does not define which tool you should use to create
firewall rules. It just mentions that you should be able to create firewall rules by
using iptables, firewall-config, or firewall-cmd. So, you do not have to be able to
work with each of these tools; you just have to be able to configure a firewall with
the tool that works best for you.</p>


<h4>Understanding Firewalld Zones</h4>
<p>Firewalld is making firewall management easier by working with zones. A zone is a
collection of rules that are applied to incoming packets matching a specific source
address or network interface. Firewalld applies to incoming packets only by default,
and no filtering is happening on outgoing packets.</p>

<p>The use of zones is particularly important on servers that have multiple interfaces.
On such servers, zones allow administrators to easily assign a specific set of rules.
On servers that have just one network interface, you might very well do with just
one zone, which is the default zone. Every packet that comes into a system is analyzed
for its source address, and based on that source address, firewalld analyzes to
see whether the packet belongs to a specific zone. If that is not the case, the zone for
the incoming network interface is used. If no specific zone is available, the packet is
handled by the settings in the default zone.</p>



<hr>


Rules editing<br>



<h4>Firewall GUI tool</h4>
<font color="blue">#system-config-firewall</font><br>





