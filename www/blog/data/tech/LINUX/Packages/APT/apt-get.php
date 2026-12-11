
<h3>apt-get</h3>
<p>APT, with its apt-get utility, is Debian’s equivalent to Yum on certain RPM-based distributions.
Debian-based systems include a file, <font color="red">/etc/apt/sources.list</font>, that specifies locations from which important packages can be obtained</p>

NB:
<p>Don’t add a site to /etc/apt/sources.list unless you’re sure it can be
trusted. The apt-get utility does automatic and semiautomatic upgrades,
so if you add a network source to sources.list and that source contains
unreliable programs or programs with security holes, your system will
become vulnerable after upgrading via apt-get.</p>

<p>The apt-get utility works by obtaining information about available packages from the
sources listed in /etc/apt/sources.list and then using that information to upgrade or
install packages. The syntax is similar to that of dpkg:</p>



<fieldset><legend><font color="red">Syntax</font></legend>

<font color="blue">[root@lab ~]# apt-get <i>options</i> <i>command</i> <i>package-names</i></font><br><br>
</fieldset>

 <h4>Commands</h4>
 <p><font color="red">update</font> Obtains updated information about packages available from the
installation sources listed in /etc/apt/sources.list.</p>

<p><font color="red">upgrade</font> Upgrades all installed packages to the newest versions available,
based on locally stored information about available packages.</p>

<p><font color="red">dselect-upgrade</font> Performs any changes in package status (installation, removal, and so
on) left undone after running dselect.</p>

<p><font color="red">dist-upgrade</font> Similar to upgrade, but performs “smart” conflict resolution to avoid
upgrading a package if doing so would break a dependency.</p>

<p><font color="red">install</font> Installs a package by package name (not by package filename), obtaining
the package from the source that contains the most up-to-date version.</p>

<p><font color="red">remove</font> Removes a specified package by package name.</p>

<p><font color="red">source</font> Retrieves the newest available source package file by package filename
using information about available packages and installation
archives listed in /etc/apt/sources.list.</p>

<p><font color="red">check</font> Checks the package database for consistency and broken package
installations.</p>

<p><font color="red">clean</font> Performs housekeeping to help clear out information about retrieved files
from the Debian package database. If you don’t use dselect for package
management, run this from time to time in order to save disk space.</p>

<p><font color="red">autoclean</font> Similar to clean, but removes information only about packages that
can no longer be downloaded.</p>


<h4>Options</h4>

-d or --download-only upgrade,
dselect-upgrade,
install, source
Downloads package files but doesn’t
install them.<br><br>


-f or --fix-broken install, remove Attempts to fix a system on which dependencies
are unsatisfied.
-m, --ignore-missing,
or --fix-missing
upgrade, dselectupgrade,
install,
remove, source
Ignores all package files that can’t be
retrieved (because of network errors,
missing files, or the like).<br><br>

-q or --quiet All Omits some progress indicator information.
May be doubled (for instance, -qq) to
produce still less progress information.<br><br>

-s, --simulate, --justprint,
--dry-run,
--recon, or --no-act
All Performs a simulation of the action
without actually modifying, installing, or
removing files.<br><br>

<font color="blue">-y, --yes, or --assumeyes</font>
All Produces a “yes” response to any yes/no
prompt in installation scripts.<br><br>

<font color="blue">-b, --compile, or --build source</font> Compiles a source package after retrieving it.<br><br>

<font color="blue">--no-upgrade install</font> Causes apt-get to not upgrade a package
if an older version is already installed.<br><br>









