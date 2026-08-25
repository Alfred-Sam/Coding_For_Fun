<!-- HTML Pemutar Musik -->
<div class="music-player">
    <div class="song-info" id="song-title">🎵 Loading...</div>
    <div class="controls">
        <button class="btn-music" onclick="prevSong()">⏮ Prev</button>
        <button class="btn-music btn-play" id="play-btn" onclick="togglePlay()">▶ Play</button>
        <button class="btn-music" onclick="nextSong()">⏭ Next</button>
        <button class="btn-music" id="shuffle-btn" onclick="toggleShuffle()">🔀 Shuffle</button>
        <button class="btn-music" id="repeat-btn" onclick="toggleRepeat()">🔁 Repeat</button>
    </div>
</div>

<audio id="audio-element"></audio>

<!-- CSS Pemutar Musik -->
<style>
    body {
        padding-bottom: 60px !important;
    }

    .music-player {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 60px;
        background: #1e293b;
        border-top: 2px solid #334155;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 15px;
        box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.4);
        z-index: 9999;
    }

    .song-info {
        font-size: 0.85rem;
        color: #38bdf8;
        font-weight: bold;
        max-width: 35%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .controls {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-music {
        background: #0f172a;
        border: 1px solid #334155;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.75rem;
        font-weight: bold;
        transition: all 0.2s;
    }

    .btn-music:hover {
        background: #38bdf8;
        color: #0f172a;
    }

    .btn-play {
        background: #22c55e;
        border-color: #22c55e;
        color: white;
    }

    .active-mode {
        background: #38bdf8 !important;
        color: #0f172a !important;
    }

    @media (max-width: 600px) {
        .music-player {
            padding: 0 8px;
            height: 55px;
        }

        .song-info {
            font-size: 0.7rem;
            max-width: 25%;
        }

        .controls {
            gap: 3px;
        }

        .btn-music {
            padding: 5px 6px;
            font-size: 0.65rem;
        }
    }
</style>

<!-- JavaScript Logika Musik -->
<script>
    const playlist = [
        { title: "Love In The Air pt1", src: "lagu1.mp3" },
        { title: "Ga Peka", src: "lagu2.mp3" },
        { title: "MMG", src: "lagu3.mp3" }
    ];

    // Ambil status dari localStorage jika ada
    let currentSongIndex = parseInt(localStorage.getItem('player_song_index')) || 0;
    let isPlaying = localStorage.getItem('player_is_playing') === 'true';
    let isShuffle = localStorage.getItem('player_is_shuffle') === 'true';
    let isRepeat = localStorage.getItem('player_is_repeat') === 'true';
    let savedTime = parseFloat(localStorage.getItem('player_current_time')) || 0;

    const audio = document.getElementById('audio-element');
    const playBtn = document.getElementById('play-btn');
    const songTitle = document.getElementById('song-title');
    const shuffleBtn = document.getElementById('shuffle-btn');
    const repeatBtn = document.getElementById('repeat-btn');

    function updateUI() {
        if (isPlaying) {
            playBtn.innerText = "⏸ Pause";
            playBtn.style.background = "#ef4444";
        } else {
            playBtn.innerText = "▶ Play";
            playBtn.style.background = "#22c55e";
        }
        shuffleBtn.classList.toggle('active-mode', isShuffle);
        repeatBtn.classList.toggle('active-mode', isRepeat);
    }

    function loadSong(index, seekTime = 0) {
        currentSongIndex = index;
        audio.src = playlist[index].src;
        songTitle.innerText = "🎵 " + playlist[index].title;
        localStorage.setItem('player_song_index', currentSongIndex);

        if (seekTime > 0) {
            audio.currentTime = seekTime;
        }
    }

    function togglePlay() {
        if (isPlaying) {
            audio.pause();
            isPlaying = false;
        } else {
            audio.play().catch(err => console.log("Autoplay diblokir browser:", err));
            isPlaying = true;
        }
        localStorage.setItem('player_is_playing', isPlaying);
        updateUI();
    }

    function nextSong() {
        if (isShuffle) {
            let randomIndex;
            do {
                randomIndex = Math.floor(Math.random() * playlist.length);
            } while (playlist.length > 1 && randomIndex === currentSongIndex);
            currentSongIndex = randomIndex;
        } else {
            currentSongIndex = (currentSongIndex + 1) % playlist.length;
        }

        loadSong(currentSongIndex);
        if (isPlaying) audio.play();
        updateUI();
    }

    function prevSong() {
        currentSongIndex = (currentSongIndex - 1 + playlist.length) % playlist.length;
        loadSong(currentSongIndex);
        if (isPlaying) audio.play();
        updateUI();
    }

    // Penanganan Shuffle vs Repeat agar tidak bentrok
    function toggleShuffle() {
        isShuffle = !isShuffle;
        if (isShuffle) {
            isRepeat = false; // Matikan repeat jika shuffle diaktifkan
        }
        localStorage.setItem('player_is_shuffle', isShuffle);
        localStorage.setItem('player_is_repeat', isRepeat);
        updateUI();
    }

    function toggleRepeat() {
        isRepeat = !isRepeat;
        if (isRepeat) {
            isShuffle = false; // Matikan shuffle jika repeat diaktifkan
        }
        localStorage.setItem('player_is_repeat', isRepeat);
        localStorage.setItem('player_is_shuffle', isShuffle);
        updateUI();
    }

    // Logika Pemutaran Beruntun / Otomatis Lanjut
    audio.addEventListener('ended', () => {
        if (isRepeat) {
            audio.currentTime = 0;
            audio.play();
        } else {
            nextSong();
        }
    });

    // Simpan posisi detik lagu secara berkala untuk sync antar halaman
    audio.addEventListener('timeupdate', () => {
        localStorage.setItem('player_current_time', audio.currentTime);
    });

    // Inisialisasi awal saat halaman dimuat
    loadSong(currentSongIndex, savedTime);
    updateUI();

    if (isPlaying) {
        audio.play().catch(() => {
            // Jika browser memblokir auto-resume audio saat pindah halaman
            isPlaying = false;
            localStorage.setItem('player_is_playing', false);
            updateUI();
        });
    }
</script>