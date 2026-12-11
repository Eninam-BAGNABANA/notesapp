
<h3>Dynamic NAT</h3>

Le NAT dynamique translate une adresse privée avec une adresse IP publique appartenant à un pool d’adresses. <br>
L’adresse IP publique utilisée pour la translation n’est donc pas toujours la même. <br>
S’il n’y a pas assez d’adresses IP publiques disponibles les utilisateurs devront attendre qu’une adresse se libère pour pouvoir être translaté.<br><br>


<h4>Exemple de  Configuration</h4>

Example 1<br>
<font color="blue">
LAB(config)#ip nat pool ABC 11.0.0.7  11.0.0.9  netmask 255.255.255.0<br>
LAB(config)#access-list 1 permit any<br>
LAB(config)#ip nat inside source list 1 pool ABC<br><br>

ISP2(config)#int f0/0<br>
ISP2(config-if)#ip nat inside<br>
ISP2(config-if)#int s0/0/0 <br>
ISP2(config-if)#ip nat outside<br><br><br>

</font>

Example 2 (Using Overload for multiple access with one address)<br>
<font color="blue">
LAB(config)#ip nat pool ABC 11.0.0.7  11.0.0.9  netmask 255.255.255.0<br>
LAB(config)#access-list 1 permit any<br>
LAB(config)#ip nat inside source list 1 pool ABC overload <br><br>

ISP2(config)#int f0/0<br>
ISP2(config-if)#ip nat inside<br>
ISP2(config-if)#int s0/0/0 <br>
ISP2(config-if)#ip nat outside<br><br>

</font>



Example 2 (Using Overload for multiple access with one address)<br>
<font color="blue">
LAB(config)#ip nat pool mypool 198.18.184.105 198.18.184.110 netmask 255.255.255.248<br>
LAB(config)#access-list 1 permit 192.168.100.16 0.0.0.15<br>
LAB(config)#ip nat inside source list 1 pool mypool overload<br><br>
</font>
