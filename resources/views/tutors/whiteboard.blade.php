<div class="bg-white rounded-lg p-4 mb-6">
    <h3 class="font-semibold mb-2">Whiteboard (Tutor Only)</h3>

    <!-- Erase toggle button -->
    <button id="toggle-eraser" class="btn-pastel-yellow mb-2 px-4 py-2 rounded shadow">
        Switch to Erase
    </button>

    <!-- Canvas -->
    <canvas id="whiteboard" width="700" height="400" style="border:1px solid #ccc; background: #fffbe6;"></canvas>

    <script>
        const canvas = document.getElementById('whiteboard');
        const ctx = canvas.getContext('2d');

        let drawing = false;
        let erasing = false;

        ctx.strokeStyle = '#000'; // default pen color: black
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';

        canvas.addEventListener('mousedown', (e) => {
            drawing = true;
            ctx.beginPath();
            ctx.moveTo(e.offsetX, e.offsetY);
        });

        canvas.addEventListener('mousemove', (e) => {
            if (!drawing) return;

            if (erasing) {
                const size = 10; // Eraser size
                ctx.clearRect(e.offsetX - size / 2, e.offsetY - size / 2, size, size);
            } else {
                ctx.lineTo(e.offsetX, e.offsetY);
                ctx.stroke();
            }
        });

        canvas.addEventListener('mouseup', () => {
            drawing = false;
        });

        canvas.addEventListener('mouseout', () => {
            drawing = false;
        });

        const eraserBtn = document.getElementById('toggle-eraser');

        eraserBtn.addEventListener('click', () => {
            erasing = !erasing;
            eraserBtn.textContent = erasing ? 'Switch to Draw' : 'Switch to Erase';
        });
    </script>
</div>
