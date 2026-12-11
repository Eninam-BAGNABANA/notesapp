<h1>Chapter 05: Managing Windows 10 with Group Policy</h1>

<hr>
<h2>Sommaire</h2>
Lesson 1: Overview of Group Policy<br>
Lesson 2: Configuring Windows 10 devices with GPOs<br>

<hr>
Although you can perform individual computer administration and configuration tasks, it is usually more efficient to implement your planned configuration settings by using GPOs. Group Policy provides an infrastructure for centralized configuration management of both Windows operating systems and the apps that run on them.
<br><br>

<b>GPOs</b><br>
A GPO is an object containing policy settings that apply configuration settings for users, computers, or both. GPO templates are stored in SYSVOL, and GPO container objects are stored in Active Directory Domain Services (AD DS). You can manage GPOs by using the Group Policy Management Console (GPMC). Within the GPMC, you can open and edit a GPO by using the Group Policy Management Editor window. You link GPOs to Active Directory objects such as domains and organizational units (OUs), and you apply settings to the objects within them. You cannot link GPOs to groups directly, although you can use security filtering or item-level targeting to filter policy applications based on group memberships<br><br>


<b>Group Policy Object Editor</b><br>
Group Policy Object Editor is a Microsoft Management Console (MMC) snap-in that you use for creating Group Policy settings within GPOs. When you edit a GPO from the GPMC, the Group Policy Object Editor opens automatically. You also can open the Local Group Policy Editor via the command-line by using the gpedit.msc command.
<br><br>

Objectives<br> 
Dans une société, le maintien d’un environnement informatique cohérent est un défi. Les administrateurs ont besoin d’un mécanisme pour configurer et appliquer les paramètres et les restrictions utilisateur et ordinateur. Stratégie de groupe peut fournir cette cohérence en permettant aux administrateurs de gérer et d’appliquer les paramètres de configuration de manière centralisée. <br><br>


Stratégie de groupe permet aux administrateurs d’automatiser la configuration des systèmes d’exploitation Windows pour les utilisateurs et les ordinateurs. Vous pouvez utiliser la stratégie de groupe pour : 
Appliquer des configurations personnalisées ou spécifiques ; 
Déployer des applications logicielles; 
Appliquer des paramètres de sécurité ; 
Appliquer un environnement de bureau standardisé. <br><br>


<b>Objets de stratégie de groupe</b> <br>
Un objet de stratégie de groupe (GPO) est un objet qui contient un ou plusieurs paramètres de stratégie qui appliquent les paramètres de configuration pour les utilisateurs, les ordinateurs ou les deux. Les modèles d’objets de stratégie de groupe (GPO) sont stockés dans SYSVOL et les objets conteneurs des objets de stratégie de groupe (GPO) sont stockés dans le système du domaine Active Directory (AD DS). <br><br>


Dans les objets de stratégie de groupe (GPO), vous pouvez définir des paramètres d’ordinateur allant du bureau aux délais de l’économiseur d’écran. Vous pouvez configurer les modifications de stratégie de groupe sur le contrôleur de domaine. Le client de stratégie de groupe télécharge les modifications sur chaque ordinateur client à partir du contrôleur de domaine dans le domaine. Stratégie de groupe utilise des modèles XML pour décrire les paramètres du Registre. <br><br>


<b>Éditeur d’objets de stratégie de groupe</b> <br>
L’Éditeur d’objets de stratégie de groupe est un composant logiciel enfichable de Microsoft Management Console (MMC) que vous utilisez pour créer des paramètres de stratégie de groupe dans les objets de stratégie de groupe (GPO). Vous pouvez ouvrir l’Éditeur de stratégie de groupe locale via la ligne de commande en utilisant la commande gpedit.msc. <br><br>


Paramètres de stratégie de groupe <br>
Un paramètre de stratégie de groupe est le composant le plus précis de la stratégie de groupe. Il définit un paramètre de configuration spécifique à appliquer à un objet (un ordinateur, un utilisateur, ou les deux) au sein d’AD DS. La stratégie de groupe a des milliers de paramètres configurables qui peuvent concerner presque tous les domaines de l’environnement informatique. Cependant, vous ne pouvez pas appliquer tous les paramètres à toutes les versions de Windows Server et des systèmes d’exploitation Windows. Chaque nouvelle version introduit de nouveaux paramètres et de nouvelles fonctions qui s’appliquent uniquement à cette version spécifique. Si un paramètre de stratégie de groupe est appliqué à un ordinateur qui ne peut pas le traiter, celui-ci l’ignore simplement. <br><br>


