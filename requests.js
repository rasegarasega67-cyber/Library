// Request history table. Approve / Decline clicks are handled by notify.js
(() => {
  const draw = () => {
    db.requests = db.requests || [];
    $("reqRows").innerHTML = [...db.requests].reverse().map(r => {
      const open = r.state === "Pending";
      return `<tr><td>${esc(member(r.m).name)}</td><td>${esc(book(r.b).title)}</td><td>${dmy(r.date)}</td><td>${open ? window.lmsDates(r) : r.issued ? `Issued ${dmy(r.issued)}<br>Due ${dmy(r.due)}` : "-"}</td><td>${r.state}</td><td class="text-nowrap">${open ? `<button type="button" class="btn btn-sm btn-primary" data-id="${r.id}" data-do="Approved">Approve</button> <button type="button" class="btn btn-sm btn-outline-danger" data-id="${r.id}" data-do="Declined">Decline</button>` : "-"}</td></tr>`;
    }).join("") || '<tr><td colspan="6">No requests yet.</td></tr>';
  };
  addEventListener("lms-sync", draw);
  draw();
})();
