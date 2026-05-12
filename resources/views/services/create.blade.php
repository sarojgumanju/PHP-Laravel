<x-layout>
    <section class="bg-gray-100 mt-5 p-16">
        <div class="container w-[60%] mx-auto space-y-10">
            <div class="flex items-center justify-around">
                <h1 class="font-bold text-2xl w-[240px] text-center">Choose the sevice you want to take.</h1>
                <a href="/services" class="bg-(--primary)/85 hover:bg-(--primary) rounded-2xl px-4 py-2">Go back</a>
            </div>
            <div>
                <div class=" w-[50%] ">
                    <form action="/services/store" method="POST" class="space-y-5">
                        @csrf

                        Name: <input type="text" name="name" placeholder="John Doe" class="border-2 border-gray-300 rounded-lg p-2 w-full">
                        <div class="border-2 border-gray-300 rounded-lg p-2 w-full">
                            
                            <select name="service_took" id="service">
                                <option value="">Select a service</option>
                                <option value="Online course">Online course</option>
                                <option value="Offline course">Offline course </option>
                                <option value="Internship">Internship</option>
                            </select>
                        </div>

                        <button type="submit" class="bg-(--primary) text-white px-4 py-2 rounded-2xl hover:bg-(--primary)/85">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>