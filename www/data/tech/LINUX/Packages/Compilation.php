<pre>

`make` est un outil d’automatisation de la compilation.
En résumé :

* Il **lit un fichier `Makefile`** (ou `makefile`) pour savoir comment construire un programme.
* Il **exécute une série de commandes shell** (souvent des `gcc`, `ld`, `cp`, `install`, etc.).
* Il peut **compiler du code source**, **copier des fichiers**, ou **installer des binaires** dans le système.


* Si tu fais juste `make`, tu construis le binaire dans le répertoire courant.
* Si tu fais `sudo make install`, **tu modifies ton système** (souvent `/usr/local/bin`, `/usr/lib`, etc.).
</pre>