<!-- Footer -->
<footer class="bg3 p-t-75 p-b-32">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-lg-3 p-b-50">
                <h4 class="stext-301 cl0 p-b-30">
                    Categories
                </h4>

                <ul>
                    @foreach ($categories as $category)

                        <li class="p-b-10">
                            <a href="#" class="stext-107 cl7 hov-cl1 trans-04">
                                {{$category->name}}
                            </a>
                        </li>
                    @endforeach


                </ul>
            </div>

            <div class="col-sm-6 col-lg-3 p-b-50">
                <h4 class="stext-301 cl0 p-b-30">
                    Help
                </h4>

                <ul>
                    <li class="p-b-10">
                        <a href="#" class="stext-107 cl7 hov-cl1 trans-04">
                            Track Order
                        </a>
                    </li>

                    <li class="p-b-10">
                        <a href="#" class="stext-107 cl7 hov-cl1 trans-04">
                            Returns
                        </a>
                    </li>

                    <li class="p-b-10">
                        <a href="#" class="stext-107 cl7 hov-cl1 trans-04">
                            Shipping
                        </a>
                    </li>

                    <li class="p-b-10">
                        <a href="#" class="stext-107 cl7 hov-cl1 trans-04">
                            FAQs
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-sm-6 col-lg-3 p-b-50">
                <h4 class="stext-301 cl0 p-b-30">
                    GET IN TOUCH
                </h4>

                @if($siteSettings)
                    <p class="stext-107 cl7 size-201">
                        {{ $siteSettings->address }}<br>
                        Call us on {{ $siteSettings->phone }}<br>
                        Email: {{ $siteSettings->email }}
                    </p>

                    <div class="p-t-27">
                        @if($siteSettings->facebook)
                            <a href="{{ $siteSettings->facebook }}" target="_blank" class="fs-18 cl7 hov-cl1 trans-04 m-r-16"
                                title="Facebook">
                                <i class="fa fa-facebook-f fa-2x" style="color: #3b5998;"></i>
                            </a>
                        @endif

                        @if($siteSettings->instagram)
                            <a href="{{ $siteSettings->instagram }}" target="_blank" class="fs-18 cl7 hov-cl1 trans-04 m-r-16"
                                title="Instagram">
                                <i class="fa fa-instagram fa-2x" style="color: #ac2bac;"></i>
                            </a>
                        @endif

                        @if($siteSettings->pinterest)
                            <a href="{{ $siteSettings->pinterest }}" target="_blank" class="fs-18 cl7 hov-cl1 trans-04 m-r-16"
                                title="Pinterest">
                                <i class="fa fa-pinterest fa-2x" style="color: #c61118;"></i>
                            </a>
                        @endif

                        @if($siteSettings->tiktok)
                            <a href="{{ $siteSettings->tiktok }}" target="_blank" class="fs-18 cl7 hov-cl1 trans-04 m-r-16"
                                title="TikTok">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        @endif

                        @if($siteSettings->x)
                            <a href="{{ $siteSettings->x }}" target="_blank" class="fs-18 cl7 hov-cl1 trans-04 m-r-16"
                                title="X (Twitter)">
                                <i class="fa fa-twitter fa-2x" style="color: #55acee;"></i>
                            </a>
                        @endif
                        @if($siteSettings->whatsapp)
                            <a href="{{ $siteSettings->whatsapp }}" target="_blank" class="fs-18 cl7 hov-cl1 trans-04 m-r-16"
                                title="Whatsapp">
                                <i class="fa fa-whatsapp fa-2x" style="color: #25d366;"></i>
                            </a>
                        @endif

                    </div>
                @endif
            </div>

            <div class="col-sm-6 col-lg-3 p-b-50">
                <h4 class="stext-301 cl0 p-b-30">
                    Newsletter
                </h4>
                <form>
                    <div class="wrap-input1 w-full p-b-4">
                        <input class="input1 bg-none plh1 stext-107 cl7" type="text" name="email"
                            placeholder="email@example.com">
                        <div class="focus-input1 trans-04"></div>
                    </div>

                    <div class="p-t-18">

                        <button class="flex-c-m stext-101 cl0 size-103 bg1 bor1 hov-btn2 p-lr-15 trans-04">
                            Subscribe
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="p-t-40">
            <div class="flex-c-m flex-w p-b-18">
                <a href="#" class="m-all-1">
                    <img src="{{asset('front-assets')}}/images/icons/icon-pay-01.png" alt="ICON-PAY">
                </a>

                <a href="#" class="m-all-1">
                    <img src="{{asset('front-assets')}}/images/icons/icon-pay-02.png" alt="ICON-PAY">
                </a>

                <a href="#" class="m-all-1">
                    <img src="{{asset('front-assets')}}/images/icons/icon-pay-03.png" alt="ICON-PAY">
                </a>

                <a href="#" class="m-all-1">
                    <img src="{{asset('front-assets')}}/images/icons/icon-pay-04.png" alt="ICON-PAY">
                </a>

                <a href="#" class="m-all-1">
                    <img src="{{asset('front-assets')}}/images/icons/icon-pay-05.png" alt="ICON-PAY">
                </a>
            </div>


            <p class="stext-107 cl6 txt-center">
                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                Copyright &copy;
                <script>document.write(new Date().getFullYear());</script> All rights reserved | Made with MHD AGHA

            </p>
        </div>
        <div class="col-sm-6 col-lg-3 p-b-50 ">
            <div class="flex-c-m flex-w p-b-18">
                <div class="position-absolute bottom-50 end-50">
                    <img src="{{ asset(str_replace('public/', 'storage/', $siteSettings->logo)) }}" width="100px"
                        height="100px" alt="logo">
                    <h4 style="color: rgb(223, 132, 6)"><i><b>Feel The Luxury</b></i></h4>
                </div>
            </div>
        </div>
    </div>

</footer>