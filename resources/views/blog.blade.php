<x-app-layout>
    <x-slot name="title">
        Blog Details
    </x-slot>

    <section class="blog-details spad">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-8">
                    <div class="blog__details__title">
                        <h6>Action, Magic <span>- March 08, 2020</span></h6>
                        <h2>Anime for Beginners: 20 Pieces of Essential Viewing</h2>
                        <div class="blog__details__social">
                            <a href="#" class="facebook"><i class="fa fa-facebook-square"></i> Facebook</a>
                            <a href="#" class="pinterest"><i class="fa fa-pinterest"></i> Pinterest</a>
                            <a href="#" class="linkedin"><i class="fa fa-linkedin-square"></i> Linkedin</a>
                            <a href="#" class="twitter"><i class="fa fa-twitter-square"></i> Twitter</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="blog__details__pic">
                        <img src="{{ asset('img/blog/details/blog-details-pic.jpg') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="blog__details__content">
                        <div class="blog__details__text">
                            <p>As a result the last couple of epsiodes have aired. Thus, the anime adaptation of popular
                                manga Tensei Shitara Slime Datta Ken has come to an end, for now. The staff of the
                                anime has announced that a second season is being produced. We have just received
                            word that the second season will be airing in 2020.</p>
                        </div>
                        <div class="blog__details__item__text">
                            <h4>Tobias Was Pretty Popular When I First Started</h4>
                            <img src="{{ asset('img/blog/details/bd-item-1.jpg') }}" alt="">
                            <p>It’s been a while since we last heard about Kimetsu no Yaiba Season 2. It was announced
                                that the second season of the anime would be released in 2021. And now, a new trailer
                                was released giving us a first look at the upcoming season. The trailer also revealed
                            a new key visual for the upcoming season.</p>
                        </div>
                        <div class="blog__details__item__text">
                            <h4>Another User commented on a post by Kate</h4>
                            <img src="{{ asset('img/blog/details/bd-item-2.jpg') }}" alt="">
                            <p>It’s been a while since we last heard about Kimetsu no Yaiba Season 2. It was announced
                                that the second season of the anime would be released in 2021. And now, a new trailer
                                was released giving us a first look at the upcoming season. The trailer also revealed
                            a new key visual for the upcoming season.</p>
                        </div>
                        <div class="blog__details__item__text">
                            <h4>Adison Lee Execptional manga</h4>
                            <img src="{{ asset('img/blog/details/bd-item-3.jpg') }}" alt="">
                            <p>It’s been a while since we last heard about Kimetsu no Yaiba Season 2. It was announced
                                that the second season of the anime would be released in 2021. And now, a new trailer
                                was released giving us a first look at the upcoming season. The trailer also revealed
                            a new key visual for the upcoming season.</p>
                        </div>
                        <div class="blog__details__tags">
                            <a href="#">Healthfood</a>
                            <a href="#">Sport</a>
                            <a href="#">Game</a>
                        </div>
                        <div class="blog__details__btns">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="blog__details__btns__item">
                                        <h5><a href="#"><span class="arrow_left"></span> Building a Better LiA Drilling Down</a></h5>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="blog__details__btns__item blog__details__btns__item--next">
                                        <h5><a href="#">Adventures In Mindfulness <span class="arrow_right"></span></a></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog__details__comment">
                            <h4>3 Comments</h4>
                            <div class="blog__details__comment__item">
                                <div class="blog__details__comment__item__pic">
                                    <img src="{{ asset('img/blog/details/comment-1.png') }}" alt="">
                                </div>
                                <div class="blog__details__comment__item__text">
                                    <span>Sep 08, 2020</span>
                                    <h5>John Smith</h5>
                                    <p>Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur,
                                    adipisci velit, sed quia non numquam eius modi</p>
                                    <a href="#">Like</a>
                                    <a href="#">Reply</a>
                                </div>
                            </div>
                            <div class="blog__details__comment__item blog__details__comment__item--reply">
                                <div class="blog__details__comment__item__pic">
                                    <img src="{{ asset('img/blog/details/comment-2.png') }}" alt="">
                                </div>
                                <div class="blog__details__comment__item__text">
                                    <span>Sep 08, 2020</span>
                                    <h5>Elizabeth Perry</h5>
                                    <p>Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur,
                                    adipisci velit, sed quia non numquam eius modi</p>
                                    <a href="#">Like</a>
                                    <a href="#">Reply</a>
                                </div>
                            </div>
                            <div class="blog__details__comment__item">
                                <div class="blog__details__comment__item__pic">
                                    <img src="{{ asset('img/blog/details/comment-3.png') }}" alt="">
                                </div>
                                <div class="blog__details__comment__item__text">
                                    <span>Sep 08, 2020</span>
                                    <h5>Adrian Coleman</h5>
                                    <p>Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur,
                                    adipisci velit, sed quia non numquam eius modi</p>
                                    <a href="#">Like</a>
                                    <a href="#">Reply</a>
                                </div>
                            </div>
                        </div>
                        <div class="blog__details__form">
                            <h4>Leave A Commnet</h4>
                            <form action="#">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <input type="text" placeholder="Name">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <input type="text" placeholder="Email">
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea placeholder="Message"></textarea>
                                        <button type="submit" class="site-btn">Send Message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </x-app-layout>