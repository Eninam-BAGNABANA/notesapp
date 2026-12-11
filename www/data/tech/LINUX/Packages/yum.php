<h3>Yellowdog Updater Modified (YUM)</h3>

<p>Using Yum
Yum (http://yum.baseurl.org), mentioned earlier, is one of several meta-packagers—it
enables you to install a package and all its dependencies easily using a single command line.
When using Yum, you don’t even need to locate and download the package fi les because
Yum does this for you by searching in one or more repositories—Internet sites that host
RPM files for a particular distribution.</p>

<p>Yum originated with the fairly obscure Yellow Dog Linux distribution, but it’s since
been adopted by Red Hat, CentOS, Fedora, and some other RPM-based distributions.
Yum isn’t used by all RPM-based distributions, though; SUSE and Mandriva, to name
just two, each uses their own meta-packager. Debian-based distributions generally employ
the Advanced Package Tools (APT), as described later in “Using apt-get.” Nonetheless,
because of the popularity of Red Hat, CentOS, and Fedora, knowing Yum can be valuable.
The most basic way to use Yum is with the yum command, which has the following</p>


<fieldset><legend><font color="red">Syntax</font></legend>
yum [options] [command] [package...]
</fieldset>


<h4>Options</h4>

<p><font color="blue">install</font> Installs one or more packages by package name. Also installs
dependencies of the specified package or packages.</p>

<p><font color="blue">update</font> Updates the specified package or packages to the latest available
version. If no packages are specified, yum updates every installed
package.</p>

<p><font color="blue">check-update</font> Checks to see whether updates are available. If they are, yum
displays their names, versions, and repository area (updates or
extras, for instance).</p>

<p><font color="blue">upgrade</font> Works like update with the --obsoletes flag set, which handles
obsolete packages in a way that’s superior when performing a distribution
version upgrade.

<p><font color="blue">remove</font> or <font color="blue">erase</font> Deletes a package from the system; similar to rpm -e, but yum also
removes depended-on packages.</p>

<p><font color="blue">list</font> Displays information about a package, such as the installed version
and whether an update is available.</p>

provides or
whatprovides
Displays information about packages that provide a specified program
or feature. For instance, typing yum provides samba lists all
the Samba-related packages, including every available update. Note
that the output can be copious.
search Searches package names, summaries, packagers, and descriptions
for a specified keyword. This is useful if you don’t know a package’s
name but can think of a word that’s likely to appear in one of these
fields but not in these fields for other packages.
info Displays information about a package, similar to the rpm -qi
command.
clean Cleans up the Yum cache directory. Running this command from time
to time is advisable, lest downloaded packages chew up too much
disk space.
shell Enters the Yum shell mode, in which you can enter multiple Yum
commands one after another.
resolvedep Displays packages matching the specified dependency.

localinstall Installs the specified local RPM files, using your Yum repositories to
resolve dependencies.

localupdate Updates the system using the specified local RPM files, using your
Yum repositories to resolve dependencies. Packages other than
those updated by local files and their dependencies are not updated.

deplist Displays dependencies of the specified package.

In most cases, using Yum is easier than using RPM directly to manage packages because
Yum fi nds the latest available package, downloads it, and installs any required dependencies.
Yum has its limits, though; it’s only as good as its repositories, so it can’t install software
that’s not stored in those repositories.

<fieldset><legend><font color="red">Examples</font></legend>
yum -y install https://dl.fedoraproject.org/pub/epel/epel-release-latest-8.noarch.rpm
</fieldset>


<p>If you use Yum to upgrade all packages automatically on your system, you’re
effectively giving control of your system to the distribution maintainer.
Although Red Hat or other distribution maintainers are unlikely to try to
break into your computer in this way, an automatic update with minimal
supervision on your part could easily break something on your system,
particularly if you’ve obtained packages from unusual sources in the past.</p>

If you don’t want to install the package but merely want to obtain it, you can use yumdownloader.
Type this command followed by the name of a package and the latest version of the
package will be downloaded to the current directory. This can be handy if you need to update
a system that’s not connected to the Internet; you can use another computer that runs the
same distribution to obtain the packages and then transfer them to the target system.
If you prefer to use GUI tools rather than command-line tools, you should be aware that
GUI front-ends to yum exist. Examples include yumex and kyum. You can use the text-mode
yum to install these front-ends, as in yum install kyum.
Exercise 2.1 runs you through the process of managing packages using the rpm utility.


<h4>Configuration Files and Directories</h4>
<font color="blue">/etc/yum.conf</font> Main Configuration File<br>
<font color="blue">/etc/yum.repos.d/</font> Repositories Configuration Files Directory<br>
<font color="blue">/etc/yum.repos.d/<i>filename</i>.repo</font> Repository Configuration File<br>
<font color="blue">/etc/yum.repos.d/MyRepo.repo</font> Example


<p>The RPMFind website, http://rpmfind.net, is an extremely useful
resource when you want to find an RPM of a specific program. Another
site with similar characteristics is Fresh RPMs, http://freshrpms.net.
These sites include links to RPMs built by programs’ authors, specific
distributions’ RPMs, and those built by third parties. Adding such sites
as Yum repositories to your repository library can make it even easier to
install new programs.</p>