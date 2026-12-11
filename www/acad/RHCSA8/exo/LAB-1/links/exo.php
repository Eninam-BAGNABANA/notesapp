[user1@rhgui1 ARSS]$ ls -l ../Desktop/
total 0
-rw-rw-r--. 2 user1 user1  0 Jul 15 14:53 LINK-DOC
drwxrwxr-x. 2 user1 user1 82 Jul 15 15:11 OLD
lrwxrwxrwx. 1 user1 user1 25 Jul 15 15:07 SLINK-DOC -> /home/user1/ARSS/DOCUMENT
[user1@rhgui1 ARSS]$ vi DOCUMENT

edit DOCUMENT
LUNDI
MARDI
MERCREDI
JEUDI
VENDREDI
SAMEDI
DIMANCHE



edit ../Desktop/LINK-DOC
-----------------------
LES JOURS DE LA SEMAINE
-----------------------
LUNDI
MARDI
MERCREDI
JEUDI
VENDREDI
SAMEDI
DIMANCHE

view DOCUMENT
[user1@rhgui1 ARSS]$ cat DOCUMENT
-----------------------
LES JOURS DE LA SEMAINE
-----------------------
LUNDI
MARDI
MERCREDI
JEUDI
VENDREDI
SAMEDI
DIMANCHE


view ..Desktop/SLINK-DOC
[user1@rhgui1 ARSS]$ cat ../Desktop/SLINK-DOC
-----------------------
LES JOURS DE LA SEMAINE
-----------------------
LUNDI
MARDI
MERCREDI
JEUDI
VENDREDI
SAMEDI
DIMANCHE

delete DOCUMENT
[user1@rhgui1 ARSS]$ rm DOCUMENT

view ../Desktop/LINK-DOC
[user1@rhgui1 ARSS]$ cat ../Desktop/LINK-DOC
-----------------------
LES JOURS DE LA SEMAINE
-----------------------
LUNDI
MARDI
MERCREDI
JEUDI
VENDREDI
SAMEDI
DIMANCHE

view ../Desktop/SLINK-DOC
[user1@rhgui1 ARSS]$ cat ../Desktop/SLINK-DOC
cat: ../Desktop/SLINK-DOC: No such file or directory

