<h3>Next Hop Resolution Protocol (NHRP)</h3>

<p>What is Next Hop Resolution Protocol (NHRP)?
Next Hop Resolution Protocol (NHRP) is an automated configuration technology that routes data on a distributed network by discovering the best routing path between endpoints. It enables a computer sending data to another computer to learn the most direct route -- the fewest number of hops -- to the receiving computer.</p>


<p>The Next Hop Resolution Protocol (NHRP) is an Address Resolution Protocol (ARP)-like protocol that
dynamically maps a Non-Broadcast Multi-Access (NBMA) network. With NHRP, systems attached to an
NBMA network can dynamically learn the NBMA (physical) address of the other systems that are part of
that network, allowing these systems to directly communicate.</p>

<p>NHRP is a client and server protocol where the hub is the Next Hop Server (NHS) and the spokes are the
Next Hop Clients (NHCs). The hub maintains an NHRP database of the public interface addresses of each
spoke. Each spoke registers its real address when it boots and queries the NHRP database for real addresses
of the destination spokes to build direct tunnels.</p>