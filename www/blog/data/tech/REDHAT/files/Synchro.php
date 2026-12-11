<font color="blue">[root@redhat ~]# rsync -avP --delete /drives/c/DAVID/STORE/LAB/REP_2/ .</font> Synchronise le contenu de REP_2/ dans le repertoire courant<br><br>

<font color="blue">[root@redhat ~]# rsync -avP --delete /drives/c/DAVID/STORE/LAB/REP_2 .</font> Synchronise le REP_2/ dans le repertoire courant<br><br>

--delete : Synchro destructrice . S'il ya des fichiers à destination qui ne se trouvent pas à la source ces fichiers seront supprimés