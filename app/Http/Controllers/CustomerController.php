<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\customer;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function notes()
    {
        $customers = customer::get();
        return view('customer.notes', compact('customers'));
    }
    public function create()
    {
        return view('customer.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'age' => 'required|numeric',
            'email' => 'required',
        ]);
        $newcustomer = customer::create($data);
        return redirect(route('customer.notes'));
    }

    public function edit(Request $request, $id)
    {

        $customer = customer::find($id);
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'name' => 'required',
            'age' => 'required|numeric',
            'email' => 'required',
            'id' => 'required',
        ]);
        $customer = customer::find($request->id);
        $customer->age = $request->age;
        $customer->email = $request->email;
        $customer->name = $request->name;
        // $user->password = Hash::make($request->password);
        $customer->save();


        return redirect(route('customer.notes'));
    }

      public function delete(Request $request, $id)
    {

        customer::find($id)->delete();
        return redirect(route('customer.notes'));
    }

}
