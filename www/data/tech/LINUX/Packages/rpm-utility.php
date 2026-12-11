<h3>rpm Utility</h3>

The main RPM utility program is known as rpm. Use this program to install or upgrade a
package at the shell prompt. The rpm command has the following syntax:
rpm [operation][options] [package-files|package-names]

<a target="_blank" href="index.php?fdoc=/DATA/OS/LINUX/Packages/RPM/cmd-rpm"> [+]</a><br>



<p>To use rpm to install or upgrade a package from an RPM fi le that you have already
downloaded to your local system, issue a command similar to the following:

# rpm -Uvh samba-4.1.9-4.fc20.x86_64.rpm
You can also use rpm -ivh in place of rpm -Uvh if you don’t already have a samba package
installed.</p>

NB:
<P>It’s possible to distribute the same program under different names. In
this situation, upgrading may fail or it may produce a duplicate installation,
which can yield bizarre program-specific malfunctions. Red Hat has
described a formal system for package naming to avoid such problems,
but they still occur occasionally. Therefore, it’s best to upgrade a package
using a subsequent release provided by the same individual or organization
that provided the original.</P>


Verify that the package is installed with the rpm -qi command, which displays information
such as when and on what computer the binary package was built. 

<font color="blue">[user@linux ~]$ rpm -qi samba</font><br><br>




<h4>Extracting Data from RPMs</h4>
<p>Occasionally you may want to extract data from RPMs without installing the package. For
instance, this can be a good way to retrieve the original source code from a source RPM for
compiling the software without the help of the RPM tools or to retrieve fonts or other nonprogram
data for use on a non-RPM system.</p>

<p>RPM files are actually modified cpio archives. Thus, converting the files into cpio files
is relatively straightforward, whereupon you can use cpio to retrieve the individual files.
To do this job, you need to use the rpm2cpio program that ships with most Linux distributions.
(You can even use this tool on distributions that don’t use RPM.) This program
takes a single argument—the name of the RPM file—and outputs the cpio archive
on standard output. Thus, if you want to create a cpio archive file, you must redirect
the output:</p>

<font color="blue">[user@linux ~]$ rpm2cpio samba-4.1.9-4.fc20.src.rpm > samba-4.1.9-4.fc20.src.cpio</font><br><br> 



You can then extract the data using cpio, which takes the -i option to extract an
archive and --make-directories to create directories:<br>

<font color="blue">[user@linux ~]$ cpio -i --make-directories < samba-4.1.9-4.fc20.src.cpio</font><br><br> 

Alternatively, you can use a pipe to link these two commands together without creating
an intermediary file:<br>

<font color="blue">[user@linux ~]$ rpm2cpio samba-4.1.9-4.fc20.src.rpm | cpio -i --make-directories</font><br><br>

<p>In either case, the result is an extraction of the files in the archive in the current
directory. In the case of binary packages, this is likely to be a series of subdirectories that
mimic the layout of the Linux root directory—that is, usr, lib, etc, and so on, although
precisely which directories are included depends on the package. For a source package,
the result of the extraction process is likely to be a source code tarball, a .spec file (which
holds information that RPM uses to build the package), and perhaps some patch files.</p>


<p>Another option for extracting data from RPMs is to use alien, which is described later
in “Converting between Package Formats.” This program can convert an RPM into a
Debian package or a tarball.</p>


<h4>Configuration Files</h4>
<font color="blue">/usr/lib/rpm/rpmrc</font> : The main RPM configuration file
