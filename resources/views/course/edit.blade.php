<x-layout>
    <section class="py-8 px-16 mt-5 bg-gray-100 ">

        <div class="container mx-auto w-[70%] space-y-5">
            <div class="flex items-center justify-around">
                <h1 class="text-2xl font-bold">Edit Course</h1>
                <a href="/courses" class="bg-red-500 text-white p-2 rounded-lg px-4 py-2 hover:bg-red-600">Go back</a>
            </div>
            {{-- {{$course}} for testing purpose --}}
            <div class="w-[50%] mx-auto">
                <form action="/courses/update/{{$course->id}}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method("patch")
                    Course Name: <input type="text" value="{{$course->title}}" name="course_name" placeholder="Enter course name" class="border-2 border-gray-300 rounded-lg p-2 w-full">
                    Course Code: <input type="text" name="course_code" value="{{$course->code}}" class="border-2 border-gray-300 rounded-lg p-2 w-full">  
                    Course Price: <input type="text" name="course_price" value="{{$course->price}}" class="border-2 border-gray-300 rounded-lg p-2 w-full">
                    Course Duration: <input type="text" name="course_duration" value="{{$course->duration}}" class="border-2 border-gray-300 rounded-lg p-2 w-full">
                    <div class="">
                        Image: <input type="file" name="course_image" class="border-2 border-gray-300 rounded-lg p-2 w-full">
                        <img class="h-[200px] " src="{{asset($course->image)}}" alt="">
                    </div>
                    <div class="flex items-center">
                        <button type="submit" class="bg-red-500 mx-auto text-white p-2 rounded-lg px-4 py-2 hover:bg-red-600">Update</button>
                    </div>
                </form>
            </div>
        </div>

        
    </section>
</x-layout>