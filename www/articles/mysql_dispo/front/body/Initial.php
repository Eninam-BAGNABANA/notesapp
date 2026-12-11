<!-- HTML Comments : Initial Contents before evolution to Chapters -->

<!-- Boutons de traduction -->
<div class="translation-buttons">
    <button id="translate-en" onclick="triggerTranslate('en')">English</button>
    <button id="translate-original" onclick="triggerTranslate('original')">Français (Original)</button>
</div>

<!-- Conteneur caché requis par le script Google Translate -->
<div id="google_translate_element" style="display:none;"></div>

<style>
.translation-buttons {
    display: flex;
    gap: 10px;
    margin: 15px 0;
}
.translation-buttons button {
    padding: 8px 16px;
    border: 1px solid #ccc;
    background-color: #f8f9fa;
    cursor: pointer;
    border-radius: 4px;
    font-size: 14px;
    transition: background-color 0.2s;
}
.translation-buttons button:hover {
    background-color: #e2e6ea;
}
</style>




<h4>Contexte</h4>
<p>Le système de gestion de la base de données est une composante très importante d'une application. Sa défaillance entraine dans la plus part du temps une interruption de service. Ce qui n'est pas toléré pour un service critique</p>

<h4>Solution 1 : Configurer la réplication MySQL</h4>

<p>Nous disposons d'un serveur "master" et de n serveurs "slave". La communication se fait essentiellement avec le master et les données sont repliquées sur les slaves.</p>

🦟 En cas de défaillance d'un slave il faut juste le remettre en place<br>
🦟 En cas de défaillance du master il faut configurer un des slave en  master et diriger la communication vers le nouveau master<br><br>

Cependant cela va occasionner un temps de rupture de service


<pre>
[ Application ]
       /             \
      / Écritures     \ Lectures
     v                 v
┌──────────────┐     ┌──────────────┐
│ Master (Maître)│───► │ Slave (Esclave)│ (Réplication asynchrone)
└──────────────┘     └──────────────┘
</pre>


<h4>Solution 2 : Configurer un cluster Galera</h4>

n serveurs sont mis en cluster avec une réplication synchrone. <br><br>

🦟 En cas de défaillance d'un noeud du cluster le service continue sans interruption avec les autres noeuds fonctionnels


<pre>
	┌──────────────┐
       │ Application  │
       └──────┬───────┘
              │ (Via Load Balancer / Proxy)
       ┌──────┴───────┐
       │              │
       v              v
┌──────────────┐┌──────────────┐┌──────────────┐
│   Nœud 1     ││   Nœud 2     ││   Nœud 3     │
│ (Écrit/Lit)  ││ (Écrit/Lit)  ││ (Écrit/Lit)  │
└──────▲───────┘└──────▲───────┘└──────▲───────┘
       │              │              │
       └──────────────┴──────────────┘
         Flux de Certification Mutuel
            (Synchrone / wsrep)
</pre>


<script type="text/javascript">
    // Fonction d'initialisation de Google Translate
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'fr', // Langue d'origine de votre page
            includedLanguages: 'en,fr', // Langues autorisées
            autoDisplay: false
        }, 'google_translate_element');
    }

    // Fonction déclenchée au clic sur les boutons
    function triggerTranslate(lang) {
        var selectField = document.querySelector(".goog-te-combo");
        
        if (selectField) {
            if (lang === 'original') {
                // Pour revenir à l'original, on réinitialise ou on sélectionne la langue d'origine
                selectField.value = 'fr';
            } else {
                selectField.value = lang;
            }
            // Déclenchement de l'événement de changement
            selectField.dispatchEvent(new Event('change'));
        } else {
            console.warn("Le module de traduction n'est pas encore chargé.");
        }
    }
</script>

<!-- Script officiel de Google Translate -->
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>