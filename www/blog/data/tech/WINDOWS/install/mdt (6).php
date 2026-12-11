<h3>Microsoft Deployment Toolkit (MDT)</h3>

<p>MDT 2013 Update 1 est la première version de MDT à supporter le déploiement de Windows 10. Elle peut également être utilisée pour les déploiements de Windows 8 et 7.</p>

<p>Il est possible d’utiliser MDT pour effectuer des déploiements LTI, requérant peu d’interactions avec l’utilisateur en charge du déploiement ou des déploiements de type ZTI ne requérant aucune action manuelle.</p>


La mise en œuvre de MDT pour les déploiements peut être présentée en 4 étapes
<li>Mise en place de la stratégie de génération de l’image de base et détermination de la méthode d’installation de Windows 10
<li>Installation des prérequis a l’installation de MDT 2013 Update 1 et de Windows ADK pour Windows 10
<li>Création du partage de déploiement : le partage nommé DeploymentShare contient l’intégralité des composants d’installation et de configuration de Windows 10.
<li>Création des séquences de taches d’installation permettant l’automatisation du déploiement de Windows

<h4>Prérequis d’installation de MDT</h4>
<li>Si le poste exécute Windows 8 ou 8.1 : Microsoft .Net 3.5 SP1, PowerShell 2.0
<li>Si le poste exécute Windows 10, Server 2012 ou 2012 R2 : Microsoft .Net 4 SP1, PowerShell 5.0
<li>Windows ADK pour Windows 10
<li>Sources du système d’exploitation à déployer
<li>Pilotes de périphériques des matériels à déployer


Composants indispensables mais externes à la solution MDT
<li>Service Domain Name System (DNS)
<li>Service Dynamic Host Configuration Protocol (DHCP)
<li>Windows Deployment Server (WDS)
 
Windows Update ou Windows Server Update Services (WSUS) peuvent être utilisés afin de déployer les mises a jour pour Windows et les composants additionnels tels qu’Office ou Microsoft .Net

Principaux composants de MDT 2013 Update 1
<li>Deployment Workbench
<li>Deployment Share
<li>Les fichiers de configuration
<li>Les séquences de taches


<h4>Deployment Workbench</h4>
<p>MDT peut être utilise pour l’automatisation du déploiement de Windows, des applications, des pilotes de périphériques sur des postes de travail, des tablettes ou des serveurs. MDT facilite la configuration des étapes constituant le processus de déploiement de Windows grâce a une console de gestion nommée Deployment Workbench.</p>


<h3>Deployment Share</h3>
<p>C’est un partage réseau contenant tous les fichiers requis pour le déploiement de postes de travail.
Ce partage peut être créé sur le serveur MDT lui-même ou sur un serveur distant. Par défaut il se nomme DeploymentShare$ ($ indique qu’il s’agit d’un partage caché) et se situe sur le serveur de déploiement. Le Deployment Share contient une serie de dossiers.</p>

<font color="blue">$OEM$</font>:provient d’anciennes versions de solutions de déploiement.<br>
<font color="blue">Applications:</font> contient les fichiers et dossiers des applications à déployer lors de l’exécution d’une séquence de taches de déploiement<br>
<font color="blue">Backup :</font> contient une sauvegarde des composants MDT, il n’est pas utilisé lors des déploiements eux-mêmes mais est requis pour le bon fonctionnement de la solution.<br>
<font color="blue">Boot :</font> contient les images de démarrage<br>
<font color="blue">Captures :</font> contient par défaut les images de systèmes d’exploitation capturés.<br>
<font color="blue">Control :</font> contient les fichiers des séquences de taches ainsi que le fichier customsettings.ini<br>
<font color="blue">Operating Systems:</font> contient les images de systemes d’ exploitation a deployer<br>
<font color="blue">Out-Of-Box Drivers:</font> contient les pilotes de peripheriques<br>
<font color="blue">Packages</font>: contient des packages de mises a jour a destination des systèmes d’exploitation<br>
<font color="blue">Scripts</font> : contient les scripts d’exécution du moteur MDT.<br>
<font color="blue">Templates</font> : contient les objets de stratégies de groupe de l’outil Security Compliance Manager<br>
<font color="blue">Tools</font> : contient divers outils utilisables lors des déploiements<br>


<h4>Les fichiers de configuration</h4>
La configuration des déploiements via MDT se fait principalement via deux fichiers
<ul>
<li>CustomSettings.ini
<li>BootStrap.ini
</ul>


<h4>CustomSettings.ini</h4>
<p>C’est le fichier de configuration principal, il est présent dans le dossier Control sur le DeploymentShare, toutes les installations effectuées via l’instance MDT utiliseront ce fichier.
Contient toutes les informations requises aux déploiements de type LTI ou ZTI et permet de répondre au besoin de paramètres de ces 2 méthodes de déploiement. C’est ce fichier qui permet une automatisation complète ou partielle de l’installation de Windows. Il permet de masquer certaines fenêtres lors du processus d’installation ainsi que de fournir les informations requises de façon automatique</p>


<p>Le fichier Toolkit Reference.docx présent dans la documentation de MDT détaille les différentes options (plus de 200) de configuration disponibles</p>


<h4>BootStrap.ini</h4>
Ce fichier définit la méthode de connexion au DeploymentShare