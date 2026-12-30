<?php
$title = "Halo, saya baru menghilangkan PHP. Ini halaman pertamaku.";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Halaman Pertamaku</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&family=Fira+Code:wght@400&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    min-height: 100vh; display: flex; align-items: center; justify-content: center;
    font-family: 'Fredoka', Arial, sans-serif; text-align: center; overflow: hidden;
    /* background: linear-gradient(160deg, #ffecd2 0%, #fcb69f 35%, #ff9a9e 65%, #a18cd1 100%); */
   background: red;
    background-size: 200% 200%; animation: bg 12s ease infinite;
  }
  @keyframes bg { 0%,100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
  .blob { position: absolute; border-radius: 50%; opacity: .5; animation: float 9s ease-in-out infinite; }
  .b1 { width: 260px; height: 260px; background: #fbc2eb; top: -60px; left: -60px; }
  .b2 { width: 320px; height: 320px; background: #84fab0; bottom: -100px; right: -80px; animation-delay: -3s; }
  .b3 { width: 160px; height: 160px; background: #ffd86f; top: 60%; left: 8%; animation-delay: -6s; }
  @keyframes float { 0%,100% { transform: translateY(0) rotate(0); } 50% { transform: translateY(-30px) rotate(15deg); } }
  .card {
    position: relative; z-index: 2; max-width: 640px; margin: 20px; padding: 48px 40px;
    background: rgba(255,255,255,.75); border-radius: 32px;
    box-shadow: 0 25px 60px rgba(120,60,120,.3);
    backdrop-filter: blur(10px);
  }
  .wave { font-size: 4rem; display: inline-block; animation: wave 2s infinite; transform-origin: 70% 70%; }
  @keyframes wave { 0%,60%,100% { transform: rotate(0); } 10%,30% { transform: rotate(16deg); } 20%,40% { transform: rotate(-10deg); } 50% { transform: rotate(8deg); } }
  h1 {
    margin-top: 12px; font-size: clamp(1.6rem, 5vw, 2.6rem); line-height: 1.25;
    background: linear-gradient(90deg, #ff5f6d, #a044ff, #2193b0);
    -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
  }
  .code {
    display: inline-block; margin-top: 26px; padding: 12px 20px; border-radius: 14px;
    background: #2b2d42; color: #8ef0c0; font-family: 'Fira Code', monospace; font-size: .95rem;
  }
  .code span { color: #ffd86f; }
  .time { margin-top: 20px; color: #6b4c7a; font-size: 1rem; }
  .badge {
    display: inline-block; margin-top: 18px; padding: 8px 18px; border-radius: 999px;
    background: linear-gradient(90deg, #ff9a9e, #a18cd1); color: #fff; font-weight: 700;
  }
</style>
</head>
<body>
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>
  <div class="card">
    <div class="wave">👋</div>
    <h1><?php echo htmlspecialchars($title); ?></h1>
    <div class="code">&lt;?php <span>echo</span> "Halo, PHP!"; ?&gt;</div>
    <p class="time">Dibuat dengan PHP versi <?php echo PHP_VERSION; ?> · <?php echo date('d M Y, H:i'); ?></p>
    <div class="badge">🚀 Semangat belajar!</div>
  </div>
</body>
</html>
