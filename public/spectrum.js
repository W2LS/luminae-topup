window.addEventListener('load', () => {
    const canvas = document.getElementById('circleSpectrum');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let audioContext, analyser, dataArray, source;

    function resizeCanvas() {
        canvas.width = 1200;
        canvas.height = 1200;
    }
    resizeCanvas();

    async function startAudio() {
        try {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
            analyser = audioContext.createAnalyser();

            // --- RAHASIA AGAR TIDAK TERLALU RESPONSIF (SMOOTH) ---
            // Nilai 0.8 - 0.9 bikin transisi gelombang jadi halus banget
            analyser.smoothingTimeConstant = 0.85;

            analyser.fftSize = 256;
            const bufferLength = analyser.frequencyBinCount;
            dataArray = new Uint8Array(bufferLength);

            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            source = audioContext.createMediaStreamSource(stream);
            source.connect(analyser);
            animate();
        } catch (err) { console.error("Mic Error:", err); }
    }

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        analyser.getByteFrequencyData(dataArray);

        const centerX = canvas.width / 2;
        const centerY = canvas.height / 2;

        // --- TAMBAHKAN BARIS INI BANG! ---
        // Kita hitung rata-rata 10 data pertama (area Bass)
        let bassSum = 0;
        for(let i = 0; i < 10; i++) bassSum += dataArray[i];
        let bassLevel = bassSum / 10;
        // ----------------------------------------------

        // Sekarang variabel bassLevel di bawah ini sudah aman digunakan
        let baseRadius = 150 + (bassLevel * 0.3);

        ctx.beginPath();
        const points = 120;
        for (let i = 0; i < points; i++) {
            let index = i < points / 2 ? i : points - i;
            let value = dataArray[index];

            let waveHeight = (value * 0.8) + (bassLevel * 0.1);

            if (waveHeight > 200) waveHeight = 200;

            const angle = (i * 2 * Math.PI) / points;
            const x = centerX + (baseRadius + waveHeight) * Math.cos(angle);
            const y = centerY + (baseRadius + waveHeight) * Math.sin(angle);

            if (i === 0) ctx.moveTo(x, y);
            else ctx.lineTo(x, y);
        }

        ctx.closePath();
        ctx.lineWidth = 8;
        ctx.strokeStyle = '#FFFFFF';
        ctx.shadowBlur = 50;
        ctx.shadowColor = '#4F46E5';
        ctx.stroke();

        requestAnimationFrame(animate);
    }

    document.body.addEventListener('click', () => {
        if (!audioContext) startAudio();
    }, { once: true });
});
