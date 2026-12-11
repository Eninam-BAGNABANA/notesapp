<h3>Stratégie de groupe</h3>

<p>Stratégie de groupe permet aux administrateurs d’automatiser la configuration des systèmes d’exploitation Windows pour les utilisateurs et les ordinateurs. Vous pouvez utiliser la stratégie de groupe pour : </p>
<ul>
<li>Appliquer des configurations personnalisées ou spécifiques ; 
<li>Déployer des applications logicielles; 
<li>Appliquer des paramètres de sécurité ; 
<li>Appliquer un environnement de bureau standardisé.
</ul>


<h4>Objets de stratégie de groupe</h4> 
<p>Un objet de stratégie de groupe (GPO) est un objet qui contient un ou plusieurs paramètres de stratégie qui appliquent les paramètres de configuration pour les utilisateurs, les ordinateurs ou les deux. Les modèles d’objets de stratégie de groupe (GPO) sont stockés dans SYSVOL et les objets conteneurs des objets de stratégie de groupe (GPO) sont stockés dans le système du domaine Active Directory (AD DS).</p> 


<p>Dans les objets de stratégie de groupe (GPO), vous pouvez définir des paramètres d’ordinateur allant du bureau aux délais de l’économiseur d’écran. Vous pouvez configurer les modifications de stratégie de groupe sur le contrôleur de domaine. Le client de stratégie de groupe télécharge les modifications sur chaque ordinateur client à partir du contrôleur de domaine dans le domaine. Stratégie de groupe utilise des modèles XML pour décrire les paramètres du Registre.</p> 


<h4>Éditeur d’objets de stratégie de groupe </h4>
<p>L’Éditeur d’objets de stratégie de groupe est un composant logiciel enfichable de Microsoft Management Console (MMC) que vous utilisez pour créer des paramètres de stratégie de groupe dans les objets de stratégie de groupe (GPO). Vous pouvez ouvrir l’Éditeur de stratégie de groupe locale via la ligne de commande en utilisant la commande gpedit.msc. </p>




<h4>Paramètres de stratégie de groupe </h4>
<p>Un paramètre de stratégie de groupe est le composant le plus précis de la stratégie de groupe. Il définit un paramètre de configuration spécifique à appliquer à un objet (un ordinateur, un utilisateur, ou les deux) au sein d’AD DS. La stratégie de groupe a des milliers de paramètres configurables qui peuvent concerner presque tous les domaines de l’environnement informatique. Cependant, vous ne pouvez pas appliquer tous les paramètres à toutes les versions de Windows Server et des systèmes d’exploitation Windows. Chaque nouvelle version introduit de nouveaux paramètres et de nouvelles fonctions qui s’appliquent uniquement à cette version spécifique. Si un paramètre de stratégie de groupe est appliqué à un ordinateur qui ne peut pas le traiter, celui-ci l’ignore simplement. </p>


<h4>Structure des paramètres de stratégie de groupe </h4>
<p>Le tableau suivant décrit les catégories de paramètres qui se trouvent dans chacune des zones de configuration utilisateur et ordinateur de l’Éditeur d’objets de stratégie de groupe.</p> <br>


La plupart des paramètres dans la section Modèles d’administration ont trois états différents : <br>

<font color="blue">Non configuré</font>. L’objet de stratégie de groupe ne modifie pas la configuration existante de ce paramètre particulier pour l’utilisateur ou l’ordinateur. <br>
<font color="blue">Activé</font>. Le paramètre de stratégie est appliqué. <br>
<font color="blue">Désactivé</font>. Le paramètre de stratégie est rétabli. <br>

<p>Dans un nouvel objet de stratégie de groupe (GPO), tous les paramètres sont réglés sur Non configuré. Les sections stratégies et préférences sont traitées plus en détail dans les leçons suivantes. </p>


<h4>Stockage des objets de stratégie de groupe (GPO)</h4> 
<p>AD DS stocke les paramètres et les informations d’un objet de stratégie de groupe (GPO) dans deux composants différents, qui à leur tour sont stockés dans deux emplacements différents : </p>

