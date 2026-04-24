<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sliding Banner</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
    background: #f8f9fa;
}

.banner {
    width: 100%;
    height: 400px;
    overflow: hidden;
    position: relative;
}

.slider {
    display: flex;
    width: 100%;
    height: 100%;
    transition: transform 0.8s ease-in-out;
}

.slide {
    min-width: 100%;
    height: 100%;
}

.slide img {
    width: 100%;
    height: 100%;
    object-fit: fill; /* 🔥 THIS is the key */
}

</style>
</head>
<body>

    <!-- 🔥 Banner -->
    <div class="banner">

        <div class="slider" id="slider">

            <div class="slide">
    <img src="{{ asset('images/banner1.png') }}">
</div>

<div class="slide">
    <img src="{{ asset('images/banner2.png') }}">
</div>

<div class="slide">
    <img src="{{ asset('images/banner3.png') }}">
</div>

<div class="slide">
    <img src="{{ asset('images/banner4.png') }}">
</div>

    <!-- 🔥 JS for Sliding -->
    <script>
        let index = 0;
        const slider = document.getElementById("slider");
        const totalSlides = document.querySelectorAll(".slide").length;

        setInterval(() => {
            index = (index + 1) % totalSlides;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }, 2000); // every 2 sec
    </script>

</body>
</html>