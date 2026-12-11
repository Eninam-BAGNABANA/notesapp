<h1>Chap 03 Gestion des profils d'utilisateurs et User State Virtualization</h1>

<hr><h2>Objectifs</h2>
À la fin de ce module, vous serez en mesure d’effectuer les tâches suivantes :
<ul>
<li>Expliquer comment gérer les profils utilisateur et l’état utilisateur ;
<li>Expliquer comment implémenter une virtualisation de l’état utilisateur en utilisant la stratégie de groupe ;
<li>Expliquer comment configurer UE-V ;
<li>Expliquer comment gérer la migration de l’état utilisateur.
</ul>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li>Gestion des profils utilisateur et de l’état utilisateur<a href="#1"><img src="/view/pics/eye.jpg"></a>
<li>Implémentation de User State Virtualization à l’aide de la stratégie de groupe<a href="#2"><img src="/view/pics/eye.jpg"></a>
<li>Configuration d’UE-V <a href="#3"><img src="/view/pics/eye.jpg"></a>
<li>Gestion de User State Migration <a href="#4"><img src="/view/pics/eye.jpg"></a>
</ul>
</font>


<h2 id="1"></h2><hr>
<h2>I.Gestion des profils utilisateur et de l’état utilisateur</h2>

<p>Un utilisateur qui se connecte dans le système d’exploitation Windows doit avoir un état utilisateur. 
L’état utilisateur est capturé dans le profil utilisateur, qui stocke les paramètres utilisateur tels que:</p>

<ul>
<li>Le thème et les données de bureau, 
<li>Les fichiers qui sont stockés dans le dossier Documents, 
<li>Les paramètres économiseur d’écran et les icônes du bureau. 
</ul>


<h4>Les profils utilisateur</h4>
<p>Les profils utilisateur sont créés automatiquement lorsque les utilisateurs se connectent pour la première fois et ils sont basés sur le contenu du modèle utilisateur par défaut. Pour les connexions suivantes, le profil utilisateur existant est utilisé. Un environnement d’utilisateur est également affecté par le contenu du profil commun, qui contient des données qui sont disponibles pour tous les utilisateurs d’un ordinateur.</p>



<p>Si un utilisateur utilise un seul ordinateur, les profils d’utilisateurs locaux sont adéquats. Cependant, pour les utilisateurs qui travaillent à partir de plusieurs ordinateurs dans le même environnement AD DS, vous devez configurer des profils utilisateur itinérants et la redirection de dossiers. Si plusieurs utilisateurs partagent le même compte, ce que nous ne recommandons pas, vous devez configurer le compte avec un profil utilisateur obligatoire, ce qui empêche tout utilisateur de faire des changements persistants dans l’environnement de l’utilisateur.</p>



<h4>Etat Utilisateur</h4>
 
État utilisateur est un terme général qui décrit plusieurs catégories de paramètres et données qui déterminent l’environnement de l’utilisateur. 
 
Vous ne pouvez pas identifier l’état utilisateur dans un fichier ou un paramètre spécifique. 


<p>Au contraire, il présente un ensemble de différents fichiers qui stockent différents paramètres et données. 
Dans le système d’exploitation Windows 10, l’état utilisateur sépare les fichiers, l’environnement et les paramètres des fichiers de l’utilisateur des paramètres qui sont propres au système d’exploitation installé et ceux qui appartiennent à des applications installées. De plus, l’état utilisateur est propre à chaque utilisateur sur un ordinateur, ce qui signifie que chaque utilisateur a son propre état utilisateur qui est indépendant des états utilisateur des autres utilisateurs. L’état utilisateur comprend les données des utilisateurs et leurs paramètres d’application ou de configuration du système d’exploitation.</p>


L’état utilisateur se compose de quatre grandes catégories de données, dont :

<ul>
<li>Paramètres utilisateur
<li>Registre utilisateur
<li>Données d’application Données d’application (ou AppData)
<li>Données utilisateur
</ul>



<h4>Paramètres utilisateur</h4>
Ce composant décrit tous les paramètres personnalisés par un utilisateur après que le système d’exploitation a été installé.