Structure des paramètres de stratégie de groupe <br>
Le tableau suivant décrit les catégories de paramètres qui se trouvent dans chacune des zones de configuration utilisateur et ordinateur de l’Éditeur d’objets de stratégie de groupe. <br><br>


La plupart des paramètres dans la section Modèles d’administration ont trois états différents : <br>
Non configuré. L’objet de stratégie de groupe ne modifie pas la configuration existante de ce paramètre particulier pour l’utilisateur ou l’ordinateur. 
Activé. Le paramètre de stratégie est appliqué. 
Désactivé. Le paramètre de stratégie est rétabli. 
Dans un nouvel objet de stratégie de groupe (GPO), tous les paramètres sont réglés sur Non configuré. Les sections stratégies et préférences sont traitées plus en détail dans les leçons suivantes. <br><br>


Stockage des objets de stratégie de groupe (GPO) <br>
AD DS stocke les paramètres et les informations d’un objet de stratégie de groupe (GPO) dans deux composants différents, qui à leur tour sont stockés dans deux emplacements différents : 
Modèle de stratégie de groupe Les modèles de stratégie de groupe contiennent les paramètres que vous configurez. Le modèle de stratégie de groupe est stocké dans le SYSVOL du contrôleur de domaine auquel vous êtes connecté, puis il se duplique dans le reste des contrôleurs de domaine pour le domaine. L’emplacement du modèle de stratégie de groupe se trouve dans %Racinesystème%\SYSVOL\Domaine\Stratégies\GPOGUID, où GPOGUID est l’identificateur global unique (GUID) de l’objet de stratégie de groupe (GPO). Lorsque vous créez un objet de stratégie de groupe (GPO), SYSVOL stocke le modèle de stratégie de groupe, et AD DS stocke le conteneur de stratégie de groupe. 
Conteneur de stratégie de groupe Le conteneur de stratégie de groupe est un objet Active Directory stocké dans la base de données Active Directory dans le conteneur système/stratégies dans la partition du domaine. Chaque conteneur de stratégie de groupe comprend un attribut GUID qui identifie l’objet unique dans AD DS. Le conteneur de stratégie de groupe définit les attributs de base de l’objet de stratégie de groupe (GPO), tels que les liens et les numéros de version, mais ne contient aucun des paramètres. Par défaut, lors d’une actualisation de stratégie de groupe, les extensions côté client de stratégie de groupe (ESC) appliquent uniquement les paramètres des objets de stratégie de groupe (GPO) pour les objets de stratégie de groupe (GPO) nouveaux ou mis à jour. <br><br>



Après la création d’objets de stratégie de groupe (GPO) et la configuration des paramètres que vous souhaitez appliquer, vous devez les lier à des sites, à des domaines ou à des unités d’organisation. Les objets de stratégie de groupe (GPO) s’appliquent dans un ordre spécifique qui peut déterminer quels paramètres s’appliquent aux objets. Lorsque vous créez le domaine Active Directory, deux stratégies par défaut sont automatiquement créées. Vous pouvez utiliser ces stratégies pour fournir un mot de passe et les paramètres de sécurité, à la fois pour le domaine et les contrôleurs de domaine. <br><br>
 


Lier des GPO <br>
Après avoir créé un objet de stratégie de groupe (GPO) et défini tous les paramètres que vous souhaitez qu’il applique, l’étape suivante consiste à lier la stratégie à un objet Active Directory. Un lien vers un objet de stratégie de groupe (GPO) est la connexion logique de la stratégie à un objet. Vous pouvez le lier uniquement aux types d’objets suivants : 
Sites 
Domaines 
Unités d’organisation 
Vous ne pouvez pas directement lier les objets de stratégie de groupe (GPO) à des utilisateurs, des groupes ou des ordinateurs. Vous ne pouvez ne pas non plus lier les objets de stratégie de groupe (GPO) aux conteneurs système dans AD DS, y compris Builtin, les ordinateurs, les utilisateurs ou les comptes de services administrés. Les utilisateurs et les ordinateurs situés dans ces conteneurs système Active Directory reçoivent les paramètres de stratégie de groupe depuis les objets de stratégie de groupe (GPO) que vous liez au niveau de domaine. <br><br>


Comment les paramètres de stratégie de groupe s’appliquent-ils ? 
Les composants client (appelés extensions côté client de stratégie de groupe) initialisent la stratégie de groupe en demandant des objets de stratégie de groupe au contrôleur de domaine qui les a authentifiés. 
Les extensions côté client de stratégie de groupe interprètent et appliquent les paramètres de stratégie. Windows 10 applique les paramètres d’ordinateur lorsque l’ordinateur démarre et les paramètres utilisateur lorsque vous vous connectez à l’ordinateur.  <br><br>


