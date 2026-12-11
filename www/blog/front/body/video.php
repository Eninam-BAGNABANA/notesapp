<h1>🎬 Mes Vidéos YouTube</h1>

    <div class="video-grid">
        <?php
        // Liste des IDs YouTube (ajoute les tiens ici)
        $videos = [
            'EZ79a2wa0Pw',
            'z6uCbhaJ-Tc',
            'c85Xi0sg0p4'
            //'JGwWNGJdvx8',
            //'3JZ_D3ELwOQ',
            //'CevxZvSJLk8',
            //'RgKAFK5djSk',
            //'09R8_2nJtjg',
            //'kJQP7kiw5Fk',
            //'fRh_vgS2dFE'
        ];

        foreach ($videos as $id) {
            echo "
            <div class='video-card' onclick=\"openVideo('$id')\">
                <div class='video-thumbnail'>
                    <img src='https://img.youtube.com/vi/$id/hqdefault.jpg' alt='Miniature vidéo'>
                </div>
                <div class='video-title'>Vidéo YouTube - $id</div>
            </div>
            ";
        }
        ?>
    </div>

    <!-- Fenêtre modale -->
    <div id="videoModal" class="modal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeVideo()">&times;</button>
            <iframe id="videoFrame" src="" allowfullscreen></iframe>
        </div>
    </div>

    <script>
        const modal = document.getElementById('videoModal');
        const videoFrame = document.getElementById('videoFrame');

        function openVideo(videoId) {
            modal.style.display = 'flex';
            videoFrame.src = "https://www.youtube.com/embed/" + videoId + "?autoplay=1";
        }

        function closeVideo() {
            modal.style.display = 'none';
            videoFrame.src = "";
        }

        // Fermer si on clique à l’extérieur
        window.onclick = function(event) {
            if (event.target === modal) {
                closeVideo();
            }
        }
    </script>