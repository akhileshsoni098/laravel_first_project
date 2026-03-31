<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function getRegistration()
    {
        return view('customers.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:customers',
            'password' => 'required|min:6'
        ]);

        Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'state' => $request->state,
            'country' => $request->country,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'password' => Hash::make($request->password),
            'status' => 1,
            'points' => 0
        ]);

        return redirect()->route('login')->with('success', 'Registered Successfully');
    }

    public function showLogin()
    {
        return view('customers.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = Customer::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid credentials')->withInput();
        }

        // 🔥 only store id
        session(['user_id' => $user->id]);

        return redirect()->route('customers');
    }

    public function customers()
    {
        $customers = Customer::all();
        return view('customers.list', compact('customers'));
    }

    public function logout()
    {
        session()->forget('user_id');
        return redirect()->route('login');
    }
}