<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-lg shadow-sm">
            <div class="p-8">
                <h2 class="text-center mb-8 text-4xl" style="font-family: Georgia, serif;">Kontak Kami</h2>
                
                @if(session('success'))
                    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block mb-2 text-lg" style="font-family: Georgia, serif;">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="w-full px-4 py-3 bg-gray-300 border-0 rounded focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-lg" style="font-family: Georgia, serif;">E-mail</label>
                            <input type="email" name="email" class="w-full px-4 py-3 bg-gray-300 border-0 rounded focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block mb-2 text-lg" style="font-family: Georgia, serif;">Pesan</label>
                            <textarea name="pesan" rows="4" class="w-full px-4 py-3 bg-gray-300 border-0 rounded focus:ring-2 focus:ring-blue-500" required></textarea>
                        </div>
                        <div>
                            <label class="block mb-2 text-lg" style="font-family: Georgia, serif;">No.Telepon</label>
                            <input type="tel" name="no_telepon" class="w-full px-4 py-3 bg-gray-300 border-0 rounded focus:ring-2 focus:ring-blue-500" required>
                            <div class="text-right mt-4">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-full text-lg">
                                    Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                
                <hr class="my-8 border-gray-300">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div style="font-family: Georgia, serif;">
                        <h5 class="text-xl font-bold mb-3">Kantor Pusat & Pabrik</h5>
                        <p class="leading-relaxed">
                            Jl. Pajajaran, Kel. Gandasari, Kec.<br>
                            Jatiuwung Tangerang 15137 - Indonesia<br>
                            📞 : (62-21) 591 9442<br>
                            ✉️ : info@jembo.com
                        </p>
                    </div>
                    <div style="font-family: Georgia, serif;">
                        <h5 class="text-xl font-bold mb-3">Kantor Pemasaran</h5>
                        <p class="leading-relaxed">
                            Mega Glodok Kemayoran Office Tower B<br>
                            6th Floor, Jl. Angkasa Kav. B-6, Jakpus<br>
                            📞 : (62-21) 6570.1511<br>
                            ✉️ : info@jembo.com
                        </p>
                    </div>
                </div>
                
                <hr class="my-6 border-gray-300">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center" style="font-family: Georgia, serif;">
                    <div>
                        <p class="text-lg">
                            📞 Call Center : <a href="tel:021-65701511" class="text-gray-800 hover:underline">021-65701511</a>
                        </p>
                    </div>
                    <div>
                        <p class="text-lg">
                            💬 Whatsapp : <a href="https://wa.me/6281118866081" class="text-gray-800 hover:underline">0811186608</a>
                        </p>
                    </div>
                    <div>
                        <p class="text-lg">
                            💬 SMS Center : <a href="sms:0811186608" class="text-gray-800 hover:underline">0811186608</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>