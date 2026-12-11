<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: VTP</h3>


<img src="/courses/ccna/exo/vtp-01/topo.png"><br><br>


<ol>

    <li>Configure VTP master mode on SW1<br><br>
        <?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-SW1(config)#vtp mode server<br>
Device mode already VTP SERVER.<br>
LAB-SW1(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br>
LAB-SW1(config)#<br><br>
        </font><br><br>';     }   ?>


<li>Configure VTP Transparent Mode on SW3<br><br>
    <?php   if ($mode=="on") { echo'<br>  <font color="blue">
LAB-SW3(config)#vtp mode transparent<br>
Setting device to VTP TRANSPARENT mode.<br>
LAB-SW3(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>
    </font><br><br>';     }   ?>


<li>Configure VTP Client Mode on SW4, SW2, SW5<br><br>
    <?php   if ($mode=="on") { echo'<br>  <font color="blue">

LAB-SW4(config)#vtp mode client<br>
Setting device to VTP CLIENT mode.<br>
LAB-SW4(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>


LAB-SW2(config)#vtp mode client<br>
Setting device to VTP CLIENT mode.<br>
LAB-SW2(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>


LAB-SW5(config)#vtp mode client <br>
Setting device to VTP CLIENT mode.<br>
LAB-SW5(config)#vtp do<br>
LAB-SW5(config)#vtp domain CISCO<br>
Changing VTP domain name from NULL to CISCO<br><br>

    </font><br><br>';     }   ?>



<hr>

LAB-SW1(config)#vlan 2
LAB-SW1(config-vlan)#name INGENIEURS
LAB-SW1(config-vlan)#vlan 3
LAB-SW1(config-vlan)#name TECHNICIENS
LAB-SW1(config-vlan)#vlan 4 
LAB-SW1(config-vlan)#name COMMERCIAUX
LAB-SW1(config-vlan)#vlan 5
LAB-SW1(config-vlan)#name ETUDIANTS


LAB-SW1#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/1, Fa0/2, Fa0/3, Fa0/4
                                                Fa0/5, Fa0/6, Fa0/7, Fa0/8
                                                Fa0/9, Fa0/10, Fa0/11, Fa0/12
                                                Fa0/13, Fa0/14, Fa0/15, Fa0/16
                                                Fa0/17, Fa0/18, Fa0/19, Fa0/20
                                                Fa0/21, Fa0/22, Fa0/23, Fa0/24
                                                Gig0/1, Gig0/2
2    INGENIEURS                       active    
3    TECHNICIENS                      active    
4    COMMERCIAUX                      active    
5    DETUDIANTS                       active 



LAB-SW1(config)#int f0/1
LAB-SW1(config-if)#switchport mode trunk


LAB-SW1(config-if)#int f0/2
LAB-SW1(config-if)#switchport mode trunk



LAB-SW2#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/2, Fa0/3, Fa0/4, Fa0/5
                                                Fa0/6, Fa0/7, Fa0/8, Fa0/9
                                                Fa0/10, Fa0/11, Fa0/12, Fa0/13
                                                Fa0/14, Fa0/15, Fa0/16, Fa0/17
                                                Fa0/18, Fa0/19, Fa0/20, Fa0/21
                                                Fa0/22, Fa0/23, Fa0/24, Gig0/1
                                                Gig0/2
2    INGENIEURS                       active    
3    TECHNICIENS                      active    
4    COMMERCIAUX                      active    
5    DETUDIANTS                       active    
1002 fddi-default                     act/unsup 
1003 token-ring-default               act/unsup 
1004 fddinet-default                  act/unsup 
1005 trnet-default                    act/unsup 


LAB-SW3#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/2, Fa0/3, Fa0/4, Fa0/5
                                                Fa0/6, Fa0/7, Fa0/8, Fa0/9
                                                Fa0/10, Fa0/11, Fa0/12, Fa0/13
                                                Fa0/14, Fa0/15, Fa0/16, Fa0/17
                                                Fa0/18, Fa0/19, Fa0/20, Fa0/21
                                                Fa0/22, Fa0/23, Fa0/24, Gig0/1
                                                Gig0/2
1002 fddi-default                     act/unsup 
1003 token-ring-default               act/unsup 
1004 fddinet-default                  act/unsup 
1005 trnet-default                    act/unsup 



LAB-SW3(config)#int f0/2
LAB-SW3(config-if)#switchport mode trunk



LAB-SW4#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/2, Fa0/3, Fa0/4, Fa0/5
                                                Fa0/6, Fa0/7, Fa0/8, Fa0/9
                                                Fa0/10, Fa0/11, Fa0/12, Fa0/13
                                                Fa0/14, Fa0/15, Fa0/16, Fa0/17
                                                Fa0/18, Fa0/19, Fa0/20, Fa0/21
                                                Fa0/22, Fa0/23, Fa0/24, Gig0/1
                                                Gig0/2
2    INGENIEURS                       active    
3    TECHNICIENS                      active    
4    COMMERCIAUX                      active    
5    DETUDIANTS                       active    
1002 fddi-default                     act/unsup 
1003 token-ring-default               act/unsup 
1004 fddinet-default                  act/unsup 
1005 trnet-default                    act/unsup 



LAB-SW2(config)#int f0/2
LAB-SW2(config-if)#switchport mode trunk



LAB-SW5#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/2, Fa0/3, Fa0/4, Fa0/5
                                                Fa0/6, Fa0/7, Fa0/8, Fa0/9
                                                Fa0/10, Fa0/11, Fa0/12, Fa0/13
                                                Fa0/14, Fa0/15, Fa0/16, Fa0/17
                                                Fa0/18, Fa0/19, Fa0/20, Fa0/21
                                                Fa0/22, Fa0/23, Fa0/24, Gig0/1
                                                Gig0/2
2    INGENIEURS                       active    
3    TECHNICIENS                      active    
4    COMMERCIAUX                      active    
5    DETUDIANTS                       active    
1002 fddi-default                     act/unsup 
1003 token-ring-default               act/unsup 
1004 fddinet-default                  act/unsup 
1005 trnet-default                    act/unsup 


















LAB-SW1(config)#vtp mode server
Device mode already VTP SERVER.
LAB-SW1(config)#vtp domain CISCO
Changing VTP domain name from NULL to CISCO
LAB-SW1(config)#


LAB-SW3(config)#vtp mode transparent
Setting device to VTP TRANSPARENT mode.
LAB-SW3(config)#vtp domain CISCO
Changing VTP domain name from NULL to CISCO


LAB-SW4(config)#vtp mode client
Setting device to VTP CLIENT mode.
LAB-SW4(config)#vtp domain CISCO
Changing VTP domain name from NULL to CISCO


LAB-SW2(config)#vtp mode client
Setting device to VTP CLIENT mode.
LAB-SW2(config)#vtp domain CISCO
Changing VTP domain name from NULL to CISCO


LAB-SW5(config)#vtp mode client 
Setting device to VTP CLIENT mode.
LAB-SW5(config)#vtp do
LAB-SW5(config)#vtp domain CISCO
Changing VTP domain name from NULL to CISCO



LAB-SW1(config)#vlan 2
LAB-SW1(config-vlan)#name INGENIEURS
LAB-SW1(config-vlan)#vlan 3
LAB-SW1(config-vlan)#name TECHNICIENS
LAB-SW1(config-vlan)#vlan 4 
LAB-SW1(config-vlan)#name COMMERCIAUX
LAB-SW1(config-vlan)#vlan 5
LAB-SW1(config-vlan)#name DETUDIANTS


LAB-SW1#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/1, Fa0/2, Fa0/3, Fa0/4
                                                Fa0/5, Fa0/6, Fa0/7, Fa0/8
                                                Fa0/9, Fa0/10, Fa0/11, Fa0/12
                                                Fa0/13, Fa0/14, Fa0/15, Fa0/16
                                                Fa0/17, Fa0/18, Fa0/19, Fa0/20
                                                Fa0/21, Fa0/22, Fa0/23, Fa0/24
                                                Gig0/1, Gig0/2
2    INGENIEURS                       active    
3    TECHNICIENS                      active    
4    COMMERCIAUX                      active    
5    DETUDIANTS                       active 



LAB-SW1(config)#int f0/1
LAB-SW1(config-if)#switchport mode trunk


LAB-SW1(config-if)#int f0/2
LAB-SW1(config-if)#switchport mode trunk



LAB-SW2#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/2, Fa0/3, Fa0/4, Fa0/5
                                                Fa0/6, Fa0/7, Fa0/8, Fa0/9
                                                Fa0/10, Fa0/11, Fa0/12, Fa0/13
                                                Fa0/14, Fa0/15, Fa0/16, Fa0/17
                                                Fa0/18, Fa0/19, Fa0/20, Fa0/21
                                                Fa0/22, Fa0/23, Fa0/24, Gig0/1
                                                Gig0/2
2    INGENIEURS                       active    
3    TECHNICIENS                      active    
4    COMMERCIAUX                      active    
5    DETUDIANTS                       active    
1002 fddi-default                     act/unsup 
1003 token-ring-default               act/unsup 
1004 fddinet-default                  act/unsup 
1005 trnet-default                    act/unsup 


LAB-SW3#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/2, Fa0/3, Fa0/4, Fa0/5
                                                Fa0/6, Fa0/7, Fa0/8, Fa0/9
                                                Fa0/10, Fa0/11, Fa0/12, Fa0/13
                                                Fa0/14, Fa0/15, Fa0/16, Fa0/17
                                                Fa0/18, Fa0/19, Fa0/20, Fa0/21
                                                Fa0/22, Fa0/23, Fa0/24, Gig0/1
                                                Gig0/2
1002 fddi-default                     act/unsup 
1003 token-ring-default               act/unsup 
1004 fddinet-default                  act/unsup 
1005 trnet-default                    act/unsup 



LAB-SW3(config)#int f0/2
LAB-SW3(config-if)#switchport mode trunk



LAB-SW4#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/2, Fa0/3, Fa0/4, Fa0/5
                                                Fa0/6, Fa0/7, Fa0/8, Fa0/9
                                                Fa0/10, Fa0/11, Fa0/12, Fa0/13
                                                Fa0/14, Fa0/15, Fa0/16, Fa0/17
                                                Fa0/18, Fa0/19, Fa0/20, Fa0/21
                                                Fa0/22, Fa0/23, Fa0/24, Gig0/1
                                                Gig0/2
2    INGENIEURS                       active    
3    TECHNICIENS                      active    
4    COMMERCIAUX                      active    
5    DETUDIANTS                       active    
1002 fddi-default                     act/unsup 
1003 token-ring-default               act/unsup 
1004 fddinet-default                  act/unsup 
1005 trnet-default                    act/unsup 



LAB-SW2(config)#int f0/2
LAB-SW2(config-if)#switchport mode trunk



LAB-SW5#sh vlan

VLAN Name                             Status    Ports
---- -------------------------------- --------- -------------------------------
1    default                          active    Fa0/2, Fa0/3, Fa0/4, Fa0/5
                                                Fa0/6, Fa0/7, Fa0/8, Fa0/9
                                                Fa0/10, Fa0/11, Fa0/12, Fa0/13
                                                Fa0/14, Fa0/15, Fa0/16, Fa0/17
                                                Fa0/18, Fa0/19, Fa0/20, Fa0/21
                                                Fa0/22, Fa0/23, Fa0/24, Gig0/1
                                                Gig0/2
2    INGENIEURS                       active    
3    TECHNICIENS                      active    
4    COMMERCIAUX                      active    
5    DETUDIANTS                       active    
1002 fddi-default                     act/unsup 
1003 token-ring-default               act/unsup 
1004 fddinet-default                  act/unsup 
1005 trnet-default                    act/unsup 

</ol>
<a target="_blank" href ="index.php?exo=vtp-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>