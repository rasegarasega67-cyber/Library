(() => {
  const calm = matchMedia("(prefers-reduced-motion: reduce)");
  const login = document.body.classList.contains("gate-page");
  // Live background: books and loose pages drifting upwards
  const cv = document.createElement("canvas");
  cv.id = "bg"; cv.setAttribute("aria-hidden", "true"); document.body.prepend(cv);
  const cx = cv.getContext("2d");
  const colors = ["#2f6f5e", "#b4432f", "#365f91", "#7a4b8c", "#d99a2b"];
  let W, H, items = [], mx = 0;
  const make = (n, anywhere) => ({ x: Math.random() * W, y: anywhere ? Math.random() * H : H + 40, s: 14 + Math.random() * 22, v: .15 + Math.random() * .45, a: Math.random() * 6, spin: (Math.random() - .5) * .006, kind: n % 3, c: colors[n % colors.length] });
  const size = () => {
    const r = devicePixelRatio || 1; W = innerWidth; H = innerHeight;
    cv.width = W * r; cv.height = H * r; cx.setTransform(r, 0, 0, r, 0, 0);
    items = Array.from({ length: Math.min(34, Math.round(W * H / 34000) + 8) }, (_, n) => make(n, true));
    paint();
  };
  function paint() {
    cx.clearRect(0, 0, W, H);
    items.forEach(o => {
      const s = o.s;
      cx.save(); cx.translate(o.x + mx * s * .6, o.y); cx.rotate(Math.sin(o.a) * .5);
      cx.globalAlpha = login ? .55 : .28; cx.strokeStyle = cx.fillStyle = login ? "#f4d99a" : o.c; cx.lineWidth = 2;
      if (o.kind === 0) { // open book
        cx.beginPath(); cx.moveTo(0, -s * .35); cx.quadraticCurveTo(-s * .5, -s * .7, -s, -s * .4); cx.lineTo(-s, s * .45); cx.quadraticCurveTo(-s * .5, s * .15, 0, s * .5);
        cx.quadraticCurveTo(s * .5, s * .15, s, s * .45); cx.lineTo(s, -s * .4); cx.quadraticCurveTo(s * .5, -s * .7, 0, -s * .35); cx.lineTo(0, s * .5); cx.stroke();
      } else if (o.kind === 1) { // closed book
        cx.fillRect(-s * .4, -s * .55, s * .8, s * 1.1); cx.clearRect(-s * .24, -s * .55, 2, s * 1.1);
      } else { // loose page
        cx.strokeRect(-s * .4, -s * .5, s * .8, s);
        for (let k = -2; k < 3; k++) { cx.beginPath(); cx.moveTo(-s * .25, k * s * .16); cx.lineTo(s * .25, k * s * .16); cx.stroke(); }
      }
      cx.restore();
    });
  }
  let frame = 0;
  const loop = () => {
    items.forEach((o, n) => { o.y -= o.v; o.a += o.spin * 2; if (o.y < -50) items[n] = make(n); });
    paint(); frame = requestAnimationFrame(loop);
  };
  const run = () => { cancelAnimationFrame(frame); if (!calm.matches) loop(); };
  addEventListener("resize", size); addEventListener("pointermove", e => mx = e.clientX / innerWidth - .5);
  calm.addEventListener("change", run); size(); run();

})();
