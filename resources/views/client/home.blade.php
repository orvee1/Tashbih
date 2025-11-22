{{-- resources/views/client/home.blade.php --}}
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>দৈনন্দিন তাসবিহ ও তাহলীল</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#007bff">

    <style>
        /* --- বেসিক স্টাইল --- */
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

        /* --- মোবাইল রেসপনসিভ কন্টেইনার --- */
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 0 15px;
            overflow-x: hidden;
            /* নিচে একটু স্পেস, পরে চাইলে ফ্লোটিং বাটন ব্যবহার করলে কাজে লাগবে */
            padding-bottom: 40px;
        }

        h1 {
            text-align: center;
            color: var(--primary-color);
            margin: 20px 0 15px;
            font-size: 1.6rem;
        }

        .sub-title {
            text-align: center;
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 20px;
        }

        /* --- ক্যাটাগরি বাটন স্টাইল --- */
        .accordion-header {
            background-color: var(--primary-color);
            color: white;
            cursor: pointer;
            padding: 16px 18px;
            width: 100%;
            border: none;
            text-align: center;
            outline: none;
            font-size: 1.05rem;
            font-weight: bold;
            border-radius: 8px;
            transition: background-color 0.2s ease, transform 0.1s ease;
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            /* <a> এর জন্য */
        }

        .accordion-header:hover {
            background-color: #0056b3;
        }

        .accordion-header:active {
            transform: scale(0.98);
        }

        /* হোমপেজে শুধু ক্যাটাগরি দেখানোর জন্য */
        .accordion-header.category-only::before {
            content: '';
            margin-left: 0;
        }

        .empty-text {
            text-align: center;
            color: #666;
            margin-top: 40px;
            font-size: 0.95rem;
        }
    </style>
</head>

<body>

    <h1>আমার দৈনন্দিন তাসবিহ</h1>


    <div class="container">
        @if ($categories->isEmpty())
            <p class="empty-text">
                এখনও কোনো ক্যাটাগরি যুক্ত হয়নি।
            </p>
        @else
            @foreach ($categories as $category)
                <div class="dua-item">
                    @if ($category->slug)
                        <a href="{{ route('client.category.show', $category->slug) }}"
                            class="accordion-header category-only">
                            {{ $category->name }}
                        </a>
                    @else
                        <div class="accordion-header category-only">
                            {{ $category->name }}
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/service-worker.js')
                    .catch(function(error) {
                        console.log('ServiceWorker registration failed:', error);
                    });
            });
        }
    </script>
</body>

</html>
