
<h3>Red Hat Package Manager (RPM)</h3>

<p>L'outil rpm est utilisé pour installer les packages dont on connait le chemin d'accès (URL)</p>

rpm tool don’t manage dependencies<br><br>

<h4>Syntax</h4>
<font color="blue">[root@lab ~]# rpm –<i>option</i> <i>package</i></font>
<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/packages/RPM/cmd-rpm"> [+]</a><br>

<h4>Examples</h4>
<font color="blue">[root@lab ~]# rpm –i /var/ftp/rpm/MySQL-python-1.2.3-0.3.c1.1.el6.i686.rpm</font> Local file<br>
<font color="blue">[root@lab ~]# rpm –i http://mirror.cisp.com/CentOS/6/os/i386/Packages/MySQL-python-1.2.3-0.3.c1.1.el6.i686.rpm</font> Online Repository File<br>


<font color="blue">[root@redhat ~]# rpm -ivh /DATA/DVD/BaseOS/Packages/mailx-12.5-29.el8.x86_64.rpm</font><br><br>



<h4>Some Syntaxes</h4>
<font color="blue">[root@lab ~]# rpm –qa</font> all installed packages list<br>
<font color="blue">[root@lab ~]# rpm –qf <i>script or binary file</i></font> give which installed package create a script or binary file<br>
<font color="blue">[root@lab ~]# rpm –ivh package --nodeps</font> dependencies ignorance installation<br>
<font color="blue">[root@lab ~]# rpm –qi <i>packagename</i></font> to display information about package<br>
<font color="blue">[root@lab ~]# rpm –ql <i>packagename</i></font> liste des fichiers installés par un package<br>
<font color="blue">[root@lab ~]# rpm –qR <i>packagename</i></font> liste des dépendances d un package<br>
<font color="blue">[root@lab ~]# rpm –i <i>packagename</i></font>   installe un package<br>
<font color="blue">[root@lab ~]# rpm –e <i>packagename</i></font>   desinstalle un package (no .rpm at end)<br>
<font color="blue">[root@lab ~]# rpm -q --info <i>package_name</i></font>  information concernant un package<br>
<font color="blue">[root@lab ~]# rpm –U <i>packagename</i></font> mise a jour du package<br>
<font color="blue">[root@lab ~]# rpm -i kernel</font> installe un nouveau noyau<br><br>



