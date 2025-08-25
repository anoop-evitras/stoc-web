<section class="overflow-hidden pt-100 pb-100 homegallery">
    <div class="container">

        <div class="row  ">
            <div class="col-lg-12">
                <div class=" anime text-center top-headwrap">
                  <h2 class="fz-14 fw-medium text-uppercase">CHURCH PHOTO GALLERY</h2>
                    <h3 class=" fw-light ff3">Captured Blessings</h3>

                </div>
            </div>
        </div>
        <div class="row gallerywraper anime">

            <div class=" col-lg-4 col-6">
                <a href="#" class="gal-box item swiper-slide" data-fancybox="gallery"
                    data-src="assets/images/church/gall1.jpg">
                    <figure>
                        <img src="assets/images/church/gall1.jpg" alt="image">
                    </figure>
                </a>
            </div>

            <div class=" col-lg-4 col-6">
                <a href="#" class="gal-box item swiper-slide" data-fancybox="gallery"
                    data-src="assets/images/church-gallery.mp4">
                    <figure>
                        <!-- <video muted controls>
                    <source src="assets/images/church-gallery.mp4" type="video/mp4">
                </video> -->
                        <div class="video-container" id="videoContainer">
                            <video id="videoElement" loop muted playsinline>
                                <source src="assets/images/church-gallery.mp4" type="video/mp4">
                                <div class="loading">Loading video...</div>
                                Your browser does not support the video tag.
                            </video>

                            <!-- Dark overlay -->
                            <div class="overlay"></div>

                            <!-- Main centered play/pause button -->
                            <button class="play-pause-btn" id="playPauseBtn">
                                <div class="play-icon" id="playIcon"></div>
                                <div class="pause-icon" id="pauseIcon" style="display: none;">
                                    <div class="pause-bar"></div>
                                    <div class="pause-bar"></div>
                                </div>
                            </button>

                            <!-- Corner controls -->
                            <!-- <div class="corner-controls">
                                <button class="corner-btn" id="cornerBtn" aria-label="Play">
                                    <div class="play-icon" id="cornerPlayIcon" style="transform: scale(0.6);"></div>
                                    <div class="pause-icon" id="cornerPauseIcon" style="display: none; transform: scale(0.6);">
                                        <div class="pause-bar"></div>
                                        <div class="pause-bar"></div>
                                    </div>
                                </button>
                            </div> -->
                        </div>
                    </figure>
                </a>
                <a href="#" class="gal-box item swiper-slide" data-fancybox="gallery"
                    data-src="assets/images/church/gall3.jpg">
                    <figure>
                        <img src="assets/images/church/gall3.jpg" alt="image">
                    </figure>
                </a>
            </div>

            <div class=" col-lg-4 ">
                <a href="#" class="gal-box item swiper-slide" data-fancybox="gallery"
                    data-src="assets/images/church/gall4.jpg">
                    <figure>
                        <img src="assets/images/church/gall4.jpg" alt="image">
                    </figure>
                </a>
            </div>

        </div>

    </div>
</section>

<script>
        class VideoPlayer {
            constructor() {
                this.video = document.getElementById('videoElement');
                this.container = document.getElementById('videoContainer');
                this.playPauseBtn = document.getElementById('playPauseBtn');
                this.playIcon = document.getElementById('playIcon');
                this.pauseIcon = document.getElementById('pauseIcon');
                
                this.isPlaying = false;
                this.hideControlsTimeout = null;
                
                this.init();
            }

            init() {
                // Event listeners
                this.container.addEventListener('click', (e) => {
                    if (e.target === this.playPauseBtn) {
                        return; // Let button handle its own click
                    }
                    this.togglePlay();
                });

                this.playPauseBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.togglePlay();
                });


                this.video.addEventListener('play', () => {
                    this.isPlaying = true;
                    this.updateUI();
                    this.startHideControlsTimer();
                });

                this.video.addEventListener('pause', () => {
                    this.isPlaying = false;
                    this.updateUI();
                    this.clearHideControlsTimer();
                });

                this.container.addEventListener('mouseenter', () => {
                    this.showControls();
                    this.clearHideControlsTimer();
                });

                this.container.addEventListener('mouseleave', () => {
                    if (this.isPlaying) {
                        this.startHideControlsTimer();
                    }
                });

                // Keyboard support
                document.addEventListener('keydown', (e) => {
                    if (e.code === 'Space') {
                        e.preventDefault();
                        this.togglePlay();
                    }
                });

                // Initialize UI
                this.updateUI();
            }

            togglePlay() {
                if (this.isPlaying) {
                    this.video.pause();
                } else {
                    this.video.play().catch(error => {
                        console.log('Autoplay prevented:', error);
                    });
                }
            }

            updateUI() {
                // Update main button
                if (this.isPlaying) {
                    this.playIcon.style.display = 'none';
                    this.pauseIcon.style.display = 'flex';
                    this.playPauseBtn.setAttribute('aria-label', 'Pause video');
                } else {
                    this.playIcon.style.display = 'block';
                    this.pauseIcon.style.display = 'none';
                    this.playPauseBtn.setAttribute('aria-label', 'Play video');
                }

                

                // Update container class
                if (this.isPlaying) {
                    this.container.classList.remove('paused');
                } else {
                    this.container.classList.add('paused');
                }
            }

            showControls() {
                // Controls are shown via CSS hover states
            }

            startHideControlsTimer() {
                this.clearHideControlsTimer();
                this.hideControlsTimeout = setTimeout(() => {
                    // Controls are hidden via CSS when not hovering
                }, 3000);
            }

            clearHideControlsTimer() {
                if (this.hideControlsTimeout) {
                    clearTimeout(this.hideControlsTimeout);
                    this.hideControlsTimeout = null;
                }
            }
        }

        // Initialize the video player when the page loads
        document.addEventListener('DOMContentLoaded', () => {
            new VideoPlayer();
        });

        // Add some additional interactive effects
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('videoContainer');
            
            // Add ripple effect on click
            container.addEventListener('click', (e) => {
                const ripple = document.createElement('div');
                const rect = container.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.3);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    left: ${x - 10}px;
                    top: ${y - 10}px;
                    width: 20px;
                    height: 20px;
                    pointer-events: none;
                `;
                
                container.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>


<!-- Components script  -->
<!-- <script>
    (function ($) {
        "use strict";

    })(jQuery);
</script> -->