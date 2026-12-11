<h3>Archives and Compressed Files</h3>

<p><font color="red">L'archivage</font> est une technique qui permet de mettre en paquet un ou plusieurs fichiers afin de faciliter la manipulation et surtout le transport. En exemple nous avons les format exe, iso, rpm, deb, rar, zip, ...</p>

<p><font color="red">La compression</font> est une technique qui permet de réduire la taille d'un fichier afin de réduire la taille qu'il occupe sur le volume. Il existe 2 types de compresion, la compression lossless et la compression lossy.</p>




<h4>zip Command</h4>

<font color="blue">[root@lab ~]# zip <i>archivename</i> <i>file1</i> <i>file2</i></font> create a zip archive<br>
<font color="blue">[root@lab ~]# zip –r <i>archivename</i> <i>directory-1</i> <i>directory-2</i></font> create a zip archive of Directories<br>
<font color="blue">[root@lab ~]# unzip <i>archive</i>.rar</font> extract archive<br>
<font color="blue">[root@lab ~]# unzip <i>archive</i>.rar -d <i>extract-directory</i></font> extract archive<br><br>

<h4>tar Command</h4>
<a target="_blank" href="index.php?fdoc=/DATA/OS/redhat/cmd/tar"> <button id="morebutton">tar Command</button> </a><br>


<p>With tar, users can gather large sets of files into a single file (archive). The archive can be compressed using gzip, bzip2, or xz compression.</p>

<font color="red">Creating Archives</font><br>
<font color="blue">[root@lab ~]# tar -cvf <i>archivename</i> <i>file1</i> <i>file2</i></font> create a tar archive of files or directories<br>
<font color="blue">[root@lab ~]# tar -zcvf <i>archivename</i> <i>folder1</i> <i>folder2</i></font> create a tar.gz archive<br>
<font color="blue">[root@lab ~]# tar -jcvf <i>archivename</i> <i>folder1</i> <i>folder2</i></font> create a tar.gz2 archive<br>
<font color="blue">[root@lab ~]# tar -Jcvf <i>archivename</i> <i>folder1</i> <i>folder2</i></font> create a xz compressed archive<br><br>

<font color="red">Extract Archives</font><br>
<font color="blue">[root@lab ~]# tar -xvf <i>archivename.tar</i></font> decompress<br>
<font color="blue">[root@lab ~]# tar -zxvf <i>archivename</i> </font> decompress a tar.gz archive<br><br>

<font color="red">Uncompress Archives</font><br>
<font color="blue">[root@lab ~]# gunzip <i>archive</i>.tar.gz</font> uncompress .tar.gz file to .tar file<br>
<font color="blue">[root@lab ~]# bunzip2 <i>archive</i>.tar.bz2</font> uncompress .tar.bz2 file to .tar file<br>  
<font color="blue">[root@lab ~]# unxz <i>archive</i>.tar.xz</font> uncompress .tar.xz file to .tar file<br><br>  



