

<h4>Les Niveaux de privilege</h4>
Router>   User mode         Mode Privilege 1<br>
Router#   Privileged mode   Mode Privilege 15<br><br>


En realité les modes de fonctionnement d'un routeur vont de 1,2,3 ....15<br>
Mais les modes 2-14 sont souvent cachés pour nous<br>

enable secret cisco<br>
username cisco privilege 15 secret cisco<br>


<font color="blue">enable secret level 7 <i>pass</i></font> //Activer le Mode 7 et affecter un mot de passe<br>

<font color="blue">LAB-R2>enable 7</font> access Privilege 7 mode<br>

<font color="red">Display Current Privilege Mode</font><br>
<font color="blue">LAB-R2#sh privilege</font><br>
Current privilege level is 7<br><br>


<font color="red">Give access to Level 7 User to configure interfaces</font><br>
<font color="blue">privilege exec level 7 conf t</font>  //conf t using<br>
<font color="blue">privilege configure level 7 interface</font> // Interface sub mode using<br>
<font color="blue">privilege configure all level 7 interface</font> // all interfaces config using<br><br>

<font color="red">Give access to Level 7 User to show run</font><br>
<font color="blue">privilege exec level 7 sh run</font><br><br>

On PC: Configure addressing<br>
ip <i>IP</i> <i>mask</i> <i>gateway</i><br>
ip 192.168.1.2 255.255.255.0 192.168.1.1<br>
