<h3>Standard ACL </h3>

<h4>Syntax</h4>
<font color="blue">LAB-R2(config)#access-list  <i>n</i> <i>instruction</i> <i>Source</i><br>
<br><br></font>

n value between [1-99]<br><br>

access-list  <i>n</i> deny host PC IP<br>
access-list  n deny  net IP wild-card mask<br>
access list n permit any<br>
int  interface<br>
ip access-group n out<br><br>


<h4>Controlling VTY (Telnet/SSH) Access</h4>

You need to do these two things to make this happen:

<p>1. Create a standard IP access list that permits only the host or hosts you want to be able to
telnet into the routers.</p>

<p>2. Apply the access list to the VTY line with the access-class in command.
Here, I’m allowing only host 172.16.10.3 to telnet into a router:</p>

<font color="blue">
Lab_A(config)#access-list 50 permit host 172.16.10.3<br>
Lab_A(config)#line vty 0 4<br>
Lab_A(config-line)#access-class 50 in<br></font>
