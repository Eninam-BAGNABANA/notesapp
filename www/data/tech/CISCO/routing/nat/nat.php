

<h2>Address Translation</h2>

<table width="100%">
  <tr> <td valign="top" width="40%">     
  


Advantages
<ul>
<li>Conserves legally registered addresses.
<li>Remedies address overlap events
<li>Increases flexibility when connecting to the Internet.
<li>Eliminates address renumbering as a network evolves.
</ul><br><br>
</td>

<td valign="top" width="60%">

Disadvantages<br>
<ul>
<li>Translation results in switching path delays.
<li>Causes loss of end-to-end IP traceability
<li>Certain applications will not function with NAT enabled
<li>Complicates tunneling protocols such as IPsec because NAT modifies the values in the header
</ul>

</td>

</tr></table>



Ce processus existe sous trois variantes :<br>
<ul>
<li>Static NAT
<li>Dynamic NAT
<li>Port Address Translation (PAT) or Overloading
</ul>

<h4>Terms</h4>

<font color="red">Inside local </font> <br>
Source host inside address before translation—typically an RFC 1918 address.<br><br>

<font color="red">Outside local</font><br>
Address of an outside host as it appears to the inside network. 
This is usually the address of the router interface connected to ISP—the actual Internet address.<br><br>

<font color="red">Inside global</font><br>
Source host address used after translation to get onto the Internet. This is also the actual Internet address.<br><br>


<font color="red">Outside global</font><br>
Address of outside destination host and, again, the real Internet address.<br>
