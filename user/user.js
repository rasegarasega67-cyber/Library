// Member portal. db, book(), free(), fine(), esc(), save() and toast() come from ../app.js
(() => {
  const me = document.body.dataset.member;
  const ABOUT = {
    "Let Us C": "A beginner's path into C programming, from basic syntax to pointers, with practice programs.",
    "Database System Concepts": "A standard course text on relational design, SQL, transactions and storage.",
    "Wings of Fire": "Dr. A.P.J. Abdul Kalam's account of his life, from Rameswaram to India's space and missile work.",
    "HTML and CSS": "A highly visual introduction to building web pages with HTML and CSS.",
    "Introduction to Algorithms": "A thorough reference on algorithm design and analysis, used in computer science courses.",
    "Operating System Concepts": "Covers processes, memory, file systems and the other core ideas of operating systems."
  };
  const tones = ["#1f4e5f", "#8c3b2e", "#2f5d46", "#4b3f72", "#7a5a1e", "#24406b"];
  const tone = id => tones[+id.slice(1) % tones.length];
  const mine = () => db.issues.filter(i => i.m === me);
  const loans = () => mine().filter(i => !i.returned);
  const asks = () => (db.requests = db.requests || []).filter(r => r.m === me);
  const waiting = id => asks().find(r => r.b === id && r.state === "Pending");
  const borrowed = id => db.issues.filter(i => i.b === id).length;
  const daysLeft = i => Math.round((new Date(i.due) - new Date(today)) / 864e5);
  const dueText = i => { const n = daysLeft(i); return n < 0 ? `${-n} day(s) overdue` : n === 0 ? "Due today" : `${n} day(s) left`; };
  const cover = b => b.img ? `<span class="cover pic"><img src="${b.img.startsWith("uploads/") ? "../" : ""}${esc(b.img)}" alt="${esc(b.title)}"></span>` : `<span class="cover v${+b.id.slice(1) % 3}" style="--c:${tone(b.id)}"><small>${esc(b.cat)}</small><strong>${esc(b.title)}</strong><em>${esc(b.author)}</em></span>`;
  const stock = b => free(b) > 0 ? `<span class="avail">● ${free(b)} of ${b.total} available</span>` : '<span class="avail none">● All copies out</span>';
  const action = b => loans().some(i => i.b === b.id) ? '<button type="button" class="btn btn-sm btn-light w-100" disabled>With you</button>'
    : waiting(b.id) ? '<button type="button" class="btn btn-sm btn-outline-secondary w-100" disabled>Request pending</button>'
    : `<button type="button" class="btn btn-sm btn-ink w-100" data-want="${b.id}">${free(b) > 0 ? "Request book" : "Reserve"}</button>`;
  const card = b => `<article class="item"><button type="button" class="open" data-open="${b.id}" aria-label="Details of ${esc(b.title)}">${cover(b)}</button><h3>${esc(b.title)}</h3><p>${esc(b.author)}</p>${stock(b)}<div class="mt-2">${action(b)}</div></article>`;

  const details = id => {
    const b = book(id), box = $("bookBox");
    box.innerHTML = `<button type="button" class="btn-close" data-close aria-label="Close"></button><div class="detail">${cover(b)}<div><h2>${esc(b.title)}</h2><p class="text-secondary">${esc(b.author)}</p><p>${esc(ABOUT[b.title] || "Ask at the desk to know more about this title.")}</p><dl><dt>Subject</dt><dd>${esc(b.cat)}</dd><dt>Book ID</dt><dd>${esc(b.id)}</dd><dt>Status</dt><dd>${stock(b)}</dd></dl><div class="detail-act">${action(b)}</div></div></div>`;
    if (!box.open) box.showModal();
  };

  let tab = "loans";
  const tables = {
    loans: () => loans().length ? `<table class="table align-middle mb-0"><thead><tr><th>Book</th><th>Issued</th><th>Due date</th><th>Status</th></tr></thead><tbody>${loans().map(i => `<tr><td>${esc(book(i.b).title)}</td><td>${dmy(i.issued)}</td><td>${dmy(i.due)}</td><td class="${daysLeft(i) < 0 ? "text-danger" : ""}">${dueText(i)}${fine(i) ? ` · ₹${fine(i)}` : ""}</td></tr>`).join("")}</tbody></table>` : "<p class='mb-0'>You have no books on loan.</p>",
    requests: () => asks().length ? `<table class="table align-middle mb-0"><thead><tr><th>Book</th><th>Requested</th><th>Status</th><th></th></tr></thead><tbody>${[...asks()].reverse().map(r => `<tr><td>${esc(book(r.b).title)}</td><td>${dmy(r.date)}</td><td><span class="chip ${r.state}">${r.state}</span>${r.due ? `<div class="small">Due ${dmy(r.due)}</div>` : ""}</td><td>${r.state === "Pending" ? `<button type="button" class="btn btn-sm btn-outline-danger" data-cancel="${r.id}">Cancel</button>` : ""}</td></tr>`).join("")}</tbody></table>` : "<p class='mb-0'>You have not requested any book yet.</p>",
    history: () => { const done = mine().filter(i => i.returned); return done.length ? `<table class="table mb-0"><thead><tr><th>Book</th><th>Issued</th><th>Returned</th></tr></thead><tbody>${done.map(i => `<tr><td>${esc(book(i.b).title)}</td><td>${dmy(i.issued)}</td><td>${dmy(i.returned)}</td></tr>`).join("")}</tbody></table>` : "<p class='mb-0'>Returned books will appear here.</p>"; }
  };

  let found = null;
  const catalog = () => {
    const c = $("cat").value, only = $("onlyFree").checked, by = $("sort").value;
    const list = live(db.books).filter(b => (!c || b.cat === c) && (!only || free(b) > 0) && (!found || found.has(+b.id.slice(1))))
      .sort((x, y) => by === "popular" ? borrowed(y.id) - borrowed(x.id) : x[by].localeCompare(y[by]));
    $("resultCount").textContent = `${list.length} book(s) found`;
    $("chips").innerHTML = ["", ...new Set(live(db.books).map(b => b.cat))].map(x => `<button type="button" data-chip="${esc(x)}"${x === c ? ' class="on"' : ""} aria-pressed="${x === c}">${esc(x || "All subjects")}<span>${live(db.books).filter(b => !x || b.cat === x).length}</span></button>`).join("");
    $("catalog").innerHTML = list.map(b => `<div class="col-6 col-md-3 col-xl-2">${card(b)}</div>`).join("") || '<div class="col-12"><div class="box empty"><p>No books match these filters.</p><button type="button" class="btn btn-sm btn-ink" data-reset>Clear filters</button></div></div>';
  };

  // Fanned, floating covers that fill the right side of the banner
  const stage = books => {
    const top = [...books].sort((x, y) => borrowed(y.id) - borrowed(x.id)).slice(0, 4);
    $("stage").innerHTML = `<div class="fan">${top.map((b, n) => `<button type="button" class="fly" style="--n:${n}" data-open="${b.id}" aria-label="Details of ${esc(b.title)}">${cover(b)}</button>`).join("")}</div><p>Most borrowed. Click a book for details.</p>`;
  };

  const draw = () => {
    const books = live(db.books), open = loans(), pend = asks().filter(r => r.state === "Pending").length;
    if ($("navCount")) { $("navCount").textContent = pend; $("navCount").hidden = !pend; }
    if ($("facts")) {
      $("facts").innerHTML = [[books.length, "titles"], [books.reduce((n, b) => n + Math.max(0, free(b)), 0), "copies on the shelf"], [open.length, "with you"], [pend, "pending requests"]].map(([n, t]) => `<div><strong>${n}</strong><span>${t}</span></div>`).join("");
      const urgent = open.filter(i => daysLeft(i) <= 3);
      $("dueAlert").innerHTML = urgent.map(i => `<div class="alert ${daysLeft(i) < 0 ? "alert-danger" : "alert-warning"}"><strong>${esc(book(i.b).title)}</strong>: ${dueText(i)}. Please return it to the desk.</div>`).join("");
      $("mine").innerHTML = open.map(i => `<div class="col-md-6 col-lg-4"><div class="loan">${cover(book(i.b))}<div><h3>${esc(book(i.b).title)}</h3><p>Due ${dmy(i.due)}</p><span class="chip ${daysLeft(i) < 0 ? "Declined" : "Approved"}">${dueText(i)}</span></div></div></div>`).join("") || '<p>No books with you now. <a href="books.php">Browse the catalogue</a>.</p>';
      $("popular").innerHTML = [...books].sort((x, y) => borrowed(y.id) - borrowed(x.id)).slice(0, 6).map(card).join("");
      $("subjects").innerHTML = [...new Set(books.map(b => b.cat))].map(c => `<a href="books.php?cat=${encodeURIComponent(c)}"><strong>${esc(c)}</strong><span>${books.filter(b => b.cat === c).length} title(s)</span></a>`).join("");
    }
    if ($("stage")) stage(books);
    if ($("catalog")) {
      $("catFacts").innerHTML = [[books.length, "titles"], [books.filter(b => free(b) > 0).length, "available now"], [new Set(books.map(b => b.cat)).size, "subjects"]].map(([n, t]) => `<div><strong>${n}</strong><span>${t}</span></div>`).join("");
      catalog();
    }
    if ($("tabBody")) {
      $("tabBody").innerHTML = tables[tab]();
      $("totals").innerHTML = [["Books on loan", open.length], ["Pending requests", pend], ["Books returned", mine().filter(i => i.returned).length], ["Fine due", "₹" + open.reduce((n, i) => n + fine(i), 0)]].map(([k, v]) => `<div class="line"><span>${k}</span><strong>${v}</strong></div>`).join("");
    }
  };

  if ($("catalog")) {
    const params = new URLSearchParams(location.search);
    const cats = [...new Set(live(db.books).map(b => b.cat))];
    $("cat").innerHTML = '<option value="">All subjects</option>' + cats.map(c => `<option>${esc(c)}</option>`).join("");
    $("find").value = params.get("q") || "";
    if (cats.includes(params.get("cat"))) $("cat").value = params.get("cat");
    liveSearch($("find"), "search.php?q=", ids => { found = ids; catalog(); });
    if ($("find").value) $("find").oninput();   // word sent from the home page
    ["cat", "onlyFree", "sort"].forEach(id => $(id).addEventListener("input", catalog));
  }
  if ($("barcode")) $("barcode").style.background = "repeating-linear-gradient(90deg,#111 0 2px,#fff 2px 5px,#111 5px 9px,#fff 9px 11px,#111 11px 12px,#fff 12px 17px)";

  document.addEventListener("click", e => {
    const hit = s => e.target.closest(s);
    if (hit("[data-close]") || e.target === $("bookBox")) return $("bookBox").close();
    if (hit("[data-chip]")) { const x = hit("[data-chip]").dataset.chip; $("cat").value = x; catalog(); return document.querySelector(`[data-chip="${CSS.escape(x)}"]`).focus(); }
    if (hit("[data-reset]")) { $("find").value = $("cat").value = ""; $("onlyFree").checked = false; $("find").oninput(); return catalog(); }
    if (hit("[data-view]")) { const v = hit("[data-view]").dataset.view; $("catalog").classList.toggle("as-list", v === "list"); document.querySelectorAll("[data-view]").forEach(x => { x.classList.toggle("on", x.dataset.view === v); x.setAttribute("aria-pressed", x.dataset.view === v); }); return; }
    if (hit("[data-open]")) return details(hit("[data-open]").dataset.open);
    if (hit("[data-tab]")) { tab = hit("[data-tab]").dataset.tab; document.querySelectorAll("[data-tab]").forEach(x => x.classList.toggle("on", x.dataset.tab === tab)); return draw(); }
    if (hit("[data-cancel]")) {
      const r = asks().find(x => x.id === +hit("[data-cancel]").dataset.cancel);
      if (r && r.state === "Pending") { r.state = "Cancelled"; save(); draw(); toast("Request cancelled"); }
      return;
    }
    if (hit("[data-want]")) {
      const id = hit("[data-want]").dataset.want;
      if (waiting(id)) return;
      db.requests.push({ id: Date.now(), m: me, b: id, date: today, state: "Pending" });
      save(); draw(); if ($("bookBox").open) details(id);
      toast("Request sent to the librarian");
    }
  });
  addEventListener("lms-user", draw);
  draw();
})();
