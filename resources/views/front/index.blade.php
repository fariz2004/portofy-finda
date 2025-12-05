<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>{{ $profile->full_name ?? 'Portofolio-Creative' }}</title>
    <link rel="icon" href="{{ asset('images-writter/icon.png') }}" type="image/gif" sizes="16x16">
    <meta content="text/html;charset=utf-8" http-equiv="Content-Type">
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="Kyros - Personal Website" name="description" />
    <meta content="" name="keywords" />
    <meta content="" name="author" />
    <!-- CSS Files
    ================================================== -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" id="bootstrap" />
    <link href="{{ asset('css/plugins.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/custom-style-5.css') }}" rel="stylesheet" type="text/css" />
    <style>
        :root {
            --primary-color: #7744ab;
            --primary-color-rgb: 119, 68, 171;
        }
    </style>
    <link href="{{ asset('css/coloring.css') }}" rel="stylesheet" type="text/css" />
</head>

<body class="onepage">
    <div id="wrapper">
        {{-- header begin --}}
        <header class="header-light transparent">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="de-flex sm-pt10">
                            <div class="de-flex-col">
                                <div class="de-flex-col">
                                    {{-- logo begin --}}
                                    <div id="logo" class="logo-text text-dark mt-20">
                                        <a href="{{ route('home') }}" class="underline">
                                            {{ $profile->full_name ?? 'Your Name' }}
                                        </a>
                                    </div>
                                    {{-- logo close --}}
                                </div>
                            </div>
                            <div class="de-flex-col header-col-right">
                                <ul id="mainmenu">
                                    <li><a class="active" href="#top">Home<span></span></a></li>
                                    <li><a href="#section-about">About Me<span></span></a></li>
                                    <li><a href="#section-services">What I Do<span></span></a></li>
                                    <li><a href="#section-portfolio">Portfolio<span></span></a></li>
                                    <li><a href="#section-resume">My Resume<span></span></a></li>
                                    <li>
                                        <a class="{{ request()->routeIs('blog.index') ? 'active' : '' }}"
                                        href="{{ route('blog.index') }}">
                                            Blog<span></span>
                                        </a>
                                    </li>
                                    <li><a href="#section-contact">Contact<span></span></a></li>
                                </ul>
                                <div class="menu_side_area">
                                    <span id="menu-btn"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        {{-- header close --}}
        {{-- content begin --}}
        <div class="no-bottom no-top" id="content">
            <div id="top"></div>

            {{-- preloader --}}
            <div id="preloader">
                <div class="preloader1"></div>
            </div>
            
            {{-- float text social --}}
            <div class="float-text">
                <div class="de_social-icons">
                    <a href="{{ $profile->link_facebook ?? '#' }}"><i class="fa fa-facebook fa-lg"></i></a>
                    <a href="{{ $profile->link_x ?? '#' }}"><i class="fa fa-twitter fa-lg"></i></a>
                    <a href="{{ $profile->link_instagram ?? '#' }}"><i class="fa fa-instagram fa-lg"></i></a>
                </div>
                <span>Follow Me</span>
            </div>
    
            <!-- load external content begin -->
            <div id="de_modal">
                <button class="button-close"></button>
                <div class="d-modal-loader"></div>
            </div>
             <!-- load external content close -->

            <section aria-label="section" class="jarallax no-top-md no-bottom">
                <img src="{{ asset('images-writter/background/1.jpg') }}" class="jarallax-img" alt="">
                <div class="container">
                        <div class="row gx-5 align-items-center">
                            <div class="col-md-6 position-relative z1000">
                                <h5 class="s1 wow fadeInUp" data-wow-delay=".4s">Welcome to my website</h5>
                                <div class="spacer-10"></div>
                                <div class="h1 wow fadeInUp" data-wow-delay=".6s">
                                    Hi, I'm <span class="id-color">{{ $profile->full_name ?? 'Your Name' }}</span><br>a
                                    <div class="typed-strings">
                                        @forelse ($roles as $role)
                                            <p>{{ $role->role_name }}</p>
                                        @empty
                                            <p>{{ $profile->main_role ?? 'Your Main Role' }}</p>
                                        @endforelse
                                    </div>
                                    <div class="typed"></div>
                                </div>
                                <p class="wow fadeInUp" data-wow-delay=".6s">
                                    {{ $profile->hero_description ?? 'Write something about your hero section here from Filament Profile.' }}
                                </p>
                                <div class="spacer-10"></div>
                                <a class="btn-main wow fadeInUp" data-wow-delay=".6s" href="#section-about">About Me</a>
                            </div>
                            <div class="col-md-6 jarallax">
                                {{-- hero image dari profile (storage/public) --}}
                                <img src="{{ $profile && $profile->hero_image ? asset('storage/'.$profile->hero_image) : asset('images-writter/misc/1.png') }}" class="img-fluid wow fadeInUp" data-wow-delay=".8s" alt="">
                            </div>
                        </div>

                        <a href="#section-about" class="mouse-icon-click scroll-to">
                            <span class="mouse fadeScroll relative" data-scroll-speed="10">
                                <span class="scroll"></span>
                            </span>
                        </a>
                    </div>
                
                <div class="de-gradient-edge-bottom"></div>
            </section>

            {{-- ABOUT + ROLES --}}
            <section id="section-about">
                <div class="container relative">
                    <div class="row align-items-center">
                        <div class="col-md-6 wow fadeInUp">
                            <img src="{{ asset('images-writter/misc/6.png') }}" class="img-fluid" alt="">
                        </div>
                            <div class="col-md-6 offset-lg-3 text-center wow fadeInUp" data-wow-delay=".2s">
                                <h2 class="underline">About Me</h2>
                                <p>{{ $profile->about_description ?? 'Tell about yourself here from Profile.about_description.' }}</p>
                            </div>

                            <div class="spacer-single"></div>

                            {{-- Roles as circular progress --}}
                                @foreach ($roles as $role)
                                    <div class="col-lg-3 position-relative wow fadeIn" data-wow-delay=".2s">
                                        <div class="position-relative">
                                            <div class="progressbar" data-animate="false">
                                                <div class="circle" data-percent="{{ $role->percentage ?? 100 }}">
                                                    <div></div>
                                                </div>
                                                <h4>{{ $role->role_name }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>  
                    </div>
                </div>
            </section>

            {{-- QUOTE SECTION --}}
            <section id="section-my-quote" aria-label="section" class="jarallax no-top no-bottom">
                <div class="de-gradient-edge-top"></div>
                <img src="{{ asset('images-writter/background/1.jpg') }}" class="jarallax-img" alt="">
                <div class="v-center">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-10 offset-md-1">
                                <blockquote class="q-big wow fadeIn" data-wow-duration="3s">
                                    <i class="d-big icon_quotations"></i>
                                    {{ $profile->quote_description ?? 'Write your favorite quote in Profile.' }}
                                    <span class="d-quote-by">{{ $profile->quote_maker ?? 'Quote Author' }}</span>
                                </blockquote>
                                <div class="spacer-double"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="de-gradient-edge-bottom"></div>
            </section>

            {{-- SERVICES --}}
            <section id="section-services" class="no-bottom">
                <div class="container relative">
                    <div class="row">
                        <div class="col-md-12 text-center wow fadeInUp">
                            <h2 class="underline">What I Do</h2>
                        </div>
                        <div class="spacer-single"></div>
                        <div class="row">
                            @foreach ($services as $service)
                                <div class="col-md-4 wow fadeIn" data-wow-delay="0s">
                                    <div class="box-number square">
                                        <span class="number wow rotateIn" data-wow-delay=".5s">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div class="text">
                                            <h3><span class="id-color">{{ $service->title }}</span></h3>
                                            <p>{{ $service->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- PORTFOLIO --}}
            <section id="section-portfolio" class="jarallax no-bottom">
                <div class="de-gradient-edge-top"></div>
                <img src="{{ asset('images-writter/background/1.jpg') }}" class="jarallax-img" alt="">
                <div class="container position-relative z1000">
                    <div class="row">
                        <div class="col-md-12 text-center wow fadeInUp">
                            <h2 class="underline">Portfolio</h2>
                            <div class="spacer-single"></div>
                        </div>
                    </div>
                    <div id="gallery" class="row g-4 sequence">
                        @foreach ($projects as $project)
                            <div class="col-md-4 item mb-0">
                                <a class="image-popup-gallery wow"
                                title="{{ $project->title }}"
                                href="{{ $project->image ? asset('storage/'.(is_array($project->image) ? ($project->image[0] ?? '') : $project->image)) : '#' }}">
                                    <div class="card-image-1 mod-d" data-tilt>
                                        <div class="d-text text-center">
                                            <h3>{{ $project->title }}</h3>
                                        </div>
                                        @php
                                            $firstImage = $project->image;
                                            if (is_array($project->image)) {
                                                $firstImage = $project->image[0] ?? null;
                                            }
                                        @endphp
                                        <img
                                            src="{{ $firstImage ? asset('storage/'.$firstImage) : asset('images-writter/gallery/1.jpg') }}"
                                            class="img-fluid"
                                            alt=""
                                        >
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="de-gradient-edge-bottom"></div>
            </section>

            {{-- RESUME (Experience + Education) --}}
            <section id="section-resume">
                <div class="container relative">
                    <div class="row">
                        <div class="col-md-12 text-center wow fadeInUp">
                            <h2 class="underline">My Resume</h2>
                            <div class="spacer-single"></div>
                        </div>
                    </div>
                    <div class="row gh-5">
                        <div class="col-lg-6 wow fadeInUp">
                            <div class="p-4">
                                <h3 class="s_border">Experiences</h3>
                                <ul class="d_timeline">
                                    @foreach ($experiences as $exp)
                                        <li class="d_timeline-item">
                                            <h3 class="d_timeline-title">{{ $exp->start_end }}</h3>
                                            <p class="d_timeline-text">
                                                <span class="d_title">{{ $exp->position }}</span>
                                                <span class="d_company">{{ $exp->company }}</span>
                                                {{ $exp->description }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6 wow fadeInUp">
                            <div class="p-4">
                                <h3 class="s_border">Education</h3>
                                <ul class="d_timeline">
                                    @foreach ($educations as $edu)
                                        <li class="d_timeline-item">
                                            <h3 class="d_timeline-title">{{ $edu->start_end }}</h3>
                                            <p class="d_timeline-text">
                                                <span class="d_title">{{ $edu->degree }}</span>
                                                <span class="d_company">{{ $edu->institution }}</span>
                                                {{ $edu->description }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- FUN FACTS (Stats) --}}
            <section id="section-fun-facts" aria-label="section" class="jarallax">
                <div class="de-gradient-edge-top"></div>
                <img src="{{ asset('images-writter/background/1.jpg') }}" class="jarallax-img" alt="">
                <div class="container">
                        <div class="row">
                            @foreach ($stats as $stat)
                            <div class="col-md-3 wow fadeIn" data-wow-delay="0">
                                <div class="de_count text-center">
                                    <h3 class="timer" data-to="{{ $stat->value }}" data-speed="2500">0</h3>
                                    <span>{{ $stat->label }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                <div class="de-gradient-edge-bottom"></div>
            </section>

            {{-- BLOG --}}
            <section id="section-blog" class="no-bottom">
                <div class="container relative">
                    <div class="row">
                        <div class="col-md-12 text-center wow fadeInUp">
                            <h2 class="underline">Recent Blog</h2>
                            <div class="spacer-single"></div>
                        </div>
                    </div>
                    <div id="carousel-blog" class="owl-carousel wow fadeInUp">
                        @foreach ($blogPosts as $post)
                            <div class="bloglist item">
                                <div class="post-content">
                                    <div class="post-image">
                                        <a href="{{ route('blog.show', $post->slug) }}">
                                            <img alt="" src="{{ $post->image ? asset('storage/'.$post->image) : asset('images-writter/blog/1.jpg') }}" class="lazy">
                                        </a>
                                    </div>
                                    <div class="post-text">
                                        <h4>
                                            <a href="{{ route('blog.show', $post->slug) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h4>
                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- CONTACT --}}
            <section id="section-contact" class="jarallax">
                <div class="de-gradient-edge-top"></div>
                <img src="{{ asset('images-writter/background/4.jpg') }}" class="jarallax-img" alt="">
                <div class="container z-index-1000">
                    <div class="row">
                        <div class="col-md-12 text-center wow fadeInUp">
                            <h2 class="underline">Contact</h2>
                            <div class="spacer-single"></div>
                        </div>
                        <div class="col-lg-8 offset-lg-2 wow fadeInUp">
                            <div class="contact_form_wrapper">

                            {{-- pesan sukses / error --}}
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form name="contactForm" id="contact_form" class="form-border" method="post" action="{{ route('contact.store') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="field-set">
                                                <input type="text"
                                                    name="name"
                                                    id="name"
                                                    class="form-control"
                                                    placeholder="Your Name"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="field-set">
                                                <input type="email"
                                                    name="email"
                                                    id="email"
                                                    class="form-control"
                                                    placeholder="Your Email"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="field-set">
                                                <input type="text"
                                                    name="subject"
                                                    id="subject"
                                                    class="form-control"
                                                    placeholder="Subject"
                                                    required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <div class="field-set">
                                            <textarea name="message"
                                                    id="message"
                                                    class="form-control"
                                                    placeholder="Your Message"
                                                    required></textarea>
                                        </div>

                                        <div id='submit' class="mt10">
                                            <input type='submit'
                                                id='send_message'
                                                value='Send Message'
                                                class="btn-main">
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="spacer-double"></div>
                            <div class="row text-center wow fadeInUp">
                                <div class="col-md-4">
                                    <div class="wm-1"></div>
                                    <h6>Email Me</h6>
                                    <p>{{ $profile->email ?? 'contact@example.com' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <div class="wm-1"></div>
                                    <h6>Call Me</h6>
                                    <p>{{ $profile->phone ?? '+62 xxx xxx' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <div class="wm-1"></div>
                                    <h6>Address</h6>
                                    <p>{{ $profile->address ?? 'Your address here' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="de-gradient-edge-bottom"></div>
            </section>
        </div>
        {{-- content close --}}

        <a href="#" id="back-to-top"></a>

        {{-- footer --}}
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <a href="index.html">
                            <span class="copy">&copy; {{ date('Y') }} - {{ $profile->full_name ?? 'Creative Portfolio' }}</span>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <div class="social-icons">
                            <a href="{{ $profile->link_facebook ?? '#' }}"><i class="fa fa-facebook fa-lg"></i></a>
                            <a href="{{ $profile->link_x ?? '#' }}"><i class="fa fa-twitter fa-lg"></i></a>
                            <a href="{{ $profile->link_instagram ?? '#' }}"><i class="fa fa-linkedin fa-lg"></i></a>
                            <a href="{{ $profile->link_tiktok ?? '#' }}"><i class="fa fa-pinterest fa-lg"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- footer close -->
    </div>
    <!-- Javascript Files
    ================================================== -->
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/designesia.js') }}"></script>
    {{-- validation-contact.js bawaan template di-disable dulu biar tidak bentrok --}}
    {{-- <script src="{{ asset('js/validation-contact.js') }}"></script> --}}
    <script>
    jQuery(document).ready(function() {
        $(function() {
            // jquery typed plugin
            $(".typed").typed({
                stringsElement: $('.typed-strings'),
                typeSpeed: 100,
                backDelay: 500,
                loop: true,
                contentType: 'html', // or text
                // defaults to false for infinite loop
                loopCount: false,
                callback: function() { null; },
                resetCallback: function() { newTyped(); }
            });
        });
    });
    </script>
</body>

</html>