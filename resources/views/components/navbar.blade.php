    <header class="bg-gray-100 pt-3 pb-3 sticky top-0 z-50">

        <nav class="bg-[#0a0a0a] rounded-2xl mx-4 px-8 py-2 flex items-center justify-between h-16 overflow-hidden">

            <a href="/" class="font-serif text-xl font-semibold text-white flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-red-500 mb-0.5 inline-block"></span>
                Code It
            </a>

            <ul class="flex items-center gap-10.5 list-none">
                <li><a href="{{ route('welcome') }}" class="text-xs tracking-widest uppercase text-white px-3.5 py-1.5 rounded-lg bg-white/7">Welcome</a></li>

                <li><a href="{{route('about')}}" class="text-xs tracking-widest uppercase text-white/90 px-3.5 py-1.5 rounded-lg hover:text-white hover:bg-white/7 transition">About</a></li>

                <li><a href="/services" class="text-xs tracking-widest uppercase text-white/90 px-3.5 py-1.5 rounded-lg hover:text-white hover:bg-white/7 transition">Services</a></li>

                <li><a href="{{ route('home') }}" class="text-xs tracking-widest uppercase text-white/90 px-3.5 py-1.5 rounded-lg hover:text-white hover:bg-white/7 transition">Home</a></li>

                <li><a href="{{ route('enrollment.index') }}" class="text-xs tracking-widest uppercase text-white/90 px-3.5 py-1.5 rounded-lg hover:text-white hover:bg-white/7 transition">Enrollments</a></li>

                <li><a href="/courses" class="text-xs tracking-widest uppercase text-white font-medium px-4 py-1.5 rounded-lg bg-red-500 hover:bg-red-600 transition">Courses</a></li>
            </ul>
 
        </nav> 

    </header> 