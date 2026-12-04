(() => {
  const canvas = document.querySelector('#archive-breaker');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const W = canvas.width, H = canvas.height;
  const paddle = { x: W / 2 - 62, y: H - 42, w: 124, h: 14, speed: 8 };
  const ball = { x: W / 2, y: paddle.y - 10, r: 9, dx: 4.4, dy: -4.8, stuck: true };
  const cols = 9, rows = 5, gap = 8, side = 32, top = 58;
  const brickW = (W - side * 2 - gap * (cols - 1)) / cols, brickH = 31;
  const labels = ['CACHE', '404', 'PIXEL', 'BUG', 'ARCHIVE', 'COOKIE', 'DONNÉE', '404', 'ŒUVRE'];
  let bricks = [], score = 0, lives = 3, running = false, paused = false, raf = 0;
  let left = false, right = false, touchMove = 0;
  const scoreEl = document.querySelector('#arcade-score');
  const livesEl = document.querySelector('#arcade-lives');
  const bricksEl = document.querySelector('#arcade-bricks');
  const message = document.querySelector('#arcade-message');
  const status = document.querySelector('#arcade-status');
  const pauseButton = document.querySelector('#arcade-pause');
  const colors = ['#e5a84b', '#72c7c4', '#b08ae0', '#f28b65', '#85bca0'];

  function makeBricks() {
    bricks = [];
    for (let row = 0; row < rows; row++) for (let col = 0; col < cols; col++) {
      bricks.push({ x: side + col * (brickW + gap), y: top + row * (brickH + gap), alive: true, label: labels[(row * 2 + col) % labels.length], color: colors[row % colors.length] });
    }
  }
  function hud() {
    scoreEl.textContent = score; livesEl.textContent = lives;
    const remaining = bricks.reduce((n, b) => n + (b.alive ? 1 : 0), 0);
    bricksEl.textContent = remaining;
    return remaining;
  }
  function roundRect(x, y, w, h, r) {
    ctx.beginPath(); ctx.roundRect(x, y, w, h, r); ctx.fill();
  }
  function draw() {
    ctx.clearRect(0, 0, W, H);
    const bg = ctx.createLinearGradient(0, 0, W, H); bg.addColorStop(0, '#101a38'); bg.addColorStop(1, '#203e68');
    ctx.fillStyle = bg; ctx.fillRect(0, 0, W, H);
    ctx.strokeStyle = 'rgba(255,255,255,.07)'; ctx.lineWidth = 1;
    for (let y = 20; y < H; y += 28) { ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.stroke(); }
    for (const b of bricks) if (b.alive) {
      ctx.fillStyle = b.color; roundRect(b.x, b.y, brickW, brickH, 6);
      ctx.fillStyle = '#17233f'; ctx.font = 'bold 12px system-ui'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillText(b.label, b.x + brickW / 2, b.y + brickH / 2);
    }
    ctx.fillStyle = '#f6c85f'; roundRect(paddle.x, paddle.y, paddle.w, paddle.h, 8);
    ctx.fillStyle = '#fff4d2'; ctx.beginPath(); ctx.arc(ball.x, ball.y, ball.r, 0, Math.PI * 2); ctx.fill();
  }
  function resetBall() { ball.x = paddle.x + paddle.w / 2; ball.y = paddle.y - ball.r - 2; ball.dx = 4.4 * (Math.random() < .5 ? -1 : 1); ball.dy = -4.8; ball.stuck = true; }
  function finish(text, announcement) {
    running = false; paused = false; cancelAnimationFrame(raf);
    message.innerHTML = `${text}<br><span>${announcement}</span>`; message.hidden = false;
    status.textContent = announcement; pauseButton.setAttribute('aria-pressed', 'false'); draw();
  }
  function start() {
    cancelAnimationFrame(raf); makeBricks(); score = 0; lives = 3; running = true; paused = false; resetBall(); hud();
    message.hidden = true; status.textContent = 'Partie lancée. Bonne démolition !'; pauseButton.setAttribute('aria-pressed', 'false'); canvas.focus(); draw();
    raf = requestAnimationFrame(loop);
  }
  function togglePause() {
    if (!running) return;
    paused = !paused; pauseButton.setAttribute('aria-pressed', String(paused));
    if (paused) { cancelAnimationFrame(raf); message.innerHTML = 'Pause<br><span>Appuie sur Espace ou Reprendre.</span>'; message.hidden = false; status.textContent = 'Partie en pause.'; }
    else { message.hidden = true; status.textContent = 'Partie reprise.'; raf = requestAnimationFrame(loop); }
    draw();
  }
  function collide() {
    for (const b of bricks) if (b.alive && ball.x + ball.r > b.x && ball.x - ball.r < b.x + brickW && ball.y + ball.r > b.y && ball.y - ball.r < b.y + brickH) {
      b.alive = false; ball.dy *= -1; score += 10; const remaining = hud();
      status.textContent = `${b.label} démoli. ${remaining} blocs restants. Score : ${score}.`;
      if (remaining === 0) finish('Musée restauré !', `Tous les blocs sont cassés. Score final : ${score}.`);
      return;
    }
  }
  function loop() {
    if (!running || paused) return;
    if (left || touchMove < 0) paddle.x -= paddle.speed;
    if (right || touchMove > 0) paddle.x += paddle.speed;
    paddle.x = Math.max(0, Math.min(W - paddle.w, paddle.x));
    if (ball.stuck) { ball.x = paddle.x + paddle.w / 2; ball.y = paddle.y - ball.r - 2; }
    else {
      ball.x += ball.dx; ball.y += ball.dy;
      if (ball.x - ball.r < 0 || ball.x + ball.r > W) ball.dx *= -1;
      if (ball.y - ball.r < 0) ball.dy *= -1;
      if (ball.dy > 0 && ball.y + ball.r >= paddle.y && ball.y - ball.r <= paddle.y + paddle.h && ball.x >= paddle.x && ball.x <= paddle.x + paddle.w) {
        const hit = (ball.x - (paddle.x + paddle.w / 2)) / (paddle.w / 2);
        ball.dx = hit * 6; ball.dy = -Math.max(4, Math.sqrt(58 - ball.dx * ball.dx));
      }
      collide();
      if (ball.y - ball.r > H) {
        lives--; hud();
        if (lives <= 0) { finish('Les archives débordent !', `Partie terminée. Score : ${score}. Tu peux recommencer.`); return; }
        resetBall(); status.textContent = `Balle perdue. Il reste ${lives} vies. Appuie sur Espace pour relancer.`;
      }
    }
    draw(); raf = requestAnimationFrame(loop);
  }
  function launch() { if (!running) { start(); return; } if (paused) return; ball.stuck = false; }
  function spaceAction() { if (!running) { start(); return; } if (paused) { togglePause(); return; } if (ball.stuck) ball.stuck = false; else togglePause(); }
  document.querySelector('#arcade-start').addEventListener('click', start);
  pauseButton.addEventListener('click', togglePause);
  document.querySelector('#arcade-launch').addEventListener('click', launch);
  document.querySelector('#arcade-left').addEventListener('pointerdown', e => { e.preventDefault(); touchMove = -1; });
  document.querySelector('#arcade-right').addEventListener('pointerdown', e => { e.preventDefault(); touchMove = 1; });
  for (const id of ['arcade-left', 'arcade-right']) {
    const button = document.getElementById(id);
    for (const event of ['pointerup', 'pointercancel', 'pointerleave']) button.addEventListener(event, () => { touchMove = 0; });
  }
  document.addEventListener('keydown', e => {
    if (!canvas.matches(':focus') && !e.target.closest('.arcade-touch')) return;
    if (['ArrowLeft', 'ArrowRight', ' '].includes(e.key)) e.preventDefault();
    if (e.key === 'ArrowLeft' || e.key.toLowerCase() === 'a') left = true;
    if (e.key === 'ArrowRight' || e.key.toLowerCase() === 'd') right = true;
    if (e.key === ' ') spaceAction();
  });
  document.addEventListener('keyup', e => {
    if (e.key === 'ArrowLeft' || e.key.toLowerCase() === 'a') left = false;
    if (e.key === 'ArrowRight' || e.key.toLowerCase() === 'd') right = false;
  });
  canvas.addEventListener('pointermove', e => {
    if (!running) return;
    const rect = canvas.getBoundingClientRect();
    const scale = W / rect.width;
    paddle.x = Math.max(0, Math.min(W - paddle.w, (e.clientX - rect.left) * scale - paddle.w / 2));
  });
  makeBricks(); hud(); draw();
})();
