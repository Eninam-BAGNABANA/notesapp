<h3>Authentication, Authorization and Accounting (AAA) </h3>


<p>AAA, qui est l'acronyme d'«Authentication, Authorization and Accounting» (authentification, autorisation et traçabilité), est un système évolutif pour le contrôle d'accès.</p>

<font color="blue">Authentification</font>: les utilisateurs et les administrateurs doivent prouver leur identité.<br><br>

<font color="blue">Autorisation</font>: détermine les ressources auxquelles les utilisateurs peuvent accéder et les opérations qu'ils sont autorisés à effectuer.<br><br>

<font color="blue">Traçabilité</font>: enregistre les actions de l'utilisateur et l'heure à laquelle il effectue ces actions.<br><br>



<h4>Authentification AAA</h4>

Voici deux méthodes d'authentification AAA courantes:

<p><font color="red">Authentification AAA locale</font>: cette méthode authentifie les utilisateurs par rapport à des noms d'utilisateur et à des mots de passe stockés localement. L'authentification AAA locale est idéale pour les réseaux de petite taille.</p>

<p><font color="red">Authentification AAA basée sur le serveur</font>: cette méthode authentifie les utilisateurs sur un serveur AAA central contenant les noms d'utilisateur et mots de passe de tous les utilisateurs. L'authentification AAA basée sur le serveur convient aux réseaux de moyenne et grande taille.</p>

Le processus pour les deux types est indiqué sur la diapositive suivante.



<h4>Autorisation AAA</h4>


<h4>Traçabilité AAA</h4>
La traçabilité offre une plus grande sécurité que l'authentification seule.
Les serveurs AAA génèrent un journal détaillé des actions de l'utilisateur authentifié sur l'appareil.<br><br>

Journaux de traçabilité<br><br>

Voici les divers types d'informations de traçabilité disponibles:<br><br>

<font color="blue">Traçabilité du réseau</font>: capture des informations telles que le nombre de paquets et d'octets.<br><br>
<font color="blue">Traçabilité des connexions</font>: capture des informations sur toutes les connexions sortantes.<br><br>
<font color="blue">Traçabilité EXEC</font>: capture des informations sur les shells de l'utilisateur, notamment le nom d'utilisateur, la date, les heures de début et de fin et l'adresse IP du serveur d'accès.<br><br>
<font color="blue">Traçabilité du système</font>: capture des informations sur tous les événements au niveau du système.<br><br>
<font color="blue">Traçabilité des commandes</font>: capture des informations sur les commandes shell exécutées.<br><br>
<font color="blue">Traçabilité des ressources</font>: capture les enregistrements «démarrer» et «arrêter» des appels d'utilisateur authentifiés.<br><br>