<p>Modèle de stratégie de groupe Les modèles de stratégie de groupe contiennent les paramètres que vous configurez. Le modèle de stratégie de groupe est stocké dans le SYSVOL du contrôleur de domaine auquel vous êtes connecté, puis il se duplique dans le reste des contrôleurs de domaine pour le domaine. L’emplacement du modèle de stratégie de groupe se trouve dans <font color="blue">%Racinesystème%\SYSVOL\Domaine\Stratégies\GPOGUID</font>, où GPOGUID est l’identificateur global unique (GUID) de l’objet de stratégie de groupe (GPO). Lorsque vous créez un objet de stratégie de groupe (GPO), SYSVOL stocke le modèle de stratégie de groupe, et AD DS stocke le conteneur de stratégie de groupe. </p>

<p>Conteneur de stratégie de groupe Le conteneur de stratégie de groupe est un objet Active Directory stocké dans la base de données Active Directory dans le conteneur système/stratégies dans la partition du domaine. Chaque conteneur de stratégie de groupe comprend un attribut GUID qui identifie l’objet unique dans AD DS. Le conteneur de stratégie de groupe définit les attributs de base de l’objet de stratégie de groupe (GPO), tels que les liens et les numéros de version, mais ne contient aucun des paramètres. Par défaut, lors d’une actualisation de stratégie de groupe, les extensions côté client de stratégie de groupe (ESC) appliquent uniquement les paramètres des objets de stratégie de groupe (GPO) pour les objets de stratégie de groupe (GPO) nouveaux ou mis à jour. </p>


<p>Après la création d’objets de stratégie de groupe (GPO) et la configuration des paramètres que vous souhaitez appliquer, vous devez les lier à des sites, à des domaines ou à des unités d’organisation. Les objets de stratégie de groupe (GPO) s’appliquent dans un ordre spécifique qui peut déterminer quels paramètres s’appliquent aux objets. Lorsque vous créez le domaine Active Directory, deux stratégies par défaut sont automatiquement créées. Vous pouvez utiliser ces stratégies pour fournir un mot de passe et les paramètres de sécurité, à la fois pour le domaine et les contrôleurs de domaine.</p> 
 


<h4>Lier des GPO </h4>
Après avoir créé un objet de stratégie de groupe (GPO) et défini tous les paramètres que vous souhaitez qu’il applique, l’étape suivante consiste à lier la stratégie à un objet Active Directory. Un lien vers un objet de stratégie de groupe (GPO) est la connexion logique de la stratégie à un objet. Vous pouvez le lier uniquement aux types d’objets suivants : 
Sites 
Domaines 
Unités d’organisation 
Vous ne pouvez pas directement lier les objets de stratégie de groupe (GPO) à des utilisateurs, des groupes ou des ordinateurs. Vous ne pouvez ne pas non plus lier les objets de stratégie de groupe (GPO) aux conteneurs système dans AD DS, y compris Builtin, les ordinateurs, les utilisateurs ou les comptes de services administrés. Les utilisateurs et les ordinateurs situés dans ces conteneurs système Active Directory reçoivent les paramètres de stratégie de groupe depuis les objets de stratégie de groupe (GPO) que vous liez au niveau de domaine. 


<h4>Comment les paramètres de stratégie de groupe s’appliquent-ils ? </h4>
<p>Les composants client (appelés extensions côté client de stratégie de groupe) initialisent la stratégie de groupe en demandant des objets de stratégie de groupe au contrôleur de domaine qui les a authentifiés. </p>
<p>Les extensions côté client de stratégie de groupe interprètent et appliquent les paramètres de stratégie. Windows 10 applique les paramètres d’ordinateur lorsque l’ordinateur démarre et les paramètres utilisateur lorsque vous vous connectez à l’ordinateur. </p> 


<h4>Les paramètres ordinateur et paramètres utilisateur sont actualisés à intervalles réguliers et configurables.</h4> 
<p>Par défaut, l’intervalle d’actualisation est de 90 minutes, plus une durée aléatoire allant jusqu’à 30 minutes. Cependant, vous pouvez modifier l’intervalle d’actualisation en configurant un paramètre de stratégie de groupe. Pour les paramètres de l’ordinateur, le paramètre de l’intervalle d’actualisation est situé dans le nœud <font color="blue">Configuration ordinateur\Stratégies\Modèles d’administration\Système\Stratégie de groupe</font>. Les paramètres utilisateur se trouvent dans les paramètres correspondants sous Configuration utilisateur. Les paramètres de sécurité sont une exception à l’intervalle d’actualisation. La section des paramètres de sécurité de stratégie de groupe s’actualise au moins toutes les 16 heures. L’intervalle d’actualisation des paramètres de sécurité n’est pas configurable par le biais de stratégie de groupe, mais vous pouvez le modifier dans le Registre. </p>





