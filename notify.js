// Admin: live book-request notifications. Loaded after app.js and sidebar.js.
(() => {
  if (typeof db === "undefined" || !document.getElementById("cs")) return;
  const pending = () => (db.requests || []).filter(r => r.state === "Pending");
  const pageTitle = document.title;

  document.body.insertAdjacentHTML("beforeend", `<button type="button" id="bell" aria-expanded="false" aria-label="Book requests"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9a6 6 0 1112 0c0 6 2 7 2 7H4s2-1 2-7M10 20a2 2 0 004 0"/></svg><b hidden></b></button>
    <div id="bellPanel" hidden><h2>Book requests</h2><div id="bellList"></div><a href="requests.php">See all requests →</a></div><div id="popups" aria-live="polite"></div>`);
  const anchor = [...document.querySelectorAll('#cs a[href^="issue-return"]')].pop();
  if (anchor) anchor.insertAdjacentHTML("afterend", `<a class="cs-item${location.pathname.endsWith("requests.php") ? " on" : ""}" href="requests.php" title="Requests"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM4 13h5l1 3h4l1-3h5"/></svg><span class="cs-hide">Requests</span><em class="warn" id="reqCount" hidden></em></a>`);

  const drafts = {};
  const plus = days => { const d = new Date(); d.setDate(d.getDate() + days); return iso(d); };
  const dates = r => `<div class="due-box"><div class="small">Issue date: <strong>${dmy(plus(0))}</strong> (day of approval)</div><label class="small">Due date <input type="date" class="form-control form-control-sm" data-due="${r.id}" min="${plus(0)}" value="${drafts[r.id] ?? plus(14)}"></label><div>${[7, 14, 30].map(n => `<button type="button" class="btn btn-sm btn-light" data-days="${n}">${n} days</button>`).join(" ")}</div></div>`;
  window.lmsDates = dates;
  const item = r => `<div class="req"><strong>${esc(member(r.m).name)}</strong> wants <strong>${esc(book(r.b).title)}</strong><div class="small">${dmy(r.date)} · ${free(book(r.b))} available</div>${dates(r)}<button type="button" class="btn btn-sm btn-primary" data-id="${r.id}" data-do="Approved"${free(book(r.b)) < 1 ? " disabled" : ""}>Approve</button> <button type="button" class="btn btn-sm btn-outline-danger" data-id="${r.id}" data-do="Declined">Decline</button></div>`;
  const draw = () => {
    const list = pending(), n = list.length;
    $("bell").querySelector("b").textContent = n; $("bell").querySelector("b").hidden = !n;
    if ($("reqCount")) { $("reqCount").textContent = n; $("reqCount").hidden = !n; }
    $("bellList").innerHTML = list.map(item).join("") || "<p>No new requests.</p>";
    document.title = n ? `(${n}) ${pageTitle}` : pageTitle;
    if ($("waiting")) $("waiting").remove();
    const hero = document.querySelector(".hero");
    if (n && hero) hero.insertAdjacentHTML("beforebegin", `<button type="button" id="waiting">📚 ${n} book request${n > 1 ? "s are" : " is"} waiting for you. <u>Review now</u></button>`);
  };
  const sync = () => {
    draw();
    dispatchEvent(new Event("lms-sync")); dispatchEvent(new Event("submit"));
    ["dq", "q", "mq"].forEach(id => { if ($(id)) $(id).dispatchEvent(new Event("input")); });
  };
  const decide = (id, state, due) => {
    const r = db.requests.find(x => x.id === id);
    if (!r || r.state !== "Pending") return;
    if (state === "Approved") {
      if (book(r.b).removed || member(r.m).removed || free(book(r.b)) < 1) return toast("Book or member is not available.");
      if (!due || due < plus(0)) return toast("Choose a due date from today onwards.");
      if (db.issues.some(i => i.m === r.m && i.b === r.b && !i.returned)) return toast("This member already has this book.");
      r.issued = plus(0); r.due = due;
      db.issues.push({ m: r.m, b: r.b, issued: r.issued, due, returned: "" });
    }
    r.state = state; save(); sync(); toast(state === "Approved" ? "Approved. Due on " + dmy(due) : "Request declined");
  };
  const open = v => { $("bellPanel").hidden = !v; $("bell").setAttribute("aria-expanded", v); };
  const popup = r => {
    const box = document.createElement("div"); box.className = "popup"; box.dataset.req = r.id;
    box.innerHTML = `<button type="button" class="btn-close" aria-label="Close"></button><p class="kicker">New book request</p>${item(r)}`;
    $("popups").append(box);
    box.querySelector(".btn-close").onclick = () => box.remove();
    $("bell").classList.remove("ring"); void $("bell").offsetWidth; $("bell").classList.add("ring");
  };

  document.addEventListener("click", e => {
    const act = e.target.closest("[data-do][data-id]");
    if (act) {
      const id = +act.dataset.id, field = act.closest("tr, .req").querySelector("[data-due]");
      decide(id, act.dataset.do, field && field.value);
      if (!pending().some(r => r.id === id)) document.querySelectorAll(`.popup[data-req="${id}"]`).forEach(p => p.remove());
      return;
    }
    const quick = e.target.closest("[data-days]");
    if (quick) { const field = quick.closest(".due-box").querySelector("[data-due]"); field.value = drafts[field.dataset.due] = plus(+quick.dataset.days); return; }
    if (e.target.closest("#bell")) return open($("bellPanel").hidden);
    if (e.target.closest("#waiting")) return open(true);
    if (!e.target.closest("#bellPanel")) open(false);
  });
  document.addEventListener("input", e => { if (e.target.dataset.due) drafts[e.target.dataset.due] = e.target.value; });
  // Another tab (the member portal) changed the data
  addEventListener("storage", e => {
    if (e.key !== "lms" || !e.newValue) return;
    const known = new Set((db.requests || []).map(r => r.id));
    db = JSON.parse(e.newValue);
    document.querySelectorAll(".popup").forEach(p => { if (!pending().some(r => r.id === +p.dataset.req)) p.remove(); });
    sync(); pending().filter(r => !known.has(r.id)).forEach(popup);
  });
  draw();
  if (pending().length && !location.pathname.endsWith("requests.php")) popup(pending()[pending().length - 1]);
})();
