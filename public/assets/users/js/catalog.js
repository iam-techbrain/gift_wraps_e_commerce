document.addEventListener("DOMContentLoaded", () => {
  const params = new URLSearchParams(location.search),
    q = (params.get("q") || "").toLowerCase(),
    cat = params.get("cat") || "All",
    occ = params.get("occasion") || "",
    deal = params.get("deal"),
    grid = document.getElementById("product-grid"),
    cards = [...grid.querySelectorAll(".product-card")],
    sort = document.getElementById("sort");
  let selected = cat;
  const title = document.getElementById("collection-title");
  if (occ) title.textContent = `${occ} Gifts`;
  else if (cat !== "All") title.textContent = `${cat} Gifts`;
  else if (deal) title.textContent = "Special Offers";
  else if (q) title.textContent = `Results for “${params.get("q")}”`;
  function draw() {
    let shown = cards.filter((c) => {
      const text =
          `${c.dataset.name} ${c.dataset.category} ${c.dataset.occasion} ${c.dataset.relation}`.toLowerCase(),
        discount = 1 - Number(c.dataset.price) / Number(c.dataset.mrp);
      return (
        (!q || text.includes(q)) &&
        (selected === "All" || c.dataset.category === selected) &&
        (!occ || c.dataset.occasion === occ) &&
        (!deal || Number(c.dataset.price) <= 1499 || discount >= 0.28)
      );
    });
    const mode = sort.value;
    shown.sort((a, b) =>
      mode === "low"
        ? a.dataset.price - b.dataset.price
        : mode === "high"
          ? b.dataset.price - a.dataset.price
          : mode === "rating"
            ? b.dataset.rating - a.dataset.rating
            : mode === "discount"
              ? (b.dataset.mrp - b.dataset.price) / b.dataset.mrp -
                (a.dataset.mrp - a.dataset.price) / a.dataset.mrp
              : a.dataset.id - b.dataset.id,
    );
    cards.forEach((c) => (c.hidden = true));
    shown.forEach((c) => {
      c.hidden = false;
      grid.appendChild(c);
    });
    document.getElementById("result-count").textContent =
      `${shown.length} gifts found`;
    document.getElementById("no-results").hidden = shown.length > 0;
    document
      .querySelectorAll("[data-filter-cat]")
      .forEach((b) =>
        b.classList.toggle("active", b.dataset.filterCat === selected),
      );
    initReveal();
    initTilt();
  }
  document.getElementById("filters").addEventListener("click", (e) => {
    const b = e.target.closest("[data-filter-cat]");
    if (b) {
      selected = b.dataset.filterCat;
      draw();
    }
  });
  sort.addEventListener("change", draw);
  draw();
});
