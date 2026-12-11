<h3>Outils de résolution des problèmes de IPv4</h3>


Utilisez les outils suivants pour résoudre IPv4 :
<ul>
<li>Ipconfig
<li>Ping 
<li>Tracert 
<li>Pathping 
<li>Telnet 
<li>Netstat 
<li>Moniteur de ressources 
<li>Diagnostics réseau de Windows 
<li>Observateur d’événements
</ul>

<p>Ce sujet se concentre sur les outils qui permettent aux stagiaires d’identifier et de résoudre les problèmes de connectivité IP entre les hôtes. Un module ultérieur discute de la résolution de noms, mais vous pouvez introduire le concept à ce point.</p>


Parmi les nouvelles applets de commande Windows PowerShell figurent notamment :
<ul>
<li>Get-NetAdapter 
<li>Restart-NetAdapter 
<li>Get-NetIPInterface 
<li>Get-NetIPAddress 
<li>Get-NetRoute 
<li>Get-NetConnectionProfile 
<li>Get-DNSClientCache 
<li>Get-DNSClientServerAddress 
<li>Register-DnsClient 
<li>Set-DnsClient 
<li>Set-DnsClientGlobalSetting 
<li>Set-DnsClientServerAddress 
<li>Set‑NetIPAddress 
<li>Set‑NetIPv4Protocol 
<li>Set‑NetIPInterface 
<li>Test-Connection 
<li>Test-NetConnection 
<li>Resolve-DNSName
</ul>


<p>Passez en revue les applets de commande Windows PowerShell figurant sur la diapositive. En même temps, établissez des parallèles entre la fonctionnalité des applets de commande et les outils de ligne de commande. Par exemple, Get NetIPAddress est similaire à Ipconfig sans aucune option et Get DNSClientCache est similaire à Ipconfig/displaydns.</p>



De nombreuses commandes PowerShell sont similaires aux outils traditionnels de ligne de commande.<br><br>

Pour vérifier la configuration du réseau :<br>
Windows PowerShell : Get-NetIPAddress <br>
Ligne de commande : ipconfig<br><br>


Pour vérifier le routage : <br>
Windows PowerShell : Test-NetConnection –TraceRoute <br>
Ligne de commande : tracert<br><br>


Pour vérifier une réponse :<br>
Windows PowerShell : Test-NetConnection <br>
Ligne de commande : ping<br><br>

PowerShell dispose de nombreux outils qui correspondent aux outils de ligne de commande utilisés dans le passé.












