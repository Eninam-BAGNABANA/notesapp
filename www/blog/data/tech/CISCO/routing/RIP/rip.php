

<h3>Routing Information Protocol (RIP)</h3>

<p>RIP diffuse des mises à jour de routage complètes à intervalles réguliers de 30s. </p> 


<h4>Syntax</h4>
 
<font color="blue">(config)#router rip  </font> Activation du Protocole RIP  <BR><BR>
<font color="blue">(config-router)#version <i>n</i> </font> n=1 or 2. Choix de la version <BR><BR>
<font color="blue">(config-router)#network <i>RIP-neigbhor-network</i></font> Déclaration des réseaux connectés aux interfaces du routeur  <BR> <BR>
<font color="blue">(config-router)#default-metric <i>n</i></font>  Maximum de sauts, n est le nombre de sauts RIP maximum  <BR><BR>

<font color="blue">(config-router)#auto-summary </font> Summarize networks (Default Option) <BR><BR>

<font color="blue">(config-router)#no auto-summary </font> Deactivate networks summarization<BR><BR>


<fieldset><legend><font color="red"><B>Example </B></font></legend>
R3(config)#router rip  <BR>
R3(config-router)#version 2  <BR>
R3(config-router)#network 10.0.0.4  <BR>
R3(config-router)#network 192.168.3.0  <BR>
R3(config-router)#network 192.168.4.0  <BR>
R3(config-router)#no auto-summary  <BR>  <BR>
</fieldset>


<h4>Commands</h4>
 
<font color="blue">#show ip route rip </font> : Visualisation des routes apprises par RIP  <BR><BR>  <BR>
