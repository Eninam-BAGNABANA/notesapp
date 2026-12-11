<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>
<h3>VLAN Trunking Protocol (VTP)</h3>
<p>VTP (VLAN Trunking Protocol) is a Cisco proprietary protocol used by Cisco switches to exchange VLAN information.
With VTP, you can synchronize VLAN information (like VLAN ID or VLAN name) with switches inside the same VTP domain.</p>


<p>To better understand the true value of VTP, consider an example network with 100 switches.
Without VTP, if you want to create a VLAN on each switch,you would have to manually enter commands to create the VLAN on each switch!
VTP enables you to create the VLAN only on one switch.</p>


<p>That switch can then propagate information about that VLAN to each switch on a network and cause other switches to create that VLAN too. Likewise,if you want to delete a VLAN, you only need   to delete it on one switch, and the change is automatically propagated to every other switch inside the same VTP domain. </p> 

<h4>VTP Modes</h4>
<ul>
<li>Master Mode (Server)
<li>Client Mode 
<li>Transparent Mode
</ul>


<h4>Mode Transparent</h4>
1) Par défaut, un switch Cisco est en mode serveur lorsque VTP est activé. <BR> <BR>

2) Lorsqu'un switch est VTP serveur, on peut modifier/créer/effacer un VLAN dans la base locale (fichier vlan.dat).  <BR>
En cas de changement, la base locale est alors propagée vers tous les VTP serveur/client du domaine VTP. <BR> <BR>

3) Le VTP client renseigne sa base locale de VLANs en se synchronisant sur les autres switches du domaine VTP et s'il est mis hors tension,  <BR>
il perd toutes ces informations. Il n'est pas possible de modifier/créer/effacer un VLAN sur un client VTP. <BR> <BR>

4) Sur un VTP client transparent, il est possible de modifier/créer/effacer un VLAN dans la base locale mais à la différence des autres modes VTP, <BR> 
les changements effectués sur un client transparent ne seront pas propagés. Cette information reste locale au switch.  <BR>
D'autre part, le client transparent n'accepte aucune modification annoncée par les switches serveur/client du domaine VTP.  <BR>
En revanche, le client transparent transmet les annonces VTP qu'il reçoit vers les autres switches serveur/client. <BR><br>

<h4>Configurations</h4>

<font color="red">Syntax</font><BR>
<font color="blue">
LAB-SW(config)#vtp mode <i>vtp-mode</i><BR>
LAB-SW(config)#vtp domain <i>vtp-domain</i><BR><BR>
</font>


<font color="red">Examples</font><BR>
<font color="blue">
Master(config)#vtp mode server <BR>
Master(config)#vtp domain <i>CISCO</i> <BR> <BR>
S1(config)#vtp mode client <BR>
S1(config)#vtp domain <i>CISCO</i> <BR> <BR>
Transparent(config)#vtp mode transparent  <BR>
Transparent(config)#vtp domain <i>CISCO</i> <BR>
</font>


<h4>Displaying Settings</h4>
<font color="blue">
SWITCH-AP#sh vtp status<BR>
SWITCH-AP#sh vtp counters<BR>
SWITCH-AP#sh vtp password<BR> </font>