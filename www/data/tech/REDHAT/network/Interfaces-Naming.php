<h3>Interfaces Naming</h3>

Le nom attribué aux interfaces réseaux par le système est constitué de 3 Parties<br><br>

- La première partie indique le type ou la technologie<br>
- La seconde partie indique le type d'adaptateur utilisé<br>
- La troisième partie est un ID pour identifier de facon unique la carte<br><br>

<h4>Network Technology</h4>


<table border cols=1>
  <tr style="background-color:lightgrey;" > <th>Technology  </th> <th> Name Part (I) </th></tr>
  <tr> <td>Ethernet  </td> <td> en </td></tr>
  <tr> <td>WLAN  </td> <td>wl  </td></tr>
  <tr> <td>WWAN  </td> <td>WW  </td></tr>
  <tr> <td>Virtual Interfaces  </td> <td>virbr  </td></tr>
  <tr> <td>Unknown  </td> <td> eth </td></tr>
</table>


<h4>Network Adapter</h4>

The next character(s) represents the type of adapter with an
<ul> 
<li><font color="red">o</font> for on-board, 
<li><font color="red">s</font> for hot plug slot, 
<li><font color="red">p</font> for PCI geographic location.
</ul> 

<h4>Interface ID</h4>

<p>Not used by default but also available to administrators, an x is used to incorporate a MAC address Finally, a number N is used to represent an index , ID, or port.</p>

NB<br>
<ul>
<li>If the fixed name can not be determined , the traditional names such as ethN will be used.<br><br>
</ul>

<p>Network interface naming can be overridden. If the administrator has installed and enabled the biosdevname package or set customized udev device naming rules, those settings will override the default naming scheme. Depending on support for biosdevname in the system BIOS, names such as em1, em2, etc . may be used for on board network cards (corresponding to their names on the chassis). PCl (e) cards are represented with pYpX (e.g., p4p1), where Y is the PCIs lot number and X is the number for the port on that specific card</p>