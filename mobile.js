// Side drawer for phones and tablets. Load after sidebar.js. Works for admin and member pages.
(() => {
  const cs = document.getElementById("cs");
  const host = cs || document.querySelector(".site-head");
  if (!host) return;
  const drawer = host.querySelector(cs ? "#csBody" : ".m-drawer");
  const burger = host.querySelector(cs ? '[aria-controls="csBody"]' : ".m-burger");
  if (!drawer || !burger) return;
  const icon = d => `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${d}"/></svg>`;
  const button = (cls, label, d) => {
    const b = document.createElement("button");
    b.type = "button"; b.className = "m-only " + cls; b.setAttribute("aria-label", label); b.innerHTML = icon(d);
    return b;
  };

  // Stop Bootstrap from opening the menu downwards
  burger.removeAttribute("data-bs-toggle");

  const head = document.createElement("div");
  head.className = "m-head";
  head.innerHTML = `<span>${cs ? "Library" : "Central Library"}</span>`;
  const close = button("m-close", "Close menu", "M6 6l12 12M18 6L6 18");
  head.append(close);
  drawer.prepend(head);

  const backdrop = document.createElement("div");
  backdrop.className = "m-backdrop";
  host.append(backdrop);

  const wide = matchMedia("(min-width: 992px)");
  const set = (open, focus = true) => {
    document.documentElement.classList.toggle("nav-open", open);
    burger.setAttribute("aria-expanded", open);
    document.querySelectorAll("main, body > footer").forEach(e => e.inert = open);
    if (focus) setTimeout(() => (open ? close : burger).focus(), open ? 60 : 0);
  };
  const isOpen = () => document.documentElement.classList.contains("nav-open");
  burger.onclick = () => set(true);
  close.onclick = backdrop.onclick = () => set(false);
  addEventListener("keydown", e => { if (e.key === "Escape" && isOpen()) set(false); });
  wide.addEventListener("change", () => set(false, false));

  if (cs) {
    // Page name in the top bar, search button beside the bell
    const brand = cs.querySelector(".cs-brand");
    if (!wide.matches) brand.textContent = document.title.split(" | ")[0];
    wide.addEventListener("change", () => brand.innerHTML = wide.matches ? '<span class="cs-hide">Library</span>' : document.title.split(" | ")[0]);
    const search = button("m-search", "Search", "M11 18a7 7 0 100-14 7 7 0 000 14zM16 16l5 5");
    search.onclick = () => document.getElementById("findBtn")?.click();
    cs.querySelector(".cs-top").append(search);
    drawer.querySelector(".cs-find")?.addEventListener("click", () => set(false, false));
  }
})();
