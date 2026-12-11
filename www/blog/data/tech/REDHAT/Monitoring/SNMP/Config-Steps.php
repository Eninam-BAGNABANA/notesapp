<h3>Configuration Steps</h3>

<h4>Files and Directories</h4>
<font color="blue">/etc/snmp/</font> : Configuration Directory<br>
<font color="blue">/etc/snmp/snmpd.conf</font> : Principal Configuration File<br><br>


<h4>/etc/snmp/snmpd.conf Editing Steps</h4>
<font color="green">
<ol>
<li>Configuration des communautés autorisées à communiquer avec le serveur
<li>Création des groupes d'accès et leurs Relations avec  les communautés
<li>Création des vues (OID explorables)
<li>Relations entre les vues et les groupes d'accès
</ol></font>

<h4>Configuration des communautés</h4>
Toutes les machines ou tous les réseaux autorisés à communiquer avec le serveur doivent y être configurés<br><br>

<fieldset><legend><font color="red">Syntax</font></legend>
com2sec  <i>security-name</i>      <i>Hostname-or-IP</i>        <i>Community (password)</i>
</fieldset>

<br><br>
<font color="red">Examples</font><br><br>
<font color="blue">com2sec Local localhost xPzrWf</font> # Authorise Itself connections with "xPzrWf" password<br><br>

<font color="blue">com2sec LocalNet 10.0.0.0/24 public</font> # Authorise all hosts of 10.0.0.0/24 network connections with "public" password<br><br>
<font color="blue">com2sec LocalNet 10.0.0.11 XZw23</font> # Authorise host 10.0.0.11 connections with "XZw23" password<br><br>
<font color="blue">com2sec LocalNet rhgui XZw23</font> # Authorise host "rhgui" connections with "XZw23" password<br><br>



<h4>Création des groupes d'accès</h4>

<fieldset><legend><font color="red">Syntax</font></legend>
group <i>GROUPNAME</i> <i>security-model</i> <i>security-name</i>
</fieldset>

<br><br>
security-model<br>
v1 for Version 1<br>
v2c for Version 2<br>
any for any Version<br><br>

<font color="red">Examples</font><br><br>



<h4>Création des vues</h4>
Configuration des arborescences accessibles

<fieldset><legend><font color="red">Syntax</font></legend>

view    <i>view-name</i>      included     <i>Subtree</i>  
</fieldset>

<br><br>
#       name           incl/excl     subtree         mask(optional)<br>

view    <i>view-name</i>      included        .1<br><br>

<font color="red">Examples</font><br><br>
view    systemview    included   .1.3.6.1.2.1.1<br>
view    systemview    included   .1.3.6.1.2.1.25.1.1<br>
view    AllView       included        .1<br>
view mib2   included  .iso.org.dod.internet.mgmt.mib-2 fc




<h4>Relations entre les vues et les groupes d'accès</h4>

<fieldset><legend><font color="red">Syntax</font></legend>

access <i>Groupname</i> "" <i>security-model</i> <i>security-Level</i> <i>prefix</i> <i>read-view-name</i> <i>write-view-name</i> <i>Notification</i>
</fieldset>

<br><br>
security-model<br>
any (For any version)<br><br>

security-Level<br>
- noauth<br><br>


prefix<br>
- exact<br><br>

read-view-name<br>
- view-name<br>
- none<br>
- all<br><br>

write-view-name<br>
- view-name<br>
- none<br>
- all<br><br>

Notification<br>
-none<br><br>








#       group          context sec.model sec.level prefix read   write  notif<br>
#access  notConfigGroup ""      any       noauth    exact  systemview none none<br>

access RWGroup "" v2c noauth exact <i>view-name</i> none none<br>

<font color="red">Examples</font><br><br>

access ROGroup "" v2c noauth exact AllView none none<br>
access RWGroup "" v2c noauth exact AllView none none<br>