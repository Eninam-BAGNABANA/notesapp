<h3>Catégories des vulnérabilités de sécurité</h3>
La plupart des vulnérabilités de sécurité de logiciels font partie des catégories suivantes :

<p><font color="red">Débordement de tampon</font> – Cette vulnérabilité se produit lorsque les données sont écrites au-delà des limites d'un tampon. Les tampons sont des zones de mémoire affectées à une application. En modifiant les données au-delà des limites d'une mémoire tampon, l'application accède à la mémoire allouée à d'autres processus. Cela peut provoquer une panne du système, une compromission des données ou permettre une élévation des privilèges.</p>

<p><font color="red">Entrée non validée</font> – Les programmes interagissent fréquemment avec l’entrée de données. Ces données entrant dans le programme pourraient avoir un contenu malveillant, conçu pour détraquer les activités du programme. Considérons un programme qui reçoit une image à traiter. Un utilisateur malveillant pourrait concevoir un fichier image avec des dimensions d’image non valides. Les dimensions trafiquées de manière malveillante peuvent forcer le programme à répartir les tampons de tailles incorrectes et imprévues.</p>

<p><font color="red">Situation de concurrence</font> – Cette vulnérabilité se produit lorsque la sortie d’un événement dépend de sorties commandées ou planifiées. Une situation de concurrence devient une source de vulnérabilité lorsque les événements nécessaires commandés ou planifiés ne se produisent pas dans l’ordre correct ou en temps voulu.</p>

<p><font color="red">Failles dans les mesures de sécurité</font> – Les données système et les données sensibles peuvent être protégées grâce à des techniques comme l’authentification, l’autorisation et le chiffrement. Les développeurs ne doivent pas tenter de créer leurs propres algorithmes de sécurité, car cela pourrait introduire des vulnérabilités. Il est fortement conseillé aux développeurs d’utiliser les bibliothèques de sécurité déjà créées, testées et vérifiées.</p>

<p><font color="red">Problèmes de contrôle d’accès</font> – Le contrôle d’accès est le processus de contrôle des affectations, de la gestion de l’accès physique à l’équipement dictant l’accès d’une personne à une ressource, notamment un fichier, et ce qu’il peut réaliser avec ce fichier, comme lire ou modifier celui-ci. De nombreuses vulnérabilités de sécurité sont créées par l’utilisation inappropriée des contrôles d’accès.</p>


<p>Quasiment l’ensemble des contrôles d’accès et des pratiques de sécurité peuvent être surmontés si l’agresseur dispose d’un accès physique à l’équipement cible. Par exemple, même en définissant les autorisations d’un fichier, le système d’exploitation ne peut empêcher une personne de contourner le système d’exploitation et la lecture directe des données sur le disque. Pour protéger la machine et les données qu’elle contient, l’accès physique doit être limité et les techniques de chiffrement doivent servir à protéger les données d’un vol ou d’une corruption.</p>
