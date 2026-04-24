<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>QuantumEMS - Workforce Excellence</title>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            luxuryGold: '#d4af37',
                            luxuryBlack: '#050505',
                        }
                    }
                }
            }
        </script>
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .gold-glow { text-shadow: 0 0 20px rgba(212, 175, 55, 0.3); }
        </style>
    </head>
    <body class="bg-luxuryBlack text-gray-100 antialiased selection:bg-luxuryGold selection:text-black">
        <div class="relative flex items-center justify-center min-h-screen py-4 overflow-hidden">
            <!-- Luxury Background Accents -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-luxuryGold opacity-5 blur-[120px] -mr-48 -mt-48 rounded-full"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-luxuryGold opacity-5 blur-[120px] -ml-48 -mb-48 rounded-full"></div>

            <div class="max-w-6xl mx-auto px-6 text-center relative z-10">
                <div class="flex justify-center mb-12">
                    <h1 class="text-6xl font-bold tracking-[0.2em] uppercase text-luxuryGold gold-glow">
                        Quantum<span class="text-white font-light">EMS</span>
                    </h1>
                </div>

                <p class="text-2xl text-gray-400 mb-12 max-w-2xl mx-auto font-light leading-relaxed">
                    Elevating workforce management to a standard of excellence. 
                    Sophisticated scheduling, refined leave management, and uncompromising transparency.
                </p>

                <div class="flex justify-center">
                    <a href="/login" class="group relative px-12 py-4 bg-luxuryGold text-black font-bold uppercase tracking-widest rounded-none hover:bg-white transition-all duration-500 overflow-hidden">
                        <span class="relative z-10">Enter Dashboard</span>
                        <div class="absolute inset-0 bg-white translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                    </a>
                </div>

                <div class="mt-32 text-gray-600 text-xs tracking-widest uppercase font-semibold">
                    &copy; {{ date('Y') }} Quantum Management Solutions. Defined by Excellence.
                </div>
            </div>
        </div>
    </body>
</html>
