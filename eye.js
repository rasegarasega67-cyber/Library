// Show / hide eye button inside the password field
(() => {
  const pass = document.getElementById("password");
  if (!pass) return;
  const eye = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
  const box = document.createElement("div"), btn = document.createElement("button");
  box.className = [...pass.classList].filter(c => /^mb-/.test(c)).join(" ");
  box.style.position = "relative";
  pass.classList.remove(...box.classList);
  pass.style.paddingRight = "3rem";
  pass.before(box);
  btn.type = "button";
  btn.style.cssText = "position:absolute;right:8px;top:50%;transform:translateY(-50%);border:0;background:none;color:inherit;padding:4px;line-height:0";
  const draw = () => {
    const shown = pass.type === "text";
    btn.innerHTML = eye + (shown ? '<path d="M4 4l16 16"/>' : "") + "</svg>";
    btn.setAttribute("aria-label", shown ? "Hide password" : "Show password");
  };
  btn.onclick = () => { pass.type = pass.type === "password" ? "text" : "password"; draw(); };
  draw();
  box.append(pass, btn);
})();
