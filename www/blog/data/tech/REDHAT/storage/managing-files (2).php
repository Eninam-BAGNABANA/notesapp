<h3>Managing Files and Directories</h3>


<h4>File System Browsing</h4>
<font color="blue">[root@lab ~]# cd</font> (change directory)return in user home folder<br>
<font color="blue">[root@lab ~]# cd ..</font> : enter in parent folder<br>
<font color="blue">[root@lab ~]# cd ../..</font> : enter in 2<sup>nd</sup> parent folder<br>
<font color="blue">[root@lab ~]# cd <i>directory</i> </font> move to a directory<br>


<h4>Copying Files and Directories</h4>
<font color="blue">[root@lab ~]# cp <i>file</i> <i>directory</i></font> : copy a file in a directory<br>
<font color="blue">[root@lab ~]# cp *.format folder</font> : copie tous les fichiers par extension format dans le dossier folder<br>
<font color="blue">[root@lab ~]# cp .* folder</font> copy hidden files (by default cp don’t copy hidden files)<br>
<font color="blue">[root@lab ~]# cp –R <i>directory</i> <i>destination_directory</i></font> copy a directory<br>
 
Options<br>
v verbose (show stages)<br>
i overwrite with a confirmation<br>


<h4>REPERTOIRES ET FICHIERS</h4>

<font color="blue">[root@lab ~]# ls –<i>options</i> <i>file or directory</i></font> show directorires contains and files characteristics
options<br>
i show inodes numbers<br>
l files and properties<br>
a hidden files and directories<br>
d specify directory not contains<br><br>
 
 
<font color="blue">[root@lab ~]# ll</font> Same as ls -l<br><br>


<font color="blue">[root@lab ~]# rm –<i>options</i> <i>fichier</i></font> : delete a file.<br>
options<br>
i (interactive)<br>
f (force without confirmation)<br>
r directory (recursive<br>


<font color="blue">[root@lab ~]# cat <i>filepath</i></font> open a file<br>


<font color="blue">[root@lab ~]# mkdir <i>folder</i></font> : créer un répertoire de nom folder.<br>
Options<br>
-p create directory and subdirectories (mkdir –p /dir1/dir2/dir3)<br>
-v Provides verbose output<br><br><br>

<font color="blue">[root@lab ~]# rmdir folder</font> : supprime le répertoire de nom folder s’il est vide<br>
<font color="blue">[root@lab ~]# mv filepath folder</font> : déplace fichier dans le dossier folder (specify file extension)<br>
<font color="blue">[root@lab ~]# mv <i>filename1</i> <i>filename2</i></font> : rename a file<br>
<font color="blue">[root@lab ~]# pwd</font> (print working Directory) show current directory<br>
<font color="blue">[root@lab ~]# stat <i>file</i></font> file statistics and detailed infos<br>
<font color="blue">[root@lab ~]# file <i>file</i></font> Displays the type of a file<br>



<h4>Finding Files</h4>
<font color="blue">[root@lab ~]# find <i>directory-of-search</i> –name <i>filename</i></font><br>
<font color="blue">[root@lab ~]# find <i>directory-of-search</i> –user <i>username</i></font> files created by user<br>