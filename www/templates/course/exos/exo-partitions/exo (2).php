<h3>Exercise : Partitions</h3>

Eteindre votre machine virtuelle et augmentez votre disque dur à 40 GO puis rallumer <BR>
1.	Combien de partitions contient-il ? <BR>
2.	Possédez-vous de secteurs non alloués ? Si oui Combien ? Et quelle est sa capacité ? <BR>
3.	Créer à partir de l’outil fdisk deux partitions logiques dont les caractéristiques sont les suivantes. <BR>
<ol type="a">
<li>La 1ère : 5 GO, Ext3. <BR>
<li>La 2ème : Capacité restante, Ext2 <BR>
</ol>

4.	lister ces différentes partitions
5.	Connectez-vous au système à l’aide d’un compte d’utilisateur courant. <BR>
6.	Créez un répertoire /mnt/cleUSB <BR>

7.	Branchez votre clé USB <BR>
<ol type="a">
<li>Si le système le monte automatiquement dans l’arborescence, à l’aide d’outils de commande en ligne, identifier le chemin absolu du répertoire dans lequel le système de fichier de la clé USB est monté. <BR>

<li>Quelle commande avez-vous utilisée ? (commande compète) <BR>
<li>Démontez complètement le système de fichier de la clé USB à l’aide de la commande umount, toujours en mode utilisateur normal. <BR>
<li>Remonter le système de la clé USB dans le répertoire créé /mnt/cleUSB <BR>
<li>Vérifiez à l’aide d’une commande que votre clé USB est bien montée dans l’arborescence demandée. Quelle commande ? <BR>
</ol>

8.	Connaissant désormais, dans le /dev (répertoire de fichiers spéciaux associés aux périphériques) le fichier spécial de votre clé, configurer votre système de telle sorte que : Au redémarrage votre clé USB soit montée automatiquement dans le répertoire créé. <BR>
<ol type="a">
<li>Quel fichier avez-vous modifié ? Notez le chemin absolu de ce fichier. <BR>
<li>Quel Option avez-vous ajoutée pour que cela se fasse ainsi ? <BR>
</ol><BR>

9.	Grâce à la commande # fdisk /dev/sdXN (X et N étant respectivement une lettre et un chiffre associé à votre périphérique USB), et n vous aidant du bref manuel help (commande « : m ») exécuter les tâches suivantes : <BR>
<ol type="a">
<li>Lister les partitions Courantes. Que fournit l’affichage de la commande correspondante ? <BR>
<li>Vérifiez la table de partitionnement <BR>
<li>Créez au total 2 partitions primaires dont la première est le 1/3 du volume et la deuxième le 2/3 du volume de la clé. <BR>
<li>Débranchez et rebranchez votre clé et vérifiez qu’avec Disk Utility vous pouvez voir les informations. <BR>
</ol><BR>

10.	Formater les partitions pour avoir l’une fat32 et l’autre ext3 avec la taille des blocs (Block size) étant de de 2048. Utiliser mkfs….  <BR>
