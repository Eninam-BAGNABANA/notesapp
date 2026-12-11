
<h3>OSPF Priority</h3>
Configure OSPF Priority<BR>
<font color="blue">LAB-R1(config)#int <i>interface-name</i></font><br>
<font color="blue">LAB-R1(config-if)#ip ospf priority <i>priority</i></font><BR>
<font color="blue">LAB-R1(config-if)#end</font><BR>
<font color="blue">LAB-R1#clear ip ospf process</font><BR><BR>

Priority Values: 0-255<BR><BR>

<font color="blue">
R5(config-if)#ip ospf priority ?<BR>
  <0-255>  Priority<BR><BR>
</font>


Example<BR>
<font color="blue">R1(config-if)#ip ospf priority 200</font><BR><BR>


You change the priority if you like by using the ip ospf priority command:<BR><BR>

■ The default priority is 1.<BR>
■ A priority of 0 means you will never be elected as DR or BDR.<BR>
■ You need to use clear ip ospf process before this change takes effect.<BR>

   <BR>

<B> exemple </B>  <BR>

router ospf 10   <BR>
network  192.168.1.0     0.0.0.255  area 0   <BR>
or   <BR>
network  192.168.1.1    0.0.0.0  area 0   <BR>
or   <BR>
network 0.0.0.0  255.255.255.255  area 0  si toutes les interfaces appartiennent a la même zone   <BR>
or
network  192.168.1.1    0.0.0.0  area 0 s’il y a des interfaces qui n’appartiennent pas a la même zone   <BR>   <BR>
  


