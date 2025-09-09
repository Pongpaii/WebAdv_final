<?php

namespace App\Http\Controllers;

use App\Models\CardModel;
use Illuminate\Http\Request; //รับค่าจากฟอร์ม
use Illuminate\Support\Facades\Validator; //form validation
use RealRashid\SweetAlert\Facades\Alert; //sweet alert
use Illuminate\Support\Facades\Storage; //สำหรับเก็บไฟล์ภาพ
use Illuminate\Pagination\Paginator; //แบ่งหน้า
use App\Models\ProductModel; //model




class HomeController extends Controller
{

    public function index()
    {
        Paginator::useBootstrap(); // ใช้ Bootstrap pagination
        $cards = CardModel::orderBy('id', 'desc')->paginate(8); //order by & pagination
        //return response()->json(['error' => $e->getMessage()], 500); //สำหรับ debug
        return view('home.product_index', compact('cards'));
    }


    public function detail($id)
    {
        try {
            $card = CardModel::findOrFail($id); // ใช้ findOrFail เพื่อให้เจอหรือ 404

            //ประกาศตัวแปรเพื่อส่งไปที่ view
            if (isset($card)) {
                $id = $card->id;
                $card_name = $card->card_name;
                $card_number = $card->card_number;
                $rarity = $card->rarity;
                $set_name = $card->set_name;
                $description = $card->description;
                $card_price = $card->card_price;
                $card_img = $card->card_img;

                return view('home.product_detail', compact('id', 'card_name', 'card_number','rarity','set_name','description','card_price','card_img'));
            }
        } catch (\Exception $e) {
            //return response()->json(['error' => $e->getMessage()], 500); //สำหรับ debug
            return view('errors.404');
        }
    } //func edit

// show product with search
public function searchProduct(Request $request)
{
    // ใช้ Bootstrap pagination
    Paginator::useBootstrap();

    // รับ keyword จาก input
    $keyword = $request->keyword;

    if (!empty($keyword)) {
        // query data by searching
        $products = ProductModel::where('product_name', 'like', "%{$keyword}%")
            ->paginate(8);
    } else {
        // ถ้าไม่ค้นหา แสดงเรียงตาม id
        $products = ProductModel::orderBy('id', 'desc')
            ->paginate(8); // 8 product/page
    }

    return view('home.product_index', compact('products', 'keyword'));
}


} //class
