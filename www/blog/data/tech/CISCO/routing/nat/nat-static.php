

<h3>Static NAT</h3>

Le NAT statique translate une adresse IP privée avec toujours la même adresse IP public. <br>
S’il y a 4 utilisateurs nécessitant une translation d’adresse, il faudra donc utiliser 4 adresses IP publiques.<br><br>

Exemple de  Configuration<br>
<font color="blue">
ISP2(config)#ip nat inside source static 172.16.1.2 11.0.0.2<br>
ISP2(config)#int f0/0<br>
ISP2(config-if)#ip nat inside<br>
ISP2(config-if)#int s0/0/0<br>
ISP2(config-if)#ip nat outside<br><br>
</font>

<p>Le NAT Statique permet d'acceder a une machine depuis l'exterieur en faisant usage de l'adresse publique qui a ete utilisee pour le NAT</p>