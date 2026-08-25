<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>King or Clown</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            user-select: none;
        }

        body {
            background-color: #0f172a;
            color: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .main-wrapper {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 20px;
            width: 100%;
            max-width: 900px;
            padding: 15px;
            flex: 1;
        }

        /* PANEL PENJELASAN (KIRI) */
        .info-panel {
            flex: 1;
            background: #1e293b;
            border: 2px solid #334155;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            max-width: 320px;
        }

        .info-panel h2 {
            color: #38bdf8;
            font-size: 1.3rem;
            margin-bottom: 12px;
            border-bottom: 2px solid #334155;
            padding-bottom: 6px;
        }

        .info-panel p {
            font-size: 0.85rem;
            color: #94a3b8;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .guide-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .guide-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #0f172a;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
        }

        .guide-icon {
            font-size: 1.2rem;
        }

        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .back-link:hover {
            color: #38bdf8;
        }

        /* WADAH GAME (KANAN) */
        #game-container {
            position: relative;
            width: 360px;
            height: 450px;
            background: #1e293b;
            border: 3px solid #334155;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-shrink: 0;
        }

        /* HUD Bar Header */
        .hud {
            width: 100%;
            padding: 12px 16px;
            background: #0f172a;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 2;
        }

        .hud-title {
            font-size: 0.85rem;
            font-weight: bold;
            color: #38bdf8;
        }

        .hud-stats {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: #f59e0b;
            font-weight: bold;
        }

        .shield-indicator {
            font-size: 1rem;
            display: none;
            animation: pulseShield 1.5s infinite alternate;
        }

        @keyframes pulseShield {
            0% {
                transform: scale(0.9);
                opacity: 0.7;
            }

            100% {
                transform: scale(1.15);
                opacity: 1;
            }
        }

        /* AREA KARTU */
        #card-area {
            position: relative;
            width: 100%;
            flex: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 15px;
        }

        /* DESAIN KARTU */
        .card {
            width: 92px;
            height: 135px;
            perspective: 1000px;
            cursor: pointer;
        }

        .card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.6s cubic-bezier(0.4, 0.2, 0.2, 1);
            transform-style: preserve-3d;
        }

        .card:hover .card-inner {
            transform: translateY(-5px);
        }

        .card.flipped .card-inner {
            transform: rotateY(180deg);
        }

        .card-front,
        .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
        }

        .card-front {
            background:
                radial-gradient(circle at 50% 50%, #1e1b4b 0%, #0f172a 100%),
                repeating-linear-gradient(45deg, rgba(245, 158, 11, 0.08) 0, rgba(245, 158, 11, 0.08) 10px, transparent 10px, transparent 20px);
            border: 3px solid #f59e0b;
            box-shadow: inset 0 0 10px rgba(245, 158, 11, 0.3), 0 6px 15px rgba(0, 0, 0, 0.5);
            overflow: hidden;
        }

        .card-front::before {
            content: '';
            position: absolute;
            top: 5px;
            left: 5px;
            right: 5px;
            bottom: 5px;
            border: 1px solid rgba(245, 158, 11, 0.6);
            border-radius: 7px;
            pointer-events: none;
        }

        .card-front::after {
            content: '⚔️';
            font-size: 1.8rem;
            filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.9));
            opacity: 0.85;
        }

        .card-back {
            background: linear-gradient(145deg, #1e293b, #0f172a);
            border: 3px solid #38bdf8;
            transform: rotateY(180deg);
            font-size: 2.8rem;
        }

        .card-back.king-bg {
            border-color: #f59e0b;
            background: radial-gradient(circle, #78350f, #0f172a);
            box-shadow: 0 0 20px rgba(245, 158, 11, 0.8);
        }

        .card-back.clown-bg {
            border-color: #ef4444;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.5);
        }

        .card-back.sheep-bg {
            border-color: #38bdf8;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.5);
        }

        .card-back.gold-bg {
            border-color: #eab308;
            background: radial-gradient(circle, #713f12, #0f172a);
            box-shadow: 0 0 20px rgba(234, 179, 8, 0.8);
        }

        /* OVERLAY SCREENS */
        .overlay-screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.95);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 20;
            padding: 20px;
        }

        .overlay-screen h2 {
            font-size: 1.8rem;
            margin-bottom: 8px;
            text-align: center;
        }

        .overlay-screen p {
            color: #94a3b8;
            margin-bottom: 20px;
            font-size: 0.85rem;
            text-align: center;
        }

        .difficulty-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            max-width: 220px;
        }

        .menu-btn {
            padding: 12px 20px;
            background: #22c55e;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }

        .menu-btn:hover {
            background: #16a34a;
            transform: translateY(-2px);
        }

        .btn-easy {
            background: #0284c7;
        }

        .btn-easy:hover {
            background: #0369a1;
        }

        .btn-normal {
            background: #d97706;
        }

        .btn-normal:hover {
            background: #b45309;
        }

        .btn-hard {
            background: #dc2626;
        }

        .btn-hard:hover {
            background: #b91c1c;
        }

        /* RESPONSIVE Tablet & Mobile */
        @media (max-width: 768px) {
            .main-wrapper {
                gap: 15px;
            }

            .info-panel {
                max-width: 260px;
                padding: 15px;
            }

            #game-container {
                width: 330px;
                height: 440px;
            }

            .card {
                width: 82px;
                height: 122px;
            }
        }

        @media (max-width: 600px) {
            body {
                justify-content: flex-start;
            }

            .main-wrapper {
                flex-direction: column;
                justify-content: flex-start;
                align-items: center;
                gap: 12px;
                padding: 10px;
                flex: none;
                margin-bottom: auto;
            }

            .info-panel {
                width: 100%;
                max-width: 100%;
                flex: none;
                height: auto;
                padding: 10px 12px;
            }

            .info-panel h2 {
                font-size: 1.1rem;
                margin-bottom: 8px;
            }

            .info-panel p {
                display: none;
            }

            .guide-list {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 6px;
            }

            .guide-item {
                padding: 6px 8px;
                font-size: 0.72rem;
            }

            .back-link {
                margin-top: 8px;
                font-size: 0.78rem;
            }

            #game-container {
                width: 100%;
                max-width: 350px;
                height: 400px;
            }

            .card {
                width: 78px;
                height: 115px;
            }
        }
    </style>
