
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

// ---------- AUTH PROMPT MODAL ----------
// Guest tries to do something account-only (like a pet) -> modal offering
// Log In or Create Account instead of a toast they can't act on.
function jbAuthPrompt(message) {
  // one modal at a time
  const existing = document.querySelector(".jb-auth-overlay")
  if (existing) existing.remove()

  const overlay = document.createElement("div")
  overlay.className = "jb-auth-overlay"

  const modal = document.createElement("div")
  modal.className = "jb-auth-modal"
  modal.setAttribute("role", "dialog")
  modal.setAttribute("aria-modal", "true")
  modal.setAttribute("aria-label", "Log in required")

  const msg = document.createElement("p")
  msg.className = "jb-auth-msg"
  msg.textContent = message || "You need an account to do that."

  const btnRow = document.createElement("div")
  btnRow.className = "jb-auth-btns"

  const loginBtn = document.createElement("a")
  loginBtn.className = "jb-auth-btn jb-auth-btn--login"
  loginBtn.href = "login.php"
  loginBtn.textContent = "Log In"

  const signupBtn = document.createElement("a")
  signupBtn.className = "jb-auth-btn jb-auth-btn--signup"
  signupBtn.href = "sign-up.php"
  signupBtn.textContent = "Create Account"

  const close = document.createElement("button")
  close.className = "jb-auth-close"
  close.setAttribute("aria-label", "Close")
  close.textContent = "\u00d7"

  btnRow.appendChild(loginBtn)
  btnRow.appendChild(signupBtn)
  modal.appendChild(close)
  modal.appendChild(msg)
  modal.appendChild(btnRow)
  overlay.appendChild(modal)
  document.body.appendChild(overlay)
  requestAnimationFrame(() => overlay.classList.add("jb-auth-overlay--show"))

  let lastFocus = document.activeElement
  const hide = () => {
    overlay.classList.remove("jb-auth-overlay--show")
    overlay.addEventListener("transitionend", () => overlay.remove(), { once: true })
    if (lastFocus && lastFocus.focus) lastFocus.focus()
  }
  close.addEventListener("click", hide)
  overlay.addEventListener("click", (e) => { if (e.target === overlay) hide() })
  document.addEventListener("keydown", function onKey(e) {
    if (e.key === "Escape") { hide(); document.removeEventListener("keydown", onKey) }
  })
  loginBtn.focus()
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
