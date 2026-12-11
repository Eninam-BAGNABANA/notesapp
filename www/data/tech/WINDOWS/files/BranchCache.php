<h3>BranchCache</h3>

<p>BranchCache réduit l’utilisation du réseau sur les connexions WAN entre les succursales et le siège par la mise en cache localement les fichiers fréquemment utilisés sur les ordinateurs de la succursale. BranchCache améliore les performances des applications qui utilisent l’un des protocoles suivants </p>


<font color="green">
<ul>
<li>	HTTP ou HTTPS. Ces protocoles sont utilisés par les navigateurs Web et d’autres applications. 
<li>	Protocole SMB, y compris le protocole de trafic SMB signé. Ce protocole est utilisé pour accéder à des dossiers partagés. 
<li>	Service de transfert intelligent en arrière-plan (BITS) BITS est un composant Windows qui distribue du contenu à partir d’un serveur à des clients en n’utilisant que la bande passante réseau inactive. Microsoft System Center Configuration Manager utilise également BITS. 
</ul></font>



<img src="/data/OS/WINDOWS/Files/Branchcache-01.png">

<p><font color="blue">Mode de cache distribué.</font> Dans ce mode, les ordinateurs clients des succursales téléchargent du contenu à partir des serveurs de contenu dans le bureau principal ou le Cloud, puis le cache pour les autres ordinateurs de la même filiale. Le mode de cache distribué ne requiert pas de serveur dans la filiale.</p>


<p><font color="blue">Mode de cache hébergé.</font> Dans ce mode, les ordinateurs clients des succursales téléchargent du contenu à partir des serveurs de contenu du bureau principal ou du Cloud, et un serveur de cache hébergé récupère le contenu auprès des clients. Le serveur de cache hébergé met ensuite en cache le contenu pour d’autres ordinateurs clients.</p>