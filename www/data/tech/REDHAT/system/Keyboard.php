CLAVIER

Changing the Keyboard Layout
System → Preferences → Keyboard   from the  panel, and click the Layouts tab
setxkbmap lang
lang options
fr  French
us US English 
 
loadkeys lang   use only on virtual consoles (work environment)


Adding the Keyboard Layout Indicator in the panel
right-click the empty space on the main panel
select the Add to Panel
You will be presented with a list of available applets.
select Keyboard Indicator,
click the Add button
The applet appears immediately, displaying the shortened name of the country the current layout is associated with


[eninam@localhost ~]$ localectl status
[eninam@localhost ~]$ localectl list-locales
[eninam@localhost ~]$ localectl list-keymaps
[root@panda eninam]# localectl set-keymap tg 


loadkeys fr
