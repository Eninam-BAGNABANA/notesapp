
<h3>Red Hat Package Manager (RPM)</h3>

Rpm don’t manage dependencies<br><br>

<h4>Commands</h4>
<font color="blue">[root@lab ~]# rpm –qa</font> all installed packages list<br>
<font color="blue">[root@lab ~]# rpm –qf <i>script or binary file</i></font> give which installed package create a script or binary file<br>
<font color="blue">[root@lab ~]# rpm –ivh package - -nodeps</font> dependencies ignorance installation<br>
<font color="blue">[root@lab ~]# rpm –qi <i>packagename</i></font> to display information about package<br>
<font color="blue">[root@lab ~]# rpm –ql <i>packagename</i></font> liste des fichiers installés par un package<br>
<font color="blue">[root@lab ~]# rpm –qR <i>packagename</i></font> liste des dépendances d un package<br>
<font color="blue">[root@lab ~]# rpm –i <i>packagename</i></font>   installe un package<br>
<font color="blue">[root@lab ~]# rpm –e <i>packagename</i></font>   desinstalle un package (no .rpm at end)<br>
<font color="blue">[root@lab ~]# rpm -q --info <i>package_name</i></font>  information concernant un package<br>
<font color="blue">[root@lab ~]# rpm –U <i>packagename</i></font> mise a jour du package<br>
<font color="blue">[root@lab ~]# rpm -i kernel</font> installe un nouveau noyau<br><br>


<hr>
<h4>rpm Command</h4>
<font color="blue">[root@lab ~]# rpm –<i>option</i> <i>package</i></font><br>
<font color="red">options</font><br>
i install<br>
v verbal dit ce qu’il fait lors des étapes<br>
h show progression<br>
q query<br>
U update<br>
