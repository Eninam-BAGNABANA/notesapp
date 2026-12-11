<h3>Using Debian Packages</h3>
<p>In their overall features, Debian packages are similar to RPMs, but the details of operation
for each differ, and Debian packages are used on different distributions than are RPMs.
Because each system uses its own database format, RPMs and Debian packages aren’t interchangeable
without converting formats. Using Debian packages requires knowing how to
use the <font color="red">dpkg</font>, <font color="red">dselect</font>, and <font color="red">apt-get</font> commands. A few other commands can also be helpful.</p>


Debian Distributions and Conventions
<p>As the name implies, Debian packages originated with the Debian distribution. Since that
time, the format has been adopted by several other distributions, including Ubuntu, Linux
Mint, and Xandros. Such distributions are derived from the original Debian, which means
that packages from the original Debian are likely to work well on other Debian-based
systems. Although Debian doesn’t emphasize flashy GUI configuration tools, its derivatives
tend to be more GUI-centric, which makes these distributions more appealing to Linux
novices. The original Debian favors a system that’s as bug free as possible, and it tries to
adhere strictly to open-source software principles rather than invest effort in GUI confi guration
tools. The original Debian is unusual in that it’s maintained not by a company that
is motivated by profi t but rather by volunteers who are motivated by the desire to build a
product they want to use.</p>

<p>Like RPM, the Debian package format is neutral with respect to both OS and CPU
type. Debian packages are extremely rare outside Linux, although attempts to use various
systems that used the Debian package system and software library atop non-Linux kernels
have been made, and largely abandoned, with the exception of kFreeBSD (www.debian.org/ports/kfreebsd-gnu/).</p>

<p>The original Debian distribution has been ported to many different CPUs, including x86,
x86-64, IA-64, ARM, PowerPC, Alpha, 680x0, MIPS, and SPARC. The original architecture
was x86, and subsequent ports exist at varying levels of maturity. Derivative distributions
generally work only on x86 or x86-64 systems, but this could change in the future.
Debian packages follow a naming convention similar to that for RPMs, but Debian packages
sometimes omit codes in the fi lename to specify a package’s architecture, particularly
on x86 packages. When these codes are present, they may differ from RPM conventions. For
instance, a fi lename ending in i386.deb indicates an x86 binary, powerpc.deb is a PowerPC
binary, and all.deb indicates a CPU-independent package, such as documentation or scripts.
As with RPM files, this file-naming convention is only that—a convention. You can rename
a fi le as you see fi t, either to include or omit the processor code. There is no code for Debian
source packages because, as described in the upcoming section “Debian Packages Compared
to Other Package Formats,” Debian source packages consist of several separate files.</p>