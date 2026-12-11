Suppression d’un champ dans une table : 

<font color="blue">Alter table <i>nomtable</i> DROP <i>nomchamp</i></font><br><br>

Ajout d’un champ dans une table
Alter table nomtable ADD nomchamp PROPRIETES DU CHAMP
exemple
          Alter table personnel ADD type VARCHAR (20) NOT NULL
Suppression de la clef primaire
ALTER TABLE nomtable DROP PRIMARY KEY
cette instruction ne supprime pas les champs concernes par la clef primaire

Ajout de la clef primaire
ALTER TABLE nomtable ADD PRIMARY KEY (nomchamp)


Ajout d’un champ dans une table
Alter table nomtable ADD nomchamp TYPE ATTRIBUT
