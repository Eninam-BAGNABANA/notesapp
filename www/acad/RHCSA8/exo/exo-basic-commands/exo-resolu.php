
<h3>Exercise: Commandes de base</h3>


Demarrer votre machine RHEL7 et  ouvrir le terminal <BR> <BR>
1.	Dans quell Shell vous vous retrouvez? <BR>
BASH


2.	Changez de Shell en utilisant le sh <BR>
[student@localhost ~]$ sh


3.	Retournez dans le Shell par defaut <BR>
sh-4.2$ bash


4.	Afficher le repertoire courant <BR>
[student@localhost ~]$ pwd


5.	Modifier la langue du clavier en la mettant en Anglais <BR>
[student@localhost ~]$ setxkbmap us


6.	Modifier la langue du clavier en la mettant en Francais <BR>
[student@localhost ~]$ setxkbmap fr

7.	Retournez dans votre langue originale <BR>
toujours avec la commande setckbmap choisir la langue de votre propre clavier


8.	Deplacez vous dans la console virtuelle 2 <BR>
Ctrl-Alt-F2



9.	Dans la console virtuelle 2 Modifier la langue du clavier en la mettant en Anglais <BR>
loadkeys us


10.	Dans la console virtuelle 2 Modifier la langue du clavier en la mettant en Francais <BR>
loadkeys fr



11.	Retournez dans votre langue originale <BR>
toujours avec la commande loadkeys choisir la langue de votre propre clavier


12.	Retournez dans la console virtuelle 1 <BR>
Ctrl-Alt-F1

13.	Deplacez vous sur le bureau de l’utilisateur student <BR>
14.	Effacez le terminal <BR>
15.	Afficher l’historique de vos commandes <BR>
16.	Dans quel fichier l’historique est enregistre <BR>
17.	Ouvrir ce fichier <BR>
18.	Afficher les 4 premieres lignes de ce fichier <BR>
19.	Afficher les 3 dernieres lignes de ce fichier <BR>
20.	Afficher le nom de la machine <BR>
21.	Modifier le nom de la machine par “LAB” <BR>
22.	Identifiez l’architecture de votre systeme <BR>
23.	Modifier le mot de passe de l’utilisateur Student par Admin2017 <BR>
24.	Quel est repertoire qui stocke les fichiers speciaux? <BR>
25.	Quel est repertoire qui stocke les repertoires des utilisateurs? <BR>
26.	Quell est le nom du fichier special qui represente un disque dur SATA? <BR>
27.	Quell est le nom du fichier special qui represente un disque dur IDE? <BR>
28.	Afficher le calendrier en francais <BR>
29.	Modifier la langue du systeme en la mettant en francais <BR>
30.	Modifier l’heure du systeme <BR>
31.	Modifier la date du systeme <BR>
32.	Afficher la date <BR>
33.	Afficher l’heure <BR>
34.	Dans quell fichier est enregistre l’ensemble des shells disponibles sur le systeme <BR>
35.	Afficher le contenu de ce fichier <BR>
36.	Creer en une seule commande les fichiers File1 File2 File3 sur le bureau <BR>
37.	Creer en une seule ligne de commande sur le bureau le repertoire REP1 et son sous repertoitre REP2 REP2 ayant REP3 comme sous repertoire <BR>
38.	Creeer le fichier VAL dans le repertoire personnel de Student <BR>
39.	Creer les liens symboliques et physique du fichier VAL sur le bureau <BR>
40.	Eteindre le systeme toujours depuis le terminal <BR>









Demarrer votre machine RHEL7 et  ouvrir le terminal

7.	Retournez dans votre langue originale
8.	Deplacez vous dans la console virtuelle 2
9.	Dans la console virtuelle 2 Modifier la langue du clavier en la mettant en Anglais
loadkeys us
10.	Dans la console virtuelle 2 Modifier la langue du clavier en la mettant en Francais
loadkeys fr
11.	Retournez dans votre langue originale
12.	Retournez dans la console virtuelle 1
Ctrl+Alt+F1
13.	Deplacez vous sur le bureau de l’utilisateur student
14.	Effacez le terminal
15.	Afficher l’historique de vos commandes
16.	Dans quel fichier l’historique est enregistre
17.	Ouvrir ce fichier
18.	Afficher les 4 premieres lignes de ce fichier
19.	Afficher les 3 dernieres lignes de ce fichier
20.	Afficher le nom de la machine
21.	Modifier le nom de la machine par “LAB”
[root@localhost student]# hostname LAB
22.	Identifiez l’architecture de votre systeme
[root@localhost student]# uname -p
23.	Modifier le mot de passe de l’utilisateur Student par Admin2017
24.	Quel est repertoire qui stocke les fichiers speciaux?
/dev/
25.	Quel est repertoire qui stocke les repertoires des utilisateurs?
26.	Quell est le nom du fichier special qui represente un disque dur SATA?
sda
27.	Quell est le nom du fichier special qui represente un disque dur IDE?
hda
28.	Afficher le calendrier en francais
[eninam@localhost ~]$ LANG=fr_FR.utf8 cal
29.	Modifier la langue du systeme en la mettant en francais
[root@localhost eninam]# localectl set-locale LANG=fr_FR.utf8
30.	Modifier l’heure du systeme
31.	Modifier la date du systeme
32.	Afficher la date
33.	Afficher l’heure
34.	Dans quell fichier est enregistre l’ensemble des shells disponibles sur le systeme
35.	Afficher le contenu de ce fichier
36.	Creer en une seule commande les fichiers File1 File2 File3 sur le bureau
37.	Creer en une seule ligne de commande sur le bureau le repertoire REP1 et son sous repertoitre REP2 REP2 ayant REP3 comme sous repertoire
38.	Creeer le fichier VAL dans le repertoire personnel de Student
39.	Creer les liens symboliques et physique du fichier VAL sur le bureau
40.	Eteindre le systeme toujours depuis le terminal



