<h3>Notifying the Users </h3>

<p>When you perform any function that changes the system’s state for logged-in users, it’s a good idea to let them know ahead of time so that they can wrap up any work before being kicked out. Besides the old standbys of email, automated text messaging, and company 
intranet web pages, a Linux system offers the following additional utilities and files to help with communication:</p> 


■ /etc/issue : Contains text to be displayed on the tty terminal login screens (prior to logging into the system). <br><br>
■ /etc/issue.net : Contains logon screen messages for remote logins. <br><br>
■ /etc/motd : Called the Message of the Day file, contains text that is displayed after a user has logged into a tty terminal.<br><br> 
■ /bin/notify-send (or  /usr/bin/notify-send ): Sends messages to a user employing the GUI but who is not logged into a tty terminal or does not have a GUI terminal emulator open. <br><br>
■ /bin/wall (or  /usr/bin/wall ): Sends messages (called  wall messages ) to users logged into a tty terminal or who have a GUI terminal emulator open and have their message status set to “yes.” <br><br>
