<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class SliderController extends Controller
{
    public function AuthLogin()
    {
        $admin_id = Session::get('admin_id');
        if ($admin_id) {
            return Redirect::to('dashboard');
        } else {
            return Redirect::to('admin')->send();
        }
    }

    public function manage_slider()
    {
        $all_slide = Slider::orderBy('slider_id', 'DESC')->get();
        return view('admin.slider.list_slider')->with(compact('all_slide'));
    }

    public function add_slider()
    {
        return view('admin.slider.add_slider');
    }

    public function insert_slider(Request $request)
    {
        $data = $request->all();
        $this->AuthLogin();

        $get_image = $request->file('slider_image');

        if ($get_image) {
            $get_name_image = $get_image->getClientOriginalName(); // lấy tên không của ảnh
            $name_image = current(explode('.', $get_name_image));
            $new_image = $name_image . rand(0, 99) . '.' . $get_image->getClientOriginalExtension(); // lấy đuôi mở rộng của ảnh

            $get_image->move('uploads/slider', $new_image);

            $slider = new Slider();

            $slider->slider_name = $data['slider_name'];
            $slider->slider_image = $new_image;
            $slider->slider_status = $data['slider_status'];
            $slider->slider_desc = $data['slider_desc'];
            $slider->save();

            Session::put('message', 'Thêm sliders thành công');
            return Redirect::to('add-slider');
        } else {
            Session::put('message', 'Bạn chưa chọn hình ảnh');
            return Redirect::to('add-slider');
        }
    }

    public function unactive_slide($slide_id)
    {
        $this->AuthLogin();
        DB::table('tbl_slider')->where('slider_id', $slide_id)->update(['slider_status' => 0]);
        Session::put('message', 'Không kích hoạt slider thành công');
        return Redirect::to('manage-slider');
    }

    public function active_slide($slide_id)
    {
        $this->AuthLogin();
        DB::table('tbl_slider')->where('slider_id', $slide_id)->update(['slider_status' => 1]);
        Session::put('message', 'Kích hoạt slider thành công');
        return Redirect::to('manage-slider');
    }
}
