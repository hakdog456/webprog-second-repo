
// Button Functions 

// NAV BUTTON FUNCTION
const navBurger = document.querySelector(".burgerMenuBtn")
const navSlide = document.querySelector(".navMobileSlide")

if (navBurger && navSlide) {
  navBurger.addEventListener("click", () => {
    navSlide.classList.toggle("appear")
    navBurger.classList.toggle("burgerActive")
  })
}

// ---------- TOASTS (replaces blocking alert()) ----------
// showToast("Saved!", "success" | "error" | "info")
function showToast(message, type) {
  let host = document.querySelector(".toastHost")
  if (!host) {
    host = document.createElement("div")
    host.className = "toastHost"
    document.body.appendChild(host)
  }
  const toast = document.createElement("div")
  toast.className = "toast toast--" + (type || "info")
  toast.setAttribute("role", "status")
  const msg = document.createElement("span")
  msg.className = "toast__msg"
  msg.textContent = message
  const close = document.createElement("button")
  close.className = "toast__close"
  close.setAttribute("aria-label", "Dismiss message")
  close.textContent = "\u00d7"
  toast.appendChild(msg)
  toast.appendChild(close)
  host.appendChild(toast)
  // trigger the slide-in on the next frame
  requestAnimationFrame(() => toast.classList.add("toast--show"))
  let hideTimer = setTimeout(hide, 4200)
  function hide() {
    clearTimeout(hideTimer)
    toast.classList.remove("toast--show")
    toast.addEventListener("transitionend", () => toast.remove(), { once: true })
  }
  close.addEventListener("click", hide)
}

// jbFlash: stash a message before navigating (PHP echo blocks use this),
// then the NEXT page shows it as a toast on load.
function jbFlash(message, type) {
  try { sessionStorage.setItem("jb_flash", JSON.stringify({ m: message, t: type || "error" })) } catch (e) {}
}
document.addEventListener("DOMContentLoaded", () => {
  try {
    const raw = sessionStorage.getItem("jb_flash")
    if (raw) {
      sessionStorage.removeItem("jb_flash")
      const f = JSON.parse(raw)
      showToast(f.m, f.t)
    }
  } catch (e) {}
})
// ---------- SKIP LINK TARGET ----------
// Pages don't all share a <main> wrapper, so tag the first real content
// element after the nav with #mainContent for the skip link.
(function () {
  if (document.getElementById("mainContent")) return
  const nav = document.querySelector(".nav")
  if (!nav) return
  let el = nav.nextElementSibling
  while (el && el.classList.contains("navMobileSlide")) el = el.nextElementSibling
  if (el) el.id = "mainContent"
  // fall back to the footer nav's previous sibling if content follows nav oddly
  if (el && !el.querySelector) return
})()
