
<h4>/etc/snmp/snmpd.conf Configuration Example</h4>


syslocation Le placard de l'entree<br>
# 1° créer des relations entre les communautés et des noms de sécurité<br>
# nom.secu source communaute<br>
com2sec Local localhost xPzrWf<br>
com2sec LocalNet 10.0.0.0/24 public<br><br>
# 2° créer des relations entre des noms de groupes et les noms de sécurité<br>
# nom.groupe version nom.secu<br>
group RWGroup v1 Local<br>
group ROGroup v1 LocalNet<br><br>
#3° Créer les diverses vues qui seront autorisées aux groupes<br>
#<br>
view tout included .1<br><br>
#4° Indiquee les accès aux vues suivant les groupes<br>
# nom.groupe contexte modele.secu niveau.secu prefixe lecture ecriture notification<br>
access ROGroup "" v1 noauth exact tout none none<br>
access RWGroup "" v1 noauth exact tout tout none<br><br>
