<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>Admin Login - Tasbih</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl shadow-xl shadow-slate-900/40 px-6 py-7">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-xl font-semibold text-slate-50">Admin Login</h1>
                    <p class="text-xs text-slate-400 mt-1">
                        Tasbih অ্যাপের ক্যাটাগরি ও দোয়া ম্যানেজ করতে লগইন করুন।
                    </p>
                </div>
                <a href="{{ route('client.home') }}" class="text-[11px] text-sky-300 hover:text-sky-200">
                    ← Client Panel
                </a>
            </div>

            @if (session('error'))
                <div class="mb-3 rounded-lg bg-rose-500/10 border border-rose-500/40 px-3 py-2 text-xs text-rose-100">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-3 rounded-lg bg-rose-500/10 border border-rose-500/40 px-3 py-2 text-xs text-rose-100">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="phone" class="block text-xs font-medium text-slate-300 mb-1">
                        ফোন নম্বর
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        class="block w-full rounded-lg border border-slate-700 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-sky-500 focus:ring-sky-500"
                        placeholder="01XXXXXXXXX" required>
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-slate-300 mb-1">
                        পাসওয়ার্ড
                    </label>
                    <input type="password" id="password" name="password"
                        class="block w-full rounded-lg border border-slate-700 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-sky-500 focus:ring-sky-500"
                        placeholder="********" required>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="remember"
                            class="h-3.5 w-3.5 rounded border-slate-600 bg-slate-900 text-sky-500 focus:ring-sky-500">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit"
                    class="mt-2 inline-flex w-full items-center justify-center rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-medium text-white shadow-lg shadow-sky-700/40 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                    Login
                </button>
            </form>
        </div>
    </div>
</body>

</html>
