<h3>RemoteApp</h3>

<h4>Prise en charge de RemoteApp</h4>
 
<p>Au lieu d’installer des applications localement sur chaque client, vous pouvez installer des applications sur les serveurs hôtes de session Bureau et les publier en tant que programmes RemoteApp. Cela permet aux utilisateurs d’exécuter des applications, même quand elles ne sont pas installées localement sur les ordinateurs clients. Un utilisateur peut lancer des programmes RemoteApp à partir du portail RD Web Access ou du menu Démarrer. Les utilisateurs peuvent également lancer des programmes RemoteApp s’ils utilisent la fonctionnalité Connexions RemoteApp et Bureau en double-cliquant sur un fichier avec une extension de nom de fichier associé. En configurant un déploiement RDS avec des certificats de confiance, les utilisateurs peuvent avoir une expérience transparente sans invites quand ils lancent les programmes RemoteApp.</p>


RemoteApp repose sur une infrastructure de RDS en place et disponible. RDS est un rôle de Windows Server 2012 R2 qui inclut les services de rôle suivants : 

<font color="green">
<ul>
<li>Hôte de session Bureau à distance. 
<li>Hôte de virtualisation des services Bureau à distance (RD Virtualization Host). 
<li>Service Broker pour les connexions RD. 
<li>RD Web Access.. 
<li>Gestionnaire de licences des services Bureau à distance (RD Licensing). 
<li>Passerelle Bureau à distance (RD Gateway)..
</ul>
</font> 


Lorsque vous planifiez un déploiement à distance d’applications pour serveurs locaux, tenez compte des facteurs suivants : 

<p><font color="blue">Adéquation avec les environnements multiutilisateurs.</font> Ceci est le facteur le plus important. Dans le passé, la plupart des applications pour utilisateur -final fonctionnaient bien dans des environnements multiutilisateurs. Toutefois, il n’en est pas toujours ainsi. Vous devez vérifier avec les fournisseurs d’applications si les applications prennent en charge une configuration multiutilisateurs. Certains fournisseurs peuvent proposer des correctifs qui vous permettent de déployer une application dans un environnement multiutilisateurs. Si ce n’est pas possible, vous pourriez avoir à déployer l’application sur les ordinateurs de bureau traditionnels ou trouver une autre application qui peut prendre en charge un environnement multiutilisateur.</p> 

<p><font color="blue">Compatibilité des applications.</font> Vous devez déterminer si les applications existantes ont des problèmes de compatibilité sur les serveurs hôtes de session Bureau. Assurez-vous de tester soigneusement les applications avant de les mettre dans un environnement de production. Vous pourriez avoir besoin de plusieurs serveurs RD Session Host afin d’exécuter des applications incompatibles séparément les unes des autres. De plus, vous pourriez avoir besoin de plusieurs collections de sessions pour créer des silos d’applications.</p>

<p><font color="blue">Dépendances d’application.</font> Installez des applications ou des applications qui ont des dépendances sur d’autres applications locales sur le même serveur hôte de session RD connexes. Par exemple, toutes les applications d’une suite d’applications doivent installer sur le même serveur hôte de session Bureau à distance, sauf prescription contraire par le vendeur.</p>

<p><font color="blue">Besoins en capacité.</font> Il n’existe pas de chiffre sur le nombre de clients qu’un serveur RD Session Host peut prendre en charge. Les besoins en ressources pour les applications livrées à distance dépendent de plusieurs facteurs, y compris les exigences de l’application, le nombre de sessions simultanées, et combien d’applications différentes et d’autres services que RD Session Host sont en cours d’exécution. Plusieurs outils peuvent aider à fournir des conseils de dimensionnement. Les administrateurs de serveur doivent surveiller étroitement les performances des serveurs RD Session Host, écouter les commentaires des utilisateurs finaux et ajouter des ressources de serveur selon les besoins.</p> 