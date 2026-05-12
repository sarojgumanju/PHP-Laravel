<x-layout>
    <section class="py-16 px-16 bg-gray-100 mt-5 ">
        <div class="container mx-auto w-[80%] space-y-10">

            <div class="flex justify-between items-center ">
                <h1 class="text-2xl font-bold">Booking List</h1>
                <a href="/booking/create" class="text-white bg-(--primary)/85 hover:bg-(--primary) px-4 py-2 rounded-2xl">Add New +</a>
            </div>

            <div class="flex justify-center ">
                <table class="">  
                    <thead>
                        <tr class="bg-gray-300">
                            <th class="border px-4 py-2">ID</th>
                            <th class="border px-4 py-2">Name</th>
                            <th class="border px-4 py-2">Email</th>
                            <th class="border px-4 py-2">Phone</th>
                            <th class="border px-4 py-2">Education</th>
                            <th class="border px-4 py-2">Gender</th> 
                            <th class="border px-4 py-2">Actions</th>
                        </tr> 
                    </thead>

                    <tbody>
                        @foreach ($bookings as $i => $booking)
                            <tr class="">
                                <td class="border px-4 py-2">{{ ++$i }}</td>
                                <td class="border px-4 py-2">{{ $booking->full_name }}</td>
                                <td class="border px-4 py-2">{{ $booking->email }}</td>
                                <td class="border px-4 py-2">{{ $booking->phone }}</td>
                                <td class="border px-4 py-2">{{ $booking->education }}</td>
                                <td class="border px-4 py-2">{{ $booking->gender }}</td>
                        
                                <td class="border px-4 py-4">
                                    <a href="/booking/edit/{{$booking->id}}" class="text-blue-500 hover:underline"><i class="fa-solid fa-pen-to-square"></i></a>
                                    
                                    <form action="/booking/delete/{{ $booking->id }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-500 hover:underline"><i class="fa-solid fa-trash"></i></button>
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