<h4>Registre utilisateur.</h4> 
<p>Ceci est la partie du registre d’un ordinateur qui est propre à chaque utilisateur. La ruche de Registre <font color="blue">KEY_CURRENT_USER (HKCU)</font> stocke les paramètres propres à l’utilisateur actuellement connecté. La clé de Registre HKCU est un lien vers la sous-clé <font color="blue">HKEY_USERS</font> qui correspond à l’utilisateur. La même information est accessible aux deux endroits. Sur les ordinateurs qui exécutent Windows 10, les paramètres de chaque utilisateur sont stockés dans leurs propres fichiers, nommés <font color="blue">Ntuser.dat</font> et <font color="blue">Usrclass.dat</font>. Ces fichiers sont dans le dossier Utilisateurs sur le volume de démarrage. Les paramètres dans la ruche HKCU suivent les utilisateurs ayant un profil itinérant d’un appareil à un autre</p>



<h4>Données d’application Données d’application (ou AppData) </h4>
<p>Est l’un des dossiers qui font partie de l’état utilisateur. Ce dossier contient la plupart des paramètres d’application qui sont propres à un utilisateur. Par exemple, si un utilisateur installe Microsoft Word 2013 et personnalise les paramètres pour répondre à ses besoins, tels que le réglage des paramètres de la barre d’outils, de relecture, ou de langue, Word 2013 stocke ces paramètres dans le dossier Données d’application. Toutes les applications bien conçues doivent stocker leurs données dans le dossier AppData. Toutefois, il est impossible de faire respecter cela, et c’est au développeur de décider où une application stocke ses données.</p>

<p>Dans les versions précédentes du système d’exploitation Windows, le dossier Données d’application stockait les données liées aux applications avec peu ou pas de séparation des paramètres des applications reliées à l’ordinateur ou reliées à l’utilisateur. Depuis Windows 7, le dossier AppData remplace le dossier Données d’application. Il offre un haut degré de séparation des réglages des applications reliées à l’ordinateur et reliées à l’utilisateur. Le dossier AppData est stocké dans le dossier profil utilisateur.</p>



Données utilisateur. 
<p>Ce composant contient toutes les données propres à l’utilisateur, telles que les fichiers. Ce contenu est stocké dans plusieurs sous-dossiers de profils utilisateur, tels que Documents, Favoris, Images et Musique.</p>



Comment un profil utilisateur gère-t-il l’état utilisateur ?
<ul>
<li>Un profil utilisateur contient un état utilisateur
<li>Un profil utilisateur est un ensemble de fichiers et de dossiers. Il est propre à chaque utilisateur
<li>Il est stocké dans le dossier Utilisateurs
</ul>
 



Éléments inclus dans un profil utilisateur
Un profil utilisateur contient les éléments suivants :
 
 
• Partie du Registre propre à l’utilisateur. Les profils utilisateur contiennent le fichier NTuser.dat, qui correspond à la partie du Registre propre à l’utilisateur. Quand un utilisateur se connecte, le système charge ce fichier et le mappe au registre de la sous-arborescence HKEY_CURRENT_USER. NTuser.dat contient les paramètres de l’utilisateur, tels que les paramètres de l’arrière-plan du Bureau et de l’écran de veille.
 
• Ensemble de dossiers. Pour chaque utilisateur qui se connecte, le système d’exploitation crée un sous-dossier distinct portant son nom dans le dossier Utilisateurs. Ce dossier est un conteneur pour les paramètres utilisateur, les paramètres d’application et les données utilisateur. Le contenu est organisé dans divers sous-dossiers tels que AppData, Desktop, Téléchargements et Documents.



<h4>Avantages des profils utilisateur</h4>
<ul>
<li>Les paramètres utilisateur sont permanents
<li>Les profils utilisateur contiennent les paramètres utilisateur, qui les isolent des autres utilisateurs
<li>Les profils utilisateur sont personnels
<li>Les profils utilisateur ne sont pas propres à un ordinateur
</ul>



Types de profils utilisateur

<ul>
<li><font color="blue">Local.</font> Ce type est disponible uniquement sur un ordinateur unique.
<li><font color="blue">Itinérant.</font> Ce type peut se déplacer entre les ordinateurs qui sont membres du domaine.
<li><font color="blue">Obligatoire.</font> Type particulier de profil utilisateur préconfiguré qui ne stocke pas les modifications d’utilisateur entre deux connexions.
<li><font color="blue">Enterprise State Roaming.</font> Ce type permet à une organisation de synchroniser l’expérience utilisateur avec Microsoft Azure Active Directory (AD Azure).
</ul>


Options de réduction de la taille d’un profil
<ul>
<li>Utiliser des quotas pour limiter l’espace qui est disponible pour un utilisateur
<li>Rediriger des dossiers qui contiennent généralement de gros fichiers utilisateur 
<li>Utiliser la stratégie de groupe pour limiter la taille des profils utilisateur
</ul>



<h4>UE-V et dossiers de travail</h4>


