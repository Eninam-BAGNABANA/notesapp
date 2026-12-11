The simplest way to run an X11 desktop remotely is to just forward the standard X11 desktop protocol stream across the network to the remote client. For example, assume the host workstation1 is located in a remote area but you need to run a graphical program from it using your local host, called  workstation2 . Follow these steps to accomplish that:<br><br>

 
1 . 	 Log in to the  workstation2 host using the standard graphical desktop environment.<br><br> 
 2.  Open a terminal session to obtain a command prompt.<br><br> 
3	. T ype  xhost + 	workstation1 	 , where  	 workstation1 	 is either the hostname of the  remote workstation1 host or its IP address. The  xhost command allows the client workstation to receive data from the sending remote workstation. <br><br>
4	.  Log in to the remote host workstation2 using a secure shell (SSH) connection. This will provide a standard text command prompt interface. <br><br>
 5.  At the command prompt, type  export DISPLAY= 	workstation2 	 :0.0  , where  workstation2 	 is the hostname or IP address of your local workstation. This com- mand redirects any graphical output generated on the remote  workstation1 to the local  workstation2 X server. <br><br>
6 .  Launch a graphical application from the command prompt on  workstation1 . The graphical desktop will appear as a new window in your local  workstation2 desktop. <br><br>
 7. 	 When you’re done, close the launched program and type  xhost -workstation1 	  on your local  workstation2 host to remove the permissions to receive data from the remote host<br><br>
