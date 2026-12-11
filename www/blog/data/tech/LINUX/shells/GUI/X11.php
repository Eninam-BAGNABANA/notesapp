<h3>X11 Display Server</h3>

<p>The  X Window System (X for short) is the display server used for Linux systems. It was developed in the 1980s, so it has been around for a long time. This display server has endured the test of time. </p>


<p>Originally in Linux there was only one software package that supported X, called XFree86. </p>


<p>However, in 2004 the XFree86 project changed their licensing requirements, which caused many Linux distributions to switch to the X.Org foundation’s implementation of X, simply called X.Org.</p>


<p>The X.Org’s display server fully implements the X Window System version 11 standards, including using the same configuration file format as the original XFree86 package. </p>


<p>However, many distributions created their own customizations of the X.Org server; thus, you will see a wide variety of names concerning the Linux X display server, such as X.org-X11, X, X11, and X.Org Server.</p> 


<p>Within the past few years, a new X display server package called Wayland has made headway in the Linux world. The Wayland package provides more advanced features that support newer display hardware and security, and supports additional types of input devices. Wayland is quickly gaining followers in the Linux world and may soon become the default display server used in most Linux distributions.</p>


<p>The X.Org package keeps track of display card, monitor, and input device information in a configuration file, using the original XFree86 format. The primary configuration file is  /etc/X11/xorg.conf, though the file is sometimes stored in the /etc/ directory. </p>



<p>Typically, however, this file is no longer used. Instead, individual applications or devices store their own X11 settings in separate files stored in the /etc/X11/xorg.conf.d directory. When the X11 server boots, it reads the configuration settings stored in those files to customize how it interacts with different display cards, monitors, keyboards, mice, and other input or  output devices.</p>


<p>Don’t be surprised, though, if you go looking on your Linux system for either the xorg.conf  file or the xorg.conf.d directory and don’t find either of them. The X.Org software can create the session configuration on the fly using runtime auto-detection of the hardware involved with each GUI’s session. These days, the X.Org software can detect most common hardware devices, so no manual configuration is required.</p>


<p>However, in some cases, auto-detection might not work properly, and you need to make X11 configuration changes. In this case, you can manually create the configuration file.  </p>



<p>To do this, shut down the X Server by going to a command prompt, using the command sudo telinit 3 (this usually works on both SysVinit and systemd systems), and using super user privileges to generate the file via the Xorg -configure command. The file, named xorg.conf.new, will be in your local directory. Make any necessary tweaks, rename the file, move the file to its proper location, and restart the X server.
The xorg.conf file has several sections. Each section contains important configuration information:</p>

■ Input Device: Configures the session’s keyboard and mouse<br>
■ Monitor: Sets the session’s monitor configuration<br>
■ Modes: Defines video modes<br>
■ Device : Configures the session’s video card(s) <br>
■ Screen : Sets the session’s screen resolution and color depth<br> 
■ Module : Denotes any modules that need to be loaded <br>
■ Files : Sets file path names, if needed, for fonts, modules, and keyboard layout files <br>
■ Server Flags : Configures global X server options <br>
■ Server Layout : Links together all the session’s input and output devices <br>
