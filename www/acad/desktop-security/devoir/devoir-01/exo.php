Exercice 1 (5 Points)
1.	Citer les 2 types de Hardware utilisés pour les postes de travail.
Physical Hardware
Virtual Hardware

2.	Quels sont les avantages et inconvénients de chacun des 2 types ?
3.	Citer 2 grandes familles de Systèmes d’exploitation.
Windows
Linux
4.	Quelles sont les 2 grandes familles des systèmes Linux ?
5.	Citer 2 distributions de chacune des 2 familles
6.	Quelles sont les 3 grandes composantes du système d’exploitation Linux ?
7.	Choisir un mot de passe complexe est indispensable pour assurer la sécurité de son compte utilisateur. Quelles sont les caractéristiques d’un mot de passe complexe ?
8.	Citer 2 précautions à prendre lors d’une navigation web.
9.	Citer 2 outils disponibles sur Windows 10 pour assurer la sécurité du poste.
10.	Quelles mesures faut-il prendre sur les ressources partagées lorsque vous êtes connecté à Internet ?



Exercice 3(5 Points)
1.	Citer les 6 étapes du processus d’ajout d’un nouvel utilisateur sous RHEL7
2.	Quels sont les 2 modes de gestion des mots de passe sous RHEL
3.	Le fichier /home/user1/File1 est créé avec le umask 002. Modifier les permissions sur le fichier pour qu’on ait les permissions suivantes : u(rwx) , g(rx) , o(x)
NB :utiliser les 2 méthodes, la première puis la seconde.

777-002-775-111=664=rw,rw,r
Chmod u+x,g-w,g+x,o-r,o+x
chmod 751

4.	Affecter une permission spéciale au groupe « ADMINS » des administrateurs pour qu’ils puissent avoir les permissions rwx sur /home/user1/File1
setfacl –m g:ADMINS:rwx /home/user1/File1

5.	Modifier l’utilisateur propriétaire du fichier /home/user1/File1 par « root » et le groupe propriétaire par « WHEEL »


Exercice 4(5 Points)
Scenario:
Vous êtes le responsable informatique d’un commerce qui a 3 caissières qui s’alternent au guichet. L’une d’elle « Sophie KOSSIDJIN » a oublie son mot de passe après un mois de congés. Vu que les caissières n’ont pas les droits requis pour modifier leur mot de passe, Sophie a fait une requête auprès de l’administration pour un nouveau mot de passe. Requête acceptée c’est vous qui êtes chargé de le faire. Le commerce utilise un système de génération de mot de passe autonome vis-à-vis du serveur qui a RHEL7 comme système d’exploitation. Ce système après génération envoie directement le mot de passe en clair uniquement à l’utilisateur, Le responsable informatique ne recoit que le hash du mot de passe et l’utilisateur n’a pas le droit de communiquer son mot de passe.
	Modifier le mot de passe de Sophie. Son pseudo est « sophie » (décrire de façon très détaillée les étapes pour le faire)
	Le compte de Sophie a été verrouillé lors depuis qu’elle est partie en congés. Déverrouiller le compte de Sophie.
