<h3>Windows 10 Deployment</h3>



<h3>Automatisation et personnalisation des déploiements</h3>

<p>L’installation débute généralement par le démarrage du poste sur le media d’installation. Ce media inclut un fichier Boot.wim contenant l’image de Windows PE qui est chargée en mémoire et initie le processus d’installation</p>
 

L’installation consiste ensuite en 
<font color="green">
<ul>
<li>La préparation du disque dur et des partitions, 
<li>La décompression du fichier Install.wim sur le disque dur
<li>La personnalisation du système
</ul>
</font>


<h4>Composants</h4>



Image Système
Un des fichiers essentiels a l’installation de Windows est le fichier install.wim contenant l’image système. Ce fichier au format WIM (Windows Imaging) est présent sur le media d’installation de Windows dans le dossier sources
 
Un second fichier WIM est présent dans ce dossier Boot.wim. Celui-ci contient l’environnement utilise lors de l’installation de Windows




<p>Un nouveau système d’exploitation contient généralement un nouvel ensemble de fonctionnalités et de services qui est bénéfique pour toute organisation. Cependant, de nombreuses organisations considèrent que le déploiement d’un système d’exploitation est compliqué et coûteux, réduisant ainsi le retour sur investissement perçu. Cette idée fausse conduit de grandes et petites organisations à refuser le déploiement, malgré la multitude d’avantages offerts par un déploiement.</p>

<h4>Options de déploiement pour les bureaux Windows 10 </h4>

<font color="green">
•	Mise à niveau sur place. <br>
•	Nouveau déploiement. <br>
•	Actualisation.<br>
•	Approvisionnement.<br>
•	Migration.<br>
</font>

<p><b>Actualisation.</b> Vous pouvez utiliser la fonctionnalité d’actualisation pour remplacer un système d’exploitation si un périphérique Windows 10 se bloque, échoue, ou est lent. L’actualisation conserve vos données, les fichiers et toutes les applications qui viennent avec Windows 10 et que vous avez téléchargés à partir du Windows Store. Cependant, toutes les applications ou les logiciels que vous avez installés à partir de supports ou d’Internet sont supprimés, et vous devez les réinstaller après l’actualisation.</p>

<p><b>Approvisionnement.</b> Vous pouvez utiliser l’approvisionnement pour configurer et appliquer des images Windows sur de nouveaux appareils de bureau, en particulier dans un scénario Bring Your Own Device (BYOD). Vous utilisez Windows ICD pour créer et configurer des périphériques avec des packages de configuration</p>



<h4>Méthodes de déploiement</h4>
<font color="green">
<ul>
<li>Installation depuis un DVD
<li>Installation depuis une clé USB
<li>Installation depuis Windows Deployment Services
<li>Installation depuis Microsoft Deployment Toolkit
<li>Installation depuis System Center Configuration Manager
</ul>
</font>



<h3>Installation simple de Windows 10</h3>
<li>Préparation du déploiement
<li>Stratégie de renouvellement ou d’échange des postes de travail
<li>Architecture du système d’exploitation cible
<li>Identifier les ressources nécessaires et disponibles pour le déploiement
<li>Identifier les composants et configurations du nouvel environnement
<li>Définir l’édition à déployer et les méthodes d’activation



<h3>Éléments à prendre en compte pour les scénarios de mises à niveau sur place </h3>


Microsoft recommande la méthode de mise à niveau sur place pour le déploiement de Windows 10 sur des appareils fonctionnant avec Windows 7 et Windows 8.1.


<h4>Quatre phases d’une mise à niveau sur place </h4>

Le processus de mise à niveau sur place comporte quatre étapes ou phases distinctes : contrôle du système de bas niveau, Windows PE, premier démarrage et second démarrage. 

<p>• 1	Contrôle du système de bas niveau. La première phase est le contrôle du système de bas niveau. Dans cette phase, le système actuel est vérifié pour voir s’il répond aux exigences matérielles. Par exemple, une des conditions est qu’un dispositif doit avoir 2 gigaoctets (Go) de mémoire vive (RAM) s’il dispose d’une version 64 bits du système d’exploitation Windows. Si ça n’est pas le cas, la mise à niveau sur place en prend note, informe l’utilisateur que la mise à niveau ne peut pas se poursuivre et annule la mise à niveau. Les procédés à l’œuvre ici sont les suivants : <br> 

o	Vérification du matériel du système en matière d’exigences minimales :<br> 

<li>	Processeur : 1 gigahertz (GHz) ou plus <br>
<li>	Mémoire vive : 1 Go (32 bits) ou 2 Go (64 bits) <br>
<li>	Espace disque disponible : 16 Go (32 bits) ou 20 Go (64 bits) <br>
<li>	Carte graphique : périphérique graphique DirectX 9 avec un pilote WDDM (Windows Display Driver Model) 
o Connexion réseau 
o Vérification du système : <br>
<li>	Windows 7 <br>
<li>	Windows 8.1 <br>
o	Inventaire des applications  <br>
o 	Inventaire des pilotes de périphériques <br> 
o 	Évaluation de la compatibilité <br> 
o 	Préparation à la phase Windows PE </p>

<p>•2	Windows PE. La deuxième phase démarre le système dans Windows PE, où le système d’exploitation d’origine est déconnecté. Le système d’exploitation d’origine est copié pour une possible restauration ultérieure. Le système d’exploitation Windows 10 a des pilotes critiques injectés et une certaine migration préliminaire est effectuée, puis la mise à niveau sur place passe à la phase suivante </p>

<p>•3	Premier démarrage. Dans cette phase, Windows 10 démarre à partir de Windows PE pour la première fois et commence à ajouter tous les pilotes de périphériques concernés, à faire migrer des applications et à mettre en œuvre Windows 10 en tant que nouveau système d’exploitation. Il déplace également la structure des fichiers du système d’exploitation d’origine dans \Windows.old </p>

<p>•4	Deuxième démarrage. Dans cette dernière phase, le système redémarre pour finaliser la mise à niveau, accueille l’utilisateur, puis exécute l’OOBE (Out of Box Experience) pour confirmer les paramètres de l’utilisateur et créer le profil utilisateur. La mise à niveau sur place est complète </p>


