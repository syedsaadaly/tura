<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Login — TURA Apparel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#0F172A] min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-10">
            <span class="font-black text-3xl tracking-widest text-white uppercase">TURA</span>
            <span class="block text-xs tracking-[0.35em] text-[#D4AF37] uppercase mt-1">Admin Panel</span>
        </div>

        <div class="bg-[#1E293B] border border-white/10 p-8">
            <h2 class="text-white font-semibold text-lg mb-6">Sign In to Admin Panel</h2>

            @if($errors->any())
            <div class="mb-4 bg-red-500/10 border border-red-500/30 p-3 text-red-400 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="text-xs text-slate-400 uppercase tracking-wide block mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full bg-[#0F172A] border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                </div>
                <div>
                    <label class="text-xs text-slate-400 uppercase tracking-wide block mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full bg-[#0F172A] border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-[#D4AF37] transition-colors"/>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4"/>
                    <label for="remember" class="text-slate-400 text-sm">Remember me</label>
                </div>
                <button type="submit" class="w-full py-3 bg-[#D4AF37] text-[#0F172A] font-semibold text-sm tracking-widest uppercase hover:bg-[#E8C94B] transition-colors">
                    Sign In
                </button>
            </form>
        </div>

        <p class="text-center text-slate-600 text-xs mt-6">
            <a href="{{ route('home') }}" class="hover:text-[#D4AF37] transition-colors">← Back to Website</a>
        </p>
    </div>
</body>
</html>
