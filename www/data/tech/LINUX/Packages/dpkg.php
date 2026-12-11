<h3>The dpkg Command</h3>


The dpkg Command Set
<p>Debian packages are incompatible with RPM packages, but the basic principles of operation
are the same across both package types. Like RPMs, Debian packages include dependency
information, and the Debian package utilities maintain a database of installed
packages, fi les, and so on. You use the dpkg command to install a Debian package. This
command’s syntax is similar to that of rpm:</p>

<font color="blue">[root@lab ~]#dpkg [options][action] [package-files|package-name] </font><br><br>
action is the action to be taken; . The
options modify the behavior of the action, much like the options to rpm.

<h4>Options</h4>
-i or --install Installs a package<br>
--configure Reconfigures an installed package: runs the post-installation script to set site-specific options<br>
-r or --remove Removes a package but leaves configuration files intact<br>
-P or --purge Removes a package, including configuration files<br>
--get-selections Displays currently installed packages<br>
-p or --print-avail Displays information about an installed package<br>
-I or --info Displays information about an uninstalled package file<br>
-l pattern or --list pattern Lists all installed packages whose names match pattern<br>
-L or --listfiles Lists the installed files associated with a package<br>
-S pattern or --search pattern Locates the package(s) that own the file(s) specified by pattern<br>
-C or --audit Searches for partially installed packages and suggests what to do with them<br>

--root=dir All Modifies the Linux system using a root directory located
at dir. Can be used to maintain one Linux installation
discrete from another one, say during OS installation or emergency maintenance.
-B or --autodeconfigure<br>
-r Disables packages that rely on one that is being removed.<br>
--force-things Assorted Overrides defaults that would ordinarily cause dpkg to
abort. Consult the dpkg man page for details of what (specified by things) this option does.
--ignore-depends
=package
-i, -r Ignores dependency information for the specified package.
--no-act -i, -r Checks for dependencies, conflicts, and other problems without actually installing or removing the package.<br>
--recursive -i Installs all packages that match the package-name wildcard in the specified directory and all subdirectories.<br>
-G -i Doesn’t install the package if a newer version of the same package is already installed.<br>

-E or --skipsame-
version
-i Doesn’t install the package if the same version of the package is already installed.



As an example, consider the following command, which installs the samba_4.1.6+dfsg-
1ubuntu2.1404.3_amd64.deb package:
# dpkg -i samba_4.1.6+dfsg-1ubuntu2.1404.3_amd64.deb

If you’re upgrading a package, you may need to remove an old package before installing
the new one. To do this, use the -r option to dpkg, as in the following:
# dpkg -r samba
To fi nd information about an installed package, use the -p parameter to dpkg, as shown
in Listing 2.2. This listing omits an extended English description of what the package does.

Listing 2.2: dpkg package information query output
$ dpkg -p samba
Package: samba
Priority: optional
Section: net
Installed-Size: 11157
Maintainer: Ubuntu Developers <ubuntu-devel-discuss@lists.ubuntu.com>
Architecture: amd64
Version: 2:4.1.6+dfsg-1ubuntu2.14.04.3
Replaces: libsamdb0 (<< 4.0.0~alpha17~), python-samba (<< 2:4.1.4+dfsg-3),
samba-ad-dc, samba-common (<= 2.0.5a-2), samba-doc (<< 2:4.0.5~), sambalibs
(<< 2:4.1.4+dfsg-2), samba4
Depends: adduser, heimdal-hdb-api-8, libpam-modules, libpam-runtime (>=
1.0.1-11), lsb-base (>= 4.1+Debian), procps, python (>= 2.7), pythondnspython,
python-ntdb, python-samba, samba-common (= 2:4.1.6+dfsg-
1ubuntu2.14.04.3), samba-common-bin (= 2:4.1.6+dfsg-1ubuntu2.14.04.3),
samba-dsdb-modules, tdb-tools, update-inetd, sysv-rc (>= 2.88dsf-24) |
file-rc (>= 0.8.16), python (<< 2.8), python2.7:any, libasn1-8-heimdal (>=
1.4.0+git20110226), libbsd0 (>= 0.5.0), libc6 (>= 2.14), libcomerr2 (>=

1.01), libhdb9-heimdal (>= 1.4.0+git20110226), libkdc2-heimdal (>=
1.4.0+git20110226), libkrb5-26-heimdal (>= 1.4.0+git20110226), libldb1
(>= 0.9.21), libpopt0 (>= 1.14), libpython2.7 (>= 2.7), libroken18-heimdal
(>=
1.4.0+git20110226), libtalloc2 (>= 2.0.4~git20101213), libtdb1 (>=
1.2.7+git20101214), libtevent0 (>= 0.9.14), samba-libs (= 2:4.1.6+dfsg-
1ubuntu2.14.04.3)
Pre-Depends: dpkg (>= 1.15.6~), multiarch-support
Recommends: attr, logrotate, samba-vfs-modules
Suggests: bind9 (>= 1:9.5.1), bind9utils, ldb-tools, ntp, smbldap-tools,
winbind, ufw
Conflicts: libldb1 (<< 1:1.1.15), samba (<< 2:3.3.0~rc2-5), samba-ad-dc,
samba-doc (<< 2:4.0.5~), samba-tools, samba4 (<< 4.0.0~alpha6-2)
Enhances: bind9, ntp
Size: 838626



Debian-based systems often use a pair of somewhat higher-level utilities, apt-get and
dselect, to handle package installation and removal. These utilities are described later in
“Using apt-get” and “Using dselect, aptitude, and Synaptic.” Their interfaces can be
very useful when you want to install several packages, but dpkg is often more convenient
when you’re manipulating just one or two packages. Because dpkg can take package fi lenames
as input, it’s also the preferred method of installing a package that you download
from an unusual source or create yourself.