<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/digital.css') }}?v=digital1" type="text/css">

    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Digital">

    <header class="mw-header-digital">
        <div class="container">
            <div class="row align-items-center mw-header-inner">
                <div class="col-auto">
                    <module type="logo" class="mw-header-logo" id="digital-header-logo"/>
                </div>
                <div class="col d-flex justify-content-end align-items-center">
                    <module type="menu" name="header_menu" template="navbar" id="digital-header-menu"/>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">

            {{-- Hero (legacy header/skin-1) --}}
            <section class="mw-hero-digital" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
                <div class="mw-hero-overlay"></div>
                <div class="container text-center">
                    <div class="row">
                        <div class="col-12 col-lg-10 mx-auto">
                            <h1>Describe your company</h1>
                            <p>Describe your company and services with few words and explain why you are the best choice.</p>
                            <a class="btn btn-primary btn-lg px-5" href="#features">Call to action</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Features (legacy features/skin-2) --}}
            <section class="mw-section" id="features">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-8 mx-auto">
                            <h4>The Feature Title</h4>
                        </div>
                    </div>
                    <div class="row text-center mt-5">
                        <div class="col-12 col-md-6 col-lg-4 mx-auto mb-5 text-center">
                            <i class="mw-feature-icon mb-3 mw-micon-Add-User"></i>
                            <p class="mt-3">To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <a class="btn btn-outline-primary btn-md mt-2" href="#features">Learn More</a>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 mx-auto mb-5 text-center">
                            <i class="mw-feature-icon mb-3 mw-micon-Add-UserStar"></i>
                            <p class="mt-3">To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <a class="btn btn-outline-primary btn-md mt-2" href="#features">Learn More</a>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 mx-auto mb-5 text-center">
                            <i class="mw-feature-icon mb-3 mw-micon-Administrator"></i>
                            <p class="mt-3">To get started in learning how to observe the stars much better, there are some basic things.</p>
                            <a class="btn btn-outline-primary btn-md mt-2" href="#features">Learn More</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Video (legacy videos/skin-1) --}}
            <section class="mw-section">
                <div class="container text-center">
                    <div class="row">
                        <div class="col-12 col-lg-10 mx-auto">
                            <h1>Share your story <br> with a video</h1>
                            <p>Authenticity is key. <br> Share your journey, your passion, and the real reason behind your venture. <br> People connect with genuine stories.</p>
                            <div class="mt-4">
                                <module type="video" template="default" url="{{ template_asset('videos/example.mp4') }}" height="500" id="digital-video"/>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Gallery (legacy gallery/skin-3) --}}
            <section class="mw-section">
                <div class="container">
                    <module type="pictures" template="skin-3" id="digital-gallery"/>
                </div>
            </section>

            {{-- Content (legacy content/skin-2) --}}
            <section class="mw-section">
                <div class="container text-center">
                    <div class="row">
                        <div class="col-12 col-lg-8 mx-auto">
                            <div class="mb-4">
                                <i class="mw-content-icon mw-micon-Anchor"></i>
                            </div>
                            <h3>Your Story Should Evolve Over Time</h3>
                            <p class="mb-3">Update your audience on new developments and how <br> you're overcoming challenges.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Blog (legacy blog/skin-1) --}}
            <section class="mw-section">
                <div class="container">
                    <module type="posts" template="skin-1" slides-md="2" slides-lg="3" adaptive_height="true" id="digital-blog"/>
                </div>
            </section>

            {{-- Testimonials (legacy testimonials/skin-3) --}}
            <section class="mw-section">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-8 mx-auto">
                            <h5>Pictures In The Sky</h5>
                            <p>The $79 iWork &rsquo;08 appears to be a good deal for anyone needing an affordable office suite for the Mac. Apple has finally added a spreadsheet application. At first glance, Numbers is an elegant no-brainer for anyone migrating from Microsoft Excel.</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <module type="testimonials" template="skin-10" project_name="Testimonials 1" id="digital-testimonials"/>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="mw-footer-digital">
        <div class="container-fluid">
            <div class="row text-md-start text-center">
                <div class="col-lg-5 col-12 mb-4 edit" field="digital-footer-about" rel="global">
                    <p class="mw-footer-heading">Website Builder and CMS</p>
                    <small>Microweber is a website builder and content management system of new generation.</small>
                    <div class="mt-3">
                        <module type="menu" name="footer_menu" template="simple" id="digital-footer-menu"/>
                    </div>
                </div>
                <div class="col-lg-4 col-12 mb-4">
                    <div class="edit" field="digital-footer-phone" rel="global">
                        <small>Phone</small>
                        <p class="mt-2">123-456-7890</p>
                    </div>
                    <div class="edit" field="digital-footer-email" rel="global">
                        <small>Email</small>
                        <p class="mt-2"><a href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                    </div>
                    <div class="edit" field="digital-footer-social" rel="global">
                        <p>Social</p>
                        <module type="social_links" template="skin-4" id="digital-footer-social-links"/>
                    </div>
                </div>
                <div class="col-lg-3 col-12 mb-4 edit" field="digital-footer-address" rel="global">
                    <small>California</small>
                    <p class="mt-2">21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                    <small>New York</small>
                    <p class="mt-2">74 Howell Islands Suite 834 Rochester, NY</p>
                </div>
            </div>
            <div class="row mw-footer-bottom">
                <div class="col-12 text-center">
                    <small>&copy; All Rights Reserved.</small>
                </div>
            </div>
        </div>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up mdi-18px"></i></button>

    <script>
        (function () {
            var toTop = document.getElementById('to-top');
            if (!toTop) return;
            function onScroll() {
                toTop.style.display = window.scrollY > 400 ? 'inline-flex' : 'none';
            }
            window.addEventListener('scroll', onScroll);
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            onScroll();
        })();
    </script>

</body>
</html>
