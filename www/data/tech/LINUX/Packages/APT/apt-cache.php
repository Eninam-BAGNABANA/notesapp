<h3>apt-cache</h3>

<P>The APT suite of tools includes a program, apt-cache, that’s intended solely to provide
information about the Debian package database (known in Debian terminology as the
package cache). You may be interested in using several features of this tool:
Display Package Information Using the showpkg subcommand, as in apt-cache showpkg
samba, displays information about the package. The information displayed is different from
that returned by dpkg’s informational actions.
Display Package Statistics You can learn how many packages you’ve installed, how many
dependencies are recorded, and various other statistics about the package database by passing
the stats subcommand, as in apt-cache stats.</P>

<P>Find Unmet Dependencies If a program is reporting missing libraries or files, typing
<text ID="cmd">[root@lab ~]# apt-cache unmet</text> may help; this function of apt-cache returns information about unmet
dependencies, which may help you track down the source of missing-file problems.
Display Dependencies Using the depends subcommand, as in apt-cache depends
samba, shows all of the specified package’s dependencies. This information can be helpful
in tracking down dependency-related problems. The rdepends subcommand fi nds reverse
dependencies—packages that depend on the one you specify.</P>

<p>Locate All Packages The pkgnames subcommand displays the names of all the packages
installed on the system. If you include a second parameter, as in apt-cache pkgnames
sa, the program returns only those packages that begin with the specified string.
Several more subcommands and options exist, but these are the ones you’re most likely
to use. Several apt-cache subcommands are intended for package maintainers and debugging
serious package database problems rather than day-to-day system administration. Consult the</P>




 <br>


<table>
  <tr> <td><text ID="cmd">[root@lab ~]# apt-cache policy</text>  </td> <td>&nbsp; &nbsp;  </td><td>Display repositories  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# apt-cache depends <i>Package_name</i></text>  </td><td>  </td> <td>Shows all of the specified package’s dependencies  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# apt-cache rdepends <i>Package_name</i></text>  </td> <td>  </td> <td>Finds reverse dependencies—packages that depend on the one you specify.  </td></tr>
  

  <tr> <td><text ID="cmd">[root@lab ~]# apt-cache pkgnames</text>  </td> <td>  </td> <td>Displays the names of all the packages installed on the system  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# apt-cache pkgnames <i>String_pattern</i></text>  </td> <td>  </td> <td>Returns only those packages that begin with the specified string  </td></tr>
  <tr> <td>  </td> <td>  </td> <td>  </td></tr>
  <tr> <td>  </td> <td>  </td> <td>  </td></tr>
</table>

