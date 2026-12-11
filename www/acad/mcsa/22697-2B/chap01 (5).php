<h1>Chap 01 : Gestion des périphériques fixes et mobiles en entreprise</h1>

<hr><h2>Objectifs</h2>

<font color="green">
<ul>
<li>La gestion de Windows 10 en environnement professionnel
<li>La gestion des périphériques mobiles professionnels et personnels
<li>La mise en place de procédures de support de ces périphériques
<li>L’utilisation des services cloud pour la gestion des périphériques
</ul>
</font>

<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li>Présentation de Windows 10<a href="#1"><img src="view/pics/eye.jpg"></a>
<li>Gérer Windows 10 en Entreprise<a href="#2"><img src="view/pics/eye.jpg"></a>
<li>Gestion d’une flotte nomade<a href="#3"><img src="view/pics/eye.jpg"></a>
<li>Supporter les nouveaux usages et les nouveaux périphériques<a href="#4"><img src="view/pics/eye.jpg"></a>
<li>Utiliser le Cloud pour étendre les possibilités de gestion<a href="#5"><img src="view/pics/eye.jpg"></a>
</ul>
</font>



<h2 id="1"></h2><hr><h2>Présentation de Windows 10</h2>
<?PHP include("notes/windows/overview/windows10.php"); ?>

<h2 id="2"></h2><hr><h2>Gérer Windows 10 en Entreprise</h2>

Le point-clé permettant la gestion et l’optimisation continue des services proposés aux utilisateurs est la <b>centralisation</b>. <br>

<p>Afin de gérer un grand nombre de postes, un point clé est la standardisation des outils mis a disposition des utilisateurs,
Les entreprises mettent en place un environnement utilisateur standard composé :</p>
<uL>
<li>De matériels définis et disponibles au travers d’un catalogue
<li>D’un système d’exploitation configuré et déployé automatiquement
<li>D’applications pour lesquelles l’installation a été automatisée et standardisée afin d’assurer une expérience similaire à tous les utilisateurs
</ul>


L’implémentation d’un environnement standard apporte de nombreux bénéfices tels que
<uL>
<li>La simplification et la réduction des couts de déploiement et de remplacement des postes de travail
<li>La réactivité en cas de défaillance matérielle ou logicielle est améliorée par la standardisation et la centralisation des logiciels lorsque la réinstallation ou le remplacement d’un poste est nécessaire
<li>La gestion des couts et la conformité sont optimisées par la mise en œuvre d’inventaires automatisés et centralisés des logiciels et matériels mis à disposition des utilisateurs.
<li>La simplification des actions de maintenance est permise par la standardisation et la centralisation des outils de gestion et de distribution.
</ul>


<p>L’Edition entreprise de Windows 10 est la version la plus adaptée aux environnements d’entreprise. Elle inclut l'intégralité des fonctionnalités présentes dans Windows 10 Famille et Professionnel </p>



<h2 id="3"></h2><hr><h2>Gestion d’une flotte nomade</h2>

<p>Il y a quelques années l’environnement de travail était standardisé avec des postes fixes. L’intégralité des taches étaient réalisées dans les locaux de l’entreprise. Mais aujourd’hui suite à l’évolution des méthodes de travail les utilisateurs sont amenés à travailler à distance ou depuis leur domicile. Ce qui amène à l’usage de plus en plus important des PC portables, PC Convertibles, Tablettes ou smartphone</p>


<p>L’usage de ces nouveaux outils en entreprise constitue de nouveaux défis pour les administrateurs informatiques surtout du fait que ces périphériques se connectent sur des réseaux étrangers ou hostiles</p>


<li>Direct Access
<li>Microsoft Intune
<li>DropBox ou Google Drive (Partage des données utilisateurs)
…..




<h2 id="4"></h2><hr><h2>Supporter les nouveaux usages et les nouveaux périphériques</h2>


Eléments à considérer
<font color="green">
<ul>
<li>Qui est le propriétaire de ce périphérique : L’entreprise ou l’employé.
<li>L’utilisateur doit-il avoir accès aux applications sensibles de l’entreprise ?
<li>L’utilisateur doit-il avoir accès aux données de l’entreprise ?
<li>Le périphérique doit-il être géré par le service informatique ?
<li>Que faire des périphériques non gérés par le service informatique ?
</ul>
</font>


<p>Le risque de perte ou vol des périphériques mobiles est beaucoup plus important, il est donc important que l’accès aux données et applications soit contrôle et contrôlable en cas de perte ou vol.</p>

<p>Il est vital de gérer les périphériques lors de leur utilisation normale mais également de gérer et de contrôler ceux-ci lors de leur perte ou vol afin de déclencher un effacement à distance</p>


<font color="green">
<ul>
<li>Autoriser et de sécuriser l’accès aux données d’entreprises
<li>Dossiers de travail
<li>Enregistrement des périphériques (Device Registration)
<li>OneDrive Entreprise
<li>Garantir et sécuriser l’accès aux applications
<li>Le Streaming d’affichage
<li>L’exécution locale avec contrôle d’accès
</ul>
</font>


<p><b>Le Streaming d’affichage</b> : l’application est exécutée sur un serveur d’entreprise ou dans le cloud. L’affichage de cette application est ensuite déporté vers le périphérique.</p>

RemoteApp, Azure RemoteApp et les services d’accès au bureau a distance Windows entrent dans cette catégorie.<br>
RemoteApp pour une infrastructure locale<br>
Azure RemoteApp pour une infrastructure Azure (Cloud)<br>




<h2 id="5"></h2><hr><h2>Utiliser le Cloud pour étendre les possibilités de gestion</h2>


Les Services Cloud peuvent être de type
<font color="green">
<ul>
<li>IaaS (Infrastructure as a Service)
<li>SaaS (Software as a Service)
<li>PaaS (Platform as a Service)
</ul>
</font>



Solutions Cloud de Microsoft
<font color="green">
<ul>
<li>Office 365
<li>Microsoft Azure
<li>Microsoft Intune
</ul>
</font>

<?php 
include("notes/windows/cloud/office365.php"); 
include("notes/windows/cloud/microsoft-azure.php"); 
include("notes/windows/cloud/microsoft-intune.php");
include("notes/windows/cloud/entreprise-mobility-suite.php"); 
?>



