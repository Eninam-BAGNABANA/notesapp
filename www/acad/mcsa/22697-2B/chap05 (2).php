<h1>Chap 05 Gestion de la connexion et de l'identité de Windows 10</h1>

<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Leçon 1 : Aperçu de l’identité de l’entreprise 
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Atelier pratique A : intégration d’un compte Microsoft avec un compte de domaine
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Leçon 2 : Planification pour l’intégration de l’identité de nuage 
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Atelier pratique B : Jonction de Windows 10 à Azure Active Directory 
</ul>
</font>


<h2 id="1"></h2><hr>
<h2>Leçon 1 : Aperçu de l’identité de l’entreprise </h2>
<?php 
include($fsrootnotes."windows/users/identity.php"); 
include($fsrootnotes."windows/users/authentication.php"); 
?>


<h2 id="2"></h2><hr>
<h2>Atelier pratique A : intégration d’un compte Microsoft avec un compte de domaine</h2>


<h2 id="3"></h2><hr>
<h2>Leçon 2 : Planification pour l’intégration de l’identité de nuage </h2>

<h4>Planification pour l’intégration de l’identité de nuage </h4>
<p>Avec plus de services disponibles en ligne et dans le cloud, les organisations éprouvent un besoin de définir et de gérer les identités de cloud. Comme pour les identités sur site, vous pouvez utiliser les identités de cloud pour authentifier et autoriser les utilisateurs lorsqu’ils tentent d’accéder aux ressources. Dans cette leçon, vous apprendrez comment planifier et mettre en œuvre les identités de cloud</p>



<h2 id="4"></h2><hr>
<h2>Atelier pratique B : Jonction de Windows 10 à Azure Active Directory </h2>



<hr><hr>


<p>Dans Windows 8 et les récents systèmes d’exploitation Windows, vous pouvez utiliser un compte Microsoft pour vous connecter au système d’exploitation Windows. Lorsque vous vous connectez avec votre compte Microsoft, vous avez accès directement au Microsoft Windows Store en plus de services comme OneDrive, la messagerie Outlook.com et Skype. Le compte Microsoft vous permet également de synchroniser vos fichiers, données et paramètres sur tous les appareils avec lesquels vous vous connectez avec ce même compte Microsoft. Par exemple, vous pouvez synchroniser les mots de passe pour vos réseaux Wi-Fi enregistrés entre votre ordinateur Windows et Windows Phone, si vous vous connectez en utilisant le même compte Microsoft. </p>


<h4>Connexion et authentification à Microsoft Azure Active Directory </h4>
<p>À partir de Windows 10, vous pouvez aussi désormais utiliser les informations d’identification de Azure AD pour vous connecter à un ordinateur Windows 10. Tout comme Windows 8, Windows 10 permet également aux utilisateurs de se connecter en utilisant leur compte Microsoft. Cependant, il fournit une méthode de plus pour l’authentification. </p> 

<p>Contrairement au compte Microsoft, le compte Azure AD n’est pas gratuit. Toutefois, si vous utilisez déjà des services tels que Microsoft Office 365 ou le service Azure Rights Management (Azure RMS), les comptes Azure AD vous sont déjà accessibles. Les comptes Azure AD peuvent aussi provenir de votre AD DS local, ou être créés dans le cloud.</p>



<h4>Intégration d’un compte Microsoft et d’un compte de domaine </h4>
<p>Windows 8 et les nouveaux systèmes d’exploitation Windows vous demandent de fournir des informations de votre compte Microsoft lors de la configuration initiale, de sorte que vous pouvez accéder à des ressources comme Windows Store, OneDrive et Outlook sans avoir à vous connecter séparément à chaque service. Par ailleurs, vous utilisez votre compte Microsoft pour vous connecter à l’ordinateur ou au périphérique. </p>

<p>Cependant, les informations d’identification pour la connexion changent suite à l’ajout d’un ordinateur au domaine Active Directory. Au lieu d’utiliser un compte Microsoft pour se connecter à un ordinateur, les utilisateurs utilisent désormais leur compte Active Directory car une nouvelle approbation est établie entre l’ordinateur et le domaine Active Directory. </p>

