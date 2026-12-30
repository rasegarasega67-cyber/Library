// Sidebar only. Load after app.js and fx.js. No other file needs to change.
(() => {
  const old = document.querySelector("nav.topbar");
  if (!old) return;
  const links = [...old.querySelectorAll(".nav-link")].map(a => ({ href: a.getAttribute("href"), text: (a.querySelector(".sb-text") || a).textContent.trim() }));
  const theme = old.querySelector("#theme"), out = old.querySelector('a[href="logout.php"]');
  const ext = location.pathname.endsWith(".php") ? ".php" : ".html";
  const here = location.pathname.split("/").pop() || "index" + ext;
  const svg = d => `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${d}"/></svg>`;
  const icons = { index: "M4 11l8-7 8 7v9h-5v-6H9v6H4z", books: "M5 4v16M9 4v16M14 5l5 14", "add-book": "M5 4h11a3 3 0 013 3v13H8a3 3 0 01-3-3zM12 8v7M8.5 11.5h7", members: "M9 11a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM3 20c0-7 12-7 12 0M16 5a3 3 0 010 6M18 14c2 1 3 3 3 6", "issue-return": "M5 8h13l-3-3M19 16H6l3 3", overdue: "M12 21a9 9 0 100-18 9 9 0 000 18zM12 7v5l3 3", staff: "M4 7h16v13H4zM9 7V4h6v3M12 12a2 2 0 100-.01M8 18c0-4 8-4 8 0" };
  const nav = document.createElement("nav");
  nav.id = "cs"; nav.className = "navbar navbar-expand-lg"; nav.setAttribute("aria-label", "Main menu");
  nav.innerHTML = `<div class="cs-top"><a class="cs-brand" href="index${ext}"><span class="cs-hide">Library</span></a>
    <button type="button" class="cs-icon cs-collapse" title="Collapse sidebar (Ctrl+B)" aria-label="Collapse sidebar">${svg("M4 5h16v14H4zM9 5v14")}</button>
    <button type="button" class="cs-icon d-lg-none" data-bs-toggle="collapse" data-bs-target="#csBody" aria-controls="csBody" aria-expanded="false" aria-label="Toggle menu">${svg("M4 7h16M4 12h16M4 17h16")}</button></div>
  <div class="collapse navbar-collapse" id="csBody">
    <a class="cs-item cs-new" href="issue-return${ext}" title="New issue"><span class="cs-plus">${svg("M12 5v14M5 12h14")}</span><span class="cs-hide">New issue</span></a>
    <button type="button" class="cs-item cs-find" title="Search (Ctrl+K)">${svg("M11 18a7 7 0 100-14 7 7 0 000 14zM16 16l4 4")}<span class="cs-hide">Search</span><kbd class="cs-hide">Ctrl K</kbd></button>
    ${links.map(l => { const key = l.href.replace(/\.(php|html)$/, ""); return `<a class="cs-item${l.href === here ? " on" : ""}" href="${l.href}" title="${l.text}"${l.href === here ? ' aria-current="page"' : ""}>${svg(icons[key] || "M12 12h.01")}<span class="cs-hide">${l.text}</span><em data-count="${key}" hidden></em></a>`; }).join("")}
    <div class="cs-recent cs-hide"><button type="button" class="cs-head" aria-expanded="true">Recent issues <span>▾</span></button><div id="csRecent"></div></div>
    <div class="cs-foot"><div class="cs-menu" hidden></div><button type="button" class="cs-item cs-user" aria-expanded="false" title="Account"><b>A</b><span class="cs-hide"><strong>Admin</strong><small>Librarian</small></span><span class="cs-hide cs-caret">⌃</span></button></div>
  </div>`;
  old.replaceWith(nav);
  const q = s => nav.querySelector(s), menu = q(".cs-menu");
  if (theme) { theme.className = "cs-item"; menu.append(theme); }
  if (out) { out.className = "cs-item"; menu.append(out); }

  const update = () => {
    if (typeof db === "undefined") return;
    const over = db.issues.filter(i => status(i) === "Overdue").length;
    [["books", live(db.books).length], ["members", live(db.members).length], ["issue-return", over], ["overdue", over]].forEach(([k, n]) => {
      const e = q(`[data-count="${k}"]`); if (!e) return;
      e.textContent = n; e.hidden = !n; e.classList.toggle("warn", k === "issue-return" || k === "overdue");
    });
    q("#csRecent").innerHTML = db.issues.filter(i => !i.returned).sort((a, b) => b.issued.localeCompare(a.issued)).slice(0, 5)
      .map(i => `<a href="books${ext}?q=${encodeURIComponent(book(i.b).title)}" title="${esc(member(i.m).name)}"><i class="${status(i) === "Overdue" ? "warn" : ""}"></i>${esc(book(i.b).title)}</a>`).join("") || "<small>Nothing issued</small>";
  };
  update(); ["click", "submit"].forEach(t => addEventListener(t, () => setTimeout(update)));

  let mini = false;
  try { mini = localStorage.getItem("cs-mini") === "1"; } catch (e) {}
  const setMini = v => { mini = v; document.documentElement.classList.toggle("cs-mini", v); q(".cs-collapse").setAttribute("aria-expanded", !v); try { localStorage.setItem("cs-mini", v ? "1" : "0"); } catch (e) {} };
  setMini(mini);
  q(".cs-collapse").onclick = () => setMini(!mini);
  addEventListener("keydown", e => { if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "b") { e.preventDefault(); setMini(!mini); } if (e.key === "Escape") open(false); });
  q(".cs-find").onclick = () => { const b = document.getElementById("findBtn"); if (b) b.click(); else location.href = "books" + ext; };
  q(".cs-head").onclick = e => { const list = q("#csRecent"); list.hidden = !list.hidden; e.currentTarget.setAttribute("aria-expanded", !list.hidden); };
  const open = v => { menu.hidden = !v; q(".cs-user").setAttribute("aria-expanded", v); };
  q(".cs-user").onclick = () => open(menu.hidden);
  menu.addEventListener("click", () => open(false));
  addEventListener("click", e => { if (!e.target.closest(".cs-foot")) open(false); });

  const css = document.createElement("style");
  css.textContent = `
#cs { --bg:#ffffff; --line:#e3eaea; --ink:#24383a; --soft:#6b8082; --hover:#e6f4f1; --accent:#0d4a47; background:var(--bg); color:var(--ink); border-bottom:1px solid var(--line); padding:.6rem; display:block; position:sticky; top:0; z-index:1020; font-family:"Segoe UI",system-ui,sans-serif; }
[data-bs-theme=dark] #cs { --bg:#172425; --line:#2b3d3e; --ink:#e4f0ef; --soft:#93aaab; --hover:#22383a; --accent:#4fa39a; }
#cs .cs-top { display:flex; align-items:center; gap:.25rem; }
#cs .cs-brand { margin-right:auto; font:600 1.35rem Georgia,serif; color:var(--ink); text-decoration:none; padding-left:.5rem; }
#cs .cs-icon { border:0; background:none; color:var(--soft); border-radius:8px; width:34px; height:34px; display:grid; place-items:center; }
#cs .cs-icon:hover, #cs .cs-item:hover, #cs .cs-recent a:hover { background:var(--hover); color:var(--ink); }
#cs svg { width:18px; height:18px; flex:none; fill:none; stroke:currentColor; stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; }
#cs .cs-item { display:flex; align-items:center; gap:.65rem; width:100%; border:0; background:none; color:var(--ink); text-decoration:none; text-align:left; border-radius:8px; padding:.45rem .55rem; margin:1px 0; font-size:.92rem; transition:background .15s; }
#cs .cs-item.on, #cs .cs-item.on:hover { background:#0d4a47; color:#fff; font-weight:600; }
#cs .cs-new { color:var(--accent); font-weight:600; margin-top:.5rem; }
#cs .cs-plus { width:22px; height:22px; margin:0 -2px; border-radius:50%; background:var(--accent); color:#fff; display:grid; place-items:center; transition:transform .25s; }
#cs .cs-new:hover .cs-plus { transform:rotate(90deg); }
#cs kbd { margin-left:auto; background:none; color:var(--soft); border:1px solid var(--line); font-size:.68rem; }
#cs em { margin-left:auto; font-style:normal; font-size:.72rem; color:var(--soft); }
#cs em.warn { background:#c62828; color:#fff; border-radius:10px; padding:0 7px; }
#cs .cs-head { border:0; background:none; color:var(--soft); font-size:.75rem; padding:.9rem .55rem .3rem; width:100%; text-align:left; }
#cs .cs-recent a { display:block; color:var(--ink); text-decoration:none; font-size:.86rem; padding:.35rem .55rem; border-radius:8px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
#cs .cs-recent i { display:inline-block; width:7px; height:7px; border-radius:50%; border:1px solid var(--soft); margin-right:8px; }
#cs .cs-recent i.warn { background:#c62828; border-color:#c62828; }
#cs .cs-foot { position:relative; border-top:1px solid var(--line); margin-top:.75rem; padding-top:.5rem; }
#cs .cs-user b { width:32px; height:32px; flex:none; border-radius:50%; background:var(--ink); color:var(--bg); display:grid; place-items:center; }
#cs .cs-user small { display:block; color:var(--soft); font-size:.75rem; line-height:1.1; }
#cs .cs-caret { margin-left:auto; }
#cs .cs-menu { position:absolute; bottom:100%; left:0; min-width:190px; width:100%; background:var(--bg); border:1px solid var(--line); border-radius:12px; padding:.35rem; box-shadow:0 8px 24px rgba(0,0,0,.18); }
#cs .cs-menu[hidden], #cs #csRecent[hidden] { display:none; }
#cs .cs-collapse { display:none; }
@media (max-width:991.98px) { #cs #csBody:not(.show):not(.collapsing) { display:none; } }
@media (min-width:992px) {
  body:not(.login-bg) { padding-left:260px !important; background:var(--paper) !important; transition:padding .2s; }
  #cs { position:fixed; top:0; bottom:0; left:0; width:260px; display:flex; flex-direction:column; align-items:stretch; border:0; border-right:1px solid var(--line); transition:width .2s; }
  #cs #csBody { display:flex !important; flex-direction:column; align-items:stretch; flex:1; min-height:0; }
  #cs .cs-collapse { display:grid; }
  #cs .cs-recent { flex:1; min-height:0; overflow-y:auto; }
  #cs .cs-foot { margin-top:auto; }
  .cs-mini body:not(.login-bg) { padding-left:62px !important; }
  .cs-mini #cs { width:62px; padding:.6rem .45rem; }
  .cs-mini #cs .cs-hide, .cs-mini #cs em:not(.warn) { display:none !important; }
  .cs-mini #cs .cs-brand { display:none; }
  .cs-mini #cs .cs-collapse { margin:0 auto; }
  .cs-mini #cs .cs-item { justify-content:center; padding:.5rem 0; position:relative; }
  .cs-mini #cs em.warn { position:absolute; top:0; right:0; font-size:.62rem; padding:0 5px; }
  .cs-mini #cs .cs-menu { width:auto; left:0; }
}`;
  document.head.append(css);
})();
