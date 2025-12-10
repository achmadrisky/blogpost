<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Alya Platform</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            pink: {
                                50: '#fdf2f8',
                                100: '#fce7f3',
                                200: '#fbcfe8',
                                300: '#f9a8d4',
                                400: '#f472b6',
                                500: '#ec4899',
                                600: '#db2777',
                                700: '#be185d',
                                800: '#9d174d',
                                900: '#831843',
                            },
                            light: {
                                bg: '#fdf2f8',
                                text: '#831843',
                                border: '#f9a8d4',
                                'border-hover': '#f472b6',
                            }
                        },
                        fontFamily: {
                            'instrument-sans': ['Instrument Sans', 'sans-serif'],
                        },
                        backgroundImage: {
                            'pink-gradient': 'linear-gradient(135deg, #fce7f3 0%, #fdf2f8 100%)',
                            'pink-gradient-hover': 'linear-gradient(135deg, #f9a8d4 0%, #fce7f3 100%)',
                        },
                        animation: {
                            'float': 'float 6s ease-in-out infinite',
                            'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        },
                        keyframes: {
                            float: {
                                '0%, 100%': { transform: 'translateY(0)' },
                                '50%': { transform: 'translateY(-20px)' },
                            }
                        }
                    }
                }
            }
        </script>
    </head>
    <body class="bg-gradient-to-br from-pink-50 via-white to-pink-100 text-pink-900 font-instrument-sans min-h-screen">
        <!-- Header Navigation -->
        <header class="w-full px-6 py-4 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <nav class="flex items-center justify-between">
                    <!-- Logo -->
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-400 to-pink-600 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-pink-800">Alya<span class="text-pink-500">Platform</span></span>
                    </div>

                    <!-- Navigation Links -->
                    @if (Route::has('login'))
                        <div class="flex items-center gap-4">
                            @auth
                                <a
                                    href="{{ url('/dashboard') }}"
                                    class="px-6 py-2.5 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-medium rounded-lg hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-300 transition-all duration-200"
                                >
                                    Dashboard
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="px-5 py-2 text-pink-600 hover:text-pink-700 font-medium transition-colors duration-200"
                                >
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="px-6 py-2.5 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-medium rounded-lg hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-300 transition-all duration-200">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </nav>
            </div>
        </header>

        <!-- Main Hero Section -->
        <main class="flex-1 flex items-center">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12 lg:py-24">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-24 items-center">
                    <!-- Left Column - Content -->
                    <div class="text-center lg:text-left">
                        <h1 class="text-4xl lg:text-6xl font-bold text-pink-800 mb-6 leading-tight">
                            Share Your
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-pink-600">
                                Stories
                            </span>
                            With The World
                        </h1>
                        
                        <p class="text-lg lg:text-xl text-pink-600 mb-8 leading-relaxed">
                            A beautiful blogging platform where you can write, share, and discover amazing content. 
                            Join our community of writers and readers today.
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            @auth
                                <a
                                    href="{{ url('/dashboard') }}"
                                    class="px-8 py-4 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-semibold rounded-xl hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-4 focus:ring-pink-300 transition-all duration-200 transform hover:-translate-y-1 shadow-lg hover:shadow-xl"
                                >
                                    Go to Dashboard
                                    <svg class="w-5 h-5 ml-2 inline" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="px-8 py-4 bg-gradient-to-r from-pink-500 to-pink-600 text-white font-semibold rounded-xl hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-4 focus:ring-pink-300 transition-all duration-200 transform hover:-translate-y-1 shadow-lg hover:shadow-xl"
                                    >
                                        Get Started Free
                                        <svg class="w-5 h-5 ml-2 inline" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </a>
                                @endif
                                
                                <a
                                    href="{{ route('login') }}"
                                    class="px-8 py-4 bg-white border-2 border-pink-200 text-pink-700 font-semibold rounded-xl hover:bg-pink-50 hover:border-pink-300 focus:outline-none focus:ring-4 focus:ring-pink-100 transition-all duration-200 transform hover:-translate-y-1 shadow-lg hover:shadow-xl"
                                >
                                    Sign In
                                </a>
                            @endauth
                        </div>

                        <!-- Features List -->
                        <div class="mt-12 grid grid-cols-2 gap-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-pink-700 font-medium">Easy to Use</span>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-pink-700 font-medium">Fast Performance</span>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-pink-700 font-medium">Powerful Editor</span>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-pink-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-pink-700 font-medium">Secure Platform</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Illustration -->
                    <div class="relative">
                        <div class="relative z-10">
                            <!-- Main Illustration Card -->
                            <div class="bg-white rounded-2xl shadow-2xl p-8 transform rotate-3 hover:rotate-0 transition-transform duration-500">
                                <div class="mb-6">
                                    <div class="flex items-center space-x-3 mb-4">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-pink-400 to-pink-600"></div>
                                        <div>
                                            <div class="h-2 w-24 bg-pink-200 rounded"></div>
                                            <div class="h-2 w-16 bg-pink-100 rounded mt-1"></div>
                                        </div>
                                    </div>
                                    <div class="h-4 w-full bg-pink-800 rounded-lg mb-3"></div>
                                    <div class="space-y-2">
                                        <div class="h-2 bg-pink-200 rounded"></div>
                                        <div class="h-2 bg-pink-200 rounded"></div>
                                        <div class="h-2 bg-pink-200 rounded w-5/6"></div>
                                        <div class="h-2 bg-pink-200 rounded w-4/6"></div>
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center pt-6 border-t border-pink-100">
                                    <div class="flex space-x-1">
                                        <div class="w-8 h-8 rounded-full bg-pink-100"></div>
                                        <div class="w-8 h-8 rounded-full bg-pink-200"></div>
                                        <div class="w-8 h-8 rounded-full bg-pink-300"></div>
                                    </div>
                                    <div class="px-4 py-2 bg-pink-100 text-pink-700 rounded-full text-sm font-medium">
                                        Published
                                    </div>
                                </div>
                            </div>

                            <!-- Floating Elements -->
                            <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-r from-pink-300 to-pink-400 rounded-full opacity-70 animate-float"></div>
                            <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-gradient-to-r from-pink-200 to-pink-300 rounded-full opacity-60 animate-float" style="animation-delay: 2s;"></div>
                            <div class="absolute top-1/2 -right-12 w-16 h-16 bg-gradient-to-r from-pink-100 to-pink-200 rounded-full opacity-50 animate-float" style="animation-delay: 4s;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Stats Section -->
        <section class="py-12 lg:py-20 bg-gradient-to-r from-pink-50 to-white">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-4xl lg:text-5xl font-bold text-pink-600 mb-2">10K+</div>
                        <div class="text-pink-700">Active Writers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl lg:text-5xl font-bold text-pink-600 mb-2">50K+</div>
                        <div class="text-pink-700">Published Posts</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl lg:text-5xl font-bold text-pink-600 mb-2">1M+</div>
                        <div class="text-pink-700">Monthly Readers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl lg:text-5xl font-bold text-pink-600 mb-2">99%</div>
                        <div class="text-pink-700">Satisfaction Rate</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-8 border-t border-pink-200">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-pink-400 to-pink-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-lg font-bold text-pink-800">BlogPlatform</span>
                    </div>
                    
                    <div class="text-center text-pink-600 text-sm">
                        <p>Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</p>
                        <p class="mt-1">© {{ date('Y') }} BlogPlatform. All rights reserved.</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <a href="#" class="text-pink-500 hover:text-pink-700 transition-colors duration-200">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84"></path>
                            </svg>
                        </a>
                        <a href="#" class="text-pink-500 hover:text-pink-700 transition-colors duration-200">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.477 0 10c0 4.237 2.636 7.855 6.356 9.312-.088-.791-.167-2.005.035-2.868.182-.78 1.172-4.97 1.172-4.97s-.299-.6-.299-1.486c0-1.39.806-2.428 1.81-2.428.852 0 1.264.64 1.264 1.408 0 .858-.546 2.14-.828 3.33-.236.995.5 1.807 1.48 1.807 1.778 0 3.144-1.874 3.144-4.58 0-2.393-1.72-4.068-4.177-4.068-2.845 0-4.515 2.135-4.515 4.34 0 .859.331 1.781.745 2.281a.3.3 0 01.069.288l-.278 1.133c-.044.183-.145.223-.335.134-1.249-.581-2.03-2.407-2.03-3.874 0-3.154 2.292-6.052 6.608-6.052 3.469 0 6.165 2.473 6.165 5.776 0 3.447-2.173 6.22-5.19 6.22-1.013 0-1.965-.525-2.291-1.148l-.623 2.378c-.226.869-.835 1.958-1.244 2.621.937.29 1.931.446 2.962.446 5.523 0 10-4.477 10-10S15.523 0 10 0z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                        <a href="#" class="text-pink-500 hover:text-pink-700 transition-colors duration-200">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.477 0 10c0 4.237 2.636 7.855 6.356 9.312-.088-.791-.167-2.005.035-2.868.182-.78 1.172-4.97 1.172-4.97s-.299-.6-.299-1.486c0-1.39.806-2.428 1.81-2.428.852 0 1.264.64 1.264 1.408 0 .858-.546 2.14-.828 3.33-.236.995.5 1.807 1.48 1.807 1.778 0 3.144-1.874 3.144-4.58 0-2.393-1.72-4.068-4.177-4.068-2.845 0-4.515 2.135-4.515 4.34 0 .859.331 1.781.745 2.281a.3.3 0 01.069.288l-.278 1.133c-.044.183-.145.223-.335.134-1.249-.581-2.03-2.407-2.03-3.874 0-3.154 2.292-6.052 6.608-6.052 3.469 0 6.165 2.473 6.165 5.776 0 3.447-2.173 6.22-5.19 6.22-1.013 0-1.965-.525-2.291-1.148l-.623 2.378c-.226.869-.835 1.958-1.244 2.621.937.29 1.931.446 2.962.446 5.523 0 10-4.477 10-10S15.523 0 10 0z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>