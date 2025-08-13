<div id="imageModal" class="fixed inset-0 hidden flex items-center justify-center z-50" style="background-color: rgba(0, 0, 0, 0.6);">
    <div class="bg-white rounded-lg shadow-lg max-w-2xl w-full p-6 relative">
        <button id="closeModalBtn" class="absolute text-xl w-5 text-gray-500 hover:text-gray-800">&times;</button>
        <div class="flex justify-between items-center mx-6">
            <h3 class="font-semibold text-sm">Tarik gambar untuk menggerakkan gambar / Scroll mouse untuk zoom gambar</h3>
        </div>
        <div id="imageContainer" class="overflow-hidden mt-4">
            <img id="modalImage" src="" class="w-full h-auto cursor-grab transform transition-transform duration-300" alt="Zoomed Image">
        </div>
    </div>
</div>