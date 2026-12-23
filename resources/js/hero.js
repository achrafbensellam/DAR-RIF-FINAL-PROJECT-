if (document.querySelector(".dar-hero #finder")) initHero();

function initHero() {
  const $ = (s) => document.querySelector(".dar-hero").querySelector(s);
  const all = (s) => [...document.querySelector(".dar-hero").querySelectorAll(s)];
  const form = $("#finder");
  const {
    start_date: start,
    end_date: end,
  } = form.elements;
  let index = 0;
  const photos = all("[data-slide]");
  all("[data-step]").forEach(
    (btn) =>
      (btn.onclick = () => {
        index =
          (index + Number(btn.dataset.step) + photos.length) % photos.length;
        photos[1].classList.toggle("is-active", index === 1);
        $("#count").textContent = "0" + (index + 1) + " / 02";
        $("#caption").textContent = index
          ? "Rif coastline"
          : "Terrace by the sea";
      }),
  );
  start.min = new Intl.DateTimeFormat("sv-SE", {
    timeZone: "Africa/Casablanca",
  }).format(new Date());
  function dates() {
    const next = new Date((start.value || start.min) + "T00:00:00Z");
    next.setUTCDate(next.getUTCDate() + 1);
    end.min = next.toISOString().slice(0, 10);
    if (end.value && end.value < end.min) end.value = "";
  }
  start.addEventListener("change", dates);
  dates();
}
