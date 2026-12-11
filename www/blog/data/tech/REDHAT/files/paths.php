<h4>Absolute paths </h4>
■ Chemin défini par rapport à la racine<br>
■ Le Chemin absolu commence toujours par un / vu qu'il est défifni par rapport à la racine<br>
■ Le chemin absolu ne change pas quelque soit notre position dans la structure du système de fichiers<br>

<h4>Relative paths</h4>


■ Chemin défini par rapport à notre position actuelle sur le système de fichier<br>
■ Le chemin relatif ne commence jamais par un /<br>
■ Le chemin relatif change selon notre position dans la structure du système de fichiers<br><br>


<h4>Example</h4>

[user1@localhost ~]$ mkdir /home/user1/DATA/PATHS<br>
[user1@localhost ~]$ cd DATA/PATHS/<br>
[user1@localhost PATHS]$ mkdir WORLD<br>
[user1@localhost PATHS]$ mkdir /home/user1/DATA/PATHS/WORLD/AFRICA<br>
[user1@localhost PATHS]$ mkdir WORLD/EUROPA<br>
[user1@localhost PATHS]$ ls WORLD/<br>
AFRICA  EUROPA<br><br>

[user1@localhost AFRICA]$ ls -l /home/user1/DATA/<br>
total 4<br>
drwxrwxr-x. 3 user1 user1  31 Jun 16 16:14 DIR1<br>
-rw-rw-r--. 1 user1 user1 161 Jun 17 13:21 File<br>
drwxrwxr-x. 3 user1 user1  19 Jun 23 15:45 PATHS<br>
drwxrwxr-x. 4 user1 user1  56 Jun 18 06:58 PERMISSIONS<br>
drwxrwxr-x. 2 user1 user1   6 Jun 18 06:22 REP1<br>
drwxrwxr-x. 2 user1 user1  18 Jun 18 10:35 SCRIPTS<br><br>

[user1@localhost AFRICA]$ ls -l ../../../<br>
total 4<br>
drwxrwxr-x. 3 user1 user1  31 Jun 16 16:14 DIR1<br>
-rw-rw-r--. 1 user1 user1 161 Jun 17 13:21 File<br>
drwxrwxr-x. 3 user1 user1  19 Jun 23 15:45 PATHS<br>
drwxrwxr-x. 4 user1 user1  56 Jun 18 06:58 PERMISSIONS<br>
drwxrwxr-x. 2 user1 user1   6 Jun 18 06:22 REP1<br>
drwxrwxr-x. 2 user1 user1  18 Jun 18 10:35 SCRIPTS<br>
