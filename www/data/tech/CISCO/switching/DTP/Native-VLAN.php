<h3>The Native VLAN</h3>

<h4>Native Vlan </h4>
Le native Vlan est le vlan sur lequel une trame dont le vlan n'est pas spécifié est transféré  <BR>
Par mesure de sécurité modifier le native vlan en choisissant pour Vlan natif un Vlan auquel on n'affecte pas d'interfaces  <BR>  <BR>




<h4>Changing or Modifying the Trunk Native VLAN</h4>


The default Native VLAN is VLAN 1<BR><BR>


<p>You can change the trunk port native VLAN from VLAN 1, which many people do for security reasons. To change the native VLAN, use the following command:</p>

<font color="blue">S1(config-if)#switchport trunk native vlan <i>VLAN-ID</i> </font> <BR>  <BR>

<font color="blue">S1(config-if)#switchport trunk native vlan 4 </font> <BR>  <BR>


<font color="blue">S1(config-if)#switchport trunk native vlan ? </font><BR>
<1-4094> VLAN ID of the native VLAN when this port is in trunking mode <BR><BR>
	
<font color="blue">S1(config-if)#switchport trunk native vlan 4</font> <BR><BR>


So we’ve changed our native VLAN on our trunk link to 4, and by using the show <BR>
running-config command, I can see the configuration under the trunk link: <BR> <BR>



