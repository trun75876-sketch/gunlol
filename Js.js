const themeToggle = document.getElementById("themeToggle");
const copyButton = document.getElementById("copyButton");
const copyText = document.getElementById("copyText");
const toast = document.getElementById("toast");

themeToggle?.addEventListener("click", () => {
  document.body.classList.toggle("light");
  themeToggle.textContent = document.body.classList.contains("light") ? "☾" : "◐";
});

copyButton?.addEventListener("click", async () => {
  const text = window.location.href;
  try {
    await navigator.clipboard.writeText(text);
    copyText.textContent = "COPIED!";
    toast.textContent = "Profile link copied";
  } catch {
    toast.textContent = "Copy is unavailable in this browser";
  }
  toast.classList.add("show");
  window.setTimeout(() => {
    toast.classList.remove("show");
    copyText.textContent = "COPY PROFILE LINK";
  }, 1800);
});
