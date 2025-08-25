    <!-- swipper Banner-->
    <section class="asset-banner ">

        <div class="item">
            <span class="bg-img" style="background-image:url('assets/images/church-banner.png');">
                <video autoplay muted loop playsinline poster="assets/images/church-banner.png">
                    <source src="assets/images/church-banner.mp4" type="video/mp4">
                </video>
            </span>
            <div class="container">
                <div class="row align-items-sm-center">
                    <div class="col-md-12">
                        <!-- <div class="left ">
                            
                            <h1><span><span>St. Thomas Orthodox Cathedral, Dubai
                                    </span></span> </h1>
                            <span>
                                <span class="more-link"><a href="#" class="btn">Our Church</a></span>
                                <span class="more-link"><a href="#" class="btn two">New Here</a></span>
                            </span>
                        </div> -->
                    </div>
                </div>
            </div>

        </div>


        <!-- Background Audio -->
        <audio id="bg-audio" loop>
            <source src="assets/images/prayer-song.mp3" type="audio/mp3">
        </audio>

        <!-- Audio Control Button -->
        <button id="audio-control" class="audio-btn">
            <span id="audio-icon" class="paused playpause">
                <img src="assets/images/play-buttton.png" alt="image" class="play">
                <img src="assets/images/pause.png" alt="image" class="pause">
            </span>
        </button>


        <div class="marquee">
            <div class="container">
                <div class="whats-new">
                    <span>Flash News</span>
                </div>
                <div class="marquee_text">
                    <a href="">St. Thomas Orthodox Cathedral, Dubai Golden Jubilee Year Inauguration (10.11.2025)</a>
                    <a href="">St. Thomas Orthodox Cathedral, Dubai Golden Jubilee Year Inauguration (10.11.2025)</a>
                    <a href="">St. Thomas Orthodox Cathedral, Dubai Golden Jubilee Year Inauguration (10.11.2025)</a>
                    <a href="">St. Thomas Orthodox Cathedral, Dubai Golden Jubilee Year Inauguration (10.11.2025)</a>
                    <a href="">St. Thomas Orthodox Cathedral, Dubai Golden Jubilee Year Inauguration (10.11.2025)</a>
                    <a href="">St. Thomas Orthodox Cathedral, Dubai Golden Jubilee Year Inauguration (10.11.2025)</a>

                </div>

            </div>
        </div>


    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const audio = document.getElementById("bg-audio");
            const icon = document.getElementById("audio-icon");
            const btn = document.getElementById("audio-control");

            let started = false;

            // First click anywhere on page starts audio
            document.body.addEventListener("click", function initAudio() {
                if (!started) {
                    audio.play().catch(err => console.log("Autoplay blocked:", err));
                    started = true;
                    icon.classList.remove("paused");
                    icon.classList.add("playing");
                    document.body.removeEventListener("click", initAudio);
                }
            });

            // Button toggles play/pause
            btn.addEventListener("click", function (e) {
                e.stopPropagation(); // prevent triggering body click
                if (audio.paused) {
                    audio.play();
                    icon.classList.remove("paused");
                    icon.classList.add("playing");
                } else {
                    audio.pause();
                    icon.classList.remove("playing");
                    icon.classList.add("paused");
                }
            });
        });
    </script>