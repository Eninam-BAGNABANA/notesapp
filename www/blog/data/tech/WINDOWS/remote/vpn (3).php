<h3>VPN</h3> 
<p>Les connexions VPN permettent aux utilisateurs qui travaillent hors site, par exemple, à la maison, sur un site client, ou depuis un point d’accès sans fil public, d’accéder à un serveur sur le réseau privé d’un organisme en utilisant l’infrastructure d’un réseau public, par exemple comme Internet. La différence entre DirectAccess et VPN, du point de vue d’un utilisateur, est que lorsque vous utilisez DirectAccess, les clients se connectent automatiquement à partir d’Internet au réseau interne. Toutefois, en utilisant une connexion VPN, les clients doivent démarrer le logiciel client VPN, lancer une connexion VPN puis fournir les informations d’identification exigées par le serveur VPN à des fins d’authentification et d’autorisation. L’infrastructure exacte du réseau partagé ou public n’a pas d’importance car cette connexion fonctionne logiquement comme si les données étaient envoyées sur une liaison privée dédiée.</p>

<p>Les organismes peuvent envisager de remplacer la technologie VPN par DirectAccess après la migration de leurs serveurs d’accès à distance vers le système d’exploitation Windows Server 2012 R2 et celles de leurs ordinateurs clients vers Windows 10. Cependant, les connexions VPN sont toujours incluses dans Windows 10 comme une option pour les organismes qui décident encore d’utiliser la technologie VPN pour l’accès à distance.</p>



<h4>Configuration de l’accès VPN aux réseaux distants</h4>
Qu’est-ce qu’un VPN ? 
<p>Un VPN fournit une connexion point à point entre les composants d’un réseau privé via un réseau public, comme Internet, par exemple. Les protocoles de tunneling permettent à un client VPN d’établir et de gérer une connexion au port virtuel d’écoute d’un serveur VPN. 
Pour émuler une liaison privée, les données sont chiffrées afin d’assurer la confidentialité. Les paquets qui sont interceptés sur le réseau public sont indéchiffrables sans clés de chiffrement.</p>


<h4>Propriétés des connexions VPN</h4>
Les connexions VPN ont les propriétés suivantes : 

<font color="green">
<ul>
<li>Encapsulation.. 
<li>Authentification. L’authentification des connexions VPN prend les trois formes suivantes : 
<li>Authentification au niveau utilisateur à l’aide de l’authentification PPP (Point-to-Point Protocol). 
<li>Authentification au niveau ordinateur à l’aide du protocole IKE (Internet Key Exchange. 
<li>Authentification de l’origine des données et intégrité des données. 
<li>Chiffrement des données.. 
</ul></font>