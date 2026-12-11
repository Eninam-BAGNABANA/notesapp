<h3>IPAM Deployment</h3>


<h4>Conditions requises pour le déploiement d’IPAM</h4>

Afin de s’assurer de l’implémentation correcte d’IPAM, l’infrastructure réseau de votre organisation doit respecter les conditions suivantes:

<ul>
<li>Le serveur IPAM doit être un membre du domaine.
<li>Le serveur IPAM doit être un serveur dédié.
<li>Pour gérer l’espace des adresses IPv6, activez IPv6 sur le serveur IPAM.
<li>Connectez-vous au serveur IPAM avec un compte de domaine
<li>Adhérez au bon groupe de sécurité locale IPAM sur le serveur IPAM.
<li>La journalisation des événements d’ouverture de session de compte doit être activée pour les fonctionnalités de suivi et d’audit des adresses IP d’IPAM.
<li>Remplissez les conditions requises en matière de logiciels et d’équipements.
</ul>


<h4>Éléments à prendre en compte pour le déploiement d’IPAM</h4>

Lorsque vous concevez un déploiement d’IPAM, prenez en considération les éléments suivants:


<ul>
<li>Vous pouvez gérer plusieurs forêts AD DS si les approbations requises existent entre ces forêts.
<li>Les serveurs IPAM ne communiquent pas entre eux. 
<li>Vous pouvez définir la portée de la découverte à un sous-ensemble de domaines dans la forêt.
<li>Un serveur IPAM peut prendre en charge plusieurs serveurs DHCP et plusieurs zones DNS.
<li>IPAM stocke trois ans de données médico-légales.
<li>IPAM prend en charge les bases de données des serveurs WID ou Microsoft SQL.
<li>Les tendances d’utilisation des adresses IP sont fournies uniquement pour IPv4.
<li>La prise en charge de la récupération d’adresses IP est uniquement disponible sur IPv4.
<li>IPAM ne vérifie pas la compatibilité des adresses IP avec les routeurs et les commutateurs.
</ul>