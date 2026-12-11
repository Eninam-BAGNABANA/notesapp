<h3>Managing Files and Directories</h3>


<table>
  <tr> <td><text ID="cmd">[root@lab ~]# cd <i>directory</i></text>  </td> <td>Browse into filesystem , move to a directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# tree <i>directory</i></text>  </td> <td>Directory Subtree  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# pwd  </text>  </td> <td>(print working Directory) show current directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# cp <i>file</i> <i>Destination-directory</i>  </text>  </td> <td>copy a file in a directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# cp -R <i>directory</i> <i>destination_directory</i>  </text>  </td> <td>copy a directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# touch <i>filename</i> </text>  </td> <td>Change file properties. Create new file if filename doesn't exist  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# vi <i>filename</i>  </text>  </td> <td>Edit file. Create new file if filename doesn't exist  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# mkdir <i>Directory</i>  </text>  </td> <td>Create new directory  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# rmdir <i>folder</i>  </text>  </td> <td>delete an empty directory</td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# stat <i>file</i>  </text>  </td> <td>file statistics and detailed infos  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# file <i>file</i>  </text>  </td> <td>Displays the type of a file  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# mv <i>filepath</i> <i>destination_directory</i>  </text>  </td> <td>Move a file  </td></tr>
  <tr> <td><text ID="cmd">[root@lab ~]# mv <i>Old-filename</i> <i>New-filename</i>  </text>  </td> <td>rename a file  </td></tr>
  <tr> <td><text ID="cmd">  </text>  </td> <td>  </td></tr>




  <tr> <td><text ID="cmd">  </text>  </td> <td>  </td></tr>
  <tr> <td><text ID="cmd">  </text>  </td> <td>  </td></tr>
  <tr> <td><text ID="cmd">  </text>  </td> <td>  </td></tr>

</table>

  

<h4>Copying Files and Directories</h4>


<text ID="stdbluelink"><a target="_blank" href="index.php?fdoc=/DATA/tech/redhat/cmd/cp">cp Command</a></text><br>


<hr>
<font color="blue">[root@lab ~]# ls –<i>options</i> <i>file or directory</i></font> show directories contents and files characteristics
<a target="_blank" href="index.php?fdoc=/DATA/OS/redhat/Files/cmd-ls"> [+]</a><br>

<font color="blue">[root@lab ~]# ll</font> Same as ls -l<br>
<font color="blue">[root@lab ~]# rm –<i>options</i> <i>fichier</i></font> : delete a file.
<a target="_blank" href="index.php?doc=/DATA/OS/redhat/cmd/rm"> [+]</a><br>




<h4>Finding Files</h4>
<font color="blue">[root@lab ~]# find <i>directory-of-search</i> –name <i>filename</i></font><br>
<font color="blue">[root@lab ~]# find <i>directory-of-search</i> –user <i>username</i></font> files created by user<br>

<a target="_blank" href="index.php?fdoc=/DATA/OS/redhat/Files/cmd-find"><button id="morebutton">find Command</button></a><br>


<font color="blue">[root@lab ~]# locate <i>pattern</i></font><br><br>

<p>Compared to the more powerful find command that searches the file system, locate operates much faster but lacks many features and can search only by the file name.</p>