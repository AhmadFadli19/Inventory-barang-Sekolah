<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Css -->
    <link rel="stylesheet" href="{{ asset('dist/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/all.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,400i,600,600i,700,700i" rel="stylesheet">
    <title>Forms | Admin</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        @media print {
            #hidden {
                display: none;
            }

            #laporan-title {
                display: block;
                position: relative;
            }

            #sidebar {
                display: none;
            }

            #print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="mx-auto bg-grey-lightest">
    <!--Screen-->
    <div class="min-h-screen flex flex-col">
        <!--Header Section Starts Here-->
        <header class="bg-nav">
            <div class="flex justify-between">
                <div class="p-1 mx-3 inline-flex items-center">
                    <i id="hidden" class="fas fa-bars pr-2 text-white" onclick="sidebarToggle()"></i>
                    <h1 class="text-white p-2">Inventory Barang SMKN 64 Jakarta</h1>
                </div>
                <div class="p-1 flex flex-row items-center">
                </div>
                <div class="items-center flex flex-row p-1">
                    <img src="https://www.smkn64-jkt.sch.id/media_library/images/73f185aa9386a6444d0256aadc61372d.png" class="inline-block h-10 w-10 rounded-full" alt="">
                </div>
            </div>
        </header>
        <!--/Header-->

        <!--/siedebar-->
        @include('components/sidebar')

    <div class="mt-3 container">
        @yield('content')
    </div>

    <script src="{{ asset('main.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const imageModal = document.getElementById("imageModal");
            const modalImage = document.getElementById("modalImage");
            const closeModalBtn = document.getElementById("closeModalBtn");
            const imageContainer = document.getElementById("imageContainer");
            const zoomableImages = document.querySelectorAll('.zoomable-image');

            let isDragging = false;
            let startX, startY, initialX, initialY;
            let scale = 1;
            let translateX = 0;
            let translateY = 0;

            // Function to open modal with the selected image
            zoomableImages.forEach(image => {
                image.addEventListener('click', function () {
                    modalImage.src = this.src;
                    modalImage.alt = this.alt;
                    scale = 1;
                    translateX = 0;
                    translateY = 0;
                    modalImage.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px)`;
                    imageModal.classList.remove("hidden");
                });
            });

            // Zoom In/Out with Scroll
            imageContainer.addEventListener("wheel", function (e) {
                e.preventDefault();
                const delta = e.deltaY > 0 ? -0.1 : 0.1;
                scale += delta;
                scale = Math.min(Math.max(.5, scale), 3); // Restrict scale between 0.5x and 3x
                modalImage.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px)`;
            });

            // Drag Image
            modalImage.addEventListener("mousedown", function (e) {
                isDragging = true;
                startX = e.clientX;
                startY = e.clientY;
                initialX = translateX;
                initialY = translateY;
                modalImage.style.cursor = "grabbing";
            });

            document.addEventListener("mousemove", function (e) {
                if (isDragging) {
                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;
                    translateX = initialX + dx;
                    translateY = initialY + dy;
                    modalImage.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px)`;
                }
            });

            document.addEventListener("mouseup", function () {
                isDragging = false;
                modalImage.style.cursor = "grab";
            });

            // Close Modal
            closeModalBtn.addEventListener("click", function () {
                imageModal.classList.add("hidden");
            });

            // Optional: Close modal when clicking outside the image
            imageModal.addEventListener("click", function (e) {
                if (e.target === imageModal) {
                    imageModal.classList.add("hidden");
                }
            });
        });

    </script>
</body>
</html>