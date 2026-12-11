<h3>First Hop Redundancy Protocols (FHRPs)</h3>

<p>First hop redundancy protocols (FHRPs) work by giving you a way to configure more than
one physical router to appear as if they were only a single logical one. This makes client
configuration and communication easier because you can simply configure a single default
gateway and the host machine can use its standard protocols to communicate. First hop is a
reference to the default router being the first router, or first router hop, through which a
packet must pass.</p>


<p>So how does a redundancy protocol accomplish this? The protocols I’m going to describe to
you do this basically by presenting a virtual router to all of the clients. The virtual router has
its own IP and MAC addresses. The virtual IP address is the address that’s configured on each
of the host machines as the default gateway. The virtual MAC address is the address that will
be returned when an ARP request is sent by a host. The hosts don’t know or care which
physical router is actually forwarding the traffic,</p>

<img src="/DATA/NETWORK/cisco/routing/fhrps-1.jpg"><br><br>

FHRPs use a virtual router with a virtual IP address and virtual MAC address.<br>

<p>It’s the responsibility of the redundancy protocol to decide which physical router will actively
forward traffic and which one will be placed on standby in case the active router fails. Even if
the active router fails, the transition to the standby router will be transparent to the hosts
because the virtual router, which is identified by the virtual IP and MAC addresses, is now
used by the standby router. The hosts never change default gateway information, so traffic
keeps flowing.</p>
