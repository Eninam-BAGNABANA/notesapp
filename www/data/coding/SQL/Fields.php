
<h4>Fields Attributes</h4>
VARCHAR(14)<br>
FOREIGN KEY REFERENCES <i>table-n</i>(<i>field-m</i>)<br>
FOREIGN KEY REFERENCES Medecin(idMedecin)<br>

FOREIGN KEY (IdPatient) REFERENCES Patient(idPatient),
   FOREIGN KEY (IdMedecin) REFERENCES Medecin(idMedecin)