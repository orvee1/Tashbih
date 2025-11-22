{{-- resources/views/client/category.blade.php --}}
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }} - দৈনন্দিন তাসবিহ</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#007bff">

    <style>
        :root {
            --primary-color: #007bff;
            --dark-blue: #00008B;
            --light-blue: #ADD8E6;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --text-color: #333;
            --border-color: #e0e0e0;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 0 15px;
            overflow-x: hidden;
            padding-bottom: 150px;
        }

        h1 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .category-subtitle {
            text-align: center;
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 15px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 10px;
            font-size: 0.9rem;
            color: var(--primary-color);
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .accordion-header {
            background-color: var(--primary-color);
            color: white;
            cursor: pointer;
            padding: 18px 20px;
            width: 100%;
            border: none;
            text-align: right;
            outline: none;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .accordion-header:hover,
        .accordion-header.active {
            background-color: #0056b3;
        }

        .accordion-header .target-count {
            font-size: 0.95rem;
            font-weight: normal;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 2px 8px;
            border-radius: 5px;
        }

        .accordion-header::before {
            content: '+';
            font-size: 1.5rem;
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .accordion-header.active::before {
            content: '−';
            transform: rotate(180deg);
        }

        .accordion-content {
            padding: 0 18px;
            background-color: var(--card-bg);
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            border: 1px solid var(--border-color);
            border-top: none;
            border-radius: 0 0 8px 8px;
        }

        .content-inner {
            padding: 20px 0;
        }

        .fajilot {
            font-style: italic;
            border-left: 4px solid var(--primary-color);
            padding-left: 10px;
            margin: 15px 0;
        }

        .arabic-dua {
            font-size: 2.2rem;
            text-align: right;
            direction: rtl;
            margin: 20px 0;
            line-height: 1.8;
            font-family: 'Noto Naskh Arabic', 'Times New Roman', serif;
        }

        .bangla-dua {
            margin-bottom: 25px;
        }

        #floating-counter-btn {
            width: 120px;
            height: 120px;
            background-color: #28a745;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            position: fixed;
            z-index: 1000;
            left: 20px;
            bottom: 20px;
            display: none;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            touch-action: none;
            transition: background-color 0.3s;
        }

        #floating-counter-btn:active {
            background-color: #218838;
        }

        .current-count {
            display: block;
            font-size: 2rem;
            margin-top: 5px;
        }

        .ripple {
            position: fixed;
            border-radius: 50%;
            transform: scale(0);
            animation: ripple-effect 0.8s linear;
            pointer-events: none;
            z-index: 999;
        }

        @keyframes ripple-effect {
            0% {
                transform: scale(0);
                opacity: 1;
                background-color: var(--dark-blue);
            }

            50% {
                background-color: var(--light-blue);
            }

            100% {
                transform: scale(50);
                opacity: 0;
                background-color: var(--light-blue);
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <a href="{{ route('client.home') }}" class="back-link">← সব ক্যাটাগরি</a>

        <h1>{{ $category->name }}</h1>


        @if ($duas->isEmpty())
            <p style="text-align:center; margin-top:30px; color:#666; font-size:0.95rem;">
                এই ক্যাটাগরির অধীনে এখনও কোনো দোয়া যুক্ত করা হয়নি।
            </p>
        @else
            @foreach ($duas as $dua)
                <div class="dua-item">
                    <button class="accordion-header">
                        {{ $dua->title_dua }}
                        @if ($dua->target_count > 0)
                            <span class="target-count">
                                ({{ $dua->target_count }})
                            </span>
                        @endif
                    </button>

                    <div class="accordion-content">
                        <div class="content-inner">
                            @if ($dua->fajilot)
                                <p class="fajilot">
                                    <strong>ফজিলত:</strong>
                                    {{ $dua->fajilot }}
                                </p>
                            @endif

                            @if ($dua->arabic_dua)
                                <p class="arabic-dua">
                                    {!! nl2br(e($dua->arabic_dua)) !!}
                                </p>
                            @endif

                            @if ($dua->bangla_translation)
                                <p class="bangla-dua">
                                    <strong>বাংলা অনুবাদ:</strong>
                                    {!! nl2br(e($dua->bangla_translation)) !!}
                                </p>
                            @endif

                            @if ($dua->reference)
                                <p class="bangla-dua" style="font-size: 0.9rem; color:#555; margin-top:-10px;">
                                    <strong>রেফারেন্স:</strong>
                                    {{ $dua->reference }}
                                </p>
                            @endif

                            <div class="counter-storage" data-target="{{ $dua->target_count ?? 0 }}" data-count="0">
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <button id="floating-counter-btn">
        গণনা
        <span class="current-count">0</span>
    </button>

    <script>
        const beepAudio = new Audio(
            "data:audio/wav;base64,UklGRlAIAABXQVZFZm10IBAAAAABAAEAgD4AAAB9AAACABAAZGF0YQQAAAAA//8/f/j/4v/b/9P/yv/G/8L/vv+3/7L/q/+i/6D/nP+Y/5T/kv+Q/43/i/+H/4T/gv99/3v/cv9w/2v/Z/9j/2H/X/9b/1j/VP9T/0//T/9N/0s/S/9J/0f/RP9C/0E/P/89/zv/Of83/zT/NP8z/zL/Lf8r/yv/KP8n/yY/Jv8l/yT/Iv8h/yD/H/8d/xz/G/8Z/xb/Ff8U/xP/Ev8R/xD/Dv8N/wv/C/8K/wn/CP8G/wX/BP8C/wL/Af8A/wD//P/6//n/+f/3//b/9v/1//T/8//y//H/8P/v/+7/7f/t/+z/7P/r/+r/6f/o/+f/5v/l/+T/4//i/+H/4P/f/9//3f/c/9v/2v/Z/9j/1v/V/9T/0//R/9D/z//N/8v/yv/J/8f/wv/B/7//vP+7/7n/t/+y/7H/q/+o/6b/pP+c/5n/l/+W/5T/kv+R/4//jP+L/4n/hf+E/4L/gP9+/3v/d/9z/27/a/9o/2b/Y/9f/1z/Wv9Y/1b/VP9R/1D/T/9O/0z/S/9K/0k/SP9H/0X/Qv9B/z//Pv89/zr/Of83/zP/Mv8x/y//L/8r/yn/KP8n/yb/Jf8j/yL/If8f/x3/HP8b/xn/F/8V/xP/E/8S/xH/EP8O/w7/Df8L/wr/Cf8H/wX/BP8E/wL/Af8A//3//f/6//n/+P/3//b/9f/0//T/8//y//D/8P/v/+3/7f/s/+v/6v/q/+n/6P/n/+b/5f/k/+P/4v/h/+D/3//d/9z/2//Z/9n/2P/X/9b/1V/U/9P/0f/Q/8//zf/M/8r/yf/H/8f/wv/B/77/uv+6/7n/tv+z/7H/rP+q/6j/pv+k/53/mv+Z/5f/lv+U/5P/kf+Q/4//jf+M/4v/if+H/4T/gv+C/4D/fv97/3f/cv9v/2v/Z/9m/2L/Xv9c/1r/WP9W/1T/Uv9R/0//T/9N/0v/Sv9J/0f/Rf9E/0L/QP8//z3/O/86/zn/Nv80/zL/Mf8v/yv/Kf8o/yf/J/8m/yX/I/8i/yH/H/8d/xv/Gv8Z/xb/Ff8U/xP/Ev8R/w//Df8N/wv/Cv8J/wf/Bv8F/wT/Av8B/wD/AP/9//v/+v/5//j/9//w"
        );

        const allHeaders = document.querySelectorAll(".accordion-header");
        const allContents = document.querySelectorAll(".accordion-content");
        const floatingBtn = document.getElementById('floating-counter-btn');

        let activeCounterStorage = null;
        let isDragging = false;
        let dragStartX, dragStartY;
        let btnStartX, btnStartY;

        allHeaders.forEach(header => {
            header.addEventListener("click", function() {
                const content = this.nextElementSibling;
                const isCurrentlyOpen = content.style.maxHeight;

                if (activeCounterStorage) {
                    activeCounterStorage.dataset.count = floatingBtn.dataset.count || '0';
                }

                allContents.forEach(item => {
                    item.style.maxHeight = null;
                });
                allHeaders.forEach(h => h.classList.remove("active"));

                if (!isCurrentlyOpen) {
                    content.style.maxHeight = content.scrollHeight + "px";
                    this.classList.add("active");

                    activeCounterStorage = content.querySelector('.counter-storage');
                    floatingBtn.style.display = 'block';

                    floatingBtn.dataset.target = activeCounterStorage.dataset.target || '0';
                    floatingBtn.dataset.count = activeCounterStorage.dataset.count || '0';
                    floatingBtn.querySelector('.current-count').innerText =
                        activeCounterStorage.dataset.count || '0';
                } else {
                    floatingBtn.style.display = 'none';
                    activeCounterStorage = null;
                }
            });
        });

        floatingBtn.addEventListener("click", function(event) {
            if (isDragging) {
                isDragging = false;
                return;
            }
            if (!activeCounterStorage) return;

            let currentCount = parseInt(this.dataset.count || '0', 10);
            const targetCount = parseInt(this.dataset.target || '0', 10);
            currentCount++;

            this.dataset.count = currentCount;
            activeCounterStorage.dataset.count = currentCount;
            this.querySelector(".current-count").innerText = currentCount;

            if (targetCount > 0 && currentCount === targetCount) {
                beepAudio.play();
                this.dataset.count = 0;
                activeCounterStorage.dataset.count = 0;
                setTimeout(() => {
                    this.querySelector(".current-count").innerText = 0;
                }, 500);
            }

            createRipple(event);
        });

        function createRipple(event) {
            const ripple = document.createElement("span");
            ripple.classList.add("ripple");
            const x = event.clientX;
            const y = event.clientY;
            ripple.style.left = x + "px";
            ripple.style.top = y + "px";
            document.body.appendChild(ripple);
            setTimeout(() => ripple.remove(), 800);
        }

        floatingBtn.addEventListener('mousedown', function(e) {
            isDragging = false;
            dragStartX = e.clientX;
            dragStartY = e.clientY;
            btnStartX = floatingBtn.offsetLeft;
            btnStartY = floatingBtn.offsetTop;

            document.addEventListener('mousemove', onMouseMove);
            document.addEventListener('mouseup', onMouseUp);
        });

        function onMouseMove(e) {
            isDragging = true;
            let dx = e.clientX - dragStartX;
            let dy = e.clientY - dragStartY;

            let newLeft = Math.max(0, btnStartX + dx);
            let newTop = Math.max(0, btnStartY + dy);
            newLeft = Math.min(window.innerWidth - floatingBtn.offsetWidth, newLeft);
            newTop = Math.min(window.innerHeight - floatingBtn.offsetHeight, newTop);

            floatingBtn.style.left = newLeft + 'px';
            floatingBtn.style.top = newTop + 'px';
            floatingBtn.style.bottom = 'auto';
        }

        function onMouseUp() {
            document.removeEventListener('mousemove', onMouseMove);
            document.removeEventListener('mouseup', onMouseUp);
        }

        floatingBtn.addEventListener('touchstart', function(e) {
            isDragging = false;
            const touch = e.touches[0];
            dragStartX = touch.clientX;
            dragStartY = touch.clientY;
            btnStartX = floatingBtn.offsetLeft;
            btnStartY = floatingBtn.offsetTop;

            document.addEventListener('touchmove', onTouchMove, {
                passive: false
            });
            document.addEventListener('touchend', onTouchEnd);
        }, {
            passive: false
        });

        function onTouchMove(e) {
            isDragging = true;
            e.preventDefault();
            const touch = e.touches[0];
            let dx = touch.clientX - dragStartX;
            let dy = touch.clientY - dragStartY;

            let newLeft = Math.max(0, btnStartX + dx);
            let newTop = Math.max(0, btnStartY + dy);
            newLeft = Math.min(window.innerWidth - floatingBtn.offsetWidth, newLeft);
            newTop = Math.min(window.innerHeight - floatingBtn.offsetHeight, newTop);

            floatingBtn.style.left = newLeft + 'px';
            floatingBtn.style.top = newTop + 'px';
            floatingBtn.style.bottom = 'auto';
        }

        function onTouchEnd() {
            document.removeEventListener('touchmove', onTouchMove);
            document.removeEventListener('touchend', onTouchEnd);
        }

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(function(reg) {
                        console.log('ServiceWorker registered:', reg.scope);
                    })
                    .catch(function(error) {
                        console.log('ServiceWorker registration failed:', error);
                    });
            });
        }
    </script>

</body>

</html>
