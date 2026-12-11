<h3>Powershell</h3>

Exemples d’utilisation des applets de commande <br><br>

Windows PowerShell :<br><br>

<font color="blue">
New-NetIPAddress –InterfaceAlias “Local Area Connection” –IPAddress 10.10.0.10 
-PrefixLength 24 -DefaultGateway 10.10.0.1<br><br>


Set-DNSClientServerAddresses –InterfaceAlias “Local Area Connection” 
-ServerAddresses 10.12.0.1,10.12.0.2<br><br>
</font>


Les commandes de l’exemple montrent la syntaxe Powershell pour définir l’adresse IPv4 et les serveurs DNS pour une interface réseau. 
