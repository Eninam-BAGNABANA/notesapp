<h3>Bash Aliases</h3>

To determine what aliases are set on the current shell use the alias command:<br><br>

sysadmin@localhost:~$ alias<br>                                             
alias egrep='egrep --color=auto' <br>                                      
alias fgrep='fgrep --color=auto'  <br>                                      
alias grep='grep --color=auto'  <br>                                        
alias l='ls -CF' <br>                                                      
alias la='ls -A'  <br>                                                     
alias ll='ls -alF'  <br>                                                   
alias ls='ls --color=auto'<br>



New aliases can be created using the following format, where name is the name to be given the alias and command is the command to be executed when the alias is run.<br><br>

alias name=command<br>

Aliases created this way only persist while the shell is open. Once the shell is closed, the new aliases are lost. Additionally, each shell has its own aliases, so aliases created in one shell won’t be available in a new shell that’s opened.<br><br>

The type command can identify aliases to other commands:<br><br>

sysadmin@localhost:~$ type ll    <br>                                      
ll is aliased to `ls -alF' <br>                                             
sysadmin@localhost:~$ type -a ls  <br>                                        
ls is aliased to `ls --color=auto'<br>
ls is /bin/ls  <br>