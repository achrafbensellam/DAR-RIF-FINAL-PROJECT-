import { animate } from "motion";

const root = document.querySelector("[data-signup]");
if (root) register(root);

function register(root) {
  const form = root.querySelector("form");
  const submit = form.querySelector('[type="submit"]');
  const label = submit.querySelector("span");
  const errors = form.querySelector('[role="alert"]');

  for (const button of form.querySelectorAll("[data-toggle]")) {
    button.hidden = false;
    button.addEventListener("click", () => {
      const input = button.previousElementSibling;
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      button.setAttribute("aria-pressed", String(show));
      button
        .querySelector("[data-line]")
        .setAttribute("opacity", show ? "1" : "0");
    });
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (submit.disabled) return;
    errors.replaceChildren();
    form
      .querySelectorAll("[aria-invalid]")
      .forEach((el) => el.removeAttribute("aria-invalid"));
    const data = new FormData(form);
    data.set("phone", data.get("phone").replace(/[\s()-]/g, ""));
    if (data.get("password") !== data.get("password_confirmation")) {
      errors.textContent = "The two passwords must match.";
      form.elements.password_confirmation.focus();
      return;
    }
    submit.disabled = true;
    label.textContent = "Creating account…";
    let url;
    try {
      const response = await fetch(form.action, {
        method: "POST",
        body: data,
        credentials: "same-origin",
        headers: {
          Accept: "application/json",
          "X-Requested-With": "XMLHttpRequest",
        },
      });
      if (response.status === 419)
        throw new Error("Session expired. Reload this page.");
      if (response.status === 429)
        throw new Error("Please wait before trying again.");
      if (!response.headers.get("content-type")?.includes("application/json"))
        throw new Error("Unexpected response. Reload and check your account.");
      const result = await response.json();
      if (response.status === 422 && result.errors) {
        for (const [field, messages] of Object.entries(result.errors)) {
          const control = form.elements.namedItem(field);
          control?.setAttribute?.("aria-invalid", "true");
          const p = document.createElement("p");
          p.textContent = messages[0];
          errors.append(p);
        }
        errors.focus();
        return;
      }
      if (
        !response.ok ||
        result.registered !== true ||
        typeof result.redirect !== "string" ||
        !result.redirect
      )
        throw new Error(
          "We couldn't confirm registration. Check your account.",
        );
      const target = new URL(result.redirect, location.href);
      if (target.origin !== location.origin)
        throw new Error("Invalid destination.");
      url = target.href;
    } catch (err) {
      errors.textContent =
        err instanceof TypeError
          ? "Connection lost. Check your account before retrying."
          : err.message;
      errors.focus();
      return;
    } finally {
      if (!url) {
        submit.disabled = false;
        label.textContent = "Create account";
      }
    }

    form.elements.password.value = form.elements.password_confirmation.value =
      "";
    form.inert = true;
    label.textContent = "Account created";
    try {
      if (!matchMedia("(prefers-reduced-motion: reduce)").matches)
        await Promise.race([
          handover(root, data.get("role")),
          new Promise((resolve) => setTimeout(resolve, 4800)),
        ]);
    } finally {
      location.replace(url);
    }
  });
}

async function handover(root, role) {
  const get = (s) => root.querySelector(s);
  const photo = get(".photo"),
    scene = get(".scene"),
    keys = get("[data-keys]");
  const front = get("[data-front]"),
    back = get("[data-back]"),
    shadow = get("[data-shadow]");
  const notice = get("[data-success]");
  const img = scene.querySelector("img");
  if (!img.complete || !img.naturalWidth) return;
  // Fit the camera to the hands. The full artwork and SVG share one coordinate system.
  const start = scene.getBoundingClientRect();
  const w = Math.max(innerWidth / 0.64, (innerHeight * 1672) / 941) * 1.08;
  const h = (w * 941) / 1672;
  const mobile = matchMedia("(max-width:999px)").matches;
  await animate(get(".card"), { opacity: 0, y: 12 }, { duration: 0.32 });
  document.body.style.overflow = "hidden";
  Object.assign(photo.style, {
    position: "fixed",
    inset: "0",
    width: "100%",
    height: "100%",
    zIndex: "20",
  });
  Object.assign(scene.style, {
    left: "0",
    top: "0",
    width: w + "px",
    height: h + "px",
    transformOrigin: "0 0",
    transform: "none",
  });
  const x = innerWidth / 2 - (w * 538) / 1672;
  const y = Math.min(
    0,
    Math.max(innerHeight - h, innerHeight * 0.48 - (h * 408) / 941),
  );
  const end = "translate(" + x + "px," + y + "px)";
  const begin = mobile
    ? end
    : "translate(" +
      start.left +
      "px," +
      start.top +
      "px) scale(" +
      start.width / w +
      "," +
      start.height / h +
      ")";
  if (mobile) animate(photo, { opacity: [0.2, 1] }, { duration: 0.35 });
  await animate(
    scene,
    { transform: [begin, end] },
    { duration: 0.65, ease: [0.22, 0.72, 0.24, 1] },
  );
  // Gravity until the tip touches the palm, then pivot the ring around that contact point.
  await animate(0, 1, {
    duration: 0.32,
    ease: "linear",
    onUpdate(t) {
      keys.setAttribute(
        "transform",
        "translate(538 " + (357 + 30 * t * t) + ")",
      );
      shadow.setAttribute("opacity", String(0.05 + 0.36 * t * t));
    },
  });
  await animate(0, 1, {
    duration: 0.53,
    ease: [0.45, 0, 0.22, 1],
    onUpdate(t) {
      const angle = 86 * t + Math.sin(Math.PI * t) * 3;
      const a = (angle * Math.PI) / 180;
      keys.setAttribute(
        "transform",
        "translate(" +
          (538 + 30 * Math.sin(a)) +
          " " +
          (387 + 8 * t + 52 * (1 - Math.cos(a))) +
          ") rotate(" +
          angle +
          ")",
      );
      front.setAttribute(
        "transform",
        "translate(3 18) rotate(" + (-14 + 18 * t) + ")",
      );
      back.setAttribute(
        "transform",
        "translate(-3 18) rotate(" + (14 - 17 * t) + ")",
      );
    },
  });
  notice.textContent =
    role === "owner"
      ? "Account created · Owner approval pending"
      : "Welcome to DarRif!";
  notice.hidden = false;
  await animate(notice, { opacity: [0, 1], y: [12, 0] }, { duration: 0.3 });
  await new Promise((r) => setTimeout(r, 850));
}
