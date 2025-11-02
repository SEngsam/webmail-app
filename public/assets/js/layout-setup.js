const htmlElement = document.documentElement;

// ---------- General Settings (non-sidebar) ----------
const settings = [
    { attribute: "data-layout", defaultValue: "vertical" },
    { attribute: "data-bs-theme", defaultValue: "light" },
    { attribute: "data-content-width", defaultValue: "default" },
    { attribute: "dir", defaultValue: "ltr" },
    { attribute: "data-theme-colors", defaultValue: "default" }
];

// ---------- Theme & Direction Functions ----------
function setTheme(value) {
    let theme = "";
    if (value === "auto") {
        theme = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
    } else {
        theme = value;
    }
    htmlElement.setAttribute("data-bs-theme", theme);
}

function setAndSaveAttribute(attr, value) {
    htmlElement.setAttribute(attr, value);
    localStorage.setItem(attr, value);
}

function updateLayoutDir(dir) {
    const bootstrapStyle = document.getElementById("bootstrap-style");
    const appStyle = document.getElementById("app-style");

    if (bootstrapStyle && appStyle) {
        if (dir === "rtl") {
            bootstrapStyle.href = bootstrapStyle.href.replace("bootstrap.min.css", "bootstrap-rtl.min.css");
            appStyle.href = appStyle.href.replace("app.min.css", "app-rtl.min.css");
        } else {
            bootstrapStyle.href = bootstrapStyle.href.replace("bootstrap-rtl.min.css", "bootstrap.min.css");
            appStyle.href = appStyle.href.replace("app-rtl.min.css", "app.min.css");
        }
    }
}

// ---------- Handle Radio Changes (non-sidebar) ----------
function handleRadioChange(e) {
    const { name, value } = e.target;
    switch (name) {
        case "data-bs-theme":
            setAndSaveAttribute("data-bs-theme", value);
            setTheme(value);
            break;
        case "data-layout":
            setAndSaveAttribute("data-layout", value);
            break;
        case "data-content-width":
            setAndSaveAttribute("data-content-width", value);
            break;
        case "dir":
            setAndSaveAttribute("dir", value);
            updateLayoutDir(value);
            break;
        case "data-theme-colors":
            setAndSaveAttribute("data-theme-colors", value);
            break;
    }
}

// ---------- Initialize Settings ----------
settings.forEach(setting => {
    const value = localStorage.getItem(setting.attribute) || setting.defaultValue;
    // htmlElement.setAttribute(setting.attribute, value);

    if (setting.attribute === "dir") updateLayoutDir(value);
    if (setting.attribute === "data-bs-theme") setTheme(value);

    const radioInput = document.querySelector(`input[name="${setting.attribute}"][value="${value}"]`);
    if (radioInput) radioInput.checked = true;
});

// ---------- Event Listeners ----------
document.querySelectorAll('.layout-customizer input[type="radio"]').forEach(input => {
    input.addEventListener("change", handleRadioChange);
});

// ---------- Theme Toggle Button ----------
const toggleMode = document.getElementById("toggleMode");
const lightModeButton = document.getElementById("lightModeBtn");
const darkModeButton = document.getElementById("darkModeBtn");

toggleMode?.addEventListener("click", () => {
    const currentTheme = htmlElement.getAttribute("data-bs-theme") === "light" ? "dark" : "light";
    setAndSaveAttribute("data-bs-theme", currentTheme);
    setTheme(currentTheme);

    if (currentTheme === "dark") {
        lightModeButton.classList.remove("active");
        darkModeButton.classList.add("active");
    } else {
        darkModeButton.classList.remove("active");
        lightModeButton.classList.add("active");
    }
});

// ---------- Reset Button ----------
const resetBtn = document.getElementById("resetBtn");
resetBtn?.addEventListener("click", () => {
    localStorage.clear();
    window.location.reload();
});
