<h3>rpm Command</h3>

<h4>Options</h4>

-i Installs a package; system must not contain a package of the same name<br>
-U Installs a new package or upgrades an existing one<br>
-F or --freshen Upgrades a package only if an earlier version already exists<br>
-q Queries a package—finds whether a package is installed, what files it contains, and so on<br>
-V or --verify Verifies a package—checks that its files are present and unchanged since installation<br>
-e Uninstalls a package<br>
-b Builds a binary package, given source code and configuration files; moved to the rpmbuild program with RPM version 4.2<br>
--rebuild Builds a binary package, given a source RPM file; moved to the rpmbuild program with RPM version 4.2<br>
--rebuilddb Rebuilds the RPM database to fix errors<br>

--root dir Any Modifies the Linux system having a root directory
located at dir. This option can be used to maintain
one Linux installation discrete from another one (say,
during OS installation or emergency maintenance).<br><br>

--force -i, -U, -F Forces installation of a package even when it
means overwriting existing files or packages.<br><br>

-h or --hash -i, -U, -F Displays a series of hash marks (#) to indicate the
progress of the operation.<br><br>

-v -i, -U, -F Used in conjunction with the -h option to produce
a uniform number of hash marks for each package.<br>

--nodeps -i, -U, -F, -e Specifies that no dependency checks be
performed. Installs or removes the package even if
it relies on a package or file that’s not present or is
required by a package that’s not being uninstalled.<br><br>

--test -i, -U, -F Checks for dependencies, conflicts, and other
problems without actually installing the package.<br><br>

--prefix path -i, -U, -F Sets the installation directory to path (works only for some packages).<br>
-a or --all -q, -V Queries or verifies all packages.<br>
-f file or --file file<br>
-q, -V Queries or verifies the package that owns file.<br>

-p package-file -q Queries the uninstalled RPM package-file.<br>
-i -q Displays package information, including the package
maintainer, a short description, and so on.<br>
-R or --requires -q Displays the packages and files on which this one depends.<br>
-l or --list -q Displays the files contained in the package.<br>