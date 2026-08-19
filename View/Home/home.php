<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>JobSpark | Ignite Your Career</title>
      <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
      <style>
            .glass-nav {
                  background: rgba(255, 255, 255, 0.8);
                  backdrop-filter: blur(10px);
            }
      </style>
</head>

<body class="bg-white font-sans text-slate-900">

      <nav class="fixed w-full z-50 glass-nav border-b border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                  <div class="flex justify-between h-20 items-center">
                        <div class="flex items-center gap-2">
                              <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                                    <i class="fas fa-bolt text-white"></i>
                              </div>
                              <span class="text-2xl font-black tracking-tighter text-slate-900">JobSpark</span>
                        </div>

                        <div class="hidden md:flex items-center gap-8 text-sm font-semibold">
                              <a href="../Home/home.php" class="text-indigo-600">Home</a>
                              <div class="h-6 w-px bg-slate-200"></div>
                              <a href="../Auth/login.php" class="text-slate-700 hover:text-indigo-600">Sign In</a>
                              <a href="../Auth/register.php" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                                    Join for Free
                              </a>
                        </div>

                        <button class="md:hidden text-2xl text-slate-600">
                              <i class="fas fa-bars"></i>
                        </button>
                  </div>
            </div>
      </nav>

      <section class="pt-32 pb-20 bg-gradient-to-b from-indigo-50 to-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center lg:text-left">
                  <div class="lg:flex items-center gap-12">
                        <div class="lg:w-1/2">
                              <span class="inline-block py-1 px-3 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold uppercase tracking-wider mb-4">
                                    🚀 Over 10,000+ Jobs Live
                              </span>
                              <h1 class="text-5xl lg:text-7xl font-black text-slate-900 leading-[1.1] mb-6">
                                    Ignite your <span class="text-indigo-600">future</span> today.
                              </h1>
                              <p class="text-lg text-slate-600 mb-10 max-w-xl mx-auto lg:mx-0">
                                    Connect with top-tier companies in SE Asia. Whether you're a developer in Bangkok or a designer in Yangon, JobSpark is your launchpad.
                              </p>

                              <form action="../Jobseeker/Jobs.php" class="bg-white p-2 rounded-3xl shadow-2xl border border-slate-100 flex flex-col md:flex-row gap-2 max-w-2xl">
                                    <div class="flex-1 relative">
                                          <i class="fas fa-search absolute left-4 top-4 text-slate-300"></i>
                                          <input type="text" name="search" placeholder="Job title, keywords, City or Remote ..." class="w-full pl-12 pr-4 py-3 rounded-2xl outline-none text-slate-700">
                                    </div>
                                    <div class="hidden md:block w-px bg-slate-100 my-2"></div>
                                    <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-2xl font-bold hover:bg-indigo-700 transition">
                                          Search
                                    </button>
                              </form>

                              <div class="mt-6 text-sm text-slate-400">
                                    <span class="font-bold">Popular:</span> PHP, Laravel, UI/UX Design, Data Science
                              </div>
                        </div>

                        <div class="hidden lg:block lg:w-1/2 relative">
                              <div class="absolute -top-20 -right-20 w-96 h-96 bg-indigo-200 rounded-full blur-3xl opacity-30"></div>
                              <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=800"
                                    alt="Team Working" class="rounded-[40px] shadow-2xl relative z-10 rotate-2 hover:rotate-0 transition duration-500">
                        </div>
                  </div>
            </div>
      </section>

      <section class="py-12 border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-4 text-center">
                  <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-8">Trusted by industry leaders</p>
                  <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-40 grayscale">
                        <i class="fab fa-google text-4xl"></i>
                        <i class="fab fa-amazon text-4xl"></i>
                        <i class="fab fa-slack text-4xl"></i>
                        <i class="fab fa-spotify text-4xl"></i>
                        <i class="fab fa-microsoft text-4xl"></i>
                  </div>
            </div>
      </section>

      <section class="py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                  <div class="flex justify-between items-end mb-12">
                        <div>
                              <h2 class="text-3xl font-bold text-slate-900">Explore by Category</h2>
                              <p class="text-slate-500">Find the right niche for your skill set.</p>
                        </div>
                        <a href="#" class="text-indigo-600 font-bold hover:underline">View All <i class="fas fa-arrow-right ml-1"></i></a>
                  </div>

                  <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="p-8 bg-white border border-slate-100 rounded-[32px] hover:border-indigo-600 hover:shadow-xl transition group cursor-pointer">
                              <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition">
                                    <i class="fas fa-code text-indigo-600 text-xl group-hover:text-white transition"></i>
                              </div>
                              <h3 class="font-bold text-lg mb-1">Development</h3>
                              <p class="text-slate-400 text-sm">1.2k+ Jobs Open</p>
                        </div>
                        <div class="p-8 bg-white border border-slate-100 rounded-[32px] hover:border-indigo-600 hover:shadow-xl transition group cursor-pointer">
                              <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition">
                                    <i class="fas fa-paint-brush text-blue-600 text-xl group-hover:text-white transition"></i>
                              </div>
                              <h3 class="font-bold text-lg mb-1">Design</h3>
                              <p class="text-slate-400 text-sm">800+ Jobs Open</p>
                        </div>
                        <div class="p-8 bg-white border border-slate-100 rounded-[32px] hover:border-indigo-600 hover:shadow-xl transition group cursor-pointer">
                              <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-600 transition">
                                    <i class="fas fa-chart-line text-green-600 text-xl group-hover:text-white transition"></i>
                              </div>
                              <h3 class="font-bold text-lg mb-1">Marketing</h3>
                              <p class="text-slate-400 text-sm">450+ Jobs Open</p>
                        </div>
                        <div class="p-8 bg-white border border-slate-100 rounded-[32px] hover:border-indigo-600 hover:shadow-xl transition group cursor-pointer">
                              <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-purple-600 transition">
                                    <i class="fas fa-headset text-purple-600 text-xl group-hover:text-white transition"></i>
                              </div>
                              <h3 class="font-bold text-lg mb-1">Support</h3>
                              <p class="text-slate-400 text-sm">200+ Jobs Open</p>
                        </div>
                  </div>
            </div>
      </section>

      <section class="max-w-7xl mx-auto px-4 mb-24">
            <div class="bg-slate-900 rounded-[48px] p-12 lg:p-20 relative overflow-hidden">
                  <div class="relative z-10 lg:flex items-center justify-between gap-12">
                        <div class="lg:w-1/2">
                              <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Hiring talent for your team?</h2>
                              <p class="text-slate-400 text-lg mb-10">Post your job openings and reach thousands of qualified professionals instantly. Simple pricing, powerful tools.</p>
                              <div class="flex flex-wrap gap-4">
                                    <a href="#" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition">Post a Job Now</a>
                                    <a href="#" class="bg-white/10 text-white border border-white/20 px-8 py-4 rounded-2xl font-bold hover:bg-white/20 transition">Learn More</a>
                              </div>
                        </div>
                        <div class="hidden lg:grid grid-cols-2 gap-4 lg:w-1/3">
                              <div class="bg-white/5 p-6 rounded-3xl border border-white/10">
                                    <p class="text-3xl font-bold text-white mb-1">98%</p>
                                    <p class="text-slate-500 text-sm font-semibold">Success Rate</p>
                              </div>
                              <div class="bg-white/5 p-6 rounded-3xl border border-white/10 mt-8">
                                    <p class="text-3xl font-bold text-white mb-1">24h</p>
                                    <p class="text-slate-500 text-sm font-semibold">Avg. Hire Time</p>
                              </div>
                        </div>
                  </div>
                  <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500 blur-[120px] opacity-20"></div>
            </div>
      </section>

      <!-- Footer -->
      <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="container mx-auto px-4">
                  <div class="flex flex-col md:flex-row justify-between items-center">
                        <div class="mb-6 md:mb-0">
                              <div class="flex items-center space-x-2 mb-2">
                                    <div class="gradient-bg w-8 h-8 rounded-lg flex items-center justify-center">
                                          <i class="fas fa-bolt text-white"></i>
                                    </div>
                                    <span class="text-xl font-bold">JobSpark</span>
                              </div>
                              <p class="text-gray-400">Connecting talent with opportunities</p>
                        </div>

                        <div class="flex space-x-6">
                              <a href="#" class="text-gray-400 hover:text-white">Privacy Policy</a>
                              <a href="#" class="text-gray-400 hover:text-white">Terms of Service</a>
                              <a href="#" class="text-gray-400 hover:text-white">Contact Us</a>
                        </div>
                  </div>

                  <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                        <p>&copy; 2023 JobSpark. All rights reserved.</p>
                  </div>
            </div>
      </footer>

</body>

</html>