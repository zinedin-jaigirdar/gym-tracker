/* ============================================================
   File: js/app.js
   Project: Gym Tracker
   Author: Zidane
   What it does: all the JavaScript (client side) for the site:
     1. Ajax autocomplete on the "Exercise" box (add, edit, search)
     2. Ajax username check on the register page
     3. "New code" button for the captcha
   Like Workshop 05, we use fetch() to call a PHP script and get JSON back.
   We never insert HTML strings: data is shown with textContent and lists are
   cleared with replaceChildren(), so no HTML/scripts
   from the database can run in the page (stops XSS).
   ============================================================ */


/* ---------- 1. Ajax autocomplete ---------- */
// Find every box that has data-autocomplete="ajax/autocomplete.php"
document.querySelectorAll("[data-autocomplete]").forEach(function (input) {
  const url = input.dataset.autocomplete;

  // Make an empty list under the box (Bootstrap "list-group")
  const list = document.createElement("div");
  list.className = "list-group autocomplete-list";
  input.after(list);

  let timer = null;

  // Every time the user types...
  input.addEventListener("input", function () {
    const keywords = input.value.trim();

    // Wait until 2 or more letters are typed (like Workshop 05 "going further")
    if (keywords.length < 2) {
      list.replaceChildren();
      return;
    }

    // Wait 250ms after the last key, so we don't call the server on every key
    clearTimeout(timer);
    timer = setTimeout(function () {
      // Call the server script, passing the keyword in the URL
      fetch(url + "?term=" + encodeURIComponent(keywords))
        // Convert the response to a JSON object
        .then(response => response.json())
        .then(names => {
          // Clear old suggestions
          list.replaceChildren();

          // Add one clickable item per suggestion
          names.forEach(function (name) {
            const item = document.createElement("button");
            item.type = "button";
            item.className = "list-group-item list-group-item-action";
            item.textContent = name;   // safe: shown as text, never as HTML

            // Clicking a suggestion fills in the box
            item.addEventListener("click", function () {
              input.value = name;
              list.replaceChildren();
            });
            list.appendChild(item);
          });
        })
        .catch(() => { list.replaceChildren(); });
    }, 250);
  });

  // Hide the list when the user presses Escape
  input.addEventListener("keydown", function (e) {
    if (e.key === "Escape") list.replaceChildren();
  });

  // Hide the list when the user clicks somewhere else
  document.addEventListener("click", function (e) {
    if (e.target !== input && !list.contains(e.target)) list.replaceChildren();
  });
});


/* ---------- 2. Ajax username check (register page) ---------- */
const usernameBox = document.querySelector("[data-check-username]");
if (usernameBox) {
  const help = document.getElementById("usernameHelp");
  let timer = null;

  usernameBox.addEventListener("input", function () {
    clearTimeout(timer);
    timer = setTimeout(function () {
      const name = usernameBox.value.trim();
      if (name === "") {
        help.textContent = "3-20 letters, numbers or _";
        help.className = "form-text";
        return;
      }

      // Ask the server if this username is free
      fetch(usernameBox.dataset.checkUsername + "?username=" + encodeURIComponent(name))
        .then(response => response.json())
        .then(answer => {
          if (!answer.valid) {
            help.textContent = "Use 3-20 letters, numbers or _";
            help.className = "form-text text-warning";
          } else if (answer.available) {
            help.textContent = "✓ " + name + " is available";
            help.className = "form-text text-success";
          } else {
            help.textContent = "✗ " + name + " is already taken";
            help.className = "form-text text-danger";
          }
        });
    }, 300);
  });
}


/* ---------- 3. New captcha code ---------- */
const newCaptcha = document.getElementById("newCaptcha");
if (newCaptcha) {
  newCaptcha.addEventListener("click", function () {
    // Adding the time to the URL makes the browser load a fresh image
    document.getElementById("captchaImage").src = "captcha.php?" + Date.now();
    document.getElementById("captcha").value = "";
  });
}