<h4>Ordre de traitement d’une stratégie de groupe </h4>
<p>Lorsqu’un ordinateur démarre ou lorsqu’un utilisateur se connecte, le client de stratégie de groupe examine l’emplacement de l’objet ordinateur ou utilisateur dans AD DS et évalue les objets de stratégie de groupe (GPO) dans les étendues qui incluent l’ordinateur ou l’utilisateur. Les extensions côté client appliquent les paramètres de stratégie depuis ces objets de stratégie de groupe (GPO). Les objets de stratégie de groupe (GPO) sont classés par ordre, en commençant par les stratégies liées au site, puis celles liées au domaine, et enfin par celles liées aux unités d’organisations</p>


<h4>Filtrage des paramètres de stratégie de groupe </h4>
<p>Pour filtrer les utilisateurs et les ordinateurs qui possèdent un objet de stratégie de groupe (GPO) appliqué, vous pouvez utiliser deux méthodes différentes : le filtrage de sécurité et les filtres WMI. </p>


<h4>Utilisation du filtrage de sécurité pour modifier l’étendue d’un groupe </h4>
<p>Bien que vous puissiez utiliser les options Appliqué et Bloquer l’héritage pour contrôler l’application des objets de stratégie de groupe (GPO) à des sites, des domaines et des unités d’organisation, vous pourriez avoir besoin d’appliquer les objets de stratégie de groupe (GPO) uniquement à certains groupes d’utilisateurs ou à certains ordinateurs plutôt qu’à tous les utilisateurs ou à tous les ordinateurs dans l’étendue de l’objet de stratégie de groupe (GPO). Bien qu’il n’est pas possible de lier un objet de stratégie de groupe (GPO) directement à un groupe de sécurité, il existe un moyen d’appliquer les objets de stratégie de groupe (GPO) à des groupes de sécurité spécifiques.  
Chaque objet de stratégie de groupe dispose d’une liste de contrôle d’accès (ACL) qui définit ses autorisations. Deux autorisations, Autoriser la lecture et Autoriser l’application de la stratégie de groupe, sont nécessaires pour qu’un GPO s’applique à un utilisateur ou à un ordinateur</p>


<h4>Utilisation de filtres WMI </h4>
<p>WMI est une technologie de gestion des infrastructures qui permet aux administrateurs de surveiller et de contrôler la gestion des objets dans un réseau. Une requête WMI permet de filtrer des systèmes en fonction des caractéristiques, notamment la mémoire vive (RAM), la capacité du disque, la version du système d’exploitation et le niveau de Service Pack. Étant donné que vous pouvez utiliser WMI pour afficher la plupart des propriétés de chaque objet d’un ordinateur, la liste des attributs que vous pouvez utiliser dans une requête WMI est pratiquement illimitée. Vous pouvez écrire des requêtes WMI en utilisant WMI Query Language (WQL). </p> 





<h2>Configuration des ordinateurs de bureau d’entreprise en utilisant la stratégie de groupe </h2>
 
 
<p>Vous pouvez mettre en place des environnements de bureau standardisés au sein de votre entreprise en utilisant des paramètres de stratégie de groupe tels que des modèles d’administration, des paramètres de sécurité, et le cas échéant, le déploiement de logiciels à installer et des programmes de mise à jour des applications. Il est important que vous sachiez configurer ces paramètres de sorte que vous puissiez configurer les paramètres utilisateur de votre ordinateur selon les stratégies de votre société. </p>  



Nouveaux paramètres de modèles d’administration dans Windows 10 


<h4>Windows Update</h4> 
<p>Le service Windows vous permet de recevoir les nouvelles fonctionnalités dès qu’elles sont disponibles. Vous pouvez différer les mises à niveau, spécifier le type de mises à jour des fonctionnalités à recevoir et contrôler les redémarrages automatiques lors de l’utilisation des éditions Windows 10 Professionnel ou 
Windows 10 Entreprise. Vous pouvez modifier ce paramètre via la stratégie de groupe dans <font color="blue">Configuration ordinateur/Stratégies/Modèles d’administration/Composants Windows/Windows Update/Différer Windows Update</font>. </p> 

