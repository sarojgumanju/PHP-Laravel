<x-layout>
    <section class="py-8 px-16 mt-5 bg-gray-100 ">

        <div class="container mx-auto w-[70%] space-y-5">
            <div class="flex items-center justify-around">
                <h1 class="text-2xl font-bold">Enroll in a Course</h1>
                <a href="{{route('enrollment.index')}}" class="bg-red-500  text-white p-2 rounded-lg px-4 py-2 hover:bg-red-600">Go back</a>
            </div>

            <div class="w-[50%] mx-auto"> 
                <form action="{{ route('enrollment.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    Your Name: <input type="text" name="name" placeholder="Enter course name" class="border-2 border-gray-300 rounded-lg p-2 w-full">
                    Your Email: <input type="email" name="email" placeholder="Enter course code" class="border-2 border-gray-300 rounded-lg p-2 w-full">  
                    Select course: 
                    <select name="course_id" class="border-2 border-gray-300 rounded-lg p-2 w-full" id="">
                        @foreach ($courses as $course )
                            <option value="{{$course->id}}">{{$course->title}}</option>
                        @endforeach
                        
                    </select> 
                    
                    <div class="flex items-center">
                        <button type="submit" class="bg-red-500 mx-auto text-white p-2 rounded-lg px-4 py-2 hover:bg-red-600">Enroll</button>
                    </div>
                </form>
            </div>
        </div>

        
    </section>
</x-layout>