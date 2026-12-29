// Search box -> fetch -> PHP. done() gets the matching ids, or null when the box is empty
window.liveSearch = (input, url, done) => {
  let timer, latest = 0;
  input.oninput = () => {
    clearTimeout(timer);
    const mine = ++latest, word = input.value.trim();
    if (!word) return done(null);
    // Wait until typing pauses, and ignore answers to older words
    timer = setTimeout(async () => {
      try {
        const response = await fetch(url + encodeURIComponent(word));
        if (response.redirected) { location.href = response.url; return; }   // login expired
        if (!response.ok) throw new Error();
        const ids = new Set((await response.json()).ids);
        if (mine === latest) done(ids);
      } catch (error) {
        if (mine === latest && window.toast) toast("Search failed. Please try again.");
      }
    }, 250);
  };
};
