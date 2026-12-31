// Live search, sorting and pagination for every table with class "js-table"
document.querySelectorAll("table.js-table").forEach(table => {
  const PER_PAGE = 5;
  const body = table.tBodies[0];
  const rows = [...body.rows];
  const headers = [...table.tHead.rows[0].cells];
  // Column names for the card layout on phones
  rows.forEach(row => [...row.cells].forEach((cell, i) => cell.dataset.label = headers[i].textContent));
  let page = 1, column = -1, ascending = true, ids = null;

  const search = document.createElement("input");
  search.type = "search";
  search.className = "form-control mb-3";
  search.placeholder = table.dataset.server ? "Search " + table.dataset.server + "..." : "Type to search...";
  search.setAttribute("aria-label", "Search this table");

  const pager = document.createElement("div");
  pager.className = "d-flex flex-wrap align-items-center gap-2 mt-3";

  const box = table.closest(".table-responsive");
  box.before(search);
  box.after(pager);

  // Text of a row without the Action column
  const text = row => [...row.cells].slice(0, -1).map(c => c.textContent).join(" ").toLowerCase();

  function button(label, target, disabled, active) {
    const b = document.createElement("button");
    b.type = "button";
    b.className = "btn btn-sm " + (active ? "btn-primary" : "btn-outline-primary");
    b.textContent = label;
    b.disabled = disabled;
    b.onclick = () => { page = target; draw(); };
    pager.append(b);
  }

  function draw() {
    const word = search.value.trim().toLowerCase();
    // Server search: keep the rows PHP returned. Other tables filter in the browser
    const found = rows.filter(row => !("removed" in row.dataset)).filter(row => table.dataset.server ? !ids || ids.has(+row.dataset.id) : text(row).includes(word));
    if (column >= 0) {
      found.sort((a, b) => a.cells[column].textContent.localeCompare(b.cells[column].textContent, undefined, { numeric: true }) * (ascending ? 1 : -1));
    }
    const pages = Math.max(1, Math.ceil(found.length / PER_PAGE));
    page = Math.min(page, pages);
    body.replaceChildren(...found.slice((page - 1) * PER_PAGE, page * PER_PAGE));
    if (!found.length) body.innerHTML = `<tr><td colspan="${headers.length}">No records found.</td></tr>`;

    pager.replaceChildren();
    const info = document.createElement("span");
    info.className = "small me-auto";
    info.textContent = `${found.length} record(s), page ${page} of ${pages}`;
    pager.append(info);
    button("Previous", page - 1, page === 1);
    for (let n = 1; n <= pages; n++) button(n, n, false, n === page);
    button("Next", page + 1, page === pages);
  }

  // Click a heading to sort, click again to reverse
  headers.slice(0, -1).forEach((th, i) => {
    const label = th.textContent;
    const b = document.createElement("button");
    b.type = "button";
    b.className = "btn btn-link p-0 fw-bold text-reset text-decoration-none text-nowrap";
    b.textContent = label + " ↕";
    th.replaceChildren(b);
    b.onclick = () => {
      ascending = column === i ? !ascending : true;
      column = i;
      headers.slice(0, -1).forEach((h, n) => {
        const own = h.querySelector("button");
        own.textContent = own.textContent.slice(0, -1) + (n === i ? (ascending ? "↑" : "↓") : "↕");
        n === i ? h.setAttribute("aria-sort", ascending ? "ascending" : "descending") : h.removeAttribute("aria-sort");
      });
      page = 1;
      draw();
    };
  });

  // A book removed from or restored to the shelf leaves or rejoins the table
  if (table.dataset.server === "books") {
    addEventListener("books-changed", () => {
      rows.forEach(row => {
        const b = db.books.find(x => +x.id.slice(1) === +row.dataset.id);
        if (b) b.removed ? row.dataset.removed = "" : delete row.dataset.removed;
      });
      document.getElementById("savedCount").textContent = rows.filter(row => !("removed" in row.dataset)).length;
      draw();
    });
  }

  if (table.dataset.server) {
    liveSearch(search, `search.php?type=${table.dataset.server}&q=`, result => { ids = result; page = 1; draw(); });
  } else {
    search.oninput = () => { page = 1; draw(); };
  }
  draw();
});
