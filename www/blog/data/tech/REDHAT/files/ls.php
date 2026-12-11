<h3>ls Command</h3>





<hr>
[root@redhat ~]# ln dav.java DIR/dav2.java
[root@redhat ~]# ls -l DIR/
total 8
lrwxrwxrwx. 1 root root   8 Jun 25 12:18 dav1.java -> dav.java
-rw-r--r--. 2 root root 131 Jan 31 10:48 dav2.java
-rw-r--r--. 1 root root 131 Jun 25 10:12 dav.java
drw-r-xr--. 2 root root   6 Nov 15  2018 dossier
-rw-r--r--. 1 root root   0 Nov 15  2018 fichier
[root@redhat ~]# ln dav.java DIR/dav3.java
[root@redhat ~]# ls -l DIR/
total 12
lrwxrwxrwx. 1 root root   8 Jun 25 12:18 dav1.java -> dav.java
-rw-r--r--. 3 root root 131 Jan 31 10:48 dav2.java
-rw-r--r--. 3 root root 131 Jan 31 10:48 dav3.java
-rw-r--r--. 1 root root 131 Jun 25 10:12 dav.java
drw-r-xr--. 2 root root   6 Nov 15  2018 dossier
-rw-r--r--. 1 root root   0 Nov 15  2018 fichier
[root@redhat ~]# ln dav.java DIR/dav4.java
[root@redhat ~]# ls -l DIR/
total 16
lrwxrwxrwx. 1 root root   8 Jun 25 12:18 dav1.java -> dav.java
-rw-r--r--. 4 root root 131 Jan 31 10:48 dav2.java
-rw-r--r--. 4 root root 131 Jan 31 10:48 dav3.java
-rw-r--r--. 4 root root 131 Jan 31 10:48 dav4.java
-rw-r--r--. 1 root root 131 Jun 25 10:12 dav.java
drw-r-xr--. 2 root root   6 Nov 15  2018 dossier
-rw-r--r--. 1 root root   0 Nov 15  2018 fichier
