<h3>Exercise: Port Security</h3>

Configurer le port security sur les interfaces du Switch LAB-SW<br>
f0/1 shutdown<br>
f0/2 restrict<br>
f0/3 protect<br>
max: 3<br>
sticky<br>



<hr>
LAB-SW(config)#int f0/1<br>
LAB-SW(config-if)#switchport mode access<br>
LAB-SW(config-if)#switchport port-security <br>
LAB-SW(config-if)#switchport port-security maximum 3<br>
LAB-SW(config-if)#switchport port-security mac-address sticky <br>
LAB-SW(config-if)#switchport port-security violation shutdown <br><br>



LAB-SW(config-if)#int f0/2<br>
LAB-SW(config-if)#switchport mode access<br>
LAB-SW(config-if)#switchport port-security <br>
LAB-SW(config-if)#switchport port-security maximum 3<br>
LAB-SW(config-if)#switchport port-security mac-address sticky <br>
LAB-SW(config-if)#switchport port-security violation restrict<br><br>



LAB-SW(config-if)#int f0/3<br>
LAB-SW(config-if)#switchport mode access<br>
LAB-SW(config-if)#switchport port-security <br>
LAB-SW(config-if)#switchport port-security maximum 3<br>
LAB-SW(config-if)#switchport port-security mac-address sticky <br>
LAB-SW(config-if)#switchport port-security violation protect<br>




LAB-SW#sh port-security 
Secure Port MaxSecureAddr CurrentAddr SecurityViolation Security Action
               (Count)       (Count)        (Count)
--------------------------------------------------------------------
        Fa0/1        3          3                 1         Shutdown
        Fa0/2        3          3                 0         Restrict
        Fa0/3        3          3                 0          Protect
----------------------------------------------------------------------




LAB-SW(config)#int f0/1
LAB-SW(config-if)#shutdown

%LINK-5-CHANGED: Interface FastEthernet0/1, changed state to administratively down
LAB-SW(config-if)#no shut

LAB-SW(config-if)#
%LINK-5-CHANGED: Interface FastEthernet0/1, changed state to up

%LINEPROTO-5-UPDOWN: Line protocol on Interface FastEthernet0/1, changed state to up

LAB-SW(config-if)#