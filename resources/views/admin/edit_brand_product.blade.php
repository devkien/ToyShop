@extends('admin_layout')
@section('admin_content')
    <div class="row">
        <div class="col-lg-12">
            <section class="panel">
                <header class="panel-heading">
                    Cập nhật thương hiệu sản phẩm
                </header>
                <?php
                $message = Session::get('message');
                if ($message) {
                    echo '<span class="text-alert">' . $message . '</span>';
                    Session::put('message', null);
                }
                ?>
                <div class="panel-body">

                    {{-- Code dùng Database --}}
                    @foreach ($edit_brand_product as $key => $edit_value)
                        <div class="position-center">
                            <form role="form" action="{{ URL::to('/update-brand-product/' . $edit_value->brand_id) }}"
                                method="post">
                                {{ csrf_field() }}
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Tên thương hiệu</label>
                                    <input type="text" name="brand_product_name" class="form-control"
                                        id="exampleInputEmail1" placeholder="Tên thương hiệu"
                                        value="{{ $edit_value->brand_name }}">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Mô tả thương hiệu</label>
                                    <textarea style="resize: none" rows="8" class="form-control" name="brand_product_desc">{{ $edit_value->brand_desc }}</textarea>
                                </div>
                                <button type="submit" name="update_brand_product" class="btn btn-info">
                                    Cập nhật thương hiệu
                                </button>
                            </form>
                        </div>
                    @endforeach


                    {{-- Code dùng Model --}}
                    {{-- <div class="position-center">
                        <form role="form" action="{{ URL::to('/update-brand-product/' . $edit_brand_product->brand_id) }}"
                            method="post">
                            {{ csrf_field() }}
                            <div class="form-group">
                                <label for="exampleInputEmail1">Tên thương hiệu</label>
                                <input type="text" name="brand_product_name" class="form-control" id="exampleInputEmail1"
                                    placeholder="Tên thương hiệu" value="{{ $edit_brand_product->brand_name }}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Mô tả thương hiệu</label>
                                <textarea style="resize: none" rows="8" class="form-control" name="brand_product_desc">{{ $edit_brand_product->brand_desc }}</textarea>
                            </div>
                            <button type="submit" name="update_brand_product" class="btn btn-info">
                                Cập nhật thương hiệu
                            </button>
                        </form>
                    </div> --}}

                </div>
            </section>

        </div>
    </div>
@endsection