<p>Vous pouvez contrôler la bande passante maximale de téléchargement et configurer la qualité de service (QoS) utilisée par l’Optimisation de la distribution de Windows Update. Vous pouvez configurer ces paramètres dans <font color="blue">Configuration ordinateur/Stratégies/Modèles d’administration/Composants Windows/Optimisation de la distribution</font>. </p> 




<h4>Windows Insider </h4>
<p>Les entreprises veulent un environnement de production stable, dans lequel le département informatique peut garantir que seules les modifications autorisées sont effectuées. Permettre aux utilisateurs de télécharger de nouveaux builds de Windows 10 n’est pas une option dans ces cas. Vous pouvez contrôler si les utilisateurs ont accès au contrôle d’Insider dans les Options avancées pour Windows Update. Les 
paramètres se trouvent dans <font color="blue">Configuration ordinateur/Stratégies/Modèles d’administration/Composants Windows/Collecte des données et versions d’aperçu</font>. </p> 


<h4>Microsoft Passport </h4>
En tant que nouvelle fonctionnalité de sécurité de Windows 10, Microsoft Passport vous permet de sécuriser les utilisateurs qui se connectent à Windows 10 à l’aide de Windows Hello ou d’un code PIN, à la place des mots de passe. Vous pouvez configurer : 
Que ces ordinateurs doivent utiliser Microsoft Passport lorsque les utilisateurs se connectent. 
Ou utiliser un dispositif biométrique. 
La complexité du code PIN.  
Pour les utilisateurs, les paramètres se trouvent dans <font color="blue">Configuration utilisateur/Stratégies/Modèles d’administration/Composants Windows/Microsoft Passport for Work</font>. Pour les ordinateurs, les paramètres se trouvent dans <font color="blue">Configuration ordinateur/Stratégies/Modèles d’administration/Composants Windows/Microsoft Passport for Work</font>. 

<h4>Microsoft Edge</h4> 
Le nouveau navigateur intégré de Windows 10 présente 10 paramètres que vous pouvez configurer pour un ordinateur ou un utilisateur. Pour les utilisateurs, les paramètres se trouvent dans Configuration utilisateur/Stratégies/Modèles d’administration/Composants Windows/Microsoft Edge. Pour les ordinateurs, les paramètres se trouvent dans <font color="blue">Configuration ordinateur/Stratégies/Modèles d’administration/Composants Windows/Microsoft Edge</font>.  
Vous pouvez configurer : 
Que les scripts s’exécutent. 
L’utilisation du gestionnaire de mot de passe. 
Les fenêtres contextuelles. 
Cookies. 
La liste des sites Enterprise Mode pour la compatibilité. 
Permettre à des sites Web intranet de s’exécuter dans Internet Explorer pour la compatibilité. 





<h4>Déploiement d’une application </h4>
<p>Sur les tablettes qui pourraient n’avoir qu’un seul volume, vous pouvez configurer que les applications puissent être stockées sur des volumes non-système, tels que des disques externes ou des cartes SD (Secure Digital). Vous pouvez également contrôler si les données de l’application peuvent être stockées sur des volumes non-système. Les paramètres pour le déploiement de l’application se trouvent dans <font color="blue">Configuration ordinateur/Stratégies/Modèles d’administration/Composants Windows/Déploiement de packages d’application</font>. </p> 


<h4>UE-V </h4>
<p>Vous pouvez configurer la manière dont se produira la synchronisation des paramètres utilisateur depuis les applications Office 2013 et Office 2016, y compris les applications Microsoft Office 365. Pour les utilisateurs, les paramètres se trouvent dans <font color="blue">Configuration utilisateur/Stratégies/Modèles d’administration/Composants Windows/Microsoft User Experience/Applications</font>. Pour les ordinateurs, les paramètres se trouvent dans <font color="blue">Configuration ordinateur/Stratégies/Modèles d’administration/Composants Windows/Microsoft User Experience/Applications</font>. </p> 



<h4>Papier peint du bureau </h4>
<p>Vous pouvez afficher un bureau de l’entreprise sur les ordinateurs de tous les utilisateurs en configurant le paramètre Papier peint du bureau. Vous trouverez ce paramètre dans <font color="blue">Configuration utilisateur/Stratégies/Modèles d’administration/Bureau/Bureau</font>. Vous pouvez configurer la Convention d’affectation des noms (UNC) ou le chemin d’accès local au papier peint et au style de remplissage du papier peint.</p>  


