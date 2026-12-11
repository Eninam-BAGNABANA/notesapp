Which is the default file system that is used in RHEL 8?
a. Ext3
b. Ext4
c. XFS
d. Btrfs

C. XFS is used as the default file system. When Red Hat decided which file system to use as the default file system, 
Btrfs was not stable enough yet.


When installing a server that uses LVM logical volumes, you’ll get at least three storage volumes (partitions or LVM). Which of the following is not part of them?
a. /boot
b. /var
c. /
d. swap

B. Even if it makes sense having /var on a dedicated partition, this is not part of a default installation.



You are looking for a variable that is set in a Bash login shell for all users. Which of the following files is the most likely location where this variable is set? (Choose two.)
a. /etc/profile
b. /etc/bashrc
c. ~/.bash_profile
d. ~/.bashrc

A and C. /etc/profile is the file that is processed for all users who are starting a login shell. A user-specific version exists as well, with the name ~/.bash_profile.


For which of the following items can Bash completion be used?
a. Commands
b. Files
c. Variables
d. All of the above

D. Bash completion works for commands, files, variables and other names if configuration for that has been added (like hostnames for the SSH command).


Which of the following commands enables you to replace every occurrence of old with new in a text file that is opened with vi?
a. :%s/old/new/g
b. :%r/old/new/
c. :s/old/new/g
d. r:/old/new

A. You need the command :%s/old/new/g to replace all instances of old with new. % means that it must be applied on the entire file. s stands for substitute. The g option is used to apply the command to not only the first occurrence in a line (which is the default behavior) but all occurrences in the line.


You are using man -k user, but you get the message “nothing appropriate.” Which of the following solutions is most likely to fix this for you?

a. Type updatedb to update the mandb database.
b. Type makewhatis to update the mandb database.
c. Type mandb to update the mandb database.
d. Use man -K, not man -k.

 C. The man -k command uses a database to find the keywords you are looking for. On RHEL 8, this database is updated with the mandb command. On older versions of RHEL (prior to RHEL 7), the makewhatis command was used instead.



Under which directory would you expect to find log files?
a. /proc
b. /run
c. /var
d. /usr


C. The /var directory is used on Linux to store files that may grow unexpectedly.


Which command creates a symbolic link to the directory /home in the directory /tmp?
a. ln /tmp /home
b. ln /home /tmp
c. ln -s /home /tmp
d. ln -s /tmp /home

C. The option -s is used to create a symbolic link. While creating a link, you first have to specify the source, and next you specify the destination.


 Which command enables you to rename the file myfile to mynewfile?
a. mv myfile mynewfile
b. rm myfile mynewfile
c. rn myfile mynewfile
d. ren myfile mynewfile

 A. The mv command enables you to move files and rename files.


Which of the following commands would give the most accurate overview of mounted disk devices (without showing much information about mounted system devices as well)?
a. mount
b. mount -a
c. df -hT
d. du -h

C. The df -h command shows mounted devices and the amount of disk space currently in use on these devices. The -T option helps in recognizing real file systems (as opposed to kernel interfaces) because it shows the file system type as well.

Which command was developed to show only the first ten lines in a text file?
a. head
b. top
c. first
d. cat

A. The head command by default shows the first ten lines in a text file.



Which of the following commands would only show lines in the file /etc/passwd that start with the text anna?
a. grep anna /etc/passwd
b. grep -v anna /etc/passwd
c. grep $anna /etc/passwd
d. grep ^anna /etc/passwd

D. When used in a regular expression, the ^ sign in front of the text you are looking for indicates that the text has to be at the beginning of the line.



