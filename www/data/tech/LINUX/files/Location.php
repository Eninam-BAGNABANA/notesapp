<h3>Files Location</h3>

<h4>Using the whereis Command</h4>
Another command for locating files is the whereis utility. This utility allows you to locate any command’s program binaries and locate source code files as well as any manual pages. <br><br>


$ whereis diff diff: /usr/bin/diff /usr/share/man/man1/diff.1.gz <br>
/usr/share/man/man1p/diff.1p.gz<br>
$<br>
$ whereis line line: $<br>
The first command issued in Listing 4.55 searches for program binaries, source code files, and manual pages for the diff utility. In this case, the whereis command finds a binary file as well as two manual page files. However, when whereis is used to locate files for the line utility, nothing is found on the system.<br>