Paramètres de stratégie de groupe pour la gestion de profils<br><br>
• Exclure des répertoires dans le profil itinérant. <br>
• Limiter la taille du profil. <br>



<h2 id="2"></h2><hr><h2>II. Mise en oeuvre de la virtualisation de l’état utilisateur à l’aide de la stratégie de groupe</h2>


Qu’est-ce que la virtualisation de l’état utilisateur ?
<p>La Virtualisation de l’état utilisateur est un ensemble de technologies Microsoft qui permettent l’isolement des paramètres utilisateur et des données du système d’exploitation et la synchronisation des informations d’état utilisateur à partir d’ordinateurs individuels vers un emplacement central. </p>



La gestion centralisée de l’état utilisateur offre également les avantages suivants :
<ul>
<li>La possibilité de travailler à partir de différents ordinateurs
<li>La possibilité de travailler lorsqu’il est déconnecté du réseau d’une entreprise.
<li>Migration plus rapide et plus facile à utiliser
<li>Utilisation de données de l’état utilisateur connues sur des dispositifs
</ul>


Redirection de dossiers avec la stratégie de groupe
<p>La Redirection de dossiers est un paramètre de stratégie de groupe qui est le plus souvent utilisé pour la configuration des profils utilisateur. La redirection de dossiers permet aux administrateurs de rediriger des dossiers individuels à partir du profil utilisateur vers un nouvel emplacement</p>



La redirection de dossiers fournit plusieurs avantages : 

<ul>
<li>Le contenu du dossier redirigé est disponible à partir de tout ordinateur dans le domaine
<li>Le contenu des dossiers redirigés n’est pas copié sur l’ordinateur local
<li>Les administrateurs peuvent définir des quotas (limitant l’espace disque) et des autorisations sur les dossiers redirigés
<li>Les dossiers redirigés sont stockés dans des emplacements réseau (partages réseau) et non pas sur les ordinateurs locaux
<li>Le contenu du dossier redirigé peut être sauvegardé de manière centrale parce qu’il n’est pas stocké localement sur les ordinateurs des utilisateurs
</ul>


Avant de commencer le processus de migration, vous devez identifier le contenu à migrer et peut-être ce qui n’est pas à migrer. USMT migre de nombreux paramètres et fichiers de données par défaut, et vous pouvez personnaliser le contenu à migrer en modifiant les fichiers de configuration XML. 
<ul>
<li>Identifier les comptes locaux à migrer 
<li>Identifier les paramètres du système d’exploitation à migrer 
<li>Identifier les types de fichiers, les fichiers et les dossiers à migrer 
<li>Identifier les applications et les paramètres à migrer
</ul> 


<h2 id="3"></h2><hr><h2>III. Configuration d’UE-V </h2>

<?php 
include("/xampp/htdocs/web/one/model/site-vars.php"); 
include($fsroot."learning/notes/windows/users/ue-v.php"); 
?>



<h2 id="4"></h2><hr><h2>IV. Gestion de la migration d’état utilisateur </h2>


<p>Beaucoup d’utilisateurs passent beaucoup de temps à configurer leurs environnements Windows. Ils peuvent personnaliser des éléments tels que le papier peint de bureau, l’apparence des éléments de l’interface utilisateur ou d’autres composants du système d’exploitation et d’application. Ce regroupement de paramètres spécifiques est appelé état utilisateur. L’état utilisateur est une partie importante du processus de migration lorsque vous remplacez un ordinateur ou lorsque vous installez un nouveau système d’exploitation sur un ordinateur. Cette leçon est une introduction à la migration de l’état utilisateur et aux outils et aux méthodes que vous pouvez utiliser dans la planification et la mise en œuvre d’une migration de l’état utilisateur dans un environnement Windows.</p>



<p>Une migration de l’état utilisateur capture les données et les paramètres des ordinateurs existants, connus sous le nom ordinateurs source, et les restaure sur les ordinateurs déployés, connus sous le nom ordinateurs de destination. En général, vous effectuez une migration d’état utilisateur pendant ou après le déploiement d’un nouveau système d’exploitation, tel que Windows 10. Une migration de l’état utilisateur permet aux utilisateurs d’être plus productifs parce qu’ils n’ont pas à passer du temps à reconfigurer les paramètres ou à rechercher des données personnelles après un déploiement, ils peuvent commencer à travailler dans un environnement familier et avec toutes leurs données disponibles. </p>