<h4>Paramètres de l’écran de veille </h4>
Un autre paramètre commun à configurer est l’écran de veille. Il existe plusieurs paramètres pour l’écran de veille. Les paramètres se trouvent dans <font color="blue">Configuration utilisateur/Stratégies/Modèles d’administration/Panneau de configuration/Personnalisation</font>. Vous devez configurer les trois paramètres suivants pour l’écran de veille : 
Activer l’écran de veille Activez ce paramètre. 
Forcer un écran de veille spécifique. Spécifiez l’exécutable que vous souhaitez configurer comme écran de veille. 
Paramètres de l’écran de veille. Configurez le délai, en secondes, avant que l’écran de veille se lance. 
Un autre paramètre commun à configurer est Un mot de passe protège l’écran de veille. Si ce paramètre est défini, les utilisateurs doivent déverrouiller leur ordinateur lorsqu’ils désactivent l’écran de veille. 





<h4>Paramètres de l’Explorateur de fichiers </h4>
Pour veiller à ce que les utilisateurs aient la même expérience lors de l’utilisation de l’Explorateur de fichiers, vous pouvez configurer de nombreux paramètres liés à l’Explorateur de fichiers. Il s’agit notamment des types suivants : 
Paramètres pour les versions précédentes 
Désactivation des vignettes et mise en cache des vignettes 
Réduction du ruban au démarrage 
Affichage de la barre de menus. 
Configuration de la Corbeille. 
Vous trouverez les paramètres de l’Explorateur de fichiers dans <font color="blue">Configuration utilisateur/Stratégies/ Modèles d’administration/Composants Windows/Explorateur de fichiers</font>. 


<h4>Exécuter ces programmes à l’ouverture de la session utilisateur </h4>
<p>Il existe plusieurs méthodes de configuration des programmes pour qu’ils démarrent automatiquement lorsque les utilisateurs se connectent. Vous pouvez configurer des tâches et des scripts programmés. En outre, vous pouvez configurer ce paramètre pour exécuter des programmes spécifiques lorsqu’un utilisateur se connecte. Le paramètre est situé dans <font color="blue">Configuration utilisateur/Stratégies/Modèles d’administration/Système/Ouverture de session</font>. Lors de la configuration de ce paramètre, vous créez une liste de programmes que vous souhaitez exécuter. Vous devez spécifier le chemin d’accès local ou UNC complet, sauf si l’exécutable est situé dans <font color="blue">%racinesystèmet%</font>. </p> 


<h4>Afficher les messages d’état très détaillés </h4>
<p>Plus vous configurez de paramètres à l’aide de stratégie de groupe, plus le temps de connexion des utilisateurs sera important. Par défaut, les utilisateurs ne verront le message de bienvenue que pendant une période prolongée, jusqu’à ce que le bureau charge. Si vous souhaitez afficher des messages d’état très détaillés pendant la connexion, activez le paramètre situé dans <font color="blue">Configuration ordinateur/Stratégies/ Modèles d’administration/Système</font>. Lorsque vous activez ce paramètre, au lieu du message de bienvenue, l’utilisateur verra un message pour chaque extension côté client qui applique les paramètres. </p> 


<h4>Paramètres de Windows Update </h4>
<p>Vous pouvez configurer des ordinateurs pour utiliser un serveur Services WSUS (Windows Server Update Services) au lieu de Microsoft Update par défaut. Vous pouvez également configurer d’autres paramètres associés à Windows Update. Les paramètres de configuration Windows Update se trouvent dans <font color="blue">Configuration ordinateur/Stratégies/Modèles d’administration/Composants Windows/Windows Update</font>.  </p>



<h4>Paramètres du navigateur </h4>
<p>Il existe plusieurs paramètres pour configurer Internet Explorer et Microsoft Edge. La majorité de ces paramètres configurent Internet Explorer. Vous pouvez configurer presque tous les paramètres d’Internet Explorer via la stratégie de groupe. Les paramètres se trouvent dans <font color="blue">Configuration utilisateur/Stratégies/ Modèles d’administration/Composants Windows/Internet Explorer</font>. </p>
