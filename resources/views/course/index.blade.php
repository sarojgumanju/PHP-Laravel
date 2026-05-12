<x-layout>
    <section class="py-16 px-16 bg-gray-100 mt-5 ">
        <div class="container mx-auto w-[80%] space-y-10">

            <div class="flex justify-around items-center ">
                <h1 class="text-2xl font-bold">Course Lists</h1>
                <a href="/courses/enroll" class="text-white bg-(--primary)/80 hover:bg-(--primary) px-4 py-2 rounded-2xl">Add a New Course</a>
            </div>

            <div class="flex justify-center ">
                <table class="">
                    <thead>
                        <tr class="bg-gray-300">
                            <th class="border px-4 py-2">SN</th>
                            <th class="border px-4 py-2">Code</th>
                            <th class="border px-4 py-2">Title</th>
                            <th class="border px-4 py-2">Image</th>
                            <th class="border px-4 py-2">Price</th>
                            <th class="border px-4 py-2">Duration</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($courses as $i => $course)

                            <tr class="">
                                <td class="border px-4 py-2">{{ ++$i }}</td>
                                <td class="border px-4 py-2">{{ $course->code }}</td>
                                <td class="border px-4 py-2">{{ $course->title }}</td>
                                <td class="border px-4 py-2"><img class="h-[120px]" src="{{ asset($course->image) }}" alt="sdfgh"></td>
                                <td class="border px-4 py-2">${{ number_format($course->price, 2) }}</td>
                                <td class="border px-4 py-2">{{ $course->duration }} months</td>
                                <td class="border px-4 py-2">
                                    
                                    <a href="/courses/edit/{{$course->id}}" class="text-green-500  ml-2">
                                    <i class="fa-solid fa-pen-to-square hover:scale-130 hover:text-green-500"></i></a>
                                    
                                    <form action="/courses/delete/{{$course->id}}" method="POST" class="inline-block">
                                        @csrf
                                        @method("DELETE")
                                        <button class="text-red-500 hover:scale-130 hover:text-red-500 " type="submit" onclick="return confirm('Are you sure you want to delete this course?')"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                       
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    
</x-layout>