<h3>Work Folders</h3>

<b>What are Work Folders?</b><br>
Organizations typically store files on file servers.This approach provides many advantages, such as :

<font color="green">
<ul>
<li>central access control and auditing, 
<li>central backup, 
<li>quotas, 
<li>reporting, 
<li>availability from any domain-joined 
<li>network-attached device</ul></font><br><br>


<p>However, users also need to access and modify company data without a connection to a company network, and from devices that are not domain members. You can use several solutions for such scenarios, such as</p>

<font color="green">
<ul>
<li>Folder Redirection, 
<li>Offline Files, 
<li>synchronization with Microsoft OneDrive 
<li>OneDrive for Business. 
</ul></font>

Windows 10 offers an additional solution, the <font color="blue">Work Folders</font> feature. <br><br>


<p>This feature is useful when users utilize multiple devices to access company data and need to sync data between their devices, some of which are not domain-joined.
Work Folders allow home and office users to access their individual data, regardless of whether their devices have a connection to a company network or whether their devices are domain-joined.</p>

<p>Work Folders store only the users’ individual files, and users can access only their own Work Folders. A traditional file server stores Work Folders data, but devices also keep a local copy of the users’ subfolders in a sync share. This is a user work folder. Users can access a local copy of their Work Folders even without network connectivity. Any modifications they make sync with their Work Folders on a file server immediately or after they connect to the file server again.</p>

<p>Users can access and use Work Folders from various devices, regardless of their domain membership. Windows 10 and Windows 8.1 support Work
Folders natively, and you can add Work Folders support to Windows 7, iPad, and iPhone devices. If users use Work Folders on multiple devices, changes they make on one device sync with their other devices automatically. A file server stores Work Folders content, so you can use all the features that are available on a file server. These features include dynamic access control, auditing, quotas, file-classification infrastructure, and protecting content with Active Directory Rights Management Services (AD RMS). You can define a policy for devices that access Work Folders. For example, you can create a policy that requires encryption of a device’s local copy of the Work Folders data. You also can use the Remote Business Data Removal feature to prevent access or remotely wipe a device’s local copy of Work Folders data if an employee loses the device or leaves the company.</p>

<h4>Components of Work Folders</h4>
If you want to use Work Folders, several components must be available in your environment:<br><br>

<p><font color="blue">A Work Folders server</font>. You need a file server
that is running Windows Server 2016 or newer, because older versions do not support
the Work Folders feature. The file server must be a member of an Active Directory
domain, and it must have the Work Folder role service installed, which is part of the File
and Storage Services role. When you install the role service, this adds an additional access protocol and extends Server Manager. You can use Server Manager to create and manage sync shares, which contain users’ Work Folders. You also can use Server Manager to view who can access
sync shares, when and from which devices users can access them, and to perform other tasks, such as setting quotas and managing volumes. Users can access and sync their Work Folders by using the HTTPS encapsulated access protocol. Synchronization uses HTTPS encryption, so the file server must have an installed Secure Sockets Layer (SSL) certificate, and the devices from which users access the Work Folders must trust that certificate.</p>

<p><font color="blue">A sync share.</font> A sync share is a unit of synchronization between the Work Folders server and client
devices. You can create multiple sync shares on a Work Folders server, and each sync folder maps to
the physical folder on the file server. Each user who uses Work Folders has a personal subfolder inside
the sync share, and users can access and sync only the content of their subfolders. You can configure
who can access a sync share, and then specify a device policy. For example, you can create a policy
that requires the encryption of the local copy of Work Folders data on client devices. Although users
can have permissions to access multiple sync shares, they can access a single sync share only. By
default, you can access a sync share only by using the Work Folders feature, but an administrator
also can create a SMB share that uses the same folder as a sync share. If users can access sync share
content by using SMB access, they can view synced content from devices that do not use Work
Folders. A file server stores the sync share, so you can use features such as dynamic access control,
quotas, and file screening when managing the sync share’s content.</p>

