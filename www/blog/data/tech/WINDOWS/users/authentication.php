<h3>Authentication</h3>

<p>Dans les environnements informatiques, l’authentification consiste généralement à fournir un ensemble d’informations d’identification. L’utilisateur fournit des informations d’identification qui contiennent au moins deux éléments : un nom de connexion, et un secret uniquement connu de l’utilisateur et du système, comme un mot de passe. Le système valide l’exactitude des informations d’identification par rapport à celles stockées comme partie de l’identité. Outre ce type d’authentification, un utilisateur peut également vérifier son identité en utilisant des cartes à puce, PIN, jetons, ou par scan de ses empreintes digitales ou de sa rétine. </p>
 
<p>Lorsque vous effectuez une authentification, c’est généralement dans le but de pouvoir accéder à certaines ressources. L’accès à une ressource nécessite une autorisation, ce qui arrive après une authentification réussie. Toutefois, pour que l’autorisation réussisse, la ressource à laquelle l’accès est en cours doit approuver le service d’authentification. 
Par exemple, lorsque vous joignez un ordinateur à un domaine Active Directory, votre ordinateur commence à approuver AD DS. Par conséquent, vous pouvez utiliser vos informations d’identification de domaine pour vous connecter à votre ordinateur et accéder à ses ressources locales. </p>


<p>Connexion et authentification locales 
Il existe deux types d’authentification de l’ordinateur :  
La connexion locale ou interactive se produit lorsqu’un utilisateur se connecte à un ordinateur directement, par exemple lorsque vous vous connectez à votre ordinateur.  
La connexion à distance ou réseau se produit lorsque vous vous connectez à un autre ordinateur, comme un serveur de fichiers ou de messagerie, pour obtenir des fichiers ou d’autres types de ressources. </p>



<h4>Augmenter la sécurité de l’identité en utilisant l’authentification multifactorielle</h4> 
<p>L’authentification multi-facteurs améliore la sécurité pour l’authentification de l’utilisateur. L’authentification standard est basée sur un nom d’utilisateur et un mot de passe. De par l’ajout d’un second facteur d’authentification, il est plus difficile pour une personne non autorisée d’utiliser les informations d’identification d’un utilisateur. Le deuxième facteur d’authentification est quelque chose que l’utilisateur doit posséder et pas uniquement connaître.</p> 


<h4>Authentification et connexion de domaine </h4>
<p>Dans les entreprises qui utilisent le système d’exploitation Windows Server 2012, les utilisateurs et les ordinateurs s’authentifient par rapport au AD DS principalement en utilisant la version Kerberos 5 (V5) du protocole d’authentification. L’authentification Kerberos fonctionne sur la base de tickets qui permettent aux ordinateurs communiquant sur réseau de prouver réciproquement leur identité de manière sécurisée. </p>


<p>L’authentification Kerberos est conçue principalement pour l’architecture client/serveur et fournit une authentification mutuelle, à la fois l’utilisateur et le serveur vérifient l’identité de chacun. Outre l’authentification Kerberos, le système d’exploitation Windows peut également travailler avec le protocole d’authentification NTLM, et dans certains cas, peut même utiliser l’authentification de base.</p>


<h4>Connexion et l’authentification au compte Microsoft</h4> 
<p>À partir de Windows 8, les utilisateurs peuvent se connecter à leur système d’exploitation Windows en utilisant un compte Microsoft. Avant Windows 8, les utilisateurs pouvaient se connecter uniquement à l’aide d’un compte local ou en utilisant un compte de domaine. 
Le compte Microsoft (auparavant aussi nommé Windows Live ID et Microsoft Passport) est surtout connu comme adresse e-mail qu’on utilise sur un service Hotmail.com, MSN.com ou Outlook.com. L’utilisation du compte Microsoft est gratuite et avant Windows 8, celui-ci servait à accéder à la messagerie gratuite, en plus des services tels que Microsoft OneDrive (auparavant appelé SkyDrive), Microsoft Office Online, et des services comme MSDN ou Microsoft TechNet. En général, les utilisateurs consommateurs utilisent leur compte Microsoft pour s’authentifier sur presque tous les services Web de Microsoft. </p>



<p>Dans Windows 10, vous pouvez également joindre l’ordinateur à Azure AD au lieu de AD DS. Lorsque vous vous connectez à Windows 10 avec un compte Azure AD, vous accédez à vos autres ressources telles que votre boîte aux lettres Office 365, Microsoft OneDrive pour les fichiers professionnels, et les bibliothèques Microsoft SharePoint Online.</p> 


<h4>Méthodes utilisées pour authentifier l’identité</h4>
<font color="green">
<ul>
<li>Authentification par mot de passe 
<li>Authentification basée sur les revendications 
<li>Authentification Windows Hello 
</ul>
</font>

<font color="red">Authentification basée sur les revendications</font> 
<p>L’authentification basée sur les revendications fournit un mécanisme pour séparer l’authentification de l’utilisateur et l’autorisation des applications individuelles. Avec l’authentification basée sur les revendications, les utilisateurs peuvent s’authentifier auprès d’un service d’annuaire au sein de leur organisation et recevoir une revendication fondée sur cette authentification</p>


<font color="red">Authentification Windows Hello</font>
<p>Windows Hello est un nouveau mécanisme d’authentification dans Windows 10, conçu pour aider à simplifier et à améliorer la sécurité du processus d’authentification. Windows Hello est basé sur la biométrie, c’est-à-dire que vous pouvez utiliser votre visage ou votre doigt pour être reconnu et authentifié à un ordinateur Windows 10. </p>



<h4>Azure Multi-Factor Authentication</h4> 
Microsoft propose également Azure Multi-Factor Authentication, qui utilise les téléphones mobiles ou smartphones comme deuxième facteur d’authentification. Si vous intégrez Azure Multi-Factor Authentication à AD FS, vous pouvez mettre en œuvre les méthodes suivantes pour une authentification supplémentaire :
<ul>
<li><font color="blue">Appels téléphoniques</font>. En utilisant cette méthode, l’utilisateur reçoit un appel sur son téléphone pour confirmer l’authentification. L’utilisateur appuie sur la touche dièse (#) pour confirmer après avoir reçu l’appel. 
<li><font color="blue">Textos</font>. Dans cette méthode, l’utilisateur reçoit un texto avec un code d’accès. L’utilisateur répond au texto et y inscrit le code d’accès. 
<li><font color="blue">Application mobile</font> Dans cette méthode, une invite d’authentification s’affiche dans l’application mobile et l’utilisateur doit acquitter. 
</ul>

<p>Vous pouvez utiliser Azure Multi-Factor Authentication dans d’autres situations que l’authentification AD FS. Vous pouvez l’intégrer dans des situations où une sécurité accrue est exigée. Par exemple, vous pouvez l’utiliser pour une authentification à : </p>
<ul>
<li>Des réseaux privés virtuels (VPN) 
<li>Des applications cloud hébergées dans Microsoft Azure 
<li>Serveurs RADIUS 
<li>AD DS
</ul>