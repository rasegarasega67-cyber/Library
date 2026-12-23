// Member: tells the reader as soon as the librarian answers a request.
(() => {
  const me = document.body.dataset.member;
  if (!me || typeof db === "undefined") return;
  const key = "reader-seen-" + me;
  let seen = [];
  try { seen = JSON.parse(localStorage.getItem(key)) || []; } catch (e) {}
  const tell = () => {
    const fresh = (db.requests || []).filter(r => r.m === me && (r.state === "Approved" || r.state === "Declined") && !seen.includes(r.id));
    if (!fresh.length) return;
    let box = document.getElementById("notes");
    if (!box) { document.body.insertAdjacentHTML("beforeend", '<div id="notes" aria-live="polite"></div>'); box = document.getElementById("notes"); }
    fresh.forEach(r => {
      const ok = r.state === "Approved", n = document.createElement("div");
      n.className = "note " + r.state;
      n.innerHTML = `<button type="button" class="btn-close" aria-label="Close"></button><strong>${ok ? "Request approved" : "Request declined"}</strong><div>${esc(book(r.b).title)}</div><div class="small">${ok ? (r.due ? `Issued ${dmy(r.issued)} · Return by <b>${dmy(r.due)}</b>. ` : "") + "Collect it from the desk." : "Please ask the librarian or choose another book."}</div>`;
      n.querySelector("button").onclick = () => n.remove();
      box.append(n); seen.push(r.id);
    });
    try { localStorage.setItem(key, JSON.stringify(seen)); } catch (e) {}
  };
  addEventListener("storage", e => {
    if (e.key !== "lms" || !e.newValue) return;
    db = JSON.parse(e.newValue);
    dispatchEvent(new Event("lms-user")); tell();
  });
  tell();
})();
