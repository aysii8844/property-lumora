<section class="py-28 bg-white">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex justify-between items-end mb-14">

            <div data-aos="fade-right">

                <p class="text-yellow-500 uppercase tracking-widest">
                    Our Properties
                </p>

                <h2 class="text-5xl font-bold text-slate-900 mt-4">
                    Find Your Perfect Home
                </h2>

            </div>


            <a href="#"
            class="hidden md:block text-yellow-500 font-semibold">
                View All →
            </a>

        </div>



        <div class="grid md:grid-cols-3 gap-8">


            <!-- Card 1 -->
            <div 
             data-aos="fade-up"
             data-aos-duration="1000"
             data-aos-easing="ease-out-cubic"
            class="bg-white rounded-[30px] overflow-hidden shadow-xl hover:-translate-y-3 transition duration-500">


                <div class="relative">

                    <img 
                    src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c"
                    class="w-full h-80 object-cover">

                    <span class="absolute top-5 left-5 bg-yellow-500 text-white px-4 py-2 rounded-full text-sm">
                        Featured
                    </span>

                </div>


                <div class="p-7">

                    <h3 class="text-2xl font-bold">
                        Modern Luxury Villa
                    </h3>


                    <p class="text-slate-500 mt-2">
                        📍 Surabaya, Indonesia
                    </p>


                    <div class="flex gap-5 mt-5 text-sm text-slate-600">

                        <span>
                            🛏 4 Beds
                        </span>

                        <span>
                            🚿 3 Bath
                        </span>

                        <span>
                            240 m²
                        </span>

                    </div>


                    <div class="mt-7 flex justify-between items-center">

                        <h4 class="text-xl font-bold text-yellow-500">
                            Rp 2.5 M
                        </h4>


                        <button
                         onclick="openProperty()"
                         class="bg-slate-900 text-white px-5 py-3 rounded-full">
                         Detail
                         </button>

                    </div>

                </div>

            </div>




            <!-- Card 2 -->
            <div 
             data-aos="fade-up"
             data-aos-duration="1200"
             data-aos-easing="ease-out-cubic"
            class="bg-white rounded-[30px] overflow-hidden shadow-xl hover:-translate-y-3 transition duration-500">


                <img 
                src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea"
                class="w-full h-80 object-cover">


                <div class="p-7">

                    <h3 class="text-2xl font-bold">
                        Elegant Family House
                    </h3>


                    <p class="text-slate-500 mt-2">
                        📍 Jakarta, Indonesia
                    </p>


                    <div class="flex gap-5 mt-5 text-sm text-slate-600">

                        <span>🛏 3 Beds</span>
                        <span>🚿 2 Bath</span>
                        <span>180 m²</span>

                    </div>


                    <div class="mt-7 flex justify-between items-center">

                        <h4 class="text-xl font-bold text-yellow-500">
                            Rp 1.8 M
                        </h4>


                        <button
                         onclick="openProperty()"
                         class="bg-slate-900 text-white px-5 py-3 rounded-full">
                         Detail
                         </button>

                    </div>

                </div>

            </div>




            <!-- Card 3 -->
            <div 
             data-aos="fade-up"
             data-aos-duration="1400"
             data-aos-easing="ease-out-cubic"
            class="bg-white rounded-[30px] overflow-hidden shadow-xl hover:-translate-y-3 transition duration-500">


                <img 
                src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                class="w-full h-80 object-cover">


                <div class="p-7">

                    <h3 class="text-2xl font-bold">
                        Minimalist Residence
                    </h3>


                    <p class="text-slate-500 mt-2">
                        📍 Bandung, Indonesia
                    </p>


                    <div class="flex gap-5 mt-5 text-sm text-slate-600">

                        <span>🛏 3 Beds</span>
                        <span>🚿 2 Bath</span>
                        <span>150 m²</span>

                    </div>


                    <div class="mt-7 flex justify-between items-center">

                        <h4 class="text-xl font-bold text-yellow-500">
                            Rp 1.3 M
                        </h4>


                        <button
                         onclick="openProperty()"
                         class="bg-slate-900 text-white px-5 py-3 rounded-full">
                         Detail
                         </button>

                    </div>

                </div>

            </div>


        </div>

    </div>

    </section>
<div id="propertyModal"
class="hidden fixed inset-0 z-[100] bg-black/60 flex items-center justify-center px-6">


    <div 
    data-aos="zoom-in"
    class="bg-white rounded-[30px] max-w-lg w-full p-8 relative">


        <button
        onclick="closeProperty()"
        class="absolute top-5 right-6 text-2xl">

            ×

        </button>


        <img 
        src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c"
        class="rounded-3xl h-60 w-full object-cover">


        <h2 class="text-3xl font-bold mt-6">
            Modern Luxury Villa
        </h2>


        <p class="text-slate-500 mt-3">
            📍 Surabaya, Indonesia
        </p>


        <div class="mt-5 space-y-2">

            <p>🛏 4 Bedrooms</p>
            <p>🚿 3 Bathrooms</p>
            <p>📐 240 m² Building Area</p>
            <p>🌳 Private Garden</p>

        </div>


        <a 
        data-aos="fade-up"
        href="#"
        class="block text-center bg-yellow-500 text-white py-4 rounded-full mt-7">

            Contact Agent

        </a>


    </div>

</div>


<script>

function closeProperty(){

    document
    .getElementById('propertyModal')
    .classList
    .add('hidden');

}




function closeProperty(){

document
.getElementById('propertyModal')
.classList
.add('hidden');

}

</script>