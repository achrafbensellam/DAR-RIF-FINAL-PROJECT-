import { animate } from "motion";

const scene = document.querySelector("[data-entry]");
if (scene) setup(scene);

function setup(scene) {
  const get = (selector) => scene.querySelector(selector);
  const form = get("form");
  const password = get("#password");
  const submit = get("[type=submit]");
  const label = submit.querySelector("span");
  const message = get("[role=alert]");
  const eye = get("[data-eye]");
  eye.hidden = false;
  eye.onclick = () => {
    const show = password.type === "password";
    password.type = show ? "text" : "password";
    eye.setAttribute("aria-pressed", String(show));
    get("[data-slash]").setAttribute("opacity", show ? "1" : "0");
  };

  // Mount the authenticated destination only after Laravel confirms login.
  async function openDoor(destination) {
    if (matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    const portal = get(".portal");
    const frame = get(".facade");
    const pane = document.createElement("div");
    pane.style.cssText =
      "position:absolute;inset:0;overflow:hidden;pointer-events:none;background:#fcfcfc";
    pane.inert = true;
    pane.setAttribute("aria-hidden", "true");
    const page = document.createElement("iframe");
    page.title = "Dashboard preview";
    page.tabIndex = -1;
    page.style.cssText =
      "display:block;position:absolute;left:50%;top:50%;max-width:none;width:100%;height:100%;border:0;transform-origin:center;transform:translate(-50%,-50%)";

    const loaded = new Promise((resolve) => {
      page.onload = () => {
        try {
          const doc = page.contentDocument;
          resolve(
            Boolean(
              doc?.body &&
              doc.URL !== "about:blank" &&
              !doc.querySelector("[data-entry]") &&
              doc.body.childElementCount,
            ),
          );
        } catch {
          resolve(false);
        }
      };
      page.onerror = () => resolve(false);
    });
    page.src = destination;
    pane.append(page);
    portal.prepend(pane);
    if (!(await loaded)) return;
    await Promise.race([
      page.contentDocument.fonts.ready,
      new Promise((r) => setTimeout(r, 300)),
    ]);
    // await animate(
    //   get(".lever"),
    //   { rotate: [0, -28, -24, 0] },
    //   { duration: 0.32 },
    // );
    await Promise.all([
  // Hide login form smoothly
  animate(
    form,
    {
      opacity: [1, 0],
      scale: [1, 0.95],
      y: [0, 10],
    },
    {
      duration: 0.4,
      ease: "easeInOut",
    }
  ),

  // Rotate door handle
  animate(
    get(".lever"),
    {
      rotate: [0, -28, -24, 0],
    },
    {
      duration: 0.4,
    }
  ),
]);

form.style.visibility = "hidden";
    animate(get(".welcome"), { opacity: 0 }, { duration: 0.55 });
    await animate(
      get(".leaf"),
      { transform: ["rotateY(0deg)", "rotateY(-91deg)"] },
      { duration: 1.05, ease: [0.35, 0, 0.22, 1] },
    );

    const rect = portal.getBoundingClientRect();
    const box = frame.getBoundingClientRect();
    const cx = rect.left + rect.width / 2,
      cy = rect.top + rect.height / 2;
    const dx = innerWidth / 2 - cx,
      dy = innerHeight / 2 - cy;
    const zoom =
      Math.max(innerWidth / rect.width, innerHeight / rect.height, 1) * 1.01;
    frame.style.transformOrigin = cx - box.left + "px " + (cy - box.top) + "px";
    // Counter the camera zoom so dashboard text stays at its normal size.
    await animate(0, 1, {
      delay: 0.32,
      duration: 1.05,
      ease: [0.58, 0, 0.22, 1],
      onUpdate(t) {
        const scale = 1 + (zoom - 1) * t;
        frame.style.transform =
          "translate(" + dx * t + "px," + dy * t + "px) scale(" + scale + ")";
        page.style.width = Math.min(innerWidth, rect.width * scale) + "px";
        page.style.height = Math.min(innerHeight, rect.height * scale) + "px";
        page.style.transform = "translate(-50%,-50%) scale(" + 1 / scale + ")";
      },
    });
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (submit.disabled) return;
    submit.disabled = true;
    message.textContent = "";
    label.textContent = "Checking…";
    let result;
    try {
      const response = await fetch(form.action, {
        method: "POST",
        body: new FormData(form),
        credentials: "same-origin",
        headers: {
          Accept: "application/json",
          "X-Requested-With": "XMLHttpRequest",
        },
      });
      if (response.status === 419)
        throw new Error("Session expired. Reload this page.");
      if (response.status === 429)
        throw new Error("Too many attempts. Please wait and try again.");
      if (!response.headers.get("content-type")?.includes("application/json"))
        throw new Error(
          "Unexpected response. Reload and check the login controller.",
        );
      result = await response.json();
      if (!response.ok)
        throw new Error(
          Object.values(result.errors || {}).flat()[0] ||
            "Could not log in. Try again.",
        );
      if (
        result.authenticated !== true ||
        typeof result.redirect !== "string" ||
        new URL(result.redirect, location.href).origin !== location.origin
      )
        throw new Error("Could not verify sign-in. Reload this page.");
    } catch (error) {
      message.textContent =
        error instanceof TypeError
          ? "Connection failed. Please try again."
          : error.message;
      submit.disabled = false;
      label.textContent = "Open door & sign in";
      password.focus();
      return;
    }
    password.value = "";
    label.textContent = "Welcome back!";
    form.inert = true;
    try {
      await Promise.race([
        openDoor(result.redirect),
        new Promise((resolve) => setTimeout(resolve, 7000)),
      ]);
    } finally {
      location.replace(result.redirect);
    }
  });
}