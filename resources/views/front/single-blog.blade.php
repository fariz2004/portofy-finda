<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $post->title }} - {{ $profile->full_name ?? 'Blog' }}</title>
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
                                    <a class="{{ request()->routeIs('blog.index') ? 'active' : '' }}"
                                    href="{{ route('blog.index') }}">
                                        Blog<span></span>
                                    </a>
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
                    <div class="col-lg-8">

                        {{-- BLOG CONTENT --}}
                        <span class="badge bg-dark mb-3">
                            {{ $post->published_at?->format('d M Y') ?? 'Draft' }}
                        </span>
                        <h1 class="mb-3">{{ $post->title }}</h1>

                        @if ($post->image)
                            <img src="{{ asset('storage/'.$post->image) }}" class="img-fluid mb-4" alt="{{ $post->title }}">
                        @endif

                        <div class="blog-read mb-5">
                            {!! $post->content !!}
                        </div>

                        {{-- COMMENTS + FORM (LAYOUT TEMPLATE) --}}
                        <div id="blog-comment">
                            <h4>Comments ({{ $comments->count() }})</h4>
                            <div class="spacer-half"></div>

                            @if ($comments->count())
                                <ol>
                                    @foreach ($comments as $comment)
                                        <li>
                                            <div class="avatar">
                                                <div class="avatar avatar-initial">
                                                    {{ strtoupper(substr($comment->name, 0, 2)) }}
                                                </div>
                                            </div>
                                            <div class="comment-info">
                                                <span class="c_name">{{ $comment->name }}</span>
                                                <span class="c_date id-color">
                                                    {{ $comment->created_at->format('d F Y') }}
                                                </span>
                                                <span class="c_reply"><a href="#">Reply</a></span>
                                                <div class="clearfix"></div>
                                            </div>

                                            <div class="comment">
                                                {{ $comment->message }}
                                            </div>
                                        </li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="text-muted">
                                    No comments yet. Be the first to comment.
                                </p>
                            @endif

                            <div class="spacer-single"></div>

                            {{-- FORM KOMENTAR --}}
                            <div id="comment-form-wrapper">
                                <h4>Leave a Comment</h4>
                                <div class="comment_form_holder">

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

                                    <form
                                        id="comment_form"
                                        name="comment_form"
                                        class="form-border"
                                        method="POST"
                                        action="{{ route('blog.comment.store', $post->slug) }}"
                                    >
                                        @csrf

                                        <label>Name</label>
                                        <input
                                            type="text"
                                            name="name"
                                            id="name"
                                            class="form-control"
                                            value="{{ old('name') }}"
                                            required
                                        />

                                        <label>Email <span class="req">*</span></label>
                                        <input
                                            type="email"
                                            name="email"
                                            id="email"
                                            class="form-control"
                                            value="{{ old('email') }}"
                                            required
                                        />

                                        <label>Message <span class="req">*</span></label>
                                        <textarea
                                            cols="10"
                                            rows="10"
                                            name="message"
                                            id="message"
                                            class="form-control"
                                            required
                                        >{{ old('message') }}</textarea>

                                        <p id="btnsubmit" class="mt-3">
                                            <button type="submit" id="send" class="btn btn-main">
                                                Send
                                            </button>
                                        </p>

                                    </form>
                                </div>
                            </div>


                        </div>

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
                        <a href="index.html">
                            <span class="copy">&copy; {{ date('Y') }} - {{ $profile->full_name ?? 'Finda Sinaga Portfolio' }}</span>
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
