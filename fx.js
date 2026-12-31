// Background animation and interface extras, shared by every page.
(() => {
  const $ = id => document.getElementById(id);
  const calm = matchMedia("(prefers-reduced-motion: reduce)");
  const ext = location.pathname.endsWith(".php") ? ".php" : ".html";
  const login = document.body.classList.contains("login-bg");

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
      cx.globalAlpha = login ? .55 : .2; cx.strokeStyle = cx.fillStyle = login ? "#f4d99a" : o.c; cx.lineWidth = 2;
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

  if (login) {
    return;
  }

  // Sidebar icons
  const icons = { "index": "M3 3h8v8H3zM13 3h8v5h-8zM13 10h8v11h-8zM3 13h8v8H3z", "books": "M4 4h5v16H4zM11 4h4v16h-4zM17 5l4-1 1 15-4 1z", "add-book": "M12 4v16M4 12h16", "members": "M9 11a4 4 0 100-8 4 4 0 000 8zM2 21c0-9 14-9 14 0M17 4a4 4 0 010 7M18 14c3 1 4 3 4 7", "issue-return": "M4 8h14l-4-4M20 16H6l4 4" };
  document.querySelectorAll(".topbar .nav-link").forEach(a => a.insertAdjacentHTML("afterbegin", `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${icons[a.getAttribute("href").replace(/\.(html|php)$/, "")] || ""}"/></svg>`));

  // Advanced sidebar: sections, live badges, profile, collapse
  const nav = document.querySelector(".topbar");
  if (nav) {
    nav.classList.add("sb");
    const links = [...nav.querySelectorAll(".nav-link")];
    links.forEach(a => {
      const text = a.textContent.trim();
      [...a.childNodes].filter(n => n.nodeType === 3).forEach(n => n.remove());
      a.insertAdjacentHTML("beforeend", `<span class="sb-text">${text}</span><span class="sb-badge" hidden></span>`);
      a.title = text;
      if (a.classList.contains("active")) a.setAttribute("aria-current", "page");
    });
    const label = (i, t) => links[i] && links[i].parentElement.insertAdjacentHTML("beforebegin", `<li class="sb-label" aria-hidden="true">${t}</li>`);
    label(0, "MAIN MENU"); label(2, "MANAGE");
    const theme = $("theme");
    theme.insertAdjacentHTML("beforebegin", '<div class="sb-user"><span class="sb-avatar">A</span><span class="sb-text"><strong>Admin</strong><small>Librarian</small></span></div>');
    const badges = () => {
      const over = db.issues.filter(i => status(i) === "Overdue").length;
      [[1, db.books.length], [3, db.members.length], [4, over]].forEach(([i, n]) => {
        const b = links[i] && links[i].querySelector(".sb-badge"); if (!b) return;
        b.textContent = n; b.hidden = !n; b.classList.toggle("alert-badge", i === 4);
        if (i === 4) b.title = n + " overdue";
      });
    };
    badges(); ["click", "submit"].forEach(t => addEventListener(t, () => setTimeout(badges)));
    nav.querySelector(".navbar-brand").insertAdjacentHTML("afterend", '<button type="button" class="sb-toggle">&#8249;</button>');
    const toggle = nav.querySelector(".sb-toggle");
    const mini = on => { document.documentElement.classList.toggle("sb-mini", on); toggle.setAttribute("aria-label", on ? "Expand sidebar" : "Collapse sidebar"); toggle.setAttribute("aria-expanded", !on); };
    let on = false;
    try { on = localStorage.getItem("lms-mini") === "1"; } catch (e) {}
    mini(on);
    toggle.onclick = () => { on = !on; mini(on); try { localStorage.setItem("lms-mini", on ? "1" : "0"); } catch (e) {} };
  }

  // Quick search across books and members (button or Ctrl+K)
  document.body.insertAdjacentHTML("beforeend", `<button type="button" id="findBtn" class="btn btn-primary" aria-label="Quick search (Ctrl+K)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 18a7 7 0 100-14 7 7 0 000 14zM16 16l5 5"/></svg><span>Search</span></button>
  <div class="modal fade" id="find" tabindex="-1" aria-label="Quick search"><div class="modal-dialog"><div class="modal-content"><div class="modal-body"><input type="search" id="findQ" class="form-control form-control-lg" placeholder="Search books and members" aria-label="Search books and members" autocomplete="off"><div class="list-group list-group-flush mt-2" id="findList"></div></div></div></div></div>`);
  const box = bootstrap.Modal.getOrCreateInstance($("find"));
  const results = () => {
    const q = $("findQ").value.trim().toLowerCase();
    const hits = [...live(db.books).map(b => [b.title, b.author + " · " + free(b) + " available", "books" + ext + "?q=" + encodeURIComponent(b.title)]), ...live(db.members).map(m => [m.name, "Member " + m.id, "members" + ext])]
      .filter(h => (h[0] + " " + h[1]).toLowerCase().includes(q)).slice(0, 7);
    $("findList").innerHTML = hits.map(h => `<a class="list-group-item list-group-item-action bg-transparent" href="${h[2]}"><strong>${esc(h[0])}</strong><div class="small opacity-75">${esc(h[1])}</div></a>`).join("") || '<p class="m-2">No matches.</p>';
  };
  $("findBtn").onclick = () => box.show();
  $("find").addEventListener("shown.bs.modal", () => $("findQ").focus());
  $("findQ").oninput = results; results();
  $("findQ").onkeydown = e => { const first = $("findList").querySelector("a"); if (e.key === "Enter" && first) location.href = first.href; };
  addEventListener("keydown", e => { if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") { e.preventDefault(); box.toggle(); } });

  // Open the Books page already filtered
  const q = new URLSearchParams(location.search).get("q");
  if (q && $("bookshelf")) { $("q").value = q; $("q").dispatchEvent(new Event("input")); }

  // Address of the chosen picture, or "" when the file would be refused
  function chosen(pick) {
    const file = pick.files[0];
    return file && /\.(jpe?g|png)$/i.test(file.name) && file.size < 2 * 1024 * 1024 ? URL.createObjectURL(file) : "";
  }

  // Live cover preview on Add Book and Edit Book
  const form = $("bookForm") || $("editForm");
  if (form) {
    const col = form.closest(".col-lg-9"), pick = form.querySelector("input[type=file]");
    col.insertAdjacentHTML("afterend", `<div class="col-8 col-sm-5 col-lg-3"><div class="preview shadow"><span class="spine"></span><small id="pCat"></small><strong id="pTitle"></strong><em id="pAuthor"></em></div><p class="text-center small mt-2">Live cover preview</p></div>`);
    const draw = () => { const f = form.elements; $("pTitle").textContent = f.title.value || "Book title"; $("pAuthor").textContent = f.author.value || "Author name"; $("pCat").textContent = f.category.value || "Category"; };
    form.addEventListener("input", draw); form.addEventListener("reset", () => setTimeout(draw)); draw();

    // Show the cover picture inside the side preview: the saved one, or the one just chosen
    const box = col.nextElementSibling.querySelector(".preview");
    const show = src => {
      box.querySelector("img")?.remove();
      if (src) box.insertAdjacentHTML("beforeend", `<img src="${src}" alt="Book cover">`);
    };
    show(form.dataset.cover);
    pick.onchange = () => show(chosen(pick) || form.dataset.cover);
  }

  // Live photo preview beside the member and staff forms
  document.querySelectorAll("main form input[type=file][name=photo]").forEach(pick => {
    const f = pick.form;
    if (f.id === "editForm") return;   // books have their own preview above
    const row = document.createElement("div"), main = document.createElement("div");
    row.className = "row g-4"; main.className = "col-lg";
    f.before(row); row.append(main); main.append(f);
    row.insertAdjacentHTML("beforeend", '<div class="col-8 col-sm-5 col-lg-3 col-xl-2 text-center"><div class="photo-preview"></div><p class="small mt-2">Live photo preview</p></div>');
    const box = row.querySelector(".photo-preview");
    const show = src => { box.innerHTML = src ? `<img src="${esc(src)}" alt="Selected photo">` : "<span>No photo yet</span>"; };
    pick.addEventListener("change", () => show(chosen(pick) || f.dataset.photo));
    show(f.dataset.photo);
  });

  // Cards fade in as they scroll into view
  if (!calm.matches && "IntersectionObserver" in window) {
    const seen = new IntersectionObserver(list => list.forEach(x => { if (x.isIntersecting) { x.target.classList.add("in"); seen.unobserve(x.target); } }));
    document.querySelectorAll("main .card, main .stat, main .hero").forEach(el => { el.classList.add("reveal"); seen.observe(el); });
  }
})();
