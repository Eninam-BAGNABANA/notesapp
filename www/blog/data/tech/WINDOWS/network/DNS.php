<h3>Configuring DNS Client</h3>

<img height="500" width="900" src="/data/OS/WINDOWS/Network/DNS-01.png"><br><br>


Set-DnsClientServerAddress -InterfaceIndex 12 -ServerAddresses ("172.16.0.10","172.16.0.21")

<h4>Powershell Commands</h4>


<font color="blue">PS C:\Users\user1> Get-DnsClientCache</font> Show DNS Cache<br>
<font color="blue">PS C:\Users\user1> ipconfig /flushdns</font> delete DNS Cache<br>