<p>Si les utilisateurs souhaitent conserver l’accès aux services en ligne associés à leur compte Microsoft, mais utiliser les informations d’identification du domaine Active Directory pour se connecter à l’ordinateur, il existe une option pour intégrer ces deux comptes. 
Votre compte de domaine Active Directory sera votre compte principal pour vous connecter à l’ordinateur, mais en arrière-plan, votre compte Microsoft sera également connecté aux ressources auxquelles vous accédez avec celui-ci. Avec cette approche, vous conservez l’accès à la fois des ressources de domaine et vos ressources privées en ligne. </p>


<p>Pour ajouter un compte Microsoft à votre compte Active Directory, sur votre menu de démarrage Windows 10, ouvrez Paramètres, puis sélectionnez l’option Comptes. Vous pouvez trouver ici une option pour ajouter un compte Microsoft à un compte Active Directory existant. Lorsque vous sélectionnez cette option, on vous demandera de fournir des informations d’identification pour le compte Microsoft que vous souhaitez utiliser. Ensuite, Windows 10 va mémoriser ces informations d’identification et les utiliser selon ce que vous avez configuré dans Windows 10. </p>

<p>Sur cette même page Paramètres, vous pouvez également accéder à des options pour la synchronisation des paramètres. Puisque l’utilisation du compte Microsoft sur l’ordinateur Windows 10 vous permet de synchroniser certains paramètres (tels que le thème, les mots de passe Wi-Fi, les paramètres du navigateur Web, et les préférences de langue), vous pouvez sélectionner manuellement les paramètres que vous souhaitez synchroniser à votre stockage de compte Microsoft. Vous pouvez ensuite utiliser ces mêmes paramètres automatiquement sur d’autres appareils avec le même compte Microsoft. </p>


<p>Cependant, dans certains environnements d’entreprise, l’intégration entre un compte Microsoft et un compte de domaine pourrait soulever certaines questions de sécurité. Prenez par exemple les scénarios suivants où une entreprise : </p>
<ul>
<li>Voudrait contrôler l’installation d’applications uniquement à travers des canaux gérés. 
<li>Voudrait ne pas rendre Microsoft Store accessible aux utilisateurs. 
<li>Voudrait de diriger les données de l’utilisateur uniquement vers OneDrive pour Entreprise, mais pas vers OneDrive personnel si Office 365 est déployé.
</ul>  
Dans de tels scénarios, les entreprises peuvent choisir de bloquer l’intégration entre le compte Microsoft et le compte de domaine. 


<h4>Gestion des comptes Microsoft et de l’intégration de domaine </h4>

<p>La synchronisation des paramètres de l’ordinateur et des données en utilisant un compte Microsoft peut être utile dans des scénarios consommateurs. Cependant, cette fonctionnalité peut poser un risque de sécurité dans les environnements d’entreprise. Si les utilisateurs dans les environnements d’entreprise sont en mesure d’ajouter leurs comptes Microsoft privés à leurs comptes de domaine Active Directory, alors il est possible que certains paramètres et données soient synchronisés entre les ordinateurs gérés d’une entreprise et les ordinateurs privés non gérés. C’est pourquoi il est important d’avoir des capacités de gestion pour ces fonctionnalités.</p>


Vous pouvez contrôler la capacité de l’utilisateur à lier des comptes Microsoft à des comptes de domaine Active Directory via une stratégie de groupe. Pour empêcher un utilisateur d’ajouter un compte Microsoft à un compte de domaine : 
<font color="green">
<ul>
<li>Créez un nouveau (ou modifiez-en un existant) objet de stratégie de groupe (GPO). 
<li>Développez Configuration de l’ordinateur, développez Stratégies, développez Paramètres Windows, puis développez Paramètres de sécurité. 
<li>Développez Stratégies locales, puis développez Options de sécurité.  
<li>Dans la liste des options, cliquez sur l’option Bloquer les comptes Microsoft.  
<li>Cliquez sur Empêcher les utilisateurs d’ajouter ou de s’identifier avec des comptes Microsoft.
</ul>
</font>






