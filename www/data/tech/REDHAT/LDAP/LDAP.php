<h3>Lightweight Directory Access Protocol (LDAP)</h3>

<p>LDAP (Lightweight Directory Access Protocol ; http://www.openldap.org)</p>

<p>Les Annuaires sont des Bases de Données particulières spécialisées dans la
recherche de l'information, pas dans le traitement</p>


<p>Évolutivité : on peut facilement ajouter des informations à un objet d'un
annuaire (structure et contenu)</p>

<p>La dernière version LDAPv3 propose chiffrement (SSL, ...) et authentification
(SASL) pour sécuriser l'accès aux informations</p>


<p>OpenLDAP est un annuaire dérivé de LDAP de l'Université du Michigan</p>

Un annuaire permet de stocker des données typées,<br><br>
<font color="green">
- organisées selon des classes particulières<br>
- présentées dans un arbre.<br><br>
</font>

L'exemple le plus commun est l'annuaire de personnes
Mais on peut stocker bien d'autres choses :
<font color="green">
- comptes Unix,<br>
- données personnelles (carnet d'adresses, photos, etc.),<br>
- données d'identification,<br>
- certificats ...<br>
... plus généralement tout ce qui peut être nommé et à qui on peut attacher des informations.<br><br><br>
</font>

Un client ouvre une session LDAP sur le port TCP 389 du serveur.<br><br>

Le client envoie des requêtes au serveur qui envoie des réponses en retour.<br><br>

Une fois la connexion au serveur établie, les opérations classiques sont :<br><br>
<font color="green">
- <font color="red">Bind </font>: indique la version du protocole utilisée, et authentifie l'utilisateur.<br>
- <font color="red">Start TLS</font> : utilisation Transport Layer Security pour sécuriser la connexion<br>
o <font color="red">Search</font> : recherche dans l'annuaire et rapatriement des données ;<br>
o <font color="red">Compare</font> : test si une entrée contient un attribut avec une valeur donnée<br>
o <font color="red">Add </font>: ajout d'une nouvelle entrée ;<br>
o <font color="red">Delete</font> : suppression d'une entrée ;<br>
o <font color="red">Modify</font> : modification d'une entrée ;<br>
o <font color="red">Modify DN</font> : déplacement ou renommage d'une entrée ;<br>
o <font color="red">Abandon</font> : annulation d'une requête précédente ;<br>
o <font color="red">Extended</font> : permet de définir d'autres opérations ;<br>
- <font color="red">Unbind </font>: clôture la connexion.<br><br>
</font>

Packets<br>
openldapservers2.3.6<br>
openldap-clients<br>
fournit les commandes : ldapadd, ldapdelete, ldapmodify, ldapsearch, ...<br><br>

nss_ldap<br>
fournit l'interfaçage entre LDAP et le Name Service Switch (fichier /etc/nsswitch)<br><br>

pam_ldap<br>
fournit l'interfaçage entre LDAP et le Linux-PAM - (Module d'authentification pour Linux)<br><br>


<h4>Configuration Files</h4>
/etc/logrotate.d/ldap<br>
/etc/openldap<br>
/etc/openldap/DB_CONFIG.example<br>
/etc/openldap/schema<br>
/etc/openldap/schema/local.schema<br>
/etc/openldap/slapd.access.conf<br>
/etc/openldap/slapd.conf<br>



