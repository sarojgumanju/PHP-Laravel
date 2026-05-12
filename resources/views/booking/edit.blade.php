<x-layout>
    <section class="py-8 px-16 bg-gray-100 mt-5 ">
        <div class="container mx-auto w-[50%]">

            <div class="flex justify-between items-center   mb-3">
                <h1 class="text-2xl font-bold">Booking Edit</h1>
                <a href="/booking" class="text-white bg-(--primary)/85 hover:bg-(--primary) px-4 py-2 rounded-2xl">Go Back</a>
            </div>

            {{-- {{$booking}} -- for testing purpose --}}

            <div class="">
                <form action="/booking/update/{{$booking->id}}" method="post" class="space-y-5">
                    @csrf
                    @method("patch")
                    Full Name: <input type="text" name="full_name" value="{{$booking->full_name}}" placeholder="John Doe" class="border-2 border-gray-300 rounded-lg p-2 w-full">
                    
                    Email: <input type="email" name="email" value="{{$booking->email}}" placeholder="john.doe@example.com" class="border-2 border-gray-300 rounded-lg p-2 w-full">

                    Phone: <input type="number" value="{{$booking->phone}}" placeholder="Enter your phone number." name="phone" class="border-2 border-gray-300 rounded-lg p-2 w-full">

                    <div>
                        <label for="education">Education:</label>
                        <select name="education" id="education"  class="border-2 border-gray-300 rounded-lg p-2 w-full">
                            <option >{{$booking->education}}</option>
                            <option value="high_school">High School</option>
                            <option value="bachelor">Bachelor's Degree</option>
                            <option value="master">Master's Degree</option>
                            <option value="phd">PhD</option>
                        </select>
                    </div> 

                    <div class="flex items-center gap-x-4">
                        <label for="gender" class="">Gender:</label>

                        <label for="male">Male</label>
                        <input type="radio" id="male" name="gender"  class="accent-red-500" {{$booking->gender == 'male' ? 'checked' : ''}}>

                        <label for="female">Female</label>
                        <input type="radio" id="female"  name="gender" class="accent-red-500"
                        {{$booking->gender == 'female' ? 'checked' : ''}}>
                        

                        <label for="other">Other</label>
                        <input type="radio" id="other" name="gender" class="accent-red-500"
                        {{$booking->gender == 'other' ? 'checked' : ''}}>
                        
                    </div>

                    <div class=" flex flex-col gap-y-1.5">
                        <label for="review">Your suggestion:</label>
                        <textarea name="review" id="review" rows="6" class="border-2 border-red-500 rounded-lg p-2 w-[50%]">{{$booking->review}}</textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" value="" id="privacy-policy" name="privacy-policy" class="accent-red-500" {{$booking->privacy_policy == 'accepted' ? 'checked' : ''}}>
                        <label for="privacy-policy">I agree to the terms and conditions. </label> 
                    </div>

                    <button type="submit" class="bg-(--primary)/85 hover:bg-(--primary) px-4 py-2 rounded-2xl text-white mt-3">Update</button>
                </form>
            </div>  
        </div>
    </section>
    
</x-layout>