<p><font color="blue">User devices.</font> These are the devices from which you can access, modify, and sync content that Work
Folders are storing. You can access Work Folders from workgroup devices, devices that are
workplace-joined, or domain-member devices. Windows 10 and Windows 8.1 devices support Work
Folders by default, and you can add Work Folders support to Windows 7, Android, iPad, and iPhone
devices. Devices also must trust the SSL certificate that the Work Folders server is using. If you
configure devices to use Work Folders, Windows detects the changes to the local copies of data, and
then synchronizes them with the server. By default, devices check the Work Folders server every 10
minutes and sync changes with local copies of the Work Folders data.</p>

<p>When you configure Work Folders on a device, you establish a Work Folders sync partnership between
the device and the file server. During initialization, the data directory, version database, and downloadstaging
directory are created on a device. Version database keeps a local copy of the data in sync with the
file server’s data file. On the server side, when a user first synchronizes, similar structures are created. You
provision the server Work Folders only once per user, while the client side is provisioned for each device
on which the user is using Work Folders. When users modify their Work Folders content, the following process takes place:</p>

<p>1. Users modify local Work Folders content, and the Work Folders server detects the changes on the
device in real time. The client then initiates a sync session with the Work Folders server, and uploads the changes.</p>

<p>2. After the upload is complete, the Work Folders server applies uploaded changes to the users’ Work
Folders content. The server is configured, by default, to perform all modifications to the user’s data. If
a file changes on multiple user devices in the same synchronization cycle, based on the time stamp,
the latest version of the file keeps the original file name. The Work Folders server preserves other
copies of the file in the same directory, but appends the name of the device on which the conflict
occurred to the file name. It also appends a number if there are multiple conflicts for the same file.
The Work Folders server keeps 100 conflict files. If more than 100 conflict files accumulate, Work
Folders synchronization stops for the user until the user manually resolves the problem.</p>

<p>3. The second client device initiates synchronization. This occurs because data is also modified on the
second client device, and the second client device initiates synchronization of those modifications.
Alternatively, this occurs if there are no local changes, but the second device initiates synchronization
based on the pooling interval, which is 10 minutes by default. The second client downloads changes
from the Work Folders server and applies them to the local copy of the data.
When you use Work Folders, you should be aware of following considerations:</p>

<p>There can be only one sync partnership per user, per device. If multiple users use the same device, all
users can have their own partnership with the sync folder on the same, or different, Work Folders
servers. However, the same user cannot create a sync partnership with a second sync share on the same or different Work Folders servers.</p>

<p>Devices always initiate synchronization. A Work Folders server is passive and responds only to sync requests.</p>

<p>Devices sync only with the Work Folders server. If users are using multiple devices, and they are all
configured with Work Folders, devices do not sync changes among themselves. After one device
synchronizes changes with the server, other devices synchronize the changes from the server.</p>

<p>The system that applies the change, which can be either the user device or the Work Folders server, is
responsible for conflict resolution. Renaming the conflicting files with older time stamps resolves conflicts automatically.</p>



<h4>Processus pour la configuration des dossiers de travail</h4>
<p>Un administrateur du serveur doit créer <font color="blue">des Dossiers de travail sur un serveur de fichiers Windows Server 2012 R2</font> avant que les utilisateurs puissent configurer et utiliser les Dossiers de travail sur un ordinateur Windows 10 ou Windows 8.1. Pour créer les Dossiers de travail sur un serveur Windows Server 2012 R2, l'administrateur du serveur doit suivre les étapes suivantes :</p>

<font color="green">
<ul>
<li>Installer le service de rôle Dossiers de travail. 
<li>Créer un partage de synchronisation pour Dossiers de travail.
</ul>
</font>


