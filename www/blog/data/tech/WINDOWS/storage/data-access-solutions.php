
<p>Aujourd'hui, les utilisateurs ne sont pas limités uniquement à l'utilisation d'ordinateurs appartenant à l'entreprise ; ils utilisent généralement leurs propres appareils pour accéder aux données de l'entreprise. Les systèmes d'exploitation Windows 10, Windows 8 et Windows Server 2012 R2 ont plusieurs nouvelles fonctionnalités, telles que les dossiers de travail, qui sont utiles dans les scénarii BYOD (Bring Your Own Device, apportez votre propre appareil). En outre, le stockage des données évolue à présent, en passant d'emplacements de stockage classiques, comme des serveurs locaux, à des solutions de stockage sur le cloud.</p>

<p>Chaque appareil que vous utilisez, que ce soit à des fins professionnelles ou personnelles, a besoin d'un certain type d'accès aux données. Dans les environnements professionnels, il est important de gérer l'accès aux données. L'accès aux données requiert une authentification et une autorisation.</p>


<h4>Défis pour l’accès aux données pour les types de périphériques multiples</h4>
<p>Par le passé, les entreprises n’autorisaient l’accès aux applications et aux données de l’entreprise qu’aux utilisateurs enregistrés ou connectés avec un compte de domaine provenant d’appareils qui appartiennent à l’entreprise et d’appareils membres du domaine. Cependant, ceci est en train de changer et les entreprises passent d'une approche centrée sur l'appareil à une approche plus conviviale, centrée sur l'humain. Aujourd'hui, les utilisateurs souhaitent pouvoir travailler depuis n'importe où en utilisant leurs propres appareils, en exécutant des applications de l'entreprise et en accédant aux données de l'entreprise depuis ces appareils.</p>


Les nouveaux défis pour les départements informatiques comprennent : 

Permettre aux utilisateurs de travailler sur les appareils de leur choix, tout en fournissant un accès cohérent aux ressources de l'entreprise. 

Unifier l'environnement et proposer des applications unifiées et une gestion des appareils qui appartiennent à l'entreprise et des appareils membres de domaines ainsi que des appareils BYOD.  

La protection des données de l’entreprise, l’application des stratégies de l'entreprise et les exigences de conformité et de gestion des risques, indépendamment de l'endroit où les données sont accessibles, ou à partir de quel appareil. 




<h4>Défis pour l’accès aux données pour les périphériques non reliés au domaine</h4>
<p>Par le passé, les utilisateurs pouvaient uniquement utiliser des ordinateurs connectés au réseau local (LAN) pour accéder aux données de l'entreprise. Cependant, avec l'évolution de la technologie mobile et l'évolution des besoins de l'entreprise, les utilisateurs souhaitent aujourd'hui pouvoir travailler de partout en ayant accès à l'ensemble de leurs ressources de travail. L'accès sans fil est disponible de presque partout, et les utilisateurs préfèrent les nouveaux appareils, tels que les ordinateurs portables convertibles, les tablettes et les smartphones, aux ordinateurs de bureau et portables traditionnels. Les utilisateurs emploient souvent leurs propres appareils pour accéder aux données de l'entreprise et le scénario BYOD est fréquent. Par conséquent, les utilisateurs veulent toujours pouvoir utiliser les applications de l'entreprise et accéder aux données depuis leurs appareils. Le fait d’avoir des copies locales des données de l’entreprise sur les appareils des utilisateurs représente un défi pour les services IT, puisque le personnel doit s’assurer que les données disponibles, et leur accès depuis les appareils, sont conformes aux stratégies de l'entreprise et aux pratiques de sécurité.</p> 


<h4>Solutions d’accès aux données</h4>
<font color="green">
<ul>
<li>Windows To Go
<li>Virtual Desktop Infrastructure
<li>Protocole ouvert de gestion des appareils mobiles. 
<li>Web Application Proxy. 
<li>Dossiers de travail 
<li>Suppression à distance des données d’entreprise
</ul>
</font>


<p><font color="red">Windows To Go</font>. Windows To Go est une fonctionnalité d'entreprise de Windows 8.1 et versions ultérieures qui vous permet d'installer le système d'exploitation Windows sur une clé USB, puis de démarrer l'appareil depuis cette clé USB. Vous pouvez personnaliser Windows To Go et le faire adhérer au domaine, pour disposer du même environnement que lorsque le système d'exploitation Windows est installé localement. Vous pouvez démarrer votre appareil avec Windows To Go et travailler depuis un environnement approuvé par l'entreprise, tout en gardant les données personnelles présentes sur l'appareil intactes.</p>

<p><font color="red">Virtual Desktop Infrastructure</font>. Le rôle des Services Bureau à Distance de Windows Server 2012 R2 met en place la Virtual Desktop Infrastructure (VDI), qui accueille plusieurs bureaux virtuels. Ces bureaux virtuels peuvent inclure Windows 8.1 et les ordinateurs virtuels ultérieurs auxquels vous pouvez vous connecter à partir de tout appareil. Les bureaux virtuels offrent une expérience similaire à une installation locale de Windows 8.1 ou version ultérieure. Vous pouvez utiliser les applications de l'entreprise et accéder aux données de l'entreprise depuis un bureau virtuel, mais vous devez disposer d'une connectivité réseau à partir de votre appareil vers un bureau virtuel.</p>


<p><font color="red">Protocole ouvert de gestion des appareils mobiles</font>. Vous pouvez utiliser ce protocole pour gérer les appareils mobiles après leur inscription dans le système de gestion. Microsoft a mis en place l'assistance pour le protocole ouvert de gestion des appareils mobiles (MDM) sous Windows 10 et Windows 8.1 ; il peut être utilisé pour gérer les tablettes et les autres appareils BYOD avec des produits de gestion des appareils mobiles non-Microsoft. Le protocole ouvert MDM prend en charge des fonctionnalités telles que la collecte d'inventaire, la gestion des paramètres, la gestion des applications, un certificat d'approvisionnement, le Wi-Fi, la gestion de profil de réseau privé virtuel (VPN), et la protection des données.</p>


<p><font color="red">Web Application Proxy</font>. Vous pouvez utiliser la fonctionnalité de proxy d'application Web pour la publication des applications Web à partir d'un réseau d'entreprise vers un réseau externe. Cela permet aux utilisateurs connectés à un réseau externe d'accéder et d'utiliser les applications Web d'une entreprise depuis n'importe quel appareil.</p>


<p><font color="red">Dossiers de travail</font> Vous pouvez utiliser la fonctionnalité Dossiers de travail pour synchroniser les données du serveur de fichiers Windows Server 2012 R2 d'une entreprise sur votre appareil. La fonctionnalité Dossiers de travail est semblable aux Fichiers hors connexion ; vous pouvez en effet accéder aux Dossiers de travail et en modifier le contenu sans avoir de connectivité réseau et les changements seront synchronisés une fois la connectivité réseau restaurée.</p> 


<p><font color="red">Suppression à distance des données d’entreprise Dans un scénario BYOD</font>, les utilisateurs accèdent aux données de l'entreprise à partir d'appareils qui contiennent également leurs données personnelles. L'une des caractéristiques de suppression à distance des données d’entreprise est de traiter les données de l'entreprise différemment que les données personnelles. Un administrateur peut configurer les données de l'entreprise qui doivent être chiffrées sur un appareil. Cela garantit que, si un utilisateur quitte l’entreprise ou perd son appareil, les données de l’entreprise sur l’appareil deviennent automatiquement inaccessibles ou sont complètement supprimées, tandis que les données personnelles de l’utilisateur restent intactes.</p>



