<font color="blue">[root@redhat ~]# git remote remove <i>remote_repository_name</i></font> : remove remote repository<br><br>
<font color="blue">[root@redhat ~]# git remote -v</font> : display remote repository<br><br>


local repository and remote repository (on github.com)

- create local repository
- create remote repository on github.com
- on local add remote repository (use ssh version)
- generate keys ssh-keygen and copy public key on hithub.com
right>account settings>SSH and GPG keys>Nez SSH Key   paste public key and save
- push local data to remote using ssh passphrase git push remote-name local-name

git status
