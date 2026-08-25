<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hit And Slash</title>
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
            justify-content: space-between;
            min-height: 100vh;
            padding-bottom: 65px;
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

        /* WADAH GAME (KANAN) */
        #game-container {
            position: relative;
            width: 350px;
            height: 480px;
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

        /* HUD Bar HP & Pause Button */
        .hud {
            width: 100%;
            padding: 10px 14px;
            background: #0f172a;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            z-index: 2;
        }

        .hp-box {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .hp-label {
            font-size: 0.68rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .hp-player-label {
            color: #22c55e;
        }

        .hp-monster-label {
            color: #ef4444;
        }

        .bar-bg {
            width: 100%;
            height: 8px;
            background: #334155;
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            width: 100%;
            transition: width 0.2s ease-out;
        }

        .player-fill {
            background: #22c55e;
        }

        .monster-fill {
            background: #ef4444;
        }

        .hud-center {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pause-btn {
            background: #334155;
            border: none;
            color: #f8fafc;
            border-radius: 6px;
            width: 28px;
            height: 28px;
            font-size: 0.8rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .pause-btn:hover {
            background: #475569;
        }

        #battle-area {
            position: relative;
            width: 100%;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 10px;
        }

        /* MONSTER & EFEK SERANGAN */
        .monster-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100px;
            height: 70px;
        }

        #monster {
            font-size: 55px;
            line-height: 1;
            filter: drop-shadow(0 8px 12px rgba(0, 0, 0, 0.5));
            position: relative;
            z-index: 2;
        }

        .monster-hit {
            animation: monsterPunchShake 0.3s cubic-bezier(.36, .07, .19, .97) both;
        }

        @keyframes monsterPunchShake {
            0% {
                transform: scale(1) translate(0, 0);
                filter: brightness(1);
            }

            15% {
                transform: scale(0.7) translate(-8px, 5px);
                filter: brightness(2) drop-shadow(0 0 15px #ef4444);
            }

            30% {
                transform: scale(0.8) translate(8px, -5px);
            }

            45% {
                transform: scale(0.85) translate(-6px, 3px);
            }

            60% {
                transform: scale(0.9) translate(6px, -3px);
            }

            75% {
                transform: scale(0.95) translate(-2px, 1px);
            }

            100% {
                transform: scale(1) translate(0, 0);
                filter: brightness(1);
            }
        }

        .blood-splatter {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            width: 90px;
            height: 90px;
            background: radial-gradient(circle, rgba(220, 38, 38, 0.95) 0%, rgba(185, 28, 28, 0.8) 40%, transparent 70%);
            border-radius: 50%;
            z-index: 1;
            pointer-events: none;
            animation: splatterFade 0.4s ease-out forwards;
            clip-path: polygon(50% 0%, 65% 20%, 85% 10%, 75% 35%, 100% 50%, 80% 65%, 90% 90%, 60% 80%, 45% 100%, 30% 75%, 0% 85%, 20% 55%, 5% 30%, 30% 35%);
        }

        @keyframes splatterFade {
            0% {
                transform: translate(-50%, -50%) scale(0.2);
                opacity: 1;
            }

            50% {
                transform: translate(-50%, -50%) scale(1.3);
                opacity: 0.9;
            }

            100% {
                transform: translate(-50%, -50%) scale(1.5);
                opacity: 0;
            }
        }

        #blood-curtain {
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, #991b1b 0%, #7f1d1d 70%, #450a0a 100%);
            z-index: 15;
            pointer-events: none;
            transition: top 1.2s cubic-bezier(0.25, 1, 0.5, 1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
        }

        #blood-curtain.active {
            top: 0;
        }

        #playfield {
            position: relative;
            width: 100%;
            flex: 1;
            margin-top: 10px;
        }

        .osu-btn {
            position: absolute;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
            transform: translate(-50%, -50%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
            z-index: 5;
        }

        .approach-ring {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 52px;
            height: 52px;
            border: 3px solid rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(2.2);
            pointer-events: none;
            box-sizing: border-box;
        }

        .btn-atk {
            background: radial-gradient(circle, #38bdf8, #0284c7);
            border: 2px solid #e0f2fe;
        }

        .btn-dodge {
            background: radial-gradient(circle, #f59e0b, #d97706);
            border: 2px solid #fef3c7;
        }

        .btn-death {
            background: radial-gradient(circle, #dc2626, #7f1d1d);
            border: 2px solid #fecaca;
        }

        .overlay-screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.93);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 20;
        }

        .overlay-screen h2 {
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .overlay-screen p {
            color: #94a3b8;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
            padding: 0 20px;
        }

        .menu-btn {
            padding: 10px 24px;
            background: #22c55e;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .menu-btn:hover {
            background: #16a34a;
        }

        #countdown-text {
            font-size: 5rem;
            font-weight: bold;
            color: #38bdf8;
            animation: pulse 0.8s infinite alternate;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.8);
                opacity: 0.7;
            }

            100% {
                transform: scale(1.2);
                opacity: 1;
            }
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

        /* ===== MUSIC PLAYER BARU ===== */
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

        /* ===== AKHIR MUSIC PLAYER ===== */

        /* MEDIA QUERY HP */
        @media (max-width: 600px) {
            body {
                justify-content: flex-start;
            }

            .main-wrapper {
                flex-direction: column;
                justify-content: flex-start;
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
                padding: 12px;
            }

            .info-panel h2 {
                font-size: 1.1rem;
                margin-bottom: 8px;
                padding-bottom: 4px;
            }

            .info-panel p {
                display: none;
            }

            .guide-list {
                flex-direction: row;
                justify-content: space-between;
                gap: 6px;
            }

            .guide-item {
                flex: 1;
                padding: 6px 4px;
                font-size: 0.7rem;
                justify-content: center;
            }

            .back-link {
                margin-top: 8px;
                font-size: 0.75rem;
            }

            #game-container {
                width: 100%;
                height: 420px;
            }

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
</head>

<body>

    <div class="main-wrapper">
        <!-- PANEL PENJELASAN (KIRI) -->
        <div class="info-panel">
            <h2>Cara Bermain</h2>
            <p>Tekan tombol sesuai efeknya sebelum lingkaran indikator mengecil habis!</p>

            <ul class="guide-list">
                <li class="guide-item"><span class="guide-icon">⚔️</span>
                    <div><b>Serang:</b> -1 HP Monster</div>
                </li>
                <li class="guide-item"><span class="guide-icon">🛡️</span>
                    <div><b>Tangkis:</b> Tekan/Miss (-1 HP)</div>
                </li>
                <li class="guide-item"><span class="guide-icon">💀</span>
                    <div><b>Bahaya:</b> Ditekan = Kalah!</div>
                </li>
            </ul>
            <a href="index.php" class="back-link">&larr; Kembali ke Menu Utama</a>
        </div>

        <!-- WADAH GAME (KANAN) -->
        <div id="game-container">
            <div id="blood-curtain"></div>

            <div class="hud">
                <div class="hp-box">
                    <div class="hp-label hp-player-label">Player: <span id="player-hp-text">10</span>/10</div>
                    <div class="bar-bg">
                        <div class="bar-fill player-fill" id="player-hp-bar"></div>
                    </div>
                </div>

                <div class="hud-center">
                    <div style="font-size: 0.8rem; font-weight: bold; color: #38bdf8;" id="level-display">LV 1</div>
                    <button class="pause-btn" onclick="pauseGame()" title="Pause Game">⏸️</button>
                </div>

                <div class="hp-box">
                    <div class="hp-label hp-monster-label">Monster: <span id="monster-hp-text">5</span>/<span id="monster-max-hp-text">5</span></div>
                    <div class="bar-bg">
                        <div class="bar-fill monster-fill" id="monster-hp-bar"></div>
                    </div>
                </div>
            </div>

            <div id="battle-area">
                <div class="monster-container" id="monster-box">
                    <div id="monster">👾</div>
                </div>
                <div id="playfield"></div>
            </div>

            <!-- LAYAR MULAI -->
            <div id="start-screen" class="overlay-screen">
                <h2 style="color: #38bdf8;">Inside Cup</h2>
                <p>Bersiaplah melawan monster!</p>
                <button class="menu-btn" onclick="startGame()">Mulai Game</button>
            </div>

            <!-- LAYAR PAUSE -->
            <div id="pause-screen" class="overlay-screen" style="display: none;">
                <h2 style="color: #f59e0b;">GAME DIPAUS</h2>
                <p>Permainan dihentikan sementara.</p>
                <button class="menu-btn" onclick="startResumeCountdown()">Lanjut</button>
            </div>

            <!-- LAYAR COUNTDOWN -->
            <div id="countdown-screen" class="overlay-screen" style="display: none;">
                <div id="countdown-text">3</div>
            </div>

            <!-- LAYAR GAME OVER -->
            <div id="game-over-screen" class="overlay-screen" style="display: none;">
                <h2 style="color: #ef4444;">GAME OVER!</h2>
                <p>Kamu dikalahkan oleh monster.</p>
                <button class="menu-btn" onclick="restartGame()">Coba Lagi</button>
            </div>
        </div>
    </div>

    <script>
        /* SCRIPT GAME HIT AND SLASH */
        const MAX_PLAYER_HP = 10;
        const BASE_BUTTON_LIFESPAN = 3000;
        const BASE_SPAWN_INTERVAL = 1500;
        const MONSTER_EMOJIS = ['👾', '👹', '👺', '👻', '🐉', '🤖', '👽', '🗿', '🕷️', '🧟'];

        let currentLevel = 1;
        let playerHP = MAX_PLAYER_HP;
        let monsterHP = 5;
        let isGameStarted = false;
        let isPaused = false;
        let isCountingDown = false;
        let isGameOver = false;

        let spawnTimer = null;
        let activeButtons = [];

        const levelDisplay = document.getElementById('level-display');
        const playerHpText = document.getElementById('player-hp-text');
        const monsterHpText = document.getElementById('monster-hp-text');
        const monsterMaxHpText = document.getElementById('monster-max-hp-text');
        const playerHpBar = document.getElementById('player-hp-bar');
        const monsterHpBar = document.getElementById('monster-hp-bar');
        const monsterEl = document.getElementById('monster');
        const monsterBox = document.getElementById('monster-box');
        const playfield = document.getElementById('playfield');
        const bloodCurtain = document.getElementById('blood-curtain');

        const startScreen = document.getElementById('start-screen');
        const pauseScreen = document.getElementById('pause-screen');
        const countdownScreen = document.getElementById('countdown-screen');
        const countdownText = document.getElementById('countdown-text');
        const gameOverScreen = document.getElementById('game-over-screen');

        let audioCtx = null;

        function initAudio() {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
        }

        function playSound(type) {
            initAudio();
            if (!audioCtx) return;
            const now = audioCtx.currentTime;

            if (type === 'atk') {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(600, now);
                osc.frequency.exponentialRampToValueAtTime(100, now + 0.12);
                gain.gain.setValueAtTime(0.3, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.12);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now);
                osc.stop(now + 0.12);
            } else if (type === 'dodge') {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(300, now);
                osc.frequency.exponentialRampToValueAtTime(500, now + 0.15);
                gain.gain.setValueAtTime(0.25, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.15);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now);
                osc.stop(now + 0.15);
            } else if (type === 'death') {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'square';
                osc.frequency.setValueAtTime(180, now);
                osc.frequency.exponentialRampToValueAtTime(30, now + 0.5);
                gain.gain.setValueAtTime(0.4, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.5);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now);
                osc.stop(now + 0.5);
            } else if (type === 'hit') {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(150, now);
                osc.frequency.linearRampToValueAtTime(60, now + 0.2);
                gain.gain.setValueAtTime(0.3, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.2);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now);
                osc.stop(now + 0.2);
            }
        }

        function getMaxMonsterHP(level) {
            // Level 1 = 5 HP. Naik seimbang +1 HP per level
            return 5 + (level - 1);
        }

        function getLifespan() {
            // Level 1 tetap 3000ms (3 detik). Berkurang halus per level (-100ms) dengan batas minimal aman
            return Math.max(1000, BASE_BUTTON_LIFESPAN - (currentLevel - 1) * 100);
        }

        function getSpawnInterval() {
            // Level 1 tetap 1500ms (1.5 detik). Berkurang halus per level (-70ms) agar gap tidak langsung curam
            return Math.max(650, BASE_SPAWN_INTERVAL - (currentLevel - 1) * 70);
        }

        function startGame() {
            initAudio();
            startScreen.style.display = 'none';
            isGameStarted = true;
            initGame();
        }

        function initGame() {
            currentLevel = 1;
            playerHP = MAX_PLAYER_HP;
            monsterHP = getMaxMonsterHP(currentLevel);
            isGameOver = false;
            isPaused = false;
            isCountingDown = false;

            updateUI();
            gameOverScreen.style.display = 'none';
            pauseScreen.style.display = 'none';
            countdownScreen.style.display = 'none';
            bloodCurtain.classList.remove('active');

            clearPlayfield();
            startSpawning();
        }

        function updateUI() {
            const maxMHP = getMaxMonsterHP(currentLevel);
            levelDisplay.innerText = `LV ${currentLevel}`;
            playerHpText.innerText = playerHP;
            playerHpBar.style.width = `${Math.max(0, Math.min(100, (playerHP / MAX_PLAYER_HP) * 100))}%`;
            monsterHpText.innerText = Math.max(0, monsterHP);
            if (monsterMaxHpText) monsterMaxHpText.innerText = maxMHP;
            monsterHpBar.style.width = `${Math.max(0, Math.min(100, (monsterHP / maxMHP) * 100))}%`;
        }

        function startSpawning() {
            if (spawnTimer) clearInterval(spawnTimer);
            spawnTimer = setInterval(() => {
                if (!isGameOver && !isPaused && !isCountingDown && isGameStarted) {
                    spawnButton();
                }
            }, getSpawnInterval());
        }

        function spawnButton() {
            if (isGameOver || isPaused || isCountingDown || !isGameStarted) return;
            if (activeButtons.length >= 5) return;

            const rand = Math.random();
            let type = 'atk';
            let icon = '⚔️';
            let classType = 'btn-atk';

            if (rand > 0.55 && rand <= 0.85) {
                type = 'dodge';
                icon = '🛡️';
                classType = 'btn-dodge';
            } else if (rand > 0.85) {
                type = 'death';
                icon = '💀';
                classType = 'btn-death';
            }

            const btnRadius = 30;
            const padding = 35;
            let x, y;
            let isValidPosition = false;
            let maxAttempts = 20;

            while (!isValidPosition && maxAttempts > 0) {
                x = padding + Math.random() * (playfield.clientWidth - padding * 2);
                y = padding + Math.random() * (playfield.clientHeight - padding * 2);

                let overlapping = false;
                for (let b of activeButtons) {
                    const dx = x - parseFloat(b.element.style.left);
                    const dy = y - parseFloat(b.element.style.top);
                    if (Math.sqrt(dx * dx + dy * dy) < btnRadius * 2) {
                        overlapping = true;
                        break;
                    }
                }
                if (!overlapping) isValidPosition = true;
                maxAttempts--;
            }

            if (!isValidPosition) return;

            const btn = document.createElement('div');
            btn.className = `osu-btn ${classType}`;
            btn.innerHTML = icon;
            btn.style.left = `${x}px`;
            btn.style.top = `${y}px`;

            const ring = document.createElement('div');
            ring.className = 'approach-ring';
            btn.appendChild(ring);

            const lifespan = getLifespan();
            const startTime = performance.now();

            const buttonObj = {
                element: btn,
                ring: ring,
                type: type,
                lifespan: lifespan,
                startTime: startTime,
                animationFrame: null,
                isHandled: false
            };

            const animateRing = (now) => {
                if (isPaused || isCountingDown || isGameOver) {
                    buttonObj.startTime += (now - (buttonObj.lastNow || now));
                    buttonObj.lastNow = now;
                    buttonObj.animationFrame = requestAnimationFrame(animateRing);
                    return;
                }
                buttonObj.lastNow = now;

                const elapsed = now - buttonObj.startTime;
                const progress = Math.min(elapsed / lifespan, 1);
                const scale = 2.2 - (progress * 1.2);
                ring.style.transform = `translate(-50%, -50%) scale(${scale})`;

                if (progress < 1) {
                    buttonObj.animationFrame = requestAnimationFrame(animateRing);
                } else {
                    handleButtonTimeout(buttonObj);
                }
            };

            const handleInteraction = (e) => {
                e.preventDefault();
                e.stopPropagation();
                handleButtonClick(buttonObj);
            };

            btn.addEventListener('pointerdown', handleInteraction);
            btn.addEventListener('click', handleInteraction);

            playfield.appendChild(btn);
            activeButtons.push(buttonObj);
            buttonObj.animationFrame = requestAnimationFrame(animateRing);
        }

        function removeButton(buttonObj) {
            if (buttonObj.animationFrame) {
                cancelAnimationFrame(buttonObj.animationFrame);
            }
            if (buttonObj.element && buttonObj.element.parentNode) {
                buttonObj.element.parentNode.removeChild(buttonObj.element);
            }
            activeButtons = activeButtons.filter(b => b !== buttonObj);
        }

        function handleButtonClick(buttonObj) {
            if (isGameOver || isPaused || isCountingDown || buttonObj.isHandled) return;
            buttonObj.isHandled = true;

            const type = buttonObj.type;
            removeButton(buttonObj);

            if (type === 'atk') {
                playSound('atk');
                triggerMonsterHit();
                monsterHP--;
                if (monsterHP <= 0) {
                    monsterHP = 0;
                    updateUI();
                    nextLevel();
                } else {
                    updateUI();
                }
            } else if (type === 'dodge') {
                playSound('dodge');
            } else if (type === 'death') {
                playSound('death');
                triggerPlayerDeath();
            }
        }

        function handleButtonTimeout(buttonObj) {
            if (buttonObj.isHandled) return;
            buttonObj.isHandled = true;

            const type = buttonObj.type;
            removeButton(buttonObj);

            if (isGameOver) return;

            // Hanya miss tombol Tangkis (dodge) yang mengurangi HP
            // Miss tombol Serang (atk) tidak ada dampak apapun
            if (type === 'dodge') {
                playSound('hit');
                damagePlayer(1);
            }
        }

        function triggerMonsterHit() {
            monsterEl.classList.remove('monster-hit');
            void monsterEl.offsetWidth;
            monsterEl.classList.add('monster-hit');

            const splatter = document.createElement('div');
            splatter.className = 'blood-splatter';
            monsterBox.appendChild(splatter);

            setTimeout(() => {
                if (splatter.parentNode) splatter.parentNode.removeChild(splatter);
            }, 400);
        }

        function damagePlayer(amount) {
            playerHP -= amount;
            if (playerHP <= 0) {
                playerHP = 0;
                updateUI();
                triggerPlayerDeath();
            } else {
                updateUI();
            }
        }

        function triggerPlayerDeath() {
            isGameOver = true;
            bloodCurtain.classList.add('active');
            setTimeout(() => {
                gameOverScreen.style.display = 'flex';
            }, 800);
        }

        function nextLevel() {
            currentLevel++;
            monsterHP = getMaxMonsterHP(currentLevel);
            monsterEl.innerText = MONSTER_EMOJIS[(currentLevel - 1) % MONSTER_EMOJIS.length];
            updateUI();
            clearPlayfield();
            startSpawning();
        }

        function clearPlayfield() {
            activeButtons.forEach(b => {
                if (b.animationFrame) cancelAnimationFrame(b.animationFrame);
            });
            activeButtons = [];
            playfield.innerHTML = '';
        }

        function pauseGame() {
            if (!isGameStarted || isGameOver || isCountingDown || isPaused) return;
            isPaused = true;
            pauseScreen.style.display = 'flex';
        }

        function startResumeCountdown() {
            pauseScreen.style.display = 'none';
            countdownScreen.style.display = 'flex';
            isCountingDown = true;

            let count = 3;
            countdownText.innerText = count;

            const interval = setInterval(() => {
                count--;
                if (count > 0) {
                    countdownText.innerText = count;
                } else {
                    clearInterval(interval);
                    countdownScreen.style.display = 'none';
                    isCountingDown = false;
                    isPaused = false;
                }
            }, 800);
        }

        function restartGame() {
            initGame();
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
