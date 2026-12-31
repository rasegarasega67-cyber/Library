// Request history table. Approve / Decline clicks are handled by notify.js
(() => {
  let found = null;
  const draw = () => {
    db.requests = db.requests || [];
    $("reqRows").innerHTML = db.requests.filter(r => !found || found.has(+r.id)).reverse().map(r => {
      const open = r.state === "Pending";
      return `<tr><td data-label="Member">${esc(member(r.m).name)}</td><td data-label="Book">${esc(book(r.b).title)}</td><td data-label="Requested">${dmy(r.date)}</td><td data-label="Issue / Due">${open ? window.lmsDates(r) : r.issued ? `Issued ${dmy(r.issued)}<br>Due ${dmy(r.due)}` : "-"}</td><td data-label="Status">${r.state}</td><td data-label="Action">${open ? `<button type="button" class="btn btn-sm btn-primary" data-id="${r.id}" data-do="Approved">Approve</button> <button type="button" class="btn btn-sm btn-outline-danger" data-id="${r.id}" data-do="Declined">Decline</button>` : "-"}</td></tr>`;
    }).join("") || `<tr><td colspan="6">${found ? "No matching requests." : "No requests yet."}</td></tr>`;
  };
  liveSearch($("rq"), "search.php?type=requests&q=", ids => { found = ids; draw(); });
  addEventListener("lms-sync", draw);
  draw();
})();
