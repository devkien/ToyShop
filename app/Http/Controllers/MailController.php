<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function send_mail()
    {
        $to_name = "Vương Quốc Đồ Chơi";
        $to_email = "haohoavip9999@gmail.com"; //send to this mail

        $data = array("name" => "Mail từ tài khoản khách hàng", "body" => 'Mail gửi về vấn đề hàng hóa');

        Mail::send('pages.send_mail', $data, function ($message) use ($to_name, $to_email) {
            $message->to($to_email)->subject('Chi tiết về đơn hàng'); // send this mail with subject
            $message->from($to_email, $to_name); //send from this mail
        });

        return redirect('/trang-chu')->with('message', '');
    }
}
