<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edukasi: Bahaya Gadget pada Anak</title>
<style>
    body { 
        margin: 0; 
        overflow: hidden; 
        background: #0f1123; 
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    
    .game-container {
        position: relative;
        box-shadow: 0 20px 50px rgba(0,0,0,0.6);
        border-radius: 16px;
        overflow: hidden;
        border: 4px solid #323856;
    }

    canvas { 
        display: block; 
        background: linear-gradient(#1a2a6c, #b21f1f, #fdbb2d); 
    }

    /* UI Overlay */
    .ui-layer {
        position: absolute;
        top: 20px;
        left: 20px;
        right: 20px;
        display: flex;
        justify-content: flex-end;
        pointer-events: none;
        z-index: 5;
    }
    .btn {
        padding: 10px 20px;
        font-size: 14px;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        pointer-events: auto;
        transition: all 0.2s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        color: white;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn:hover { transform: translateY(-3px) scale(1.05); }
    .btn:disabled { opacity: 0.4; cursor: not-allowed; pointer-events: none; transform: none; }
    .btn-danger { background: linear-gradient(135deg, #ff416c, #ff4b2b); }
    .btn-warning { background: linear-gradient(135deg, #f7971e, #ffd200); color: #333; }
    .btn-group { display: flex; gap: 12px; }

    /* Pop-up Overlay Modern */
    .modal-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(11, 12, 31, 0.9);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 10;
        backdrop-filter: blur(5px);
    }
    .modal-box {
        background: #1f2340;
        border: 3px solid #ff9f43;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        max-width: 500px;
        width: 85%;
        box-shadow: 0 15px 40px rgba(0,0,0,0.5);
        color: white;
        animation: popUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    @keyframes popUp {
        from { transform: scale(0.7); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .modal-box h2 { margin-top: 0; color: #ff9f43; font-size: 24px; }
    .modal-box h3 { font-weight: 400; margin-bottom: 25px; line-height: 1.6; font-size: 17px; }
    
    .options-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .option-btn {
        padding: 14px;
        background: #2d325a;
        border: 2px solid #414770;
        border-radius: 10px;
        cursor: pointer;
        font-size: 15px;
        color: white;
        font-weight: 500;
        transition: all 0.2s;
        text-align: left;
        padding-left: 20px;
    }
    .option-btn:hover { 
        background: #4e54c8; 
        border-color: #ff9f43; 
        transform: translateX(5px);
    }
</style>
</head>
<body>

<div class="game-container">
    <div class="ui-layer">
        <div class="btn-group">
            <button class="btn btn-warning" id="btnUlangi" onclick="resetGame()">Ulangi</button>
            <button class="btn btn-danger" onclick="backToDashboard()">Dashboard</button>
        </div>
    </div>

    <!-- Pop-up Soal Trivia -->
    <div class="modal-overlay" id="quizOverlay">
        <div class="modal-box">
            <h2>Waspada Gadget! </h2>
            <h3 id="questionText">Pertanyaan disini?</h3>
            <div class="options-grid" id="optionsContainer"></div>
        </div>
    </div>

    <!-- Pop-up Game Over / Win -->
    <div class="modal-overlay" id="endOverlay">
        <div class="modal-box">
            <h2 id="endTitle">GAME OVER</h2>
            <h3 id="endSubtitle">Skor Akhir: 0</h3>
            <button class="btn btn-warning" style="margin: 0 auto; display: block;" onclick="resetGame()">Main Lagi</button>
        </div>
    </div>

    <!-- Pop-up Waktu Istirahat (mengunci game, tidak bisa lanjut main) -->
    <div class="modal-overlay" id="istirahatOverlay">
        <div class="modal-box">
            <h2>Waktunya Istirahat!</h2>
            <h3 id="istirahatText">Kamu sudah bermain cukup lama. Yuk istirahat dulu, mata dan tubuhmu juga butuh jeda. 😊</h3>
            <button class="btn btn-danger" style="margin: 0 auto; display: block;" onclick="backToDashboard()">Kembali ke Dashboard</button>
        </div>
    </div>

    <canvas id="game" width="950" height="500"></canvas>
</div>

<script>
const canvas = document.getElementById("game");
const ctx = canvas.getContext("2d");

// ================= ASSETS =================
const playerImg = new Image(); playerImg.src = "assets/images/boy.webp";
const treeImg = new Image();   treeImg.src = "assets/images/tree.png";
const flowerImg = new Image(); flowerImg.src = "assets/images/flower.png";
const heartImg = new Image();  heartImg.src = "assets/images/heart.png";
const starImg = new Image();   starImg.src = "assets/images/star.png";
const finishImg = new Image(); finishImg.src = "assets/images/finish.png";

// ================= GAME SETTINGS (DIPANJANGKAN) =================
let isGameRunning = true; 
let terkunci = false; // true kalau sudah kena peringatan durasi -> game tidak bisa dimainkan lagi
let score = 0;
let lives = 3;
let worldX = 0; 
const gravity = 0.6;
const groundY = 420;

let particles = [];

let player = {
    x: 150,
    realX: 150,
    y: 300,
    w: 50,
    h: 65,
    dy: 0,
    speed: 6,
    jumpPower: -14,
    onGround: false,
    invulnerable: 0
};

// Rintangan yang diperbanyak & diperluas jangkauannya
let obstacles = [
    {x: 450, y: 360, w: 55, h: 60},
    {x: 850, y: 360, w: 55, h: 60},
    {x: 1300, y: 360, w: 55, h: 60},
    {x: 1750, y: 360, w: 55, h: 60},
    {x: 2100, y: 360, w: 55, h: 60},
    {x: 2450, y: 360, w: 55, h: 60}
];

// Rintangan JURANG maut baru (X awal, Lebar jurang)
let pits = [
    {x: 1050, w: 90},
    {x: 1900, w: 100}
];

// Item soal diperbanyak (Total 5 item di sepanjang map)
let items = [
    {x: 320, y: 300, w: 35, h: 35, got: false, img: flowerImg},
    {x: 700, y: 230, w: 35, h: 35, got: false, img: heartImg},
    {x: 1200, y: 280, w: 35, h: 35, got: false, img: starImg},
    {x: 1600, y: 220, w: 35, h: 35, got: false, img: flowerImg},
    {x: 2250, y: 290, w: 35, h: 35, got: false, img: starImg}
];

// Peta diperpanjang dari 1600 ke 2800 agar durasi main lama
let finish = { x: 2800, y: 310, w: 80, h: 110 };

let stars = [];
for(let i=0; i<100; i++) {
    stars.push({ x: Math.random() * canvas.width * 5, y: Math.random() * 250, size: Math.random() * 2 + 1 });
}

// ================= BANK SOAL (TEMA: BAHAYA GADGET) =================
const quizBank = [
    { q: "Apa dampak terlalu lama menatap layar gadget bagi kesehatan mata anak?", a: ["Mata menjadi lebih tajam", "Mata lelah, kering, dan risiko rabun jauh", "Warna bola mata bisa berubah", "Mata menjadi kebal radiasi"], correct: 1 },
    { q: "Paparan gadget berlebih sebelum tidur bisa mengganggu anak karena...", a: ["Membuat mimpi lebih indah", "Pancaran blue light merusak siklus tidur (insomnia)", "Gadget akan cepat panas di malam hari", "Mengurangi nafsu makan malam"], correct: 1 },
    { q: "Dari sisi psikologis, apa bahaya kecanduan gadget (nomophobia) pada anak?", a: ["Anak menjadi terlalu mandiri", "Mudah tantrum, cemas, dan menarik diri dari lingkungan sosial", "Meningkatkan fokus belajar", "Anak jadi rajin membantu orang tua"], correct: 1 },
    { q: "Berapa durasi screen-time (menatap layar) yang ideal untuk anak usia 2-5 tahun menurut ahli?", a: ["Maksimal 1 jam per hari dengan pendampingan", "Bebas sesuka hati anak", "Minimal 5 jam per hari", "Hanya boleh saat akhir pekan full 24 jam"], correct: 0 },
    { q: "Dampak buruk radiasi gadget dan kurang bergerak (sedentary lifestyle) pada fisik anak adalah...", a: ["Tubuh menjadi lebih atletis", "Meningkatkan imun tubuh", "Risiko obesitas dan keterlambatan motorik kasar", "Mempercepat pertumbuhan tinggi badan"], correct: 2 }
];
let currentQuizIndex = 0;

// ================= KONTROL INPUT =================
let keys = {};
document.addEventListener("keydown", (e) => {
    if(["ArrowUp","ArrowDown","ArrowLeft","ArrowRight"," "].includes(e.key)) e.preventDefault();
    if(isGameRunning) keys[e.key] = true;
});
document.addEventListener("keyup", (e) => keys[e.key] = false);

function createExplosion(x, y) {
    for (let i = 0; i < 15; i++) {
        particles.push({
            x: x, y: y,
            vx: (Math.random() - 0.5) * 6,
            vy: (Math.random() - 0.5) * 6,
            size: Math.random() * 4 + 2,
            alpha: 1,
            color: `hsl(${Math.random() * 40 + 20}, 100%, 60%)`
        });
    }
}

// ================= LOGIKA ENGINE =================
function update() {
    if (!isGameRunning) return;

    if (player.invulnerable > 0) player.invulnerable--;

    // Gerakan
    if (keys["ArrowRight"] || keys["d"] || keys["D"]) player.realX += player.speed;
    if ((keys["ArrowLeft"] || keys["a"] || keys["A"]) && player.realX > 60) player.realX -= player.speed;

    // Lompat
    if ((keys[" "] || keys["ArrowUp"] || keys["w"] || keys["W"]) && player.onGround) {
        player.dy = player.jumpPower;
        player.onGround = false;
    }

    player.dy += gravity;
    player.y += player.dy;

    // Deteksi dasar tanah konvensional (Cek apakah sedang di atas jurang)
    let inPit = false;
    pits.forEach(p => {
        if (player.realX + player.w/2 > p.x && player.realX + player.w/2 < p.x + p.w) {
            inPit = true;
        }
    });

    if (player.y + player.h >= groundY) {
        if (inPit) {
            // Jika masuk jurang, langsung jatuh ke bawah layar dan mati
            if (player.y > canvas.height) {
                lives = 0;
                gameOver(false);
            }
        } else {
            player.y = groundY - player.h;
            player.dy = 0;
            player.onGround = true;
        }
    }

    // Kamera mengikuti player secara halus
    worldX = canvas.width / 3 - player.realX;
    player.x = player.realX + worldX;

    particles.forEach((p, index) => {
        p.x += p.vx; p.y += p.vy; p.alpha -= 0.03;
        if (p.alpha <= 0) particles.splice(index, 1);
    });

    // Collision rintangan pohon
    obstacles.forEach(o => {
        if (player.realX < o.x + o.w && player.realX + player.w > o.x &&
            player.y < o.y + o.h && player.y + player.h > o.y) {
            if(player.invulnerable === 0) {
                lives--;
                player.invulnerable = 60;
                player.realX -= 40; 
                if (lives <= 0) gameOver(false);
            }
        }
    });

    // Ambil Item & Quiz trigger
    items.forEach((item, index) => {
        if (!item.got &&
            player.realX < item.x + item.w &&
            player.realX + player.w > item.x &&
            player.y < item.y + item.h &&
            player.y + player.h > item.y) {
            
            item.got = true;
            createExplosion(item.x + worldX + 15, item.y + 15);
            triggerQuiz(index % quizBank.length);
        }
    });

    // Cek Garis Finish
    if (player.realX < finish.x + finish.w && player.realX + player.w > finish.x &&
        player.y < finish.y + finish.h && player.y + player.h > finish.y) {
        gameOver(true);
    }
}

// ================= SISTEM QUIZ =================
function triggerQuiz(quizIndex) {
    isGameRunning = false;
    keys = {};
    currentQuizIndex = quizIndex;
    const data = quizBank[quizIndex];
    
    document.getElementById("questionText").innerText = data.q;
    const container = document.getElementById("optionsContainer");
    container.innerHTML = "";
    
    data.a.forEach((opt, idx) => {
        const btn = document.createElement("button");
        btn.className = "option-btn";
        btn.innerText = `${idx + 1}. ${opt}`;
        btn.onclick = (e) => checkAnswer(idx, e.target);
        container.appendChild(btn);
    });
    
    document.getElementById("quizOverlay").style.display = "flex";
}

function checkAnswer(selectedIndex, buttonElement) {
    const data = quizBank[currentQuizIndex];
    const allButtons = document.querySelectorAll('.option-btn');
    
    allButtons.forEach(b => b.style.pointerEvents = 'none');

    if (selectedIndex === data.correct) {
        buttonElement.style.background = "#2ed573";
        buttonElement.style.borderColor = "#2ed573";
        score += 25;
    } else {
        buttonElement.style.background = "#ff4757";
        buttonElement.style.borderColor = "#ff4757";
        allButtons[data.correct].style.background = "#2ed573";
    }
    
    setTimeout(() => {
        document.getElementById("quizOverlay").style.display = "none";
        isGameRunning = true;
    }, 1500);
}

function gameOver(isWin) {
    isGameRunning = false;
    const endOverlay = document.getElementById("endOverlay");
    const title = document.getElementById("endTitle");
    const subtitle = document.getElementById("endSubtitle");

    if(isWin) {
        title.innerText = " KAMU BERHASIL! ";
        title.style.color = "#2ed573";
        subtitle.innerText = `Hebat! Kamu paham bahaya gadget! Skor Akhir: ${score + (lives * 30)}`;
    } else {
        title.innerText = " GAME OVER ";
        title.style.color = "#ff4757";
        subtitle.innerText = `Jangan menyerah, jaga kesehatanmu! Skor: ${score}`;
    }
    endOverlay.style.display = "flex";
}

// ================= RENDER GRAFIS =================
function draw() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // 1. Latar Bintang Parallax
    ctx.fillStyle = "rgba(255, 255, 255, 0.8)";
    stars.forEach(s => {
        let sx = (s.x + worldX * 0.3) % (canvas.width * 2);
        if(sx < 0) sx += canvas.width * 2;
        if(sx < canvas.width) {
            ctx.beginPath(); ctx.arc(sx, s.y, s.size, 0, Math.PI*2); ctx.fill();
        }
    });

    // 2. Gambar Jurang (Pits) sebelum tanah digambar
    ctx.fillStyle = "#0f1123";
    pits.forEach(p => {
        ctx.fillRect(p.x + worldX, groundY, p.w, canvas.height - groundY);
    });

    // 3. Rintangan (Pohon)
    obstacles.forEach(o => {
        if(treeImg.complete && treeImg.naturalWidth !== 0) {
            ctx.drawImage(treeImg, o.x + worldX, o.y, o.w, o.h);
        } else {
            ctx.fillStyle = "#ff6b6b"; ctx.fillRect(o.x + worldX, o.y, o.w, o.h);
        }
    });

    // 4. Item Soal (Floating effect)
    let floatOffset = Math.sin(Date.now() * 0.005) * 5;
    items.forEach(i => {
        if (!i.got) {
            if(i.img.complete && i.img.naturalWidth !== 0) {
                ctx.drawImage(i.img, i.x + worldX, i.y + floatOffset, i.w, i.h);
            } else {
                ctx.fillStyle = "#ffd32a"; ctx.beginPath(); 
                ctx.arc(i.x + worldX + i.w/2, i.y + i.h/2 + floatOffset, 15, 0, Math.PI*2); ctx.fill();
            }
        }
    });

    // 5. Efek Partikel
    particles.forEach(p => {
        ctx.save(); ctx.globalAlpha = p.alpha; ctx.fillStyle = p.color;
        ctx.beginPath(); ctx.arc(p.x, p.y, p.size, 0, Math.PI*2); ctx.fill(); ctx.restore();
    });

    // 6. Finish Gate
    if (finishImg.complete && finishImg.naturalWidth !== 0) {
        ctx.drawImage(finishImg, finish.x + worldX, finish.y, finish.w, finish.h);
    } else {
        ctx.fillStyle = "#10ac84"; ctx.fillRect(finish.x + worldX, finish.y, finish.w, finish.h);
    }

    // 7. Struktur Tanah yang Terputus oleh Jurang
    ctx.fillStyle = "#10ac84"; // Rumput
    let currentX = 0;
    
    // Menggambar rumput lapis per lapis dengan melompati koordinat jurang
    ctx.fillRect(0, groundY, canvas.width, 14); // Gambar dasar atas untuk area yang terlihat screen lambat
    // Agar jurang terlihat bolong asli, kita timpang gambarnya secara presisi berdasarkan posisi dunia:
    ctx.save();
    ctx.translate(worldX, 0);
    ctx.fillStyle = "#10ac84";
    
    // Menggambar segmen tanah dinamis di koordinat absolut dunia
    let segments = [
        {start: 0, end: 1050},
        {start: 1140, end: 1900},
        {start: 2000, end: 3200}
    ];
    
    segments.forEach(seg => {
        ctx.fillStyle = "#10ac84"; // Hijau rumput
        ctx.fillRect(seg.start, groundY, seg.end - seg.start, 14);
        ctx.fillStyle = "#57606f"; // Batu bawah tanah
        ctx.fillRect(seg.start, groundY + 14, seg.end - seg.start, canvas.height - groundY);
    });
    ctx.restore();

    // 8. Player Render (Kedip kalau ter-hit)
    if(player.invulnerable % 8 < 4) { 
        if(playerImg.complete && playerImg.naturalWidth !== 0) {
            ctx.drawImage(playerImg, player.x, player.y, player.w, player.h);
        } else {
            ctx.fillStyle = "#00d2d3"; ctx.fillRect(player.x, player.y, player.w, player.h);
        }
    }

    // 9. HUD Atas Premium (Skor & Nyawa Hati)
    ctx.fillStyle = "rgba(15, 17, 35, 0.7)";
    ctx.fillRect(20, 20, 320, 45);
    ctx.strokeStyle = "#ff9f43"; ctx.lineWidth = 2;
    ctx.strokeRect(20, 20, 320, 45);

    ctx.fillStyle = "#ffd32a"; ctx.font = "bold 15px 'Segoe UI'";
    ctx.fillText("🌟 SKOR: " + score, 40, 48);

    ctx.fillStyle = "#ff4757";
    let heartIcons = "❤️".repeat(lives);
    ctx.font = "15px Arial";
    ctx.fillText("NYAWA: " + (heartIcons || "💀"), 180, 47);
}

// ================= KONTROL UTILITY =================
function resetGame() {
    if (terkunci) {
        // Sudah kena peringatan waktu istirahat, tidak boleh main lagi
        document.getElementById("istirahatOverlay").style.display = "flex";
        return;
    }
    score = 0;
    lives = 3;
    player.realX = 150;
    player.y = 300;
    player.dy = 0;
    player.onGround = false;
    player.invulnerable = 0;
    particles = [];
    
    items.forEach(i => i.got = false);
    
    document.getElementById("quizOverlay").style.display = "none";
    document.getElementById("endOverlay").style.display = "none";
    isGameRunning = true;
}

function backToDashboard() {
    window.location.href = "index.php"; 
}

function loop() {
    update();
    draw();
    requestAnimationFrame(loop);
}

loop();
</script>

<script>
// Reset durasi main ke 0 setiap kali halaman game ini dibuka (sesi baru)
fetch('reset_durasi.php');

// Heartbeat: tandai siswa masih aktif tiap 30 detik selama halaman game terbuka.
// Tanpa ini, status "Online" di admin cuma benar 5 menit sejak LOGIN,
// bukan sejak aktivitas terakhir siswa.
fetch('update_aktivitas.php');
setInterval(function () {
    fetch('update_aktivitas.php');
}, 30000);

let cekDurasiInterval = setInterval(function () {
    fetch('cek_durasi.php').then(r => r.json()).then(data => {
        if (terkunci) return;

        // Batas durasi tercapai -> langsung kunci game & arahkan ke dashboard
        if (data.peringatan) {
            kunciGameKarenaDurasi(data);
        }
    });
}, 60000); // cek & tambah durasi tiap 1 menit (60000 ms)

function kunciGameKarenaDurasi(data) {
    terkunci = true;
    isGameRunning = false;
    keys = {};

    // Hentikan pengecekan durasi lebih lanjut, game sudah dikunci
    clearInterval(cekDurasiInterval);

    // Tutup pop-up lain yang mungkin sedang terbuka (quiz / game over)
    document.getElementById("quizOverlay").style.display = "none";
    document.getElementById("endOverlay").style.display = "none";

    // Nonaktifkan tombol Ulangi supaya tidak bisa main lagi
    const btnUlangi = document.getElementById("btnUlangi");
    if (btnUlangi) btnUlangi.disabled = true;

    document.getElementById("istirahatText").innerText =
        'Kamu sudah bermain selama ' + data.durasi + ' menit. Yuk istirahat dulu, main lagi nanti ya! 😊';
    document.getElementById("istirahatOverlay").style.display = "flex";
}
</script>

</body>
</html>