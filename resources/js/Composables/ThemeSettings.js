import { ref, watch } from "vue";

export function useThemeSettings() {
    const theme = ref(localStorage.getItem("data-bs-theme") || "light");
    const dir = ref(localStorage.getItem("dir") || "ltr");

    function setTheme(value) {
        theme.value = value === "auto"
            ? window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"
            : value;
        document.documentElement.setAttribute("data-bs-theme", theme.value);
        localStorage.setItem("data-bs-theme", theme.value);
    }

    function updateLayoutDir(value) {
        const bootstrapStyle = document.getElementById("bootstrap-style");
        const appStyle = document.getElementById("app-style");
        if (!bootstrapStyle || !appStyle) return;

        if (value === "rtl") {
            bootstrapStyle.href = bootstrapStyle.href.replace("bootstrap.min.css", "bootstrap-rtl.min.css");
            appStyle.href = appStyle.href.replace("app.min.css", "app-rtl.min.css");
        } else {
            bootstrapStyle.href = bootstrapStyle.href.replace("bootstrap-rtl.min.css", "bootstrap.min.css");
            appStyle.href = appStyle.href.replace("app-rtl.min.css", "app.min.css");
        }
        document.documentElement.setAttribute("dir", value);
        localStorage.setItem("dir", value);
    }

    function handleReset() {
        localStorage.clear();
        window.location.reload();
    }

    // Watchers لتحديث الصفحة عند تغيير المستخدم للثيم أو الاتجاه
    watch(theme, (val) => {
        document.documentElement.setAttribute("data-bs-theme", val);
        localStorage.setItem("data-bs-theme", val);
    });

    watch(dir, (val) => {
        updateLayoutDir(val);
    });

    return {
        theme,
        dir,
        setTheme,
        updateLayoutDir,
        handleReset
    };
}