Les paramètres ordinateur et paramètres utilisateur sont actualisés à intervalles réguliers et configurables. 
Par défaut, l’intervalle d’actualisation est de 90 minutes, plus une durée aléatoire allant jusqu’à 30 minutes. Cependant, vous pouvez modifier l’intervalle d’actualisation en configurant un paramètre de stratégie de groupe. Pour les paramètres de l’ordinateur, le paramètre de l’intervalle d’actualisation est situé dans le nœud Configuration <font color="blue">ordinateur\Stratégies\Modèles d’administration\Système\Stratégie de groupe</font>. Les paramètres utilisateur se trouvent dans les paramètres correspondants sous Configuration utilisateur. Les paramètres de sécurité sont une exception à l’intervalle d’actualisation. La section des paramètres de sécurité de stratégie de groupe s’actualise au moins toutes les 16 heures. L’intervalle d’actualisation des paramètres de sécurité n’est pas configurable par le biais de stratégie de groupe, mais vous pouvez le modifier dans le Registre. <br><br>


Ordre de traitement d’une stratégie de groupe <br>
Lorsqu’un ordinateur démarre ou lorsqu’un utilisateur se connecte, le client de stratégie de groupe examine l’emplacement de l’objet ordinateur ou utilisateur dans AD DS et évalue les objets de stratégie de groupe (GPO) dans les étendues qui incluent l’ordinateur ou l’utilisateur. Les extensions côté client appliquent les paramètres de stratégie depuis ces objets de stratégie de groupe (GPO). Les objets de stratégie de groupe (GPO) sont classés par ordre, en commençant par les stratégies liées au site, puis celles liées au domaine, et enfin par celles liées aux unités d’organisations<br><br>


Filtrage des paramètres de stratégie de groupe <br>
Pour filtrer les utilisateurs et les ordinateurs qui possèdent un objet de stratégie de groupe (GPO) appliqué, vous pouvez utiliser deux méthodes différentes : le filtrage de sécurité et les filtres WMI. <br><br>


Utilisation du filtrage de sécurité pour modifier l’étendue d’un groupe 
Bien que vous puissiez utiliser les options Appliqué et Bloquer l’héritage pour contrôler l’application des objets de stratégie de groupe (GPO) à des sites, des domaines et des unités d’organisation, vous pourriez avoir besoin d’appliquer les objets de stratégie de groupe (GPO) uniquement à certains groupes d’utilisateurs ou à certains ordinateurs plutôt qu’à tous les utilisateurs ou à tous les ordinateurs dans l’étendue de l’objet de stratégie de groupe (GPO). Bien qu’il n’est pas possible de lier un objet de stratégie de groupe (GPO) directement à un groupe de sécurité, il existe un moyen d’appliquer les objets de stratégie de groupe (GPO) à des groupes de sécurité spécifiques.  
Chaque objet de stratégie de groupe dispose d’une liste de contrôle d’accès (ACL) qui définit ses autorisations. Deux autorisations, Autoriser la lecture et Autoriser l’application de la stratégie de groupe, sont nécessaires pour qu’un GPO s’applique à un utilisateur ou à un ordinateur<br><br>


Utilisation de filtres WMI <br>
WMI est une technologie de gestion des infrastructures qui permet aux administrateurs de surveiller et de contrôler la gestion des objets dans un réseau. Une requête WMI permet de filtrer des systèmes en fonction des caractéristiques, notamment la mémoire vive (RAM), la capacité du disque, la version du système d’exploitation et le niveau de Service Pack. Étant donné que vous pouvez utiliser WMI pour afficher la plupart des propriétés de chaque objet d’un ordinateur, la liste des attributs que vous pouvez utiliser dans une requête WMI est pratiquement illimitée. Vous pouvez écrire des requêtes WMI en utilisant WMI Query Language (WQL).  <br><br>



Configuration des ordinateurs de bureau d’entreprise en utilisant la stratégie de groupe <br>
 
 
Vous pouvez mettre en place des environnements de bureau standardisés au sein de votre entreprise en utilisant des paramètres de stratégie de groupe tels que des modèles d’administration, des paramètres de sécurité, et le cas échéant, le déploiement de logiciels à installer et des programmes de mise à jour des applications. Il est important que vous sachiez configurer ces paramètres de sorte que vous puissiez configurer les paramètres utilisateur de votre ordinateur selon les stratégies de votre société.  <br><br>


Nouveaux paramètres de modèles d’administration dans Windows 10 <br><br>

<?php include("notes/windows/security/gpo-config.php"); ?>