<p>Si vous souhaitez utiliser les Dossiers de travail, plusieurs composants doivent être disponibles dans votre environnement : 
Serveur des dossiers de travail : Vous avez besoin d'un serveur de fichiers qui exécute Windows Server 2012 R2 pour héberger les dossiers de travail. En effet, les précédentes versions de Windows Server ne prennent pas en charge la fonctionnalité Dossiers de travail. Le serveur de fichiers doit être joint à un domaine Active Directory et doit avoir le service de rôle Dossiers de travail installé, dans le rôle des Services de fichiers et de stockage. Lorsque vous installez le service de rôle, il ajoute un protocole d’accès supplémentaire et étend Gestionnaire de serveur. Vous pouvez utiliser le Gestionnaire de serveur pour : 
Créer et gérer les partages de synchronisation, qui contiennent les Dossiers de travail des utilisateurs. 
Voir qui peut accéder aux partages de synchronisation, quand et à partir de quels appareils d'utilisateurs. 
Effectuer d'autres tâches, telles que la fixation de quotas et la gestion des volumes.  
Les utilisateurs peuvent accéder et synchroniser leurs Dossiers de travail grâce au protocole d’accès encapsulé : HTTPS. La synchronisation utilisant un chiffrement HTTPS, le serveur de fichiers doit avoir un certificat SSL installé et les appareils utilisés pour accéder aux Dossiers de travail doivent faire confiance à ce certificat. </p>


<h4>Dossiers de travail de mise en œuvre</h4>
 
<p>Dossiers de travail est une fonctionnalité introduite dans Windows 8.1 qui permet aux utilisateurs d'avoir leur copie locale des fichiers synchronisés avec des fichiers sur un serveur de fichiers Windows Server 2012 R2. Les utilisateurs peuvent utiliser Dossiers de travail, même si leur appareil Windows n’est pas joint au domaine. Un administrateur peut configurer une stratégie pour la copie locale. Par exemple, vous pouvez chiffrer une copie locale et si un périphérique est perdu ou si un employé a quitté l’entreprise, vous pouvez effacer la copie locale à distance dans le Dossier de travail tout en laissant les données utilisateurs intacts sur le périphérique.</p>


Traditionnellement, les fichiers de la société sont stockés sur les serveurs de fichiers. Cette approche présente de nombreux avantages : 
<font color="green">
<ul>
<li>le contrôle centralisé de l'accès, 
<li>l'audit, 
<li>la sauvegarde centrale, 
<li>les quotas,
<li>les rapports et la disponibilité depuis n'importe quel appareil membre du domaine et du réseau.
</ul>
</font>

<p>Dossiers de travail est une fonctionnalité introduite dans Windows 8.1 qui permet aux utilisateurs d'avoir leur copie locale des fichiers synchronisés avec des fichiers sur un serveur de fichiers Windows Server 2012 R2. Les utilisateurs peuvent utiliser Dossiers de travail, même si leur appareil Windows n’est pas joint au domaine. Un administrateur peut configurer une stratégie pour la copie locale. Par exemple, vous pouvez chiffrer une copie locale et si un périphérique est perdu ou si un employé a quitté l’entreprise, vous pouvez effacer la copie locale à distance dans le Dossier de travail tout en laissant les données utilisateurs intacts sur le périphérique.</p>


Cependant, les utilisateurs ont également besoin d’accéder aux données de l’entreprise et de les modifier lorsqu’ils ne sont pas connectés à un réseau de l’entreprise et depuis des appareils qui ne font pas partie du domaine. Dans ces cas-là, vous pouvez utiliser des solutions telles que la redirection de dossiers et les fichiers hors connexion, ou vous pouvez utiliser la synchronisation avec Microsoft OneDrive ou Microsoft OneDrive Entreprise. Windows 10 et Windows 8.1 proposent une solution supplémentaire, Dossiers de travail, qui peut être utile lorsque : 
Les utilisateurs utilisent plusieurs appareils pour accéder aux données de l'entreprise. 
Les utilisateurs ont besoin de synchroniser les données entre les appareils, et certains ne sont pas joints au domaine. 