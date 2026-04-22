<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    //menampilkan daftar customer
    public function index(){
        $customers = Customer::all();
        return response()->json($customers, 200);
    }

    //menambah customer baru
    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email|unique:customers',
            'phone_number' =>'required',
        ]);

        if ($validator->fails()){
            return response()->json($validator-errors(), 400);
        }

        $customer = Customer::create($request->all());
        return response()->json($customer, 201);
    }

    //update data customer
    public function update(Request $request, $id){
        $customer = Customer::find($id);
        if(!$customer) return response()->json(['message' => 'Not Found'], 404);

        $customer->update($request->all());
        return response()->json($customer, 200);
    }

    //hapus customer
    public function destroy($id){
        $customer = Customer::find($id);
        if(!$customer) return response()->json(['message' => 'Not Found'], 404);

        $customer->delete();
        return response()->json(['message' => 'Customer deleted']);
    }
}
