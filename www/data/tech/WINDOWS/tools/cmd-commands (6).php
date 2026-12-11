<h3>Command Prompt Commands</h3>

NB : Pour vérifier le rôle d’une commande, taper la commande suivie de / ?  comme suit command /?<br>
Sert à exécuter les applications en tapant  appname.exe<br>
Sert à lancer les outils Windows en tapant le nom de l’outil<br>

<hr><h4>Launching Tools</h4>
<font color="blue">calc</font>  calculatrice<br>
<font color="blue">diskpart</font> : lance l’outil diskpart<br>
<font color="blue">osk</font> clavier virtuel<br>
<font color="blue">control</font> panneau de configuration<br>

<hr><h4>Files and Folders</h4>
<font color="blue">cd ..</font>  répertoire précédent<br>
<font color="blue">cd ../..</font>  répertoire 2 fois précédent<br>
<font color="blue">cd <i>foldername</i></font>  entrer dans le répertoire<br>
<font color="blue">rd <i>folder</i></font> delete an empty folder<br>
<font color="blue">del <i>file</i></font> delete a file<br>
<font color="blue">dir</font> affiche les dossiers et fichiers du répertoire actif<br>
<font color="blue">dir .<i>ext</i></font>  affiche tous les fichiers de l’extension<br>
<font color="blue">ren <i>oldname</i> <i>newname</i></font> rename a file or folder<br>
<font color="blue">mkdir <i>foldername</i></font> : création d’un répertoire      ex     mkdir C:\RefreshImage<br>

<hr><h4>Informations</h4>
<font color="blue">ver</font> : version du système d’exploitation<br>
<font color="blue">whoami/all</font> : infos sur l’utilisateur<br>
<font color="blue">slmgr.vbs/dlv</font> :  infos concernant l’activation du système<br>

<hr>
<font color="blue">date</font> affiche et modifie la date<br>
<font color="blue">defrag  /c  /m </font>: défragmenter tous les volumes et en arrière-plan<br>
<font color="blue">dism</font> : infos sur le Deployment Image Servicing and Management tools<br>
<font color="blue">driverquery</font> : liste des pilotes des périphériques signés et non signés<br>

<font color="blue">recimg -CreateImage  <i>storagefoldername</i></font> : création d’une image de l’OS en vue d’une restauration système<br>
example: recimg -CreateImage C:\RefreshImage<br><br>

<font color="blue">sigverif</font> : liste des pilotes non signés<br>

resmon.exe Ressource Monitor