</head>

<body>

    <div class="main-wrapper">
        <!-- PANEL PENJELASAN (KIRI) -->
        <div class="info-panel">
            <h2>King or Clown</h2>
            <p>Pilih satu kartu secara bijak. Setiap level hanya memiliki 1 Raja! Jika salah pilih, permainan langsung
                berakhir.</p>

            <ul class="guide-list">
                <li class="guide-item">
                    <span class="guide-icon">👑</span>
                    <div><b>Raja:</b> Naik Level</div>
                </li>
                <li class="guide-item">
                    <span class="guide-icon">🤡</span>
                    <div><b>Badut:</b> Kalah!</div>
                </li>
                <li class="guide-item">
                    <span class="guide-icon">🐑</span>
                    <div><b>Domba:</b> Kocok</div>
                </li>
                <li class="guide-item">
                    <span class="guide-icon">🗿</span>
                    <div><b>Emas:</b> +1 Nyawa</div>
                </li>
            </ul>
            <a href="index.php" class="back-link">&larr; Kembali ke Menu Utama</a>
        </div>

        <!-- WADAH GAME (KANAN) -->
        <div id="game-container">
            <div class="hud">
                <div class="hud-title" id="diff-display">MODUS: EASY</div>
                <div class="hud-stats">
                    <span id="shield-indicator" class="shield-indicator" title="Nyawa Tambahan Aktif!">🛡️</span>
                    <span id="level-display">LEVEL 1</span>
                </div>
            </div>

            <div id="card-area"></div>

            <!-- LAYAR PILIH KESULITAN -->
            <div id="select-screen" class="overlay-screen">
                <h2 style="color: #38bdf8;">King or Clown</h2>
                <p>Pilih tingkat kesulitan untuk memulai:</p>
                <div class="difficulty-options">
                    <button class="menu-btn btn-easy" onclick="selectDifficulty('easy')">EASY (2 Kartu)</button>
                    <button class="menu-btn btn-normal" onclick="selectDifficulty('normal')">NORMAL (3 Kartu)</button>
                    <button class="menu-btn btn-hard" onclick="selectDifficulty('hard')">HARD (5 Kartu)</button>
                </div>
            </div>

            <!-- LAYAR GAME OVER -->
            <div id="game-over-screen" class="overlay-screen" style="display: none;">
                <h2 style="color: #ef4444;">GAME OVER!</h2>
                <p id="game-over-desc">Kamu memilih Badut!</p>
                <div class="difficulty-options">
                    <button class="menu-btn" onclick="showSelectScreen()">Main Lagi</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        /* LOGIKA GAME KING OR CLOWN */
        const TYPE_KING = 'KING';
        const TYPE_CLOWN = 'CLOWN';
        const TYPE_SHEEP = 'SHEEP';
        const TYPE_GOLDEN_STATUE = 'GOLDEN_STATUE';

        let currentDifficulty = 'easy';
        let cardCount = 2;
        let currentLevel = 1;
        let cardsData = [];
        let isProcessing = false;
        let hasExtraLife = false;

        const cardArea = document.getElementById('card-area');
        const selectScreen = document.getElementById('select-screen');
        const gameOverScreen = document.getElementById('game-over-screen');
        const gameOverDesc = document.getElementById('game-over-desc');
        const diffDisplay = document.getElementById('diff-display');
        const levelDisplay = document.getElementById('level-display');
        const shieldIndicator = document.getElementById('shield-indicator');

        /* WEB AUDIO API UNTUK EFEK SUARA GAME */
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        let audioCtx = null;

        function initAudio() {
            if (!audioCtx) audioCtx = new AudioCtx();
            if (audioCtx.state === 'suspended') audioCtx.resume();
        }

        function playKingSound() {
            initAudio();
            const notes = [440, 554.37, 659.25, 880];
            notes.forEach((freq, idx) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'triangle';
                osc.frequency.value = freq;

                const startTime = audioCtx.currentTime + (idx * 0.07);
                gain.gain.setValueAtTime(0.25, startTime);
                gain.gain.exponentialRampToValueAtTime(0.001, startTime + 0.4);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(startTime);
                osc.stop(startTime + 0.4);
            });
        }

        function playSheepSound() {
            initAudio();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = 'sawtooth';
            osc.frequency.setValueAtTime(220, audioCtx.currentTime);
            osc.frequency.linearRampToValueAtTime(180, audioCtx.currentTime + 0.2);
            osc.frequency.linearRampToValueAtTime(240, audioCtx.currentTime + 0.4);
            osc.frequency.setValueAtTime(120, audioCtx.currentTime + 0.45);

            gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.5);

            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.5);
        }

        function playGoldenSparkleSound() {
            initAudio();
            const notes = [523.25, 659.25, 783.99, 1046.50, 1318.51];
            notes.forEach((freq, idx) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.value = freq;

                const startTime = audioCtx.currentTime + (idx * 0.08);
                gain.gain.setValueAtTime(0.2, startTime);
                gain.gain.exponentialRampToValueAtTime(0.001, startTime + 0.3);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(startTime);
                osc.stop(startTime + 0.3);
            });
        }

        function playOrchestraLaughterSound() {
            initAudio();
            const now = audioCtx.currentTime;
            const laughPitches = [320, 400, 380, 350, 310, 280, 250, 220];

            laughPitches.forEach((freq, i) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(freq, now + (i * 0.18));
                osc.frequency.exponentialRampToValueAtTime(freq - 60, now + (i * 0.18) + 0.12);

                gain.gain.setValueAtTime(0.25, now + (i * 0.18));
                gain.gain.exponentialRampToValueAtTime(0.01, now + (i * 0.18) + 0.12);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now + (i * 0.18));
                osc.stop(now + (i * 0.18) + 0.12);
            });
        }

        function showSelectScreen() {
            gameOverScreen.style.display = 'none';
            selectScreen.style.display = 'flex';
        }

        function selectDifficulty(diff) {
            currentDifficulty = diff;
            if (diff === 'easy') cardCount = 2;
            else if (diff === 'normal') cardCount = 3;
            else if (diff === 'hard') cardCount = 5;

            currentLevel = 1;
            hasExtraLife = false;
            shieldIndicator.style.display = 'none';
            selectScreen.style.display = 'none';

            diffDisplay.innerText = `MODUS: ${diff.toUpperCase()}`;
            startLevel();
        }

        function startLevel() {
            isProcessing = false;
            levelDisplay.innerText = `LEVEL ${currentLevel}`;
            cardArea.innerHTML = '';

            cardsData = Array(cardCount).fill(TYPE_CLOWN);
            cardsData[0] = TYPE_KING;

            const rand = Math.random();
            if (!hasExtraLife && rand < 0.05) {
                cardsData[1] = TYPE_GOLDEN_STATUE;
            } else if (rand >= 0.05 && rand < 0.15) {
                cardsData[1] = TYPE_SHEEP;
            }

            shuffleArray(cardsData);

            cardsData.forEach((type, index) => {
                const card = document.createElement('div');
                card.className = 'card';
                card.dataset.index = index;

                let icon = '🤡';
                let bgClass = 'clown-bg';

                if (type === TYPE_KING) { icon = '👑'; bgClass = 'king-bg'; }
                else if (type === TYPE_SHEEP) { icon = '🐑'; bgClass = 'sheep-bg'; }
                else if (type === TYPE_GOLDEN_STATUE) { icon = '🗿'; bgClass = 'gold-bg'; }

                card.innerHTML = `
                  <div class="card-inner">
                    <div class="card-front"></div>
                    <div class="card-back ${bgClass}">${icon}</div>
                  </div>
                `;

                card.addEventListener('click', () => handleCardClick(card, type));
                cardArea.appendChild(card);
            });
        }

        function handleCardClick(cardElement, type) {
            if (isProcessing || cardElement.classList.contains('flipped')) return;
            isProcessing = true;

            cardElement.classList.add('flipped');

            setTimeout(() => {
                if (type === TYPE_KING) {
                    playKingSound();
                    currentLevel++;
                    setTimeout(() => startLevel(), 400);
                }
                else if (type === TYPE_SHEEP) {
                    playSheepSound();
                    setTimeout(() => resetAndShuffleCurrentLevel(), 800);
                }
                else if (type === TYPE_GOLDEN_STATUE) {
                    playGoldenSparkleSound();
                    hasExtraLife = true;
                    shieldIndicator.style.display = 'inline-block';
                    setTimeout(() => resetAndShuffleCurrentLevel(), 800);
                }
                else if (type === TYPE_CLOWN) {
                    playOrchestraLaughterSound();

                    if (hasExtraLife) {
                        hasExtraLife = false;
                        shieldIndicator.style.display = 'none';
                        setTimeout(() => resetAndShuffleCurrentLevel(), 800);
                    } else {
                        triggerGameOver();
                    }
                }
            }, 500);
        }

        function resetAndShuffleCurrentLevel() {
            const cards = document.querySelectorAll('.card');
            cards.forEach(c => c.classList.remove('flipped'));

            setTimeout(() => {
                startLevel();
            }, 600);
        }

        function triggerGameOver() {
            gameOverDesc.innerText = `Kamu terhenti di Level ${currentLevel}`;
            setTimeout(() => {
                gameOverScreen.style.display = 'flex';
            }, 300);
        }

        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
        }
    </script>
    <!-- Panggil pemutar musik di sini (Hanya dipanggil sekali, jadi musik TIDAK AKAN MATI) -->
    <?php include 'music-player.php'; ?>

    <script>
        function loadPage(pageUrl) {
            fetch(pageUrl)
                .then(response => response.text())
                .then(html => {
                    // Ganti konten layar tanpa mereload halaman utama
                    document.getElementById('app-container').innerHTML =
                        `<button class="btn-back" onclick="location.reload()">⬅ Kembali ke Menu</button>` + html;

                    // Jalankan skrip JS milik game yang baru dimuat
                    const scripts = document.getElementById('app-container').querySelectorAll("script");
                    scripts.forEach(oldScript => {
                        const newScript = document.createElement("script");
                        Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                        newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    });
                })
                .catch(err => console.error('Gagal memuat halaman:', err));
        }
    </script>
</body>

</html>