<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Requirement;

class RequirementController extends Controller
{
    public function index()
    {
        $userId = session('user_id');

        $requirements = Requirement::where('customer_id', $userId)->get();

        return view('requirements.list', compact('requirements'));
    }

    public function create()
    {
        return view('requirements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Requirement::create([
            'customer_id' => session('user_id'),
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('requirements')->with('success', 'Requirement Added');
    }
}





/* 

<form method="POST" action="{{ route('login.post') }}" autocomplete="off">
    @csrf

    <input name="email" placeholder="Email" value="{{ old('email') }}" autocomplete="off">

    <input type="password" name="password" placeholder="Password" autocomplete="new-password">

    <button>Login</button>
</form>


*/