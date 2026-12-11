<h3>Exercise - Disk Management</h3>

<h4>Part I</h4>

<ol>
<li>Sur votre Machine RHEL 7 Ajouter 1 HDD de 30 Go et puis un autre de 40 Go
<li>Demarrer la machine
<li>Afficher la structure des disks
<li>Sur le disk de 30 Go, Creer 3 partitions principales de 5 Go, 1 partition etendue, 1 partition logique de 15 Go
<li>Creer des volumes physiques sur les partitions sb1,sdb2,sdb3,sdbc

</ol>

<h4>Part II</h4>
<ol>
<li>Sur votre machine RHEL 7 Ajouter 2 HDD SATA de 40 Go (sdb) et 50 Go (sdc)
<li>Creer les partitions primaires sdb1, sdb2, sdb3, sdb4 chacune de 10 Go
<li>Creer 3 partitions primaires sdc1, sdc2, sdc3, (de 10 Go chacune) une partition etendue sdc4 (de 20 Go) et une partition logique sdc5 (20 Go)
<li>Creer les volumes physiques sdb1, sdb2, sdb3, sdb4, sdc1, sdc2, sdc3 
<li>Creer un volume group "GRP-01" avec sdb1, sdb2, sdb3
<li>Creer un volume group "GRP-02" avec sdc1, sdc2, sdc3
<li>Creer sur GRP-01 un volume logique "VOL-01" de 20 Go
<li>Creer sur GRP-02 un volume logique "VOL-02" de 8 Go
</ol>