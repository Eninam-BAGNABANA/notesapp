
<h3>UNIX, Linux Booting Steps</h3>


<uL>
<li>Au boot le BIOS exécute le MBR (Master Boot Record) situé sur le premier secteur (512 octets) du support bootable choisi (disque, CD, clef USB, ...)
<li>Le MBR  scanne le disque pour trouver la partition bootable (flag)
<li>Le MBR  lance le boot loader (chargeur de démarrage) du secteur de boot (premier secteur) de la partition bootable
<li>Le bootloader  charge le noyau en mémoire et l'exécute
<li>Le bootloader  charge le ramdisk initrd.img en mémoire
<li>2 bootloader possibles: <br>
	- Lilo (Linux Loader)<br>
    - Grub (Grand Unified Bootloader)<br>
<li>Une fois le noyau chargé en mémoire, il lance le premier processus /bin/init
<li>init est le père de tous les autres processus qui seront créés par l'appel system fork()
<li>init lit le fichier /etc/inittab pour savoir :<br>
- quel est le fichier à exécuter pour continuer le chargement du système<br>
- quel est le runlevel (niveau d'exécution) par défault<br>
- comment lancer les services pour un runlevel donné<br>
</ul>
