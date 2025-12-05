@extends('admin_layout')
@section('admin_content')
    <div class="row">
        <div class="col-lg-12">
            <section class="panel">
                <header class="panel-heading">
                    Thêm vận chuyển
                </header>
                <?php
                $message = Session::get('message');
                if ($message) {
                    echo '<span class="text-alert">' . $message . '</span>';
                    Session::put('message', null);
                }
                ?>
                <div class="panel-body">
                    <div class="position-center">
                        <form>
                            @csrf
                            <div class="form-group">
                                <label for="exampleInputPassword1">Chọn tỉnh thành phố</label>
                                <select class="form-control input-sm m-bot15 choose city" name="city" id="city">
                                    <option value="">--Chọn tỉnh thành phố--</option>
                                    @foreach ($city as $key => $ci)
                                        <option value="{{ $ci->matp }}">{{ $ci->name_city }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputPassword1">Chọn quận huyện</label>
                                <select class="form-control input-sm m-bot15 choose province" name="province"
                                    id="province">
                                    <option value="">--Chọn quận huyện--</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputPassword1">Chọn xã phường</label>
                                <select class="form-control input-sm m-bot15 wards" name="wards" id="wards">
                                    <option value="">--Chọn xã phường--</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Phí vận chuyển</label>
                                <input type="number" name="fee_ship" class="form-control fee_ship" id="exampleInputEmail1"
                                    placeholder="Phí vận chuyển">
                            </div>

                            <button type="button" name="add_delivery" class="btn btn-info add_delivery">
                                Thêm phí vận chuyển
                            </button>

                        </form>
                    </div>

                    <div id="load_delivery">

                    </div>

                </div>
            </section>

        </div>
    </div>
@endsection