<p>Dans le scénario remplacer, les ordinateurs source et de destination sont différents. Lors du déploiement de Windows 10 sur les nouveaux ordinateurs, vous pouvez capturer l’état utilisateur à partir des ordinateurs source avant ou après le déploiement de Windows 10 sur les ordinateurs de destination. Une fois que Windows 10 se déploie sur les ordinateurs de destination, vous pouvez restaurer les états utilisateur sur ces ordinateurs. </p>

 

<p>Dans le scénario actualiser, les ordinateurs source et de destination sont les mêmes. Lors de la mise à niveau du système de Windows 10 sur les ordinateurs qui ont des systèmes d’exploitation existants, vous pouvez capturer l’état utilisateur, le stocker dans le stockage temporaire, déployer Windows 10, puis restaurer l’état utilisateur sur les ordinateurs mis à niveau. </p>



<p>Lorsque vous déployez de Windows 10 sur un ordinateur qui a un système d’exploitation Windows pris en charge existant, Windows crée un dossier Windows.old. Vous pouvez migrer les paramètres utilisateur à partir de ce dossier. Windows 10 permet un déploiement non destructif car une installation de Windows 10 n’efface pas la partition cible et il conserve les données à leur emplacement d’origine. Le dossier installation Windows précédent, le dossier Program Files et le dossier Utilisateurs se déplacent vers le dossier Windows.old, tandis que les données de l’utilisateur dans le dossier racine restent inchangées. </p>



Détermination du contenu à migrer 
<p>Généralement, vous devez migrer tous les paramètres et les données dont les utilisateurs ont besoin et vous ne devriez pas migrer les données inutiles et obsolètes qui ne font qu’occuper de l’espace. </p>



<p>Vous n’avez pas besoin de migrer les données utilisateur qui sont stockées sur des serveurs de fichiers, car elles n’ont pas été affectées par le remplacement ou la réinstallation d’un système d’exploitation sur l’ordinateur d’un utilisateur. Vous avez seulement besoin de migrer les paramètres et les données qui sont stockés localement</p>



<p>Vous voulez généralement migrer les comptes d’utilisateur, les paramètres d’application, les paramètres du système d’exploitation, certains types de fichiers, des fichiers et des dossiers. Ces paramètres sont souvent recherchés pour une migration de base.</p>



USMT va migrer les composants suivants par défaut :
<ul> 
<li>Données utilisateur.
<li>Les dossiers de chaque profil utilisateur
<li>Dossiers de profils publics
<li>Types de fichiers
<li>ACL
</ul>


Remarque : Les données utilisateur suivantes ne sont pas migrées par défaut : <br>
<p>
Les fichiers en dehors d’un profil utilisateur qui ne correspondent pas à l’une des extensions de nom de fichier qui sont définies dans le fichier de configuration XML. <br><br>

ACLs pour les dossiers en dehors d’un profil utilisateur. <br><br>

Composants du système d’exploitation. Par défaut, USMT migre la plupart des fonctions standard du système d’exploitation vers les ordinateurs de destination.<br><br> 

Certains des composants du système d’exploitation qui migrent avec USMT sont des lecteurs réseau mappés, des imprimantes réseau, des options de dossier, des certificats personnels des utilisateurs et des paramètres d’Internet Explorer. <br><br>

Paramètres d’applications prises en charge. Si vous utilisez l’un des fichiers de configuration XML, MigApp.xml, USMT migrera les paramètres pour la plupart des applications. Il est recommandé d’installer toutes les applications sur les ordinateurs de destination avant de restaurer l’état utilisateur. Cela garantit que vous conservez les paramètres</p>


<p>Vous devez également être conscient du fait que USMT ne migre pas les paramètres suivants : 
Réglages pour applications inconnues. USMT ne migre pas les paramètres des versions antérieures à la prise en charge d’une application ou d’applications qui stockent leurs paramètres dans des emplacements non standard. 
Applications installées. USMT ne migre pas les applications installées, seuls les paramètres d’applications prises en charge. Vous devez réinstaller toutes les applications sur les ordinateurs de destination avant de restaurer les paramètres de l’application. 
Paramètres du système d’exploitation USMT ne migre pas les paramètres du système d’exploitation suivants : o 	Les imprimantes locales, les paramètres liés au matériel, les pilotes et les mots de passe. 
Autorisations de dossier partagé. Vous devez partager ces dossiers à nouveau une fois la migration terminée. 
Fichiers et paramètres entre systèmes d’exploitation de langues différentes. 
Icônes personnalisées pour les raccourcis. o 	Paramètres barre des tâches quand l’ordinateur source exécute Windows XP. </p>



