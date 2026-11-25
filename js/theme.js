/* Task 2 – style modifications with JavaScript.
   Include in <head> of EVERY page (without defer) so the saved theme is applied before the page is drawn:
   <script src="js/theme.js"></script>   and   <link rel="stylesheet" href="css/dark.css"> after style.css */

var THEME_KEY = "hypestep-theme";
var LAYOUT_KEY = "hypestep-layout";

function saveSetting(key, value) {
  try { localStorage.setItem(key, value); } catch (e) { /* storage not available: ignore */ }
}

function loadSetting(key) {
  try { return localStorage.getItem(key); } catch (e) { return null; }
}

/* mode = "dark" or "light" */
function setTheme(mode) {
  document.documentElement.classList.toggle("dark", mode === "dark");
  saveSetting(THEME_KEY, mode);
  var btn = document.getElementById("theme-toggle");
  if (btn) {
    btn.textContent = mode === "dark" ? "Light mode" : "Dark mode";
    btn.setAttribute("aria-pressed", mode === "dark");
  }
}

function toggleTheme() {
  var isDark = document.documentElement.classList.contains("dark");
  setTheme(isDark ? "light" : "dark");
}

/* mode = "vertical" (smartphone) or "horizontal" (computer) */
function setLayout(mode) {
  document.documentElement.classList.toggle("vertical", mode === "vertical");
  saveSetting(LAYOUT_KEY, mode);
  var btn = document.getElementById("layout-toggle");
  if (btn) {
    btn.textContent = mode === "vertical" ? "Horizontal layout" : "Vertical layout";
  }
}

function toggleLayout() {
  var isVertical = document.documentElement.classList.contains("vertical");
  setLayout(isVertical ? "horizontal" : "vertical");
}

/* apply saved settings immediately (this runs while <head> is parsed, so there is no flash) */
(function () {
  if (loadSetting(THEME_KEY) === "dark") { document.documentElement.classList.add("dark"); }
  if (loadSetting(LAYOUT_KEY) === "vertical") { document.documentElement.classList.add("vertical"); }
})();

/* add the two buttons to the navigation once the page exists */
document.addEventListener("DOMContentLoaded", function () {
  var box = document.createElement("div");
  box.className = "theme-controls";

  var themeBtn = document.createElement("button");
  themeBtn.type = "button";
  themeBtn.id = "theme-toggle";
  themeBtn.addEventListener("click", toggleTheme);

  var layoutBtn = document.createElement("button");
  layoutBtn.type = "button";
  layoutBtn.id = "layout-toggle";
  layoutBtn.className = "button-outline";
  layoutBtn.addEventListener("click", toggleLayout);

  box.appendChild(themeBtn);
  box.appendChild(layoutBtn);
  box.classList.add("theme-floating");      // small floating box, so no HTML has to be changed on any page
  document.body.appendChild(box);

  setTheme(document.documentElement.classList.contains("dark") ? "dark" : "light");
  setLayout(document.documentElement.classList.contains("vertical") ? "vertical" : "horizontal");
});
