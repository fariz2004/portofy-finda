<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blog - {{ $profile->full_name ?? 'Portfolio' }}</title>
    <link rel="icon" href="{{ asset('images-writter/icon.png') }}" type="image/gif" sizes="16x16">
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" id="bootstrap" />
    <link href="{{ asset('css/plugins.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/custom-style-5.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/coloring.css') }}" rel="stylesheet" type="text/css" />
</head>

<body class="onepage">
<div id="wrapper">

    {{-- HEADER --}}
    <header class="header-light transparent">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="de-flex sm-pt10">
                        <div class="de-flex-col">
                            <div class="de-flex-col">
                                <div id="logo" class="logo-text text-dark mt-20">
                                    <a href="{{ route('home') }}" class="underline">
                                        {{ $profile->full_name ?? 'Your Name' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="de-flex-col header-col-right">
                            <ul id="mainmenu">
                                <li><a href="{{ route('home') }}#top">Home<span></span></a></li>
                                <li><a href="{{ route('home') }}#section-about">About Me<span></span></a></li>
                                <li><a href="{{ route('home') }}#section-services">What I Do<span></span></a></li>
                                <li><a href="{{ route('home') }}#section-portfolio">Portfolio<span></span></a></li>
                                <li><a href="{{ route('home') }}#section-resume">My Resume<span></span></a></li>
                                <li>
                                    <a class="active" href="{{ route('blog.index') }}">Blog<span></span></a>
                                </li>
                                <li><a href="{{ route('home') }}#section-contact">Contact<span></span></a></li>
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

    {{-- CONTENT --}}
    <div class="no-bottom no-top" id="content">
        <div id="top"></div>

        <section aria-label="section" class="jarallax no-top no-bottom">
            <img src="{{ asset('images-writter/background/1.jpg') }}" class="jarallax-img" alt="">
            <div class="container">
                <div class="row justify-content-center pt80 pb80">
                    <div class="col-lg-10">

                        <div class="row">
                            <div class="col-md-12 text-center wow fadeInUp">
                                <h2 class="underline">Blogs</h2>
                                <div class="spacer-single"></div>
                            </div>
                        </div>

                        @if ($posts->isEmpty())
                            <p class="text-center text-muted">
                                Belum ada artikel yang dipublikasikan.
                            </p>
                        @else
                            <div class="row g-4">
                                @foreach ($posts as $post)
                                    <div class="col-md-6">
                                        <div class="bloglist item">
                                            <div class="post-content">

                                                @if ($post->image)
                                                    <img
                                                        src="{{ asset('storage/' . $post->image) }}"
                                                        class="img-fluid rounded mb-3"
                                                        alt="{{ $post->title }}"
                                                    >
                                                @endif

                                                <h4>
                                                    <a href="{{ route('blog.show', $post->slug) }}">
                                                        {{ $post->title }}
                                                    </a>
                                                </h4>

                                                <p class="text-muted small mb-2">
                                                    {{ $post->published_at?->format('d M Y') ?? 'Draft' }}
                                                </p>

                                                <p>{{ Str::limit(strip_tags($post->content), 150) }}</p>

                                                <a href="{{ route('blog.show', $post->slug) }}" class="btn-main mt-2">
                                                    Read More
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- PAGINATION --}}
                            @if ($posts->hasPages())
                                <div class="blog-pagination text-center mt-4 mb-3">
                                    {{ $posts->onEachSide(1)->links('pagination::bootstrap-5') }}
                                </div>
                            @endif

                            <div class="spacer-single"></div>
                        @endif

                    </div>
                </div>
            </div>
            <div class="de-gradient-edge-bottom"></div>
        </section>
    </div>

    {{-- FOOTER --}}
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <a href="#">
                        <span class="copy">
                            &copy; {{ date('Y') }} - {{ $profile->full_name ?? 'Finda Sinaga Portfolio' }}
                        </span>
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

</div>

<script src="{{ asset('js/plugins.js') }}"></script>
<script src="{{ asset('js/designesia.js') }}"></script>
</body>
</html>
