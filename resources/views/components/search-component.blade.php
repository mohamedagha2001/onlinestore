
<div class="flex-c-m h-full p-r-24">
    <div class="icon-header-item cl2 hov-cl1 trans-04 p-lr-11 js-show-modal-search">
        <i class="zmdi zmdi-search"></i>
    </div>
</div>


<!-- Modal Search -->
<div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
    <div class="container-search-header ">
        <img src="{{ asset(str_replace('public/', 'storage/', $siteSettings->logo)) }}" width="100px" height="100px"
            alt="logo">
        <h4><i><b>Feel The Luxury</b></i></h4>
        <button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
            Close
        </button>
        <form method="GET" action="{{ route('search') }}" class="wrap-search-header flex-w p-l-15">
            <div class="bor8 dis-flex p-l-15 relative">
                <button class="size-113 flex-c-m fs-16 cl2 hov-cl1 trans-04">
                    <i class="zmdi zmdi-search"></i>
                </button>
                <input class="mtext-107 cl2 size-114 plh2 p-r-15" type="text" name="search" id="search-input"
                    placeholder="Search" value="{{ request('search') }}" autocomplete="off">
            </div>
        </form>
        <div id="search-suggestions"
            class="suggestions-dropdown absolute hidden bg-white w-full border border-gray-200 shadow-lg z-50">
        </div>
    </div>

</div>


 