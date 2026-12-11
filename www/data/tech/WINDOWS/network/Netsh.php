<h3>Netsh Tool</h3>


<h4></h4>

<font color="blue">
Netsh interface ipv4 set address name="Local Area Connection" source=static addr=10.10.0.10 mask=255.255.255.0 gateway=10.10.0.1<br><br>

Netsh interface ipv4 set dns name=”Local Area Connection” source=static addr=10.12.0.1<br><br>

Netsh interface ipv4 add dns name=”Local Area Connection” 10.12.0.2 index=2<br><br>

</font>

Les commandes de l’exemple montrent la syntaxe de commande netsh pour définir l’adresse IPv4 et les serveurs DNS pour une interface réseau. 