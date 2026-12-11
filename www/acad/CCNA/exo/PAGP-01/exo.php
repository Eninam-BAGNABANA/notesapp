<h3>Exercise: PAgP</h3>

Topo
Relier SW1 et SW2 par 5 cables sur les interfaces f0/1-5


SW1(config)#int range fastEthernet 0/1-5
SW1(config-if-range)#channel-group ?
  <1-6>  Channel group number
SW1(config-if-range)#channel-group 1 ?
SW1(config-if-range)#channel-group 1 mode desirable
SW1(config-if-range)#
Creating a port-channel interface Port-channel 1
SW1(config-if-range)#channel-protocol pagp


SW1#sh etherchannel 
                Channel-group listing:
                ----------------------

Group: 1
----------
Group state = L2
Ports: 5 Maxports = 8
Port-channels: 1 Max Portchannels = 1
Protocol:   PAGP
SW1#




SW2(config)#int range f0/1-5
SW2(config-if-range)#channel-group 1 mode desirable
SW2(config-if-range)#channel-protocol pagp



SW2#sh etherchannel summary 