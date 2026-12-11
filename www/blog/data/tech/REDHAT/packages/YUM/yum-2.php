
<h3>Yellowdog Updater Modified (YUM)</h3>

<h4>Features</h4>
Install rpm packages via rpm repositories<br><br>

By default Red Hat has his repositories which are accessible after RHN (Red Hat Network) subscription, but we are able to create our own repository on ftp server or locally on machine<br><br>

<p>NB: le programme yum va vérifier la liste des dépôts (sites internet de stockage des paquets) dans les fichiers d’extension ‘.repo’ du dossier  <font color="blue">/etc/yum.repos.d/</font> puis y va chercher les packages nécessaires à l’installation du software. Par défaut il existe dans le système le fichier <font color="blue">etc/yum.repos.d/rhel-source.repo</font> on peut en créer d’autres et c’est préférable car si on ajoute des dépôts dans le fichier par défaut, on risque de les perdre lors d’une mise à jour du système.</p>




<h4>Packages Installation</h4>

<font color="blue">yum install <i>package_name</i></font><br>
<font color="blue">yum install <i>package_name</i> <i>package_name</i>…</font><br>
<font color="blue">yum remove <i>package_name…</i></font> remove a package<br><br>


<b>Update packages </b><br>
 
<font color="blue">yum check-update</font> see which installed packages on your system have updates available<br>
<font color="blue">yum update <i>package_name</i></font>  update a single package<br>
NB: you can use the -y option to automatically answer yes to any questions that yum asks<br><br>
 
<font color="blue">yum update</font> update all packages and their dependencies<br><br>



<h4>Search packages</h4>
 
<font color="blue">yum search <i>term</i></font>  search all RPM package names, descriptions and summaries. displays the list of matches for each term
NB: The yum search command is useful for searching for packages you do not know the name of, but for which you know a related term.<br><br>
Example<br>
<font color="blue">[root@lab ~]# yum search nmap</font><br><br>


<b>List packages </b><br>
yum list and related commands provide information about packages, package groups, and repositories<br>
exple: yum list abrt-addon\* abrt-plugin\*  search packages which name begin with  abrt-addon or abrt-plugin<br><br>

<font color="blue">[root@lab ~]# yum list all Lists</font> all installed and available packages<br>
<font color="blue">[root@lab ~]# yum list installed</font> Lists all packages installed on your system<br>
<font color="blue">[root@lab ~]# yum list available</font> Lists all available packages in all enabled repositories.<br>
<font color="blue">[root@lab ~]# yum grouplist</font> Lists all package groups<br>
<font color="blue">[root@lab ~]# yum repolist</font> Lists the repository ID, name, and number of packages it provides for each enabled repository<br><br>


Displaying Package Information<br>
<font color="blue">yum info <i>package_name</i></font><br>




<b>Packages infos</b><br>
<font color="blue">yumdb info <i>package_name</i></font> query the Yum database for alternative and useful information about a package. This command provides additional information about a package, including the checksum of the package (and algorithm used to produce it, such as SHA-256),<br><br>


<b>Listing Files Contained in a Package</b><br>
repoquery is a program for querying information from yum repositories similarly to rpm queries<br>
<font color="blue">repoquery --list <i>package_name</i></font><br><br>


<b>Yum Cache</b><br>
By default, yum deletes downloaded data files when they are no longer needed after a successful operation. However, you can enable
caching, so that the package files downloaded by yum stay in cache directories.<br>
Yum stores temporary files in the <font color="blue">/var/cache/yum/$basearch/$releasever/</font> directory<br>
You can find the values for the $basearch and $releasever variables in the output of the yum version command<br><br>

To change the default cache location, modify the cachedir option in the [main] section of the   <font color="blue">/etc/yum.conf</font> configuration file.<br><br>

To retain the cache of packages after a successful installation, add the following text to the [main] section of <font color="blue">/etc/yum.conf</font>.
<font color="green">keepcache = 1</font><br>


To download and install repositories from the Red Hat Network (RHN), a current subscription is required<br><br>


<b>Local Repository</b><br>
<font color="blue">#createrepo  <i>directory</i></font> make a directory to be  packages repository<br>
NB: createrepo package must be installed and has dependencies with these packages (deltarpm , python-deltarpm)<br><br>

<font color="blue">[root@lab ~]# yum repolist</font> list of repositories<br>


<h4>Other Operations</h4>

<font color="blue">[root@lab ~]# yum clean all</font> Clean up the temporary repository files <br><br>







