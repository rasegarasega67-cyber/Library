// Sends the search word to search.php with fetch and hands the matching ids to the table
window.searchBooks = async word => {
  const response = await fetch("search.php?q=" + encodeURIComponent(word));
  if (response.redirected) { location.href = "login.php"; return null; }   // login expired
  if (!response.ok) throw new Error("Search failed");
  return new Set((await response.json()).ids.map(String));
};
