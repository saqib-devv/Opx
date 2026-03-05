<footer class="nexus-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <img loading="lazy" src="assets/img/logo.svg" class="footer-logo mb-4" alt="Nexus Publishers">
                <p class="footer-desc">
                    Nexus Publishers INC. is an independent, privately owned company with no affiliations, subsidiaries,
                    or parent companies. We operate with full autonomy in all business operations and decision making
                    processes.
                </p>
                <div class="footer-socials">
                    <a href="https://www.facebook.com/nexuspublishersinc/"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/nexuspublishersinc/"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.trustpilot.com/review/nexuspublishersinc.com"><i
                            class="fa-solid fa-star"></i></a>
                    <a href="https://www.linkedin.com/company/nexus-publishers-inc/about/?viewAsMember=true/"><i
                            class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.twitter.com/nexuspublishersinc/"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://www.youtube.com/@nexuspublishersinc"><i
                            class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6 mb-4 mb-lg-0">
                <h5 class="footer-heading">Quick links</h5>
                <ul class="footer-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Portfolio</a></li>
                    <li><a href="#">Testimonials</a></li>
                    <li><a href="#">Blogs</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6 mb-4 mb-lg-0">
                <h5 class="footer-heading">Services</h5>
                <ul class="footer-links">
                    <li><a href="#">Book Writing</a></li>
                    <li><a href="#">Book Editing</a></li>
                    <li><a href="#">Book Cover Design</a></li>
                    <li><a href="#">Publishing</a></li>
                    <li><a href="#">Book Marketing</a></li>
                    <li><a href="#">Audio Book</a></li>
                    <li><a href="#">Book Illustration</a></li>
                    <li><a href="#">Book Distribution </a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Contact Info</h5>
                <ul class="contact-list">
                    <a href="mailto:info@nexuspublishersinc.com">
                        <li><i class="fas fa-envelope"></i>info@nexuspublishersinc.com</li>
                    </a>
                    <a href="tel:+12092085808">
                        <li><i class="fas fa-phone-alt"></i>+1 (209) 208 5808</li>
                    </a>
                    <a href="tel:+12092085808">
                        <li><i class="fas fa-phone-alt"></i>+1 (209) 208 5808</li>
                    </a>
                    <a href="https://www.google.com/maps/place/3657+Nicole+Ct,+Turlock,+CA+95382">
                        <li><i class="fas fa-map-marker-alt"></i>3657 Nicole Ct,Turlock,CA,95382</li>
                    </a>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="row footer-bottom">
            <div class="col-md-6">
                <p class="main-pera text-white">© 2026 Nexus Publishers INC All right reserved</p>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="#">Privacy Policy</a> | <a href="#">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js"
    integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="assets/js/main.js"></script>


<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.10.0/gsap.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Slick Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>

<script>
    var input = document.querySelector("#phone");
    window.intlTelInput(input, {
        initialCountry: "auto",
        geoIpLookup: function (callback) {
            fetch("https://ipapi.co/json/")
                .then(res => res.json())
                .then(data => callback(data.country_code))
                .catch(() => callback("us"));
        },
        separateDialCode: true,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
    });
</script>

</body>

</html>