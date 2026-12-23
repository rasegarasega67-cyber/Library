// Demo data kept in the browser. PHP + MySQL will replace this later.
const SEED = {
 books: [["B001","Let Us C","Yashavant Kanetkar","Programming",5],["B002","Database System Concepts","Silberschatz","Database",3],["B003","Wings of Fire","A.P.J. Abdul Kalam","Biography",4],["B004","HTML and CSS","Jon Duckett","Web",2],["B005","Introduction to Algorithms","Cormen","Programming",6],["B006","Operating System Concepts","Silberschatz","Computer Science",3]].map(([id,title,author,cat,total])=>({id,title,author,cat,total})),
 members: [["M001","Aarav Sharma","aarav@example.com","90000 00001","2026-07-05"],["M002","Priya Nair","priya@example.com","90000 00002","2026-07-12"],["M003","Rohan Das","rohan@example.com","90000 00003","2026-08-01"],["M004","Sneha Iyer","sneha@example.com","90000 00004","2026-09-18"],["M005","Imran Khan","imran@example.com","90000 00005","2026-10-03"]].map(([id,name,email,phone,joined])=>({id,name,email,phone,joined})),
 issues: [["M003","B003","2026-12-18","2027-01-01",""],["M001","B001","2026-12-15","2026-12-29",""],["M004","B004","2026-12-05","2026-12-19",""],["M002","B002","2026-12-02","2026-12-16",""],["M005","B001","2026-12-01","2026-12-15","2026-12-14"]].map(([m,b,issued,due,returned])=>({m,b,issued,due,returned}))
};
let db = SEED;
try { db = JSON.parse(localStorage.getItem("lms")) || SEED; } catch (e) {}
const save = () => { try { localStorage.setItem("lms", JSON.stringify(db)); } catch (e) {} };
const $ = id => document.getElementById(id);
const esc = s => String(s).replace(/[&<>"']/g, c => "&#" + c.charCodeAt(0) + ";");
const iso = d => new Date(d - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
const today = iso(new Date());
const dmy = s => s ? s.split("-").reverse().join("-") : "-";
const book = id => db.books.find(b => b.id === id);
const member = id => db.members.find(m => m.id === id);
const out = id => db.issues.filter(i => i.b === id && !i.returned).length;
const free = b => b.total - out(b.id);
const status = i => i.returned ? "Returned" : i.due < today ? "Overdue" : "Issued";
const fine = i => Math.max(0, Math.round((new Date(i.returned || today) - new Date(i.due)) / 864e5)) * 5;
const badge = s => `<span class="badge text-bg-${{Returned:"success",Overdue:"danger",Issued:"primary"}[s]}">${s}</span>`;
const row = (labels, cells) => "<tr>" + cells.map((c, n) => `<td data-label="${labels[n]}">${c}</td>`).join("") + "</tr>";
const nextId = (list, p) => p + String(Math.max(0, ...list.map(x => +x.id.slice(1))) + 1).padStart(3, "0");
function toast(msg) { const t = $("toast"); if (!t) return; t.textContent = msg; t.classList.add("show"); clearTimeout(t.timer); t.timer = setTimeout(() => t.classList.remove("show"), 2500); }
function chips(box, names, current, pick) {
  box.innerHTML = names.map(n => `<button type="button" class="btn btn-sm btn-outline-primary${n === current ? " on" : ""}">${esc(n)}</button>`).join("");
  [...box.children].forEach((el, n) => el.onclick = () => pick(names[n]));
}

// Add the record PHP has just validated (the token stops a double entry)
if (window.SAVED && db.token !== SAVED.token) {
  const { type, token, ...x } = SAVED;
  if (type === "book") db.books.push({ id: nextId(db.books, "B"), ...x });
  if (type === "member") db.members.push({ id: nextId(db.members, "M"), ...x, joined: today });
  if (type === "issue") {
    if (member(x.m) && !member(x.m).removed && book(x.b) && !book(x.b).removed && free(book(x.b)) > 0) db.issues.push({ ...x, returned: "" });
    else setTimeout(() => toast("That book or member is not available."));
  }
  db.token = token; save();
}

// Removing is a "soft delete": the record is hidden, so old issue history stays correct
const live = list => list.filter(x => !x.removed);
db.books.forEach(b => { if (!String(b.cat || "").trim()) b.cat = "Other"; });
const label = x => x.title || x.name;
const holding = (kind, id) => db.issues.some(i => !i.returned && (kind === "books" ? i.b : i.m) === id);
function dialog(title, body) {
  let box = $("askBox");
  if (!box) {
    document.body.insertAdjacentHTML("beforeend", '<div class="modal fade" id="askBox" tabindex="-1" aria-labelledby="askTitle"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><h2 class="modal-title h5" id="askTitle"></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body" id="askBody"></div></div></div></div>');
    box = $("askBox");
  }
  $("askTitle").textContent = title; $("askBody").innerHTML = body;
  const m = bootstrap.Modal.getOrCreateInstance(box); m.show(); return m;
}
function undoBar(text, undo) {
  if ($("undoBar")) $("undoBar").remove();
  document.body.insertAdjacentHTML("beforeend", `<div id="undoBar" role="status"><span>${esc(text)}</span><button type="button" class="btn btn-sm btn-gold">Undo</button></div>`);
  const bar = $("undoBar"), timer = setTimeout(() => bar.remove(), 8000);
  bar.querySelector("button").onclick = () => { clearTimeout(timer); bar.remove(); undo(); };
}
function removeItems(kind, ids, redraw) {
  const items = ids.map(id => db[kind].find(x => x.id === id)).filter(Boolean);
  const blocked = items.filter(x => holding(kind, x.id)), ok = items.filter(x => !holding(kind, x.id));
  const names = list => `<ul>${list.map(x => `<li>${esc(label(x))} <span class="text-muted">(${x.id})</span></li>`).join("")}</ul>`;
  const why = blocked.length ? `<div class="alert alert-warning mb-2">${kind === "books" ? "These books are issued. Return them first:" : "These members still have books. Return them first:"}${names(blocked)}</div>` : "";
  const m = dialog(ok.length ? `Remove ${ok.length} ${ok.length === 1 ? kind.slice(0, -1) : kind}?` : "Cannot remove",
    why + (ok.length ? names(ok) + '<p class="small text-muted">You can restore them later.</p><div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="yesRemove">Remove</button></div>' : ""));
  if (ok.length) $("yesRemove").onclick = () => {
    const set = v => { ok.forEach(x => x.removed = v); save(); redraw(); dispatchEvent(new Event("submit")); };
    set(true); m.hide(); undoBar(`${ok.length} removed`, () => set(false));
  };
}
function removedButton(kind, redraw) {
  const gone = db[kind].filter(x => x.removed), b = $("removedList");
  b.hidden = !gone.length; b.textContent = `Removed (${gone.length})`;
  b.onclick = () => {
    const m = dialog(`Removed ${kind}`, gone.map(x => `<div class="d-flex justify-content-between align-items-center border-bottom py-2"><span>${esc(label(x))} (${x.id})</span><button type="button" class="btn btn-sm btn-outline-primary" data-back="${x.id}">Restore</button></div>`).join(""));
    $("askBody").onclick = e => {
      const id = e.target.dataset.back; if (!id) return;
      db[kind].find(x => x.id === id).removed = false; save(); redraw(); m.hide(); toast("Restored"); dispatchEvent(new Event("submit"));
    };
  };
}

// Dashboard
if ($("recent")) {
  let filter = "All";
  const L = ["Member","Book","Due date","Status","Action"];
  const days = i => Math.round((new Date(i.due) - new Date(today)) / 864e5);
  const count = (id, end) => {
    const start = performance.now();
    const step = now => { const p = Math.max(0, Math.min(1, (now - start) / 700)); $(id).textContent = Math.round(end * p); if (p < 1) requestAnimationFrame(step); };
    requestAnimationFrame(step);
  };
  const draw = () => {
    const open = db.issues.map((i, n) => [i, n]).filter(([i]) => !i.returned);
    const total = live(db.books).reduce((n, b) => n + b.total, 0), over = open.filter(([i]) => status(i) === "Overdue").length;
    const avail = total - open.length, good = open.length - over;
    count("s-total", total); count("s-avail", avail); count("s-members", live(db.members).length); count("s-over", over);
    chips($("dfilters"), ["All","Due in 7 days","Overdue"], filter, f => { filter = f; draw(); });
    const q = $("dq").value.toLowerCase();
    const list = open.filter(([i]) => (filter === "All" || (filter === "Overdue" ? status(i) === "Overdue" : days(i) >= 0 && days(i) <= 7)) && (member(i.m).name + " " + book(i.b).title).toLowerCase().includes(q))
      .sort((a, b) => a[0].due.localeCompare(b[0].due));
    $("recent").innerHTML = list.map(([i, n]) => row(L, [esc(member(i.m).name), esc(book(i.b).title), dmy(i.due), badge(status(i)), `<button type="button" class="btn btn-sm btn-success" data-ret="${n}">Return</button>`])).join("") || '<tr><td colspan="5">Nothing to show.</td></tr>';
    const t = total || 1, x = avail / t * 100, y = x + good / t * 100;
    $("donut").style.background = `conic-gradient(#2f6f5e 0 ${x}%, #e0a43a ${x}% ${y}%, #b4432f ${y}% 100%)`;
    $("donut").setAttribute("aria-label", `${avail} available, ${good} issued, ${over} overdue`);
    $("donutNum").textContent = Math.round(x) + "% in";
    $("legend").innerHTML = [["#2f6f5e","Available",avail],["#e0a43a","Issued",good],["#b4432f","Overdue",over]].map(([c, l, n]) => `<div><span class="dot" style="background:${c}"></span>${l}: <strong>${n}</strong></div>`).join("");
    $("fines").textContent = "₹" + open.reduce((n, [i]) => n + fine(i), 0);
    $("activity").innerHTML = db.issues.flatMap(i => [[i.issued, i, "borrowed"], ...(i.returned ? [[i.returned, i, "returned"]] : [])])
      .sort((a, b) => b[0].localeCompare(a[0])).slice(0, 6)
      .map(([d, i, verb]) => `<li><span><strong>${esc(member(i.m).name)}</strong> ${verb} ${esc(book(i.b).title)}</span><span class="small text-nowrap">${dmy(d)}</span></li>`).join("");
    const tally = key => Object.entries(db.issues.reduce((o, i) => { const v = book(i.b)[key]; o[v] = (o[v] || 0) + 1; return o; }, {})).sort((a, b) => b[1] - a[1]);
    $("topcats").innerHTML = tally("cat").slice(0, 4).map(([c, n]) => `<div class="small d-flex justify-content-between"><span>${esc(c)}</span><span>${Math.round(n / db.issues.length * 100)}%</span></div><div class="progress mb-3" style="height:8px"><div class="progress-bar bg-success" style="width:${n / db.issues.length * 100}%"></div></div>`).join("");
    $("authors").innerHTML = tally("author").slice(0, 4).map(([a, n]) => `<div class="d-flex justify-content-between border-bottom py-2"><span>${esc(a)}</span><span class="badge text-bg-light border">${n} borrowed</span></div>`).join("");
    const weeks = [3, 2, 1, 0].map(w => { const n = db.issues.filter(i => Math.floor((new Date(today) - new Date(i.issued)) / 6048e5) === w).length; return [w ? w + "w ago" : "This week", n]; });
    const max = Math.max(1, ...weeks.map(x => x[1]));
    $("trend").innerHTML = weeks.map(([l, n]) => `<div><strong>${n}</strong><i style="height:${n / max * 110}px"></i>${l}</div>`).join("");
    $("popular").innerHTML = db.books.map(b => [b.title, db.issues.filter(i => i.b === b.id).length]).filter(x => x[1]).sort((a, b) => b[1] - a[1]).slice(0, 3).map(([t, n]) => `<span class="badge text-bg-light border">${esc(t)} · ${n}</span>`).join("");
    $("cats").innerHTML = [...new Set(live(db.books).map(b => b.cat))].map(c => {
      const books = live(db.books).filter(b => b.cat === c), all = books.reduce((n, b) => n + b.total, 0), a = books.reduce((n, b) => n + free(b), 0);
      return `<div class="small d-flex justify-content-between"><span>${esc(c)}</span><span>${a}/${all}</span></div><div class="progress mb-2" style="height:8px"><div class="progress-bar bg-success" style="width:${a / all * 100}%"></div></div>`;
    }).join("");
  };
  $("recent").onclick = e => {
    const n = e.target.dataset.ret; if (n === undefined) return;
    const i = db.issues[n];
    if (!confirm(`Return "${book(i.b).title}" from ${member(i.m).name}? Fine: ₹${fine(i)}`)) return;
    i.returned = today; save(); draw(); toast("Book returned");
  };
  $("overCard").onclick = () => { filter = "Overdue"; $("dq").value = ""; draw(); $("issuedCard").scrollIntoView({ behavior: "smooth", block: "center" }); };
  $("dq").oninput = draw;
  $("export").onclick = () => {
    const cell = v => `"${String(v).replace(/^[=+\-@]/, "'$&").replace(/"/g, '""')}"`;
    const rows = [["Member","Book","Issued","Due","Returned","Status","Fine"], ...db.issues.map(i => [member(i.m).name, book(i.b).title, i.issued, i.due, i.returned, status(i), fine(i)])];
    const a = document.createElement("a");
    a.href = URL.createObjectURL(new Blob(["\ufeff" + rows.map(r => r.map(cell).join(",")).join("\n")], { type: "text/csv" }));
    a.download = "library-issues.csv"; a.click(); toast("CSV downloaded");
  };
  $("reset").onclick = () => {
    if (!confirm("Delete your changes and restore the sample data?")) return;
    try { localStorage.removeItem("lms"); } catch (e) {} location.reload();
  };
  const tick = () => { const d = new Date(), h = d.getHours(); $("greet").textContent = h < 12 ? "Good morning" : h < 17 ? "Good afternoon" : "Good evening"; $("clock").textContent = d.toLocaleString("en-IN", { weekday: "short", day: "numeric", month: "short", hour: "2-digit", minute: "2-digit" }); };
  tick(); setInterval(tick, 30000); draw();
}

// Light / dark mode
if ($("theme")) {
  const set = mode => { document.documentElement.dataset.bsTheme = mode; $("theme").textContent = mode === "dark" ? "Light mode" : "Dark mode"; };
  let mode = "light";
  try { mode = localStorage.getItem("lms-theme") || mode; } catch (e) {}
  set(mode);
  $("theme").onclick = () => { mode = mode === "dark" ? "light" : "dark"; set(mode); try { localStorage.setItem("lms-theme", mode); } catch (e) {} };
}

// Books shelf
if ($("bookshelf")) {
  const colors = ["#2f6f5e","#b4432f","#365f91","#7a4b8c","#a86a1d","#4a5a3a"];
  // Original illustrations, one per category
  const art = {
    "Programming": '<rect x="25" y="70" width="100" height="75" rx="8"/><path d="M55 92L40 108l15 16M95 92l15 16-15 16M83 88L68 128"/>',
    "Database": '<ellipse cx="75" cy="80" rx="42" ry="14"/><path d="M33 80v60c0 8 19 14 42 14s42-6 42-14V80M33 100c0 8 19 14 42 14s42-6 42-14M33 120c0 8 19 14 42 14s42-6 42-14"/>',
    "Biography": '<path d="M75 60c30 30 35 50 20 70-10 14-30 14-40 0-12-18 0-32 10-42 0 16 6 20 12 22 8-16 6-32-2-50z"/><path d="M50 150c-18-4-30-16-36-32 16 4 28 8 38 18M100 150c18-4 30-16 36-32-16 4-28 8-38 18"/>',
    "Web": '<circle cx="75" cy="110" r="45"/><ellipse cx="75" cy="110" rx="20" ry="45"/><path d="M30 110h90M37 87h76M37 133h76"/>',
    "Computer Science": '<rect x="45" y="80" width="60" height="60" rx="6"/><rect x="62" y="97" width="26" height="26"/><path d="M58 80V65M75 80V65M92 80V65M58 140v15M75 140v15M92 140v15M45 93H30M45 110H30M45 127H30M105 93h15M105 110h15M105 127h15"/>',
    "Other": '<path d="M75 85c-15-12-35-12-48-6v60c13-6 33-6 48 6 15-12 35-12 48-6V79c-13-6-33-6-48 6zv60"/>'
  };
  const color = b => colors[+b.id.slice(1) % colors.length];
  const cover = b => (b.img ? `<img src="${b.img}" alt="">` : `<svg viewBox="0 0 150 200" fill="none" stroke="#fdf6e3" stroke-width="3" opacity=".75" aria-hidden="true"><g transform="translate(0 28)">${art[b.cat] || art.Other}</g></svg><span class="label"><strong>${esc(b.title)}</strong><small>${esc(b.author)}</small></span>`) + '<span class="spine"></span>';
  let cat = "All", favOnly = false, availOnly = false, openId = "", selecting = false;
  const picked = new Set();
  const pick = id => { picked.has(id) ? picked.delete(id) : picked.add(id); draw(); };
  const stars = b => [1,2,3,4,5].map(n => `<button type="button" data-star="${n}" data-id="${b.id}" aria-label="Rate ${n} of 5">${n <= (b.rating || 0) ? "★" : "☆"}</button>`).join("");
  const modal = () => bootstrap.Modal.getOrCreateInstance($("bookModal"));
  const draw = () => {
    const q = $("q").value.toLowerCase(), by = $("sort").value;
    const cats = [...new Set(live(db.books).map(b => b.cat))].sort();
    if (cat !== "All" && !cats.includes(cat)) cat = "All";
    $("cat").innerHTML = ["All", ...cats].map(c => `<option value="${esc(c)}"${c === cat ? " selected" : ""}>${c === "All" ? "All categories" : esc(c)}</option>`).join("");
    const list = live(db.books).filter(b => (cat === "All" || b.cat === cat) && (!favOnly || b.fav) && (!availOnly || free(b)) && (b.title + " " + b.author).toLowerCase().includes(q))
      .sort((x, y) => by === "title" ? x.title.localeCompare(y.title) : by === "free" ? free(y) - free(x) : x.id.localeCompare(y.id));
    $("count").textContent = `${list.length} of ${live(db.books).length} books`;
    removedButton("books", draw);
    picked.forEach(id => { if (book(id).removed) picked.delete(id); });
    $("removeSelected").hidden = !picked.size; $("removeSelected").textContent = `Remove selected (${picked.size})`;
    $("bookshelf").innerHTML = list.map(b => `<div class="col-6 col-md-4 col-lg-3 col-xl-2"><div class="card book shadow-sm${picked.has(b.id) ? " picked" : ""}"><div class="book-wrap"><button type="button" class="trash" data-trash="${b.id}" aria-label="Remove ${esc(b.title)}">${selecting ? (picked.has(b.id) ? "✓" : "") : "✕"}</button><button type="button" class="pic" style="--c:${color(b)}" data-open="${b.id}" aria-label="Details of ${esc(b.title)}">${cover(b)}</button><button type="button" class="fav" data-fav="${b.id}" aria-label="Favourite" aria-pressed="${!!b.fav}">${b.fav ? "♥" : "♡"}</button></div><div class="card-body p-2"><div class="small fw-semibold text-truncate" title="${esc(b.title)}">${esc(b.title)}</div><span class="badge text-bg-${free(b) ? "success" : "danger"}">${free(b)} of ${b.total} available</span><div class="stars">${stars(b)}</div></div></div></div>`).join("") || '<p>No books found.</p>';
  };
  const show = id => {
    const b = book(id); openId = id;
    $("mTitle").textContent = b.title;
    $("mBody").innerHTML = `<div class="row g-3"><div class="col-5"><div class="pic rounded" style="--c:${color(b)}">${cover(b)}</div></div><div class="col-7"><p class="mb-1"><strong>Author:</strong> ${esc(b.author)}</p><p class="mb-1"><strong>Category:</strong> ${esc(b.cat)}</p><p class="mb-1"><strong>Code:</strong> ${b.id}</p><p class="mb-1"><strong>Available:</strong> ${free(b)} of ${b.total}</p><p class="mb-0"><strong>Times borrowed:</strong> ${db.issues.filter(i => i.b === id).length}</p></div></div><label class="form-label mt-3" for="pic">Use your own cover picture</label><input class="form-control" type="file" id="pic" accept="image/*"><div class="d-flex flex-wrap gap-2 mt-3">${free(b) ? `<a class="btn btn-primary" href="issue-return.php?book=${id}">Issue this book</a>` : ""}<button type="button" class="btn btn-outline-danger" data-del="${id}">Delete</button></div>`;
    modal().show();
  };
  $("bookshelf").onclick = e => {
    const trash = e.target.closest("[data-trash]"), cover = e.target.closest("[data-open]");
    if (selecting && (trash || cover)) return pick((trash || cover).dataset[trash ? "trash" : "open"]);
    if (trash) return removeItems("books", [trash.dataset.trash], draw);
    const star = e.target.closest("[data-star]");
    if (star) { book(star.dataset.id).rating = +star.dataset.star; save(); draw(); return toast("Rating saved"); }
    const fav = e.target.closest("[data-fav]"), open = e.target.closest("[data-open]");
    if (fav) { const b = book(fav.dataset.fav); b.fav = !b.fav; save(); draw(); toast(b.fav ? "Added to favourites" : "Removed from favourites"); }
    else if (open) show(open.dataset.open);
  };
  $("mBody").onclick = e => {
    const id = e.target.dataset.del; if (!id) return;
    modal().hide(); removeItems("books", [id], draw);
  };
  $("mBody").onchange = e => {
    const file = e.target.files && e.target.files[0]; if (!file) return;
    const img = new Image(), url = URL.createObjectURL(file);
    img.onload = () => {
      const c = document.createElement("canvas"); c.width = 300; c.height = 400;
      const r = Math.max(300 / img.width, 400 / img.height);
      c.getContext("2d").drawImage(img, (300 - img.width * r) / 2, (400 - img.height * r) / 2, img.width * r, img.height * r);
      book(openId).img = c.toDataURL("image/jpeg", .8); URL.revokeObjectURL(url); save(); draw(); show(openId); toast("Cover updated");
    };
    img.onerror = () => toast("That file is not a picture.");
    img.src = url;
  };
  $("q").oninput = draw; $("sort").onchange = draw;
  $("favOnly").onclick = () => { favOnly = !favOnly; $("favOnly").classList.toggle("on", favOnly); $("favOnly").setAttribute("aria-pressed", favOnly); draw(); };
  $("availOnly").onclick = () => { availOnly = !availOnly; $("availOnly").classList.toggle("on", availOnly); $("availOnly").setAttribute("aria-pressed", availOnly); draw(); };
  $("view").onclick = () => { const list = $("bookshelf").classList.toggle("list"); $("view").textContent = list ? "Grid view" : "List view"; };
  $("cat").onchange = () => { cat = $("cat").value; draw(); };
  $("selectMode").onclick = () => { selecting = !selecting; picked.clear(); $("selectMode").textContent = selecting ? "Cancel" : "Select"; $("selectMode").setAttribute("aria-pressed", selecting); $("bookshelf").classList.toggle("selecting", selecting); draw(); };
  $("removeSelected").onclick = () => removeItems("books", [...picked], draw);
  draw();
}

// Members
if ($("members")) {
  const L = ["Select","ID","Name","Email","Phone","Joined","Action"];
  const picked = new Set();
  const shown = () => { const q = $("mq").value.toLowerCase(); return live(db.members).filter(m => `${m.name} ${m.email} ${m.phone}`.toLowerCase().includes(q)); };
  const draw = () => {
    picked.forEach(id => { if (member(id).removed) picked.delete(id); });
    const list = shown();
    $("members").innerHTML = list.map(m => row(L, [`<input type="checkbox" class="form-check-input" data-pick="${m.id}" aria-label="Select ${esc(m.name)}"${picked.has(m.id) ? " checked" : ""}>`, m.id, esc(m.name), esc(m.email), esc(m.phone), dmy(m.joined), `<button type="button" class="btn btn-sm btn-outline-danger" data-trash="${m.id}">Remove</button>`])).join("") || '<tr><td colspan="7">No members found.</td></tr>';
    $("pickAll").checked = list.length > 0 && list.every(m => picked.has(m.id));
    $("removeSelected").hidden = !picked.size; $("removeSelected").textContent = `Remove selected (${picked.size})`;
    removedButton("members", draw);
  };
  $("members").onclick = e => { const id = e.target.dataset.trash; if (id) removeItems("members", [id], draw); };
  $("members").onchange = e => { const id = e.target.dataset.pick; if (!id) return; e.target.checked ? picked.add(id) : picked.delete(id); draw(); };
  $("pickAll").onchange = () => { shown().forEach(m => $("pickAll").checked ? picked.add(m.id) : picked.delete(m.id)); draw(); };
  $("removeSelected").onclick = () => removeItems("members", [...picked], draw);
  $("mq").oninput = draw; draw();
}

// Issue and return
if ($("issueForm")) {
  const L = ["No.","Member","Book","Issued","Due","Returned","Fine","Status","Action"];
  let filter = "All";
  const draw = () => {
    $("member").innerHTML = '<option value="">Choose...</option>' + live(db.members).map(m => `<option value="${m.id}">${m.id} - ${esc(m.name)}</option>`).join("");
    $("book").innerHTML = '<option value="">Choose...</option>' + live(db.books).map(b => `<option value="${b.id}"${free(b) ? "" : " disabled"}>${b.id} - ${esc(b.title)} (${free(b)} left)</option>`).join("");
    chips($("filters"), ["All","Issued","Overdue","Returned"], filter, f => { filter = f; draw(); });
    const q = $("q").value.toLowerCase();
    $("issues").innerHTML = db.issues.map((i, n) => [i, n]).filter(([i]) => (filter === "All" || status(i) === filter) && (member(i.m).name + " " + book(i.b).title).toLowerCase().includes(q))
      .map(([i, n]) => row(L, [n + 1, esc(member(i.m).name), esc(book(i.b).title), dmy(i.issued), dmy(i.due), dmy(i.returned), "₹" + fine(i), badge(status(i)), i.returned ? '<span class="text-muted">Done</span>' : `<button class="btn btn-sm btn-success" data-ret="${n}">Return</button>`])).join("");
  };
  $("issues").onclick = e => {
    const n = e.target.dataset.ret; if (n === undefined) return;
    db.issues[n].returned = today; save(); draw(); toast("Book returned. Fine: ₹" + fine(db.issues[n]));
  };
  $("q").oninput = draw; draw(); ["member", "book"].forEach(id => { if ($(id).dataset.old) $(id).value = $(id).dataset.old; });
  const pre = new URLSearchParams(location.search).get("book");
  if (pre && book(pre) && !book(pre).removed && free(book(pre))) $("book").value = pre;
}
