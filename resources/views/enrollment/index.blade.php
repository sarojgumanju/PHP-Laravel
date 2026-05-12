<x-layout>
    <section class="py-16 px-16 bg-gray-100 mt-5 ">
        <div class="container mx-auto w-[80%] space-y-10">

            <div class="flex justify-around items-center ">
                <h1 class="text-2xl font-bold">Enrollment Lists</h1>
                <a href="{{route('enrollment.create')}}" class="text-white bg-(--primary)/80 hover:bg-(--primary) px-4 py-2 rounded-2xl">Enroll to New Course</a>
            </div>

            <div class="flex justify-center ">
                <table class="">
                    <thead>
                        <tr class="bg-gray-300">
                            <th class="border px-4 py-2">SN</th>
                            <th class="border px-4 py-2">Name</th>
                            <th class="border px-4 py-2">Email</th>
                            <th class="border px-4 py-2">Course code</th>
                            <th class="border px-4 py-2">Course Title</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($enrollments as $i => $enrollment)

                            <tr class="">
                                <td class="border px-4 py-2">{{ ++$i }}</td>
                                <td class="border px-4 py-2">{{ $enrollment->name }}</td>
                                <td class="border px-4 py-2">{{ $enrollment->email }}</td>
                                <td class="border px-4 py-2 text-center">{{ $enrollment->course_id }}</td>
                                {{-- <td class="border px-4 py-2">
                                    @foreach ($courses as $course)
                                        @if ($course->id == $enrollment->course_id)
                                            {{ $course->title }}
                                        @endif
                                    @endforeach
                                </td> --}}
                                <td class="border px-4 py-2">{{ $enrollment->course->title }}</td>
                                <td class="border px-4 py-2">
                                    
                                    <a href="{{ route('enrollment.edit', $enrollment->id) }}" class="text-green-500  ml-2">
                                    <i class="fa-solid fa-pen-to-square hover:scale-130 hover:text-green-500"></i></a>
                                    
                                    <form action="{{ route('enrollment.delete', $enrollment->id) }}" method="POST" class="inline-block">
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