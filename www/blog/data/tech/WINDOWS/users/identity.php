<h3>La gestion des identités</h3>

<p>La gestion des identités peut être une tâche complexe, en particulier dans des environnements où il existe plus d’un service d’annuaire. Dans Windows 10, il existe plusieurs méthodes pour se connecter. Vous pouvez utiliser</p> 
<ul>
<li>un compte Microsoft, 
<li>un compte Active Directory, 
<li>un compte local
<li>un compte de Microsoft Azure Active Directory (Azure AD). 
</ul>


<p>La gestion des identités dans un environnement d’entreprise diffère de la gestion des identités pour les consommateurs. En effet, la plupart des utilisateurs dans l’environnement consommateurs choisiront un compte Microsoft comme principale identité sur leur ordinateur Windows 10. Cependant, dans les environnements d’entreprise, il y a souvent plus d’options parmi lesquelles choisir. De plus, vous devez également assurer la sécurité de l’identité lors de gestion des identités. </p>


<h4>Que signifie « identité » ? </h4>
<p>Dans un système sécurisé, une identité représente chaque utilisateur. L’Identité, dans le secteur de l’informatique, est un ensemble de données qui décrit de façon unique une personne ou un objet et qui contient des informations sur les relations du sujet vis-à-vis d’autres entités. L’identité est également appelée parfois sujet ou entité. Dans les systèmes d’exploitation Microsoft Windows, le compte d’utilisateur représente l’identité de la personne ou du service</p>


<p>Un magasin d’identités maintient les comptes pour un ou plusieurs utilisateurs, ce qu’on appelle aussi une base de données du répertoire. Par exemple, l’Active Directory Domain Services (AD DS) est une base de données du répertoire.</p>


<p><font color="red">Les autorisations</font> sécurisent la ressource, et chaque autorisation spécifie un couplage d’un niveau d’accès spécifique avec une identité. De nombreuses ressources Windows, y compris les fichiers et dossiers sur volumes de système de fichiers NTFS, sont sécurisées par un descripteur de sécurité. Ce descripteur de sécurité contient une liste de contrôle d’accès discrétionnaire (DACL) dans laquelle chaque autorisation prend la forme d’une entrée de contrôle d’accès (ACE).</p>


<p><font color="red">L’Authentification</font> est le processus de vérification de l’identité d’un utilisateur, ordinateur, groupe, appareil, service ou processus. Dans la vraie vie, le processus d’authentification se produit souvent. Par exemple lorsque vous voyagez à l’étranger, vous arrivez à l’aéroport et présentez votre passeport à l’agent des douanes de l’aéroport. Or vous effectuez là un processus d’authentification.</p>


<p>Dans une configuration autonome des systèmes fonctionnant sous Windows (également appelée groupe de travail), chaque ordinateur conserve un seul magasin d’identités approuvé. Ce magasin est une liste locale des utilisateurs et des groupes stockés dans le registre appelé base de données <font color="blue">SAM (gestionnaire de comptes de sécurité)</font>. Contrairement à l’authentification centralisée dans le domaine, il n’y a pas de système d’authentification distribuée dans un groupe de travail parce que chaque ordinateur possède son propre SAM. </p>


<p>L’utilisateur doit présenter des informations d’identification qui concordent avec les identités listées dans le SAM. Une fois qu’un utilisateur a été authentifié et autorisé en vue d’une connexion locale, l’Explorateur de fichiers est lancé, ce qui génère le bureau Windows que vous connaissez.</p> 
