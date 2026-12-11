


<img src="/data/tech/LINUX/shells/GUI/GUI-1.png">


<h4>The display server</h4>

<font color="red">The display server</font> is a program that uses a communication protocol to transmit the desires of the UI to the operating system, and vice versa. <br><br>


The communication protocol, called the display server protocol, can operate over a network. <br><br>

 Another member in the display server team is the  compositor . A compositor program arranges various display elements within a window to create a screen image to be passed back to the client. <br><br>

Display Servers
 <font color="green">
<ul>
<li>X Window System (X)
<li>X Org
<li>Wayland
</ul></font>


<h4>Windows Manager</h4>

<p>Most window managers create their own display manager and expand the capabilities of the XDM display manager. Here are a few of the more popular display managers you’ll see:</p>

■ 	KDM: The default display manager used by the KDE desktop environment<br>
■ 	GDM: The default display manager used by the GNOME desktop environment<br>
■ 	LightDM: A bare-bones display manager used in lightweight desktop environments such as Xfce<br>

<p>The display manager component is responsible for controlling the graphical login feature. Just about every desktop Linux distribution installs a display manager package that starts at boot time to present a graphical login environment. Every Linux display manager package uses the <font color="red">X Display Manager Control Protocol (XDMCP)</font> to handle the graphical login process.</p>


<h4>Desktop Environments</h4>

<font color="green">
<ul>
<li>The GNOME desktop environment 
<li>The Kool Desktop Environment (KDE) 
<li>The Cinnamon desktop environment 
<li> The MATE desktop environment 
</ul></font>
