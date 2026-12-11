
<h3>Dynamic Trunking Protocol (DTP)</h3>

<p>Par défaut une interface switch recoit et transfère uniquement les trames du VLAN auquel elle appartient. Grâce au protocole DTP l' interface switch peut recevoir et transférer des trames de multiples VLANs. Ce protocole permet de créer des sous-interfaces virtuelles pour chacun des VLAN.</p>

<h4>Trunking protocols</h4>
<font color="green">
<ul>
<li>dot1q  or 802.1q
<li>isl
</ul>
</font>

Two cisco connected switches runs trunk mode in the fact of   protocol DTP (Dynamic Trunking protocol).  <BR>

<h4>Switchport modes</h4>
<font color="green">
<ul>
<li>Access  <BR>
<li>dynamic auto  <BR>
<li>dynamic desirable  <BR>
<li>trunk  <BR>  <BR>
</ul>
</font>




<font color="red">switchport mode access  </font> <BR>
This puts the interface (access port) into permanent nontrunking mode and negotiates to convert the link into a nontrunk link.  <BR>
The interface becomes a nontrunk interface regardless of whether the neighboring interface is a trunk interface.   <BR>
The port   would be a dedicated layer 2 access port.  <BR>   <BR>


<font color="red">switchport mode dynamic auto</font>  <BR>
This mode makes the interface able to convert the link to a trunk link.   <BR>
The interface becomes a trunk interface if the neighboring interface is set to trunk or desirable mode.   <BR>
The default is dynamic auto on a lot of Cisco switches, but that default trunk method is changing to dynamic desirable on most new models.  <BR>  <BR>


<font color="red">switchport mode dynamic desirable </font>  <BR>
This one makes the interface actively attempt to convert the link to a trunk link.   <BR>
The interface becomes a trunk interface if the neighboring interface is set to trunk, desirable, or auto mode.   <BR>
I used to see this mode as the default on some switches, but not any longer.   <BR>
This is now the default switch port mode for all Ethernet interfaces on all new Cisco switches  <BR>  <BR>


<font color="red">switchport mode trunk </font>  <BR>
Puts the interface into permanent trunking mode and negotiates to convert the neighboring link into a trunk link.   <BR>
The interface becomes a trunk interface even if the neighboring interface isn’t a trunk interface.  <BR>  <BR>

<font color="red">switchport nonegotiate </font>  <BR>
Prevents the interface from generating DTP frames.   <BR>
You can use this command only when the interface switchport mode is access or trunk.   <BR>
You must manually configure the neighboring interface as a trunk interface to establish a trunk link.  <BR>  <BR>



Example  <BR>
<font color="blue">
Switch(config)#int f0/1  <BR>
Switch(config-if)#switchport mode access  <BR>
Switch(config-if)#switchport nonegotiate  <BR><BR>
Switch(config)#int f0/1  <BR>
Switch(config-if)#switchport mode trunk  <BR>
Switch(config-if)#switchport nonegotiate  <BR><BR>
</font>


<h4>Configuration</h4>
<font color="blue">
LAB-SW(config)# interface <i>interface</i>   <BR>
LAB-SW(config-if)# switchport trunk encapsulation dot1q  <BR>
LAB-SW(config-if)# switchport mode <i>trunkmode</i>  <BR><BR>
</font>

NB:<BR>
■ switchport trunk encapsulation dot1q line not necessary if switch support only dot1q. <BR>
■ Some switches support the two encapsulation mode dot1q and isl<BR><BR>

<font color="blue">LAB-SW# show interface trunk </font> show interfaces in trunking mode<BR>
<font color="blue">LAB-SW# show interface <i>interface</i> switchport </font> show interface characteristics<BR>

<h4>Allowing and removing VLANs from Trunk Link</h4>
<font color="blue">S1(config-if)#switchport trunk allowed vlan remove 4-8  </font>  Remove a range of VLANs from trunk link <BR>
<font color="blue">S1(config-if)#switchport trunk allowed vlan remove 4  </font>  Remove  VLAN 4 from trunk link <BR>
<font color="blue">S1(config-if)#switchport trunk allowed vlan all </font>  Allow all Vlans to trunk link <BR> 
<font color="blue">S1(config-if)#switchport trunk allowed vlan 5 </font>  Allow Vlan 5 to trunk link <BR> <BR>



<h4>Displaying Commands</h4>

<font color="blue">LAB-SW# show interface trunk</font>  show interfaces in trunking mode<BR>
<font color="blue">LAB-SW# show interface <i>interface</i> switchport</font> show interface characteristics<BR>
