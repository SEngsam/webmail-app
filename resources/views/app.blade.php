<!DOCTYPE html>
<html lang="en" data-layout="horizontal" data-topbar-theme="dark" data-bs-theme="light" data-content-width="default"
    dir="ltr" data-theme-colors="default">

<head>
    <meta charset="utf-8" />
    <title>WebMail Client - Prototype version</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta content="Admin & Dashboards Template" name="description" />
    <meta content="Pixeleyez" name="author" />

    <link rel="shortcut icon" href="{{ asset('/assets/images/favicon.png') }}">

    <link rel="preload" href="{{ asset('assets/css/bootstrap.min.css') }}" as="style">
    <link rel="preload" href="{{ asset('assets/css/app.min.css') }}" as="style">

    <link href="{{ asset('assets/libs/nouislider/nouislider.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css">

     <script>
        const theme = localStorage.getItem("data-bs-theme") || "light";
        const dir = localStorage.getItem("dir") || "ltr";

        document.documentElement.setAttribute("data-bs-theme", theme);
        document.documentElement.setAttribute("dir", dir);

        const bootstrapStyle = document.getElementById("bootstrap-style");
        const appStyle = document.getElementById("app-style");

        if (bootstrapStyle && appStyle && dir === "rtl") {
            bootstrapStyle.href = bootstrapStyle.href.replace("bootstrap.min.css", "bootstrap-rtl.min.css");
            appStyle.href = appStyle.href.replace("app.min.css", "app-rtl.min.css");
        }
    </script>

    @routes
    @inertiaHead
</head>

<body>
    @inertia

    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}" defer></script>
    <script type="module" defer src="{{ Vite::asset('resources/js/app.js') }}"></script>
</body>

</html>
