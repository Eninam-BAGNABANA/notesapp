<h3>DirectAccess</h3> 
 
<p>DirectAccess permet aux utilisateurs distants d’accéder en toute sécurité aux ressources de leur organisme, telles que les serveurs de messagerie, les dossiers partagés ou les sites Web internes. DirectAccess propose également les avantages suivants :</p>

<font color="green">
<ul>
<li>Connectivité toujours activée
<li>Connectivité transparente. 
<li>Accès bidirectionnel 
<li>Gestion à distance des clients DirectAccess. 	 
<li>Sécurité optimisée. 
<li>Solution intégrée.
</ul>
</font>


<h4>Prise en charge de DirectAccess avec Windows 10</h4>

<p>La fonctionnalité DirectAccess dans Windows 10 active l’accès à distance homogène aux ressources intranet, sans voir besoin d’établir au préalable une connexion VPN initiée par l’utilisateur. La fonctionnalité DirectAccess garantit également une connectivité transparente à l’infrastructure d’applications pour les utilisateurs internes et les utilisateurs à distance.</p>

<p>À la différence des VPN traditionnels qui nécessitent l’intervention de l’utilisateur pour établir une connexion à un intranet, DirectAccess permet à toutes les applications de l’ordinateur client d’avoir un accès complet aux ressources intranet. DirectAccess vous permet également de spécifier les ressources et les applications côté client qui sont limitées en ce qui concerne l’accès à distance.</p>


Pour déployer et configurer DirectAccess, votre organisme doit prendre en charge les composants d’infrastructure suivants : 
<font color="green">
<ul>
<li>Serveur DirectAccess 
<li>Clients DirectAccess. 
<li>Serveur d’emplacement réseau 
<li>Ressources internes 
<li>Un domaine AD DS 
<li>Une stratégie de groupe 
<li>Infrastructure à clé publique (PKI) -Optionnel pour le réseau interne 
<li>Serveur DNS (Domain Name System) 
<li>Table de stratégie de résolution de noms (NRPT)
</ul>
</font>


<h4>Serveur DirectAccess</h4>
<p>Un serveur DirectAccess peut être un ordinateur qui exécute les systèmes d’exploitation Windows Server 2012 R2 ou Windows Server 2012, joint à un domaine qui accepte les connexions des clients DirectAccess et qui établit les communications avec les ressources intranet. Ce serveur fournit les services d’authentification pour les clients DirectAccess et agit comme point de terminaison de mode de tunnel IPsec pour le trafic externe. Le rôle de serveur d’accès à distance de Windows Server 2012 R2 permet la centralisation de l’administration, de la configuration et du contrôle de la connectivité DirectAccess et VPN.</p>


<h4>Clients DirectAccess.</h4> 
<p>Un client DirectAccess peut être un ordinateur de domaine qui exécute les éditions Education ou Entreprise de Windows 7, Windows 8 ou Windows 10. Les ordinateurs qui exécutent les systèmes d’exploitation client Windows ne peuvent fonctionner que comme clients DirectAccess.</p>
