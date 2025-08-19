<footer class="footer-custom text-white pt-4 pb-3 px-3">
    <div class="container text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-8 mb-3 mb-md-0">
                <p class="mb-1 small">
                    تمام حقوق قالب و محتوای سایت محفوظ است. هرگونه کپی‌برداری غیرقانونی و
                    بدون اجازه از سایت
                    <span class="text-primary fw-bold">موزیکفا</span> پیگرد قانونی دارد.
                </p>
                <p class="small text-secondary">
                    © 2025 MusicFa.ir - All Rights Reserved.
                </p>
            </div>

            <div class="col-md-4 text-md-end">
                <div class="social-icons d-flex justify-content-center justify-content-md-end gap-3">
                    <a href="#" target="_blank" class="social-icon telegram" aria-label="تلگرام">
                        <i class="bi bi-telegram fs-5"></i>
                    </a>
                    <a href="#" target="_blank" class="social-icon instagram" aria-label="اینستاگرام">
                        <i class="bi bi-instagram fs-5"></i>
                    </a>
                    <a href="#" target="_blank" class="social-icon youtube" aria-label="یوتیوب">
                        <i class="bi bi-youtube fs-5"></i>
                    </a>
                    <a href="#" target="_blank" class="social-icon spotify" aria-label="اسپاتیفای">
                        <i class="bi bi-spotify fs-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const audio = document.getElementById("audioPlayer");
    const playPauseBtn = document.getElementById("playPauseBtn");
    const playIcon = document.getElementById("playIcon");
    const progressBar = document.getElementById("progressBar");

    playPauseBtn.addEventListener("click", () => {
        if (audio.paused) {
            audio.play();
            playIcon.classList.replace("bi-play-fill", "bi-pause-fill");
        } else {
            audio.pause();
            playIcon.classList.replace("bi-pause-fill", "bi-play-fill");
        }
    });

    audio.addEventListener("timeupdate", () => {
        const percent = (audio.currentTime / audio.duration) * 100;
        progressBar.style.width = percent + "%";
    });
</script>