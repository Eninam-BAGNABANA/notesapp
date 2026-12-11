<h3>Portfast</h3>
<p>La commande Portfast est une fonctionnalité propriétaire Cisco. Elle s'exécute uniquement sur des ports connectant des périphériques terminaux et dans une infrastructure VLAN uniquement sur des ports en mode Access.
Lorsqu’il est connecté, le port configuré en mode Portfast passe directement de l’état “blocking” à l’état "forwarding" afin d'éviter qu’il ne prenne 50 secondes avant de transférer du trafic.</p>

STP Portfast comporte aussi l'avantage de ne pas transférer de BPDUs TCN inutiles.<br><br>

La commande d’activation s'exécute en configuration d'interface :<br>
<font color="blue">(config-if)#spanning-tree portfast</font><br><br>

Le message qui suivra indique la précaution d'usage afin d’éviter des boucles.<br>
%Warning: portfast should only be enabled on ports connected to a single host. Connecting hubs, concentrators, switches, bridges, etc... to this interface  when portfast is enabled, can cause temporary bridging loops. Use with CAUTION %Portfast has been configured on FastEthernet0/X but will only have effect when the interface is in a non-trunking mode.<br><br>
