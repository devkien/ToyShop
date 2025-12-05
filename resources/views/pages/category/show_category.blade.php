@extends('layout')
@section('content')
    <!--features_items-->
    <div class="features_items">
        {{-- Nút chia sẻ lên Facebook --}}
        <div class="fb-share-button" data-href="http://127.0.0.1:8000/" data-layout="" data-size=""><a target="_blank"
                href="https://www.facebook.com/sharer/sharer.php?u={{ $url_canonical }}&amp;src=sdkpreparse"
                class="fb-xfbml-parse-ignore">Chia sẻ</a></div>
        <br>
        {{-- Nút like --}}
        <div class="fb-like" data-href="{{ $url_canonical }}" data-width="" data-layout="" data-action="" data-size=""
            data-share="false"></div>
        @foreach ($category_name as $key => $name)
            <h2 class="title text-center">{{ $name->category_name }}</h2>
        @endforeach

        @foreach ($category_by_id as $key => $product)
            <a href="{{ URL::to('/chi-tiet-san-pham/' . $product->product_id) }}">
                <div class="col-sm-4">
                    <div class="product-image-wrapper">
                        <div class="single-products">
                            <div class="productinfo text-center">
                                {{-- <img src="{{ URL::to('uploads/product/' . $product->product_image) }}" alt="" />
                                <h2>{{ number_format($product->product_price) . ' VNĐ' }}</h2>
                                <p>{{ $product->product_name }}</p>
                                <a href="#" class="btn btn-default add-to-cart">
                                    <i class="fa fa-shopping-cart"></i>Thêm giỏ hàng
                                </a> --}}
                                <form>
                                    @csrf
                                    <input type="hidden" value="{{ $product->product_id }}"
                                        class="cart_product_id_{{ $product->product_id }}">
                                    <input type="hidden" value="{{ $product->product_name }}"
                                        class="cart_product_name_{{ $product->product_id }}">
                                    <input type="hidden" value="{{ $product->product_image }}"
                                        class="cart_product_image_{{ $product->product_id }}">
                                    <input type="hidden" value="{{ $product->product_quantity }}"
                                        class="cart_product_quantity_{{ $product->product_id }}">
                                    <input type="hidden" value="{{ $product->product_price }}"
                                        class="cart_product_price_{{ $product->product_id }}">
                                    <input type="hidden" value="1"
                                        class="cart_product_qty_{{ $product->product_id }}">

                                    <a href="{{ URL::to('/chi-tiet-san-pham/' . $product->product_id) }}">
                                        <img src="{{ URL::to('uploads/product/' . $product->product_image) }}"
                                            alt="" />
                                        <h2>{{ number_format($product->product_price) . ' VNĐ' }}</h2>
                                        <p>{{ $product->product_name }}</p>
                                    </a>
                                    <input type="button" value="Thêm giỏ hàng" class="btn btn-default add-to-cart"
                                        data-id_product="{{ $product->product_id }}" name="add-to-cart">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
    {{-- Phần comment --}}
    <div class="fb-comments" data-href="{{ $url_canonical }}" data-width="" data-numposts="20"></div>
    <div class="fb-page" data-href="https://www.facebook.com/facebook" data-tabs="timeline" data-width="" data-height=""
        data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
        <blockquote cite="https://www.facebook.com/facebook" class="fb-xfbml-parse-ignore"><a
                href="https://www.facebook.com/facebook">Facebook</a></blockquote>
    </div>
    <!--features_items-->
@endsection
