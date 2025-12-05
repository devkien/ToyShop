<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Slider;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function save_cart(Request $request)
    {
        $productId = $request->productid_hidden;
        $quantity = $request->qty;

        $product_info = DB::table('tbl_product')->where('product_id', $productId)->first();

        // Cart::add([
        //     'id'      => '293ad',
        //     'name'    => 'Product 1',
        //     'qty'     => 1,
        //     'price'   => 9.99,
        //     'weight'  => 550
        // ]);
        // Cart::destroy();

        $data['id'] = $product_info->product_id;
        $data['qty'] = $quantity;
        $data['name'] = $product_info->product_name;
        $data['price'] = $product_info->product_price;
        $data['options']['image'] = $product_info->product_image;

        Cart::add($data);

        // Tính thuế từng sản phẩm

        return Redirect::to('/show-cart');
    }

    public function show_cart(Request $request)
    {
        //slider
        $slider = Slider::orderBy('slider_id', 'DESC')->where('slider_status', '1')->take(4)->get();

        //Seo
        $meta_desc = "Giỏ hàng của bạn";
        $meta_keywords = "Giỏ hàng";
        $meta_title = "Giỏ hàng";
        $url_canonical = $request->url(); // lấy ra đường dẫn hiện tại của cái trang mình đang đứng.
        //-- Seo

        $cate_product = DB::table('tbl_category_product')->where('category_status', '0')->orderBy('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand')->where('brand_status', '0')->orderBy('brand_id', 'desc')->get();

        return view('pages.cart.show_cart')->with('category', $cate_product)->with('brand', $brand_product)
            ->with('meta_desc', $meta_desc)->with('meta_keywords', $meta_keywords)->with('meta_title', $meta_title)->with('url_canonical', $url_canonical)
            ->with('slider', $slider);
    }

    public function delete_to_cart($rowId)
    {
        Cart::update($rowId, 0);
        return Redirect::to('/show-cart');
    }

    public function update_cart_quantity(Request $request)
    {
        $rowId = $request->rowId_cart;
        $qty = $request->cart_quantity;
        Cart::update($rowId, $qty);
        return Redirect::to('/show-cart');
    }

    public function add_cart_ajax(Request $request)
    {
        $data = $request->all();
        $session_id = substr(md5(microtime()), rand(0, 26), 5);
        $cart = Session::get('cart');

        if ($cart) {
            $is_available = false;

            foreach ($cart as $key => $item) {
                if ($item['product_id'] == $data['cart_product_id']) {
                    $is_available = true;
                    break;
                }
            }

            if (!$is_available) {
                $cart[] = [
                    'session_id'    => $session_id,
                    'product_name'  => $data['cart_product_name'],
                    'product_id'    => $data['cart_product_id'],
                    'product_image' => $data['cart_product_image'],
                    'product_quantity' => $data['cart_product_quantity'],
                    'product_qty'   => $data['cart_product_qty'],
                    'product_price' => $data['cart_product_price']
                ];
            }
        } else {
            $cart[] = [
                'session_id'    => $session_id,
                'product_name'  => $data['cart_product_name'],
                'product_id'    => $data['cart_product_id'],
                'product_image' => $data['cart_product_image'],
                'product_quantity' => $data['cart_product_quantity'],
                'product_qty'   => $data['cart_product_qty'],
                'product_price' => $data['cart_product_price']
            ];
        }

        Session::put('cart', $cart);
        Session::save();

        return response()->json(['success' => 'Sản phẩm đã được thêm vào giỏ hàng']);
    }

    public function update_cart(Request $request)
    {
        $data = $request->all();
        $cart = Session::get('cart');
        if ($cart == true) {
            $message = '';

            foreach ($data['cart_qty'] as $key => $qty) {
                $i = 0;
                foreach ($cart as $session => $val) {
                    $i++;
                    if ($val['session_id'] == $key && $qty < $cart[$session]['product_quantity']) {
                        $cart[$session]['product_qty'] = $qty;
                        $message .= '<p style="color: green">' . $i . ') Cập nhật số lượng : ' . $cart[$session]['product_name'] . ' thành công</p>';
                    } elseif ($val['session_id'] == $key && $qty > $cart[$session]['product_quantity']) {
                        $message .= '<p style="color: red">' . $i . ') Cập nhật số lượng : ' . $cart[$session]['product_name'] . ' thất bại</p>';
                    }
                }
            }
            Session::put('cart', $cart);
            return redirect()->back()->with('message', $message);
        } else {
            return redirect()->back()->with('message', 'Cập nhật số lượng thất bại.');
        }
    }

    public function delete_product($session_id)
    {
        $cart = Session::get('cart');
        //dd($cart);
        if ($cart == true) {
            foreach ($cart as $key => $val) {
                if ($val['session_id'] == $session_id) {
                    unset($cart[$key]);
                }
            }
            Session::put('cart', $cart); // Đặt lại cái cart bằng cái giá trị mới
            return redirect()->back()->with('message', 'Xóa sản phẩm trong giỏ hàng thành công.');
        } else {
            return redirect()->back()->with('message', 'Xóa sản phẩm trong giỏ hàng thất bại.');
        }
    }

    public function delete_all_product()
    {
        $cart = Session::get('cart');
        if ($cart == true) {
            //Session::destroy(); // hủy hết tất cả các Session có trên hệ thống
            Session::forget('cart');
            Session::forget('coupon');
            return redirect()->back()->with('message', 'Xóa hết giỏ hàng thành công.');
        }
    }

    public function gio_hang(Request $request)
    {
        //slide
        $slider = Slider::orderBy('slider_id', 'DESC')->where('slider_status', '1')->take(4)->get();

        //Seo
        $meta_desc = "Giỏ hàng của bạn";
        $meta_keywords = "Giỏ hàng Ajax";
        $meta_title = "Giỏ hàng Ajax";
        $url_canonical = $request->url(); // lấy ra đường dẫn hiện tại của cái trang mình đang đứng.
        //-- Seo

        $cate_product = DB::table('tbl_category_product')->where('category_status', '0')->orderBy('category_id', 'desc')->get();
        $brand_product = DB::table('tbl_brand')->where('brand_status', '0')->orderBy('brand_id', 'desc')->get();

        return view('pages.cart.cart_ajax')->with('category', $cate_product)->with('brand', $brand_product)
            ->with('meta_desc', $meta_desc)->with('meta_keywords', $meta_keywords)->with('meta_title', $meta_title)->with('url_canonical', $url_canonical)
            ->with('slider', $slider);
    }

    public function check_coupon(Request $request)
    {
        $data = $request->all(); // lấy ra hết dữ liệu từ form
        $coupon = Coupon::where('coupon_code', $data['coupon'])->first();
        if ($coupon) {
            $count_coupon = $coupon->count();
            if ($count_coupon > 0) {
                $coupon_session = Session::get('coupon');
                if ($coupon_session == true) {
                    $is_available = 0;
                    if ($is_available == 0) {
                        $cou[] = array(
                            'coupon_code' => $coupon->coupon_code,
                            'coupon_condition' => $coupon->coupon_condition,
                            'coupon_number' => $coupon->coupon_number
                        );
                        Session::put('coupon', $cou);
                    }
                } else {
                    // chưa nhập giảm giá thì vẫn tạo ra 1 cái giảm giá mới
                    $cou[] = array(
                        'coupon_code' => $coupon->coupon_code,
                        'coupon_condition' => $coupon->coupon_condition,
                        'coupon_number' => $coupon->coupon_number
                    );
                    Session::put('coupon', $cou);
                }
                Session::save();
                return redirect()->back()->with('message', 'Sửa dụng mã giảm giá thành công');
            }
        } else {
            return redirect()->back()->with('error', 'Mã giảm giá không đúng');
        }
    }
}
