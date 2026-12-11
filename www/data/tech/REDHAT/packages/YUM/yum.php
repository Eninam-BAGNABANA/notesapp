<h3>Yellowdog Updater Modified (YUM)</h3>

<h4>Features</h4>

<ol>
<li>Install rpm packages from rpm repositories
<li>Dependencies Management
</ol>


<p>By default Red Hat has his repositories which are accessible after RHN (Red Hat Network) subscription, but we are able to create our own repository on ftp server or locally on machine</p>

<p>NB: le programme yum va vérifier la liste des dépôts (sites internet de stockage des paquets) dans les fichiers d’extension '.repo' du dossier  <font color="blue">/etc/yum.repos.d/</font> puis y va chercher les packages nécessaires à l’installation du software. Par défaut il existe dans le système le fichier <font color="blue">/etc/yum.repos.d/redhat.repo</font> on peut en créer d’autres et c’est préférable car si on ajoute des dépôts dans le fichier par défaut, on risque de les perdre lors d’une mise à jour du système.</p>




<h4>Packages Installation</h4>

<font color="blue">[root@lab ~]# yum install <i>package_name</i></font><br>
<font color="blue">[root@lab ~]# yum install <i>package_name</i> <i>package_name</i>…</font><br>
<font color="blue">[root@lab ~]# yum remove <i>package_name…</i></font> remove a package<br><br>
<font color="blue">[root@lab ~]# yum groupinstall <i>package_group</i></font> : Install Packages Group<br>


<h4>Update packages </h4>

Check available updates of all installed packages<br>
<text ID="cmd">[root@lab ~]# yum check-update</text> <br><br>

Check available updates of a specific package<br>
<text ID="cmd">[root@lab ~]# yum check-update <i>package_name</i></text>  <br><br>


Update a single package <br>
<text ID="cmd">[root@lab ~]# yum update <i>package_name</i></text>  <br>
NB: you can use the -y option to automatically answer yes to any questions that yum asks<br><br>


Update all packages and their dependencies<br>
<text ID="cmd">[root@lab ~]# yum update</text> <br><br>



<h4>Search packages</h4>

<font color="blue">[root@lab ~]# yum search <i>term</i></font>  search all RPM package names, descriptions and summaries. displays the list of matches for each term
NB: The yum search command is useful for searching for packages you do not know the name of, but for which you know a related term.<br><br>
Example<br>
<font color="blue">[root@lab ~]# yum search nmap</font><br><br>


<h4>List packages </h4>
yum list and related commands provide information about packages, package groups, and repositories<br>
Example: yum list abrt-addon\* abrt-plugin\*  search packages which name begin with  abrt-addon or abrt-plugin<br><br>

<font color="blue">[root@lab ~]# yum list all </font> Lists all installed and available packages<br>
<font color="blue">[root@lab ~]# yum list installed</font> Lists all packages installed on your system<br>
<font color="blue">[root@lab ~]# yum list available</font> Lists all available packages in all enabled repositories.<br>
<font color="blue">[root@lab ~]# yum grouplist</font> Lists all package groups<br>
<font color="blue">[root@lab ~]# yum repolist</font> Lists the repository ID, name, and number of packages it provides for each enabled repository<br><br>


<h4>Displaying Package Information</h4>
<font color="blue">[root@lab ~]# yum info <i>package_name</i></font><br><br>


<font color="blue">[root@lab ~]# yumdb info <i>package_name</i></font> query the Yum database for alternative and useful information about a package. This command provides additional information about a package, including the checksum of the package (and algorithm used to produce it, such as SHA-256),<br><br>


<h4>Listing Files Contained in a Package</h4>
repoquery is a program for querying information from yum repositories similarly to rpm queries<br>
<font color="blue">[root@lab ~]# repoquery --list <i>package_name</i></font><br><br>



