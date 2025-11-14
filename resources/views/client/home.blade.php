<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>আমার দৈনন্দিন তাসবিহ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        slate: tailwind.colors.slate,
                        sky: tailwind.colors.sky,
                        emerald: tailwind.colors.emerald,
                        teal: tailwind.colors.teal,
                    }
                }
            }
        }
    </script>

    <style>
        .ripple {
            position: fixed;
            border-radius: 50%;
            transform: scale(0);
            animation: ripple-effect 0.8s ease-out;
            pointer-events: none;
            z-index: 40;
        }

        @keyframes ripple-effect {
            0% {
                transform: scale(0);
                opacity: 0.8;
                background-color: rgba(56, 189, 248, 0.5);
                /* sky-400 */
            }

            50% {
                background-color: rgba(45, 212, 191, 0.3);
                /* teal-400 */
            }

            100% {
                transform: scale(30);
                opacity: 0;
                background-color: rgba(226, 232, 240, 0.1);
                /* slate-200-ish */
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-b from-slate-100 via-slate-50 to-slate-100 text-slate-800">

    {{-- Top bar --}}
    <header class="border-b border-slate-200 bg-white/90 backdrop-blur sticky top-0 z-30 shadow-sm">
        <div class="max-w-3xl mx-auto px-4 py-3 flex items-center justify-between">
            <div>
                <h1 class="text-lg font-semibold text-slate-900">
                    দৈনন্দিন তাসবিহ
                </h1>
                <p class="text-xs text-slate-500">
                    আপনার ব্যক্তিগত ডিজিটাল তাসবিহ ও দোয়া কালেকশন
                </p>
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main class="max-w-3xl mx-auto px-4 py-6 pb-28">
        @if ($categories->isEmpty())
            <div class="mt-16 text-center">
                <p class="text-slate-500 text-sm">
                    এখনও কোনো দোয়া যুক্ত করা হয়নি। পরে এখানে ক্যাটাগরি ও দোয়া দেখতে পাবেন।
                </p>
            </div>
        @else
            @foreach ($categories as $category)
                <section class="mb-8">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="h-5 w-0.5 rounded-full bg-teal-400/80"></div>
                        <h2 class="text-slate-800 font-semibold text-base">
                            {{ $category->name }}
                        </h2>
                    </div>

                    <div class="space-y-3">
                        @foreach ($category->duas as $dua)
                            <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                                <button type="button"
                                    class="accordion-header w-full flex items-center justify-between px-4 py-3 text-left text-sm font-medium text-slate-800 bg-slate-50 hover:bg-sky-50 transition">
                                    <span class="flex-1">
                                        {{ $dua->title_dua }}
                                    </span>
                                    @if ($dua->target_count > 0)
                                        <span
                                            class="ml-3 inline-flex items-center rounded-full bg-sky-100 border border-sky-200 px-2.5 py-0.5 text-[11px] font-medium text-sky-700">
                                            লক্ষ্য: {{ $dua->target_count }}
                                        </span>
                                    @endif
                                    <span class="ml-2 text-slate-400 text-xs icon">+</span>
                                </button>

                                <div
                                    class="accordion-content max-h-0 overflow-hidden transition-all duration-300 ease-out bg-white">
                                    <div class="px-4 pb-4 pt-2 text-sm text-slate-800">
                                        @if ($dua->fajilot)
                                            <p
                                                class="text-[13px] italic text-slate-600 border-l-2 border-teal-400/70 pl-3 mb-3 bg-teal-50/40 py-1 rounded-r">
                                                <span class="font-semibold text-teal-700">ফজিলত:</span>
                                                {{ $dua->fajilot }}
                                            </p>
                                        @endif

                                        <p class="text-2xl leading-relaxed text-right font-[serif] tracking-wide mb-3 text-slate-900"
                                            dir="rtl">
                                            {!! nl2br(e($dua->arabic_dua)) !!}
                                        </p>

                                        @if ($dua->bangla_translation)
                                            <p class="text-[13px] text-slate-700 mb-2">
                                                <span class="font-semibold text-slate-800">বাংলা অনুবাদ:</span>
                                                {!! nl2br(e($dua->bangla_translation)) !!}
                                            </p>
                                        @endif

                                        @if ($dua->reference)
                                            <p class="text-[11px] text-slate-500">
                                                <span class="font-semibold">রেফারেন্স:</span>
                                                {{ $dua->reference }}
                                            </p>
                                        @endif

                                        <div class="counter-storage" data-target="{{ $dua->target_count ?? 0 }}"
                                            data-count="0"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @endif
    </main>

    {{-- Floating Counter Button --}}
    <button id="floating-counter-btn"
        class="hidden fixed bottom-5 left-4 z-50 flex flex-col items-center justify-center rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/40 w-20 h-20 text-center text-xs font-semibold text-white select-none touch-none active:bg-emerald-600">
        গণনা
        <span class="current-count text-2xl font-bold mt-1">0</span>
    </button>

    <script>
        const beepAudio = new Audio(
            "data:audio/wav;base64,UklGRlAIAABXQVZFZm10IBAAAAABAAEAgD4AAAB9AAACABAAZGF0YQQAAAAA//8/f/j/4v/b/9P/yv/G/8L/vv+3/7L/q/+i/6D/nP+Y/5T/kv+Q/43/i/+H/4T/gv99/3v/cv9w/2v/Z/9j/2H/X/9b/1j/VP9T/0//T/9N/0s/S/9J/0f/RP9C/0E/P/89/zv/Of83/zT/NP8z/zL/Lf8r/yv/KP8n/yY/Jv8l/yT/Iv8h/yD/H/8d/xz/G/8Z/xb/Ff8U/xP/Ev8R/xD/Dv8N/wv/C/8K/wn/CP8G/wX/BP8C/wL/Af8A/wD//P/6//n/+f/3//b/9v/1//T/8//y//H/8P/v/+7/7f/t/+z/7P/r/+r/6f/o/+f/5v/l/+T/4//i/+H/4P/f/9//3f/c/9v/2v/Z/9j/1v/V/9T/0//R/9D/z//N/8v/yv/J/8f/wv/B/7//vP+7/7n/t/+y/7H/q/+o/6b/pP+c/5n/l/+W/5T/kv+R/4//jP+L/4n/hf+E/4L/gP9+/3v/d/9z/27/a/9o/2b/Y/9f/1z/Wv9Y/1b/VP9R/1D/T/9O/0z/S/9K/0k/SP9H/0X/Qv9B/z//Pv89/zr/Of83/zP/Mv8x/y//L/8r/yn/KP8n/yb/Jf8j/yL/If8f/x3/HP8b/xn/F/8V/xP/E/8S/xH/EP8O/w7/Df8L/wr/Cf8H/wX/BP8E/wL/Af8A//3//f/6//n/+P/3//b/9f/0//T/8//y//D/8P/v/+3/7f/s/+v/6v/q/+n/6P/n/+b/5f/k/+P/4v/h/+D/3//d/9z/2//Z/9n/2P/X/9b/1V/U/9P/0f/Q/8//zf/M/8r/yf/H/8f/wv/B/77/uv+6/7n/tv+z/7H/rP+q/6j/pv+k/53/mv+Z/5f/lv+U/5P/kf+Q/4//jf+M/4v/if+H/4T/gv+C/4D/fv97/3f/cv9v/2v/Z/9m/2L/Xv9c/1r/WP9W/1T/Uv9R/0//T/9N/0v/Sv9J/0f/Rf9E/0L/QP8//z3/O/86/zn/Nv80/zL/Mf8v/yv/Kf8o/yf/J/8m/yX/I/8i/yH/H/8d/xv/Gv8Z/xb/Ff8U/xP/Ev8R/w//Df8N/wv/Cf8H/wX/BP8E/wL/Af8A//3//f/6//n/+P/3//b/9f/0//T/8//y//D/8P/v/+3/7f/s/+v/6v/q/+n/6P/n/+b/5f/k/+P/4v/h/+D/3//d/9z/2//Z/9n/2P/X/9b/1V/U/9P/0f/Q/8//zf/M/8r/yf/H/8f/wv/B/77/uv+6/7n/tv+z/7H/rP+q/6j/pv+k/53/mv+Z/5f/lv+U/5P/kf+Q/4//jf+M/4v/if+H/4T/gv+C/4D/fv97/3f/cv9v/2v/Z/9m/2L/Xv9c/1r/WP9W/1T/Uv9R/0//T/9N/0v/Sv9J/0f/Rf9E/0L/QP8//z3/O/86/zn/Nv80/zL/Mf8v/yv/Kf8o/yf/J/8m/yX/I/8i/yH/H/8d/xv/Gv8Z/xb/Ff8U/xP/Ev8R/w//Df8N/wv/Cv8J/wf/Bv8F/wT/Av8B/wD/AP/9//v/+v/5//j/9//w"
        );

        const headers = document.querySelectorAll('.accordion-header');
        const floatingBtn = document.getElementById('floating-counter-btn');
        const contents = document.querySelectorAll('.accordion-content');

        let activeCounterStorage = null;
        let isDragging = false;
        let dragStartX, dragStartY, btnStartX, btnStartY;

        headers.forEach(header => {
            header.addEventListener('click', () => {
                const content = header.parentElement.querySelector('.accordion-content');
                const icon = header.querySelector('.icon');

                if (activeCounterStorage) {
                    activeCounterStorage.dataset.count = floatingBtn.dataset.count || '0';
                }

                contents.forEach(c => {
                    if (c !== content) c.style.maxHeight = null;
                });
                headers.forEach(h => {
                    if (h !== header) {
                        const ic = h.querySelector('.icon');
                        if (ic) ic.textContent = '+';
                    }
                });

                if (!content.style.maxHeight) {
                    content.style.maxHeight = content.scrollHeight + 'px';
                    if (icon) icon.textContent = '−';

                    activeCounterStorage = content.querySelector('.counter-storage');
                    if (activeCounterStorage) {
                        floatingBtn.style.display = 'flex';
                        floatingBtn.dataset.target = activeCounterStorage.dataset.target || '0';
                        floatingBtn.dataset.count = activeCounterStorage.dataset.count || '0';
                        floatingBtn.querySelector('.current-count').textContent =
                            floatingBtn.dataset.count;
                    }
                } else {
                    content.style.maxHeight = null;
                    if (icon) icon.textContent = '+';
                    activeCounterStorage = null;
                    floatingBtn.style.display = 'none';
                }
            });
        });

        floatingBtn.addEventListener('click', (event) => {
            if (isDragging) {
                isDragging = false;
                return;
            }
            if (!activeCounterStorage) return;

            let currentCount = parseInt(floatingBtn.dataset.count || '0', 10);
            const targetCount = parseInt(floatingBtn.dataset.target || '0', 10);
            currentCount++;

            floatingBtn.dataset.count = currentCount;
            activeCounterStorage.dataset.count = currentCount;
            floatingBtn.querySelector('.current-count').textContent = currentCount;

            if (targetCount > 0 && currentCount === targetCount) {
                beepAudio.play();
                floatingBtn.dataset.count = 0;
                activeCounterStorage.dataset.count = 0;
                setTimeout(() => {
                    floatingBtn.querySelector('.current-count').textContent = 0;
                }, 400);
            }

            createRipple(event);
        });

        function createRipple(event) {
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            ripple.style.left = event.clientX + 'px';
            ripple.style.top = event.clientY + 'px';
            ripple.style.width = '20px';
            ripple.style.height = '20px';
            document.body.appendChild(ripple);
            setTimeout(() => ripple.remove(), 800);
        }

        floatingBtn.addEventListener('mousedown', (e) => {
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

        floatingBtn.addEventListener('touchstart', (e) => {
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
    </script>

</body>

</html>
