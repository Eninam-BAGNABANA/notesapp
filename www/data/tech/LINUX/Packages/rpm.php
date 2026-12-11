<h3>Red Hat Package Manager (RPM)</h3>
<p>The most popular package manager in the Linux world is the RPM Package Manager
(RPM). RPM is also available on non-Linux platforms, although it sees less use outside
the Linux world.</p>

<p>Red Hat developed RPM for its own distribution.
Red Hat released the software under the
General Public License (GPL), however, so that others are free to use it in their own distributions—
and this is precisely what has happened. Some distributions, such as Mandriva
(formerly Mandrake) and Yellow Dog, are based on Red Hat, so they use RPMs as well as
many other parts of the Red Hat distribution. Others, such as SUSE, borrow less from the
Red Hat template, but they do use RPMs. Of course, all Linux distributions share many
common components, so even those that weren’t originally based on Red Hat are very
similar to it in many ways other than their use of RPM packages. On the other hand,
distributions that were originally based on Red Hat have diverged from it over time. As a
result, the group of RPM-using distributions shows substantial variability, but all of them
are still Linux distributions that provide the same basic tools, such as the Linux kernel,
common shells, an X server, and so on.</p>

The convention for naming RPM packages is as follows:<br>
<font color="blue">packagename-a.b.c-x.arch.rpm</font>

Each of the fi lename components has a specifi c meaning:
Package Name The fi rst component (packagename) is the name of the package, such as
samba or samba-server for the Samba fi le and print server. Note that the same program
may be given different package names by different distribution maintainers.
Version Number The second component (a.b.c) is the package version number, such as
3.6.5. The version number doesn’t have to be three numbers separated by periods, but
that’s the most common form. The program author assigns the version number.
Build Number The number following the version number (x) is the build number (also
known as the release number). This number represents minor changes made by the package
maintainer, not by the program author. These changes may represent altered startup scripts
or confi guration fi les, changed fi le locations, added documentation, or patches appended to
the original program to fi x bugs or to make the program more compatible with the target
Linux distribution. Many distribution maintainers add a letter code to the build number to
distinguish their packages from those of others. Note that these numbers are not comparable
across package maintainers—George’s build number 5 of a package is not necessarily
an improvement on Susan’s build number 4 of the same package.

<p>Architecture The final component preceding the .rpm extension (arch) is a code for the
package’s architecture. The i386 architecture code is common; it represents a fi le compiled
for any x86 CPU from the 80386 onward. Some packages include optimizations for
Pentiums or newer (i586 or i686), and non-x86 binary packages use codes for their CPUs,
such as ppc for PowerPC CPUs or x86_64 for the x86-64 platform. Scripts, documentation,
and other CPU-independent packages generally use the noarch architecture code. The main
exception to this rule is source RPMs, which use the src architecture code.
As an example of RPM version numbering, the Fedora 20 distribution for x86-64 ships
with a Samba package called samba-4.1.9-4.fc20.x86_64.rpm, indicating that this is build
4.fc20 of Samba 4.1.9, compiled with x86-64 optimizations. These naming conventions are
just that, though—conventions. It’s possible to rename a package however you like, and it
will still install and work. The information in the fi lename is retained within the package.
This fact can be useful if you’re ever forced to transfer RPMs using a medium that doesn’t
allow for long fi lenames. In fact, early versions of SUSE eschewed long fi lenames, preferring
short fi lenames such as samba.rpm.</p>

