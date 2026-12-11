
<h3>Red Hat Package Manager (RPM)</h3>

Rpm don’t manage dependencies<br><br>
 
<font color="blue">rpm –qa</font> all installed packages list<br>
<font color="blue">rpm –qf <mark>script or binary file</mark></font> give which installed package create a script or binary file<br>
<font color="blue">rpm –ivh package - -nodeps</font> dependencies ignorance installation<br>
<font color="blue">rpm –qi <mark>packagename</mark></font> to display information about package<br>
<font color="blue">rpm –ql <mark>packagename</mark></font> liste des fichiers installés par un package<br>
<font color="blue">rpm –qR <mark>packagename</mark></font> liste des dépendances d un package<br>
<font color="blue">rpm –i <mark>packagename</mark></font>   installe un package<br>
<font color="blue">rpm –e <mark>packagename</mark></font>   desinstalle un package (no .rpm at end)<br>
<font color="blue">rpm -q --info <mark>package_name</mark></font>  information concernant un package<br>
<font color="blue">rpm –U <mark>packagename</mark></font> mise a jour du package<br>
<font color="blue">rpm -i kernel</font> installe un nouveau noyau<br><br>

rpm –option package<br>
options<br>
i install<br>
v verbal dit ce qu’il fait lors des étapes<br>
h show progression<br>
q query<br>
U update<br>
