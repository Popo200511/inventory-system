<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class GoodsController extends Controller
{
    public function index()
    {
        $goods = DB::table('GOODS_NAME')->get();
        return view('goods.index',compact('goods'));
    }

    public function create()
    {
        return view('goods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Goods_id'=>'required|size:10',
            'Goods_name'=>'required',
            'cost_unit'=>'required|numeric|min:0.01|max:999999.99'
        ]);

        DB::table('GOODS_NAME')->insert([
            'Goods_id'=>$request->Goods_id,
            'Goods_name'=>$request->Goods_name,
            'cost_unit'=>$request->cost_unit
        ]);

        return redirect('/goods');
    }

    public function edit($id)
    {
        $goods = DB::table('GOODS_NAME')->where('Goods_id',$id)->first();
        return view('goods.edit',compact('goods'));
    }

    public function update(Request $request,$id)
    {
        DB::table('GOODS_NAME')
        ->where('Goods_id',$id)
        ->update([
            'Goods_name'=>$request->Goods_name,
            'cost_unit'=>$request->cost_unit
        ]);

        return redirect('/goods');
    }

    public function delete($id)
    {
        DB::table('GOODS_NAME')->where('Goods_id',$id)->delete();
        return redirect('/goods');
    }
}
