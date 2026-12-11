<h3>Managing Files and Directories</h3>
<font color="blue">[root@lab ~]# pwd</font> Display Current Directory name<br>
<font color="blue">[root@lab ~]# touch <i>filename</i></font> Change file properties. Create new file if filename doesn't exist<br>
<font color="blue">[root@lab ~]# vi <i>filename</i></font> Edit file. Create new file if filename doesn't exist<br>
<font color="blue">[root@lab ~]# mkdir <i>Directory</i></font> Create new directory<br><br>

<h4>File System Browsing</h4>
<font color="blue"><text ID="cmd">[root@lab ~]# cd <i>directory</i></text> </font> move to a directory<br>
<font color="blue"><text ID="cmd">[root@lab ~]# cd</text></font> (change directory)Move to user home directory<br>
<font color="blue"><text ID="cmd">[root@lab ~]# cd ~</text></font> (change directory)Move to user home directory<br>
<font color="blue"><text ID="cmd">[root@lab ~]# tree <i>Directory</i></text></font> Arborescence d'un répertoire<br>



<h4>Copying Files and Directories</h4>
<font color="blue">[root@lab ~]# cp <i>file</i> <i>Destination-directory</i></font> : copy a file in a directory<br>
<font color="blue">[root@lab ~]# cp -R <i>directory</i> <i>destination_directory</i></font> copy a directory<br><br>

<text ID="stdbluelink"><a target="_blank" href="index.php?fdoc=/DATA/tech/redhat/cmd/cp">cp Command</a></text><br>


<hr>
<font color="blue">[root@lab ~]# ls –<i>options</i> <i>file or directory</i></font> show directories contents and files characteristics
<a target="_blank" href="index.php?fdoc=/DATA/OS/redhat/Files/cmd-ls"> [+]</a><br>

<font color="blue">[root@lab ~]# ll</font> Same as ls -l<br>
<font color="blue">[root@lab ~]# rm –<i>options</i> <i>fichier</i></font> : delete a file.
<a target="_blank" href="index.php?doc=/DATA/OS/redhat/cmd/rm"> [+]</a><br>



<font color="blue">[root@lab ~]# mkdir <i>folder</i></font> : créer un répertoire de nom folder.<br>



<font color="blue">[root@lab ~]# rmdir <i>folder</i></font> : supprime le répertoire de nom folder s’il est vide<br>
<font color="blue">[root@lab ~]# mv <i>filepath</i> <i>folder</i></font> : déplace fichier dans le dossier folder (specify file extension)<br>
<font color="blue">[root@lab ~]# mv <i>Old-filename</i> <i>New-filename</i></font> : rename a file<br>
<font color="blue">[root@lab ~]# pwd</font> (print working Directory) show current directory<br>
<font color="blue">[root@lab ~]# stat <i>file</i></font> file statistics and detailed infos<br>
<font color="blue">[root@lab ~]# file <i>file</i></font> Displays the type of a file<br>




<h4>Finding Files</h4>
<font color="blue">[root@lab ~]# find <i>directory-of-search</i> –name <i>filename</i></font><br>
<font color="blue">[root@lab ~]# find <i>directory-of-search</i> –user <i>username</i></font> files created by user<br>

<a target="_blank" href="index.php?fdoc=/DATA/OS/redhat/Files/cmd-find"><button id="morebutton">find Command</button></a><br>


<font color="blue">[root@lab ~]# locate <i>pattern</i></font><br><br>

<p>Compared to the more powerful find command that searches the file system, locate operates much faster but lacks many features and can search only by the file name.</p>