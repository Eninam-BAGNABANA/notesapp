<h3>Named ACL</h3><br>

<h4>Named Standard  ACL</h4>
<font color="blue"> 
LAB-R2(config)#ip access-list standard <i>name</i><br>
ip access-group <i>name</i> out<br><br>
 

</font>

<font color="red">Example</font><br>
LAB-R2(config)#ip access-list standard MA-LISTE<br>
LAB-R2(config-std-nacl)#permit host 10.0.0.1<br>
LAB-R2(config-std-nacl)#deny 10.0.0.0 0.0.0.255<br>
LAB-R2(config-std-nacl)#permit any<br><br>

LAB-R2(config-std-nacl)#int f0/0<br>
LAB-R2(config-if)#ip access-group MA-LISTE in<br>



<h4>Named Extended ACL</h4>

<font color="blue">LAB-R2(config)#ip access-list extended <i>name</i><br>
LAB-R2(config-ext-nacl)#<i>instruction</i> <i>protocol</i> <i>source</i> <i>Destination</i><br><br>
ip access-group <i>name</i> in<br></font><br><br>

<font color="red">Example</font><br>
LAB-R2(config)#ip access-list extended MA-LISTE-ETENDUE<br>
LAB-R2(config-ext-nacl)#permit ip host 10.0.0.1 host 192.168.1.1<br>
LAB-R2(config-ext-nacl)#deny ip 10.0.0.0 0.0.0.255 host 192.168.1.1<br>
LAB-R2(config-ext-nacl)#permit ip any any<br><br>


LAB-R2(config-ext-nacl)#int f0/1<br>
LAB-R2(config-if)#ip access-group MA-LISTE-ETENDUE in<br>