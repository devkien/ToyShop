<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class OrderController extends Controller
{
    public function manage_order()
    {
        $order = Order::orderby('created_at', 'DESC')->get();
        return view('admin.manage_order')->with(compact('order'));
    }

    public function view_order($order_code)
    {
        $order_details = OrderDetails::with('product')->where('order_code', $order_code)->get();
        $order = Order::where('order_code', $order_code)->get();
        foreach ($order as $key => $ord) {
            $customer_id = $ord->customer_id;
            $shipping_id = $ord->shipping_id;
            $order_status = $ord->order_status;
        }

        $customer = Customer::where('customer_id', $customer_id)->first();
        $shipping = Shipping::where('shipping_id', $shipping_id)->first();

        $order_details_product = OrderDetails::with('product')->where('order_code', $order_code)->get();

        foreach ($order_details_product as $key => $order_d) {

            $product_coupon = $order_d->product_coupon;
        }

        if ($product_coupon != 'no') {
            $coupon = Coupon::where('coupon_code', $product_coupon)->first();
            $coupon_condition = $coupon->coupon_condition;
            $coupon_number = $coupon->coupon_number;
        } else {
            $coupon_condition = 2;
            $coupon_number = 0;
        }

        return view('admin.view_order')->with(compact('order_details', 'customer', 'shipping', 'order_details', 'coupon_condition', 'coupon_number', 'order', 'order_status'));
    }

    public function print_order($checkout_code)
    {
        $pdf = App::make('dompdf.wrapper');
        $pdf->loadHTML($this->print_order_convert($checkout_code));
        return $pdf->stream();
    }

    public function print_order_convert($checkout_code)
    {
        $order_details = OrderDetails::where('order_code', $checkout_code)->get();
        $order = Order::where('order_code', $checkout_code)->get();
        foreach ($order as $key => $ord) {
            $customer_id = $ord->customer_id;
            $shipping_id = $ord->shipping_id;
        }

        $customer = Customer::where('customer_id', $customer_id)->first();
        $shipping = Shipping::where('shipping_id', $shipping_id)->first();

        $order_details_product = OrderDetails::with('product')->where('order_code', $checkout_code)->get();

        foreach ($order_details_product as $key => $order_d) {

            $product_coupon = $order_d->product_coupon;
        }

        if ($product_coupon != 'no') {
            $coupon = Coupon::where('coupon_code', $product_coupon)->first();

            $coupon_condition = $coupon->coupon_condition;
            $coupon_number = $coupon->coupon_number;

            if ($coupon_condition == 1) {
                $coupon_echo = $coupon_number . '%';
            } elseif ($coupon_condition == 2) {
                $coupon_echo = number_format($coupon_number, 0, ',', '.') . 'VNĐ';
            }
        } else {
            $coupon_condition = 2;
            $coupon_number = 0;

            $coupon_echo = '0';
        }

        $output = '';

        $output .= '
        <style>
            body {
                font-family: DejaVu Sans, sans-serif;
                margin: 20px;
                color: #333;
                font-size: 14px;
                line-height: 1.5;
            }
            h2, h4 {
                margin: 0;
                padding: 5px 0;
                text-align: center;
                color: #222;
            }
            p {
                margin: 20px 0 10px;
                font-weight: bold;
            }
            table.table-styling, table.signature {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            table.table-styling thead th {
                background-color: #f2f2f2;
                padding: 10px;
                border: 1px solid #000;
                text-align: center;
                font-weight: bold;
            }
            table.table-styling tbody td {
                padding: 8px 10px;
                border: 1px solid #000;
                text-align: center;
            }
            table.table-styling tbody tr:nth-child(even) {
                background-color: #fafafa;
            }
            table.signature th {
                text-align: center;
                padding-top: 50px;
                font-weight: normal;
            }
            .total-row td {
                text-align: right;
                padding: 8px 10px;
                border: none;
                font-weight: bold;
            }
            .total-row strong {
                font-size: 16px;
                color: #d33;
            }
        </style>

        <h2><center>Hệ thống cửa hàng MYKINGDOM Hà Nội</center></h2>
        <h4><center>VƯƠNG QUỐC ĐỒ CHƠI</center></h4>
        <p>Người đặt hàng</p>
        <table class="table-styling">
            <thead>
                <tr>
                    <th>Tên khách đặt</th>
                    <th>Số điện thoại</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>';

        $output .= '
                <tr>
                    <td>' . $customer->customer_name . '</td>
                    <td>' . $customer->customer_phone . '</td>
                    <td>' . $customer->customer_email . '</td>
                </tr>';

        $output .= '
            </tbody>
        </table>
        
        <p>Ship hàng tới</p>
            <table class="table-styling">
                <thead>
                    <tr>
                        <th>Tên người nhận</th>
                        <th>Địa chỉ</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>
            <tbody>';

        $output .= '
                <tr>
                    <td>' . $shipping->shipping_name . '</td>
                    <td>' . $shipping->shipping_address . '</td>
                    <td>' . $shipping->shipping_phone . '</td>
                    <td>' . $shipping->shipping_email . '</td>
                    <td>' . $shipping->shipping_notes . '</td>
                </tr>';

        $output .= '
            </tbody>
        </table>

        <p>Đơn hàng đã đặt</p>
            <table class="table-styling">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Mã giảm giá</th>
                        <th>Phí ship</th>
                        <th>Số lượng</th>
                        <th>Giá sản phẩm</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
            <tbody>';
        $total = 0;

        foreach ($order_details_product as $key => $product) {
            $subtotal = $product->product_price * $product->product_sales_quantity;
            $total += $subtotal;

            if ($product->product_coupon != 'no') {
                $product_coupon = $product->product_coupon;
            } else {
                $product_coupon = 'Không mã';
            }

            $output .= '
                <tr>
                    <td>' . $product->product_name . '</td>
                    <td>' . $product_coupon . '</td>
                    <td>' . number_format($product->product_feeship, 0, ',', '.') . 'VNĐ' . '</td>
                    <td>' . $product->product_sales_quantity . '</td>
                    <td>' . number_format($product->product_price, 0, ',', '.') . 'VNĐ' . '</td>
                    <td>' . number_format($subtotal, 0, ',', '.') . 'VNĐ' . '</td>
                </tr>';
        }

        if ($coupon_condition == 1) {
            $total_after_coupon = ($total * $coupon_number) / 100;
            $total_coupon = $total - $total_after_coupon;
        } else {
            $total_coupon = $total - $coupon_number;
        }

        $output .= '
        <tr class="total-row">
            <td colspan="5" style="text-align: right;">Tổng giảm:</td>
            <td>' . $coupon_echo . '</td>
        </tr>
        <tr class="total-row">
            <td colspan="5" style="text-align: right;">Phí ship:</td>
            <td>' . number_format($product->product_feeship, 0, ',', '.') . ' VNĐ</td>
        </tr>
        <tr class="total-row">
            <td colspan="5" style="text-align: right;"><strong>Thanh toán:</strong></td>
            <td><strong>' . number_format($total_coupon - $product->product_feeship, 0, ',', '.') . ' VNĐ</strong></td>
        </tr>';

        $output .= '
            </tbody>
        </table>

        <p>Ký tên</p>
            <table class="signature">
                <thead>
                    <tr>
                        <th width="50%">Người lập phiếu</th>
                        <th width="50%">Người nhận</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="height: 100px;"></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        ';

        return $output;
    }

    public function update_order_qty(Request $request)
    {
        // Phần update order
        $data = $request->all();
        $order = Order::find($data['order_id']);
        $order->order_status = $data['order_status'];
        $order->save();

        if ($order->order_status == 2) {
            foreach ($data['order_product_id'] as $key => $product_id) {
                $product = Product::find($product_id);
                $product_quantity = $product->product_quantity;
                $product_sold = $product->product_sold;
                foreach ($data['quantity'] as $key2 => $qty) {

                    if ($key == $key2) {
                        $pro_remain = $product_quantity - $qty;
                        $product->product_quantity = $pro_remain;
                        $product->product_sold = $product_sold + $qty;
                        $product->save();
                    }
                }
            }
        } elseif ($order->order_status != 2 && $order->order_status != 3) {
            foreach ($data['order_product_id'] as $key => $product_id) {
                $product = Product::find($product_id);
                $product_quantity = $product->product_quantity;
                $product_sold = $product->product_sold;
                foreach ($data['quantity'] as $key2 => $qty) {

                    if ($key == $key2) {
                        $pro_remain = $product_quantity + $qty;
                        $product->product_quantity = $pro_remain;
                        $product->product_sold = $product_sold - $qty;
                        $product->save();
                    }
                }
            }
        }
    }

    public function update_qty(Request $request)
    {
        $data = $request->all();
        $order_details = OrderDetails::where('product_id', $data['order_product_id'])->where('order_code', $data['order_code'])->first();

        $order_details->product_sales_quantity = $data['order_qty'];
        $order_details->save();
    }
}
