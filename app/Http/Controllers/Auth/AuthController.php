<?php

  

namespace App\Http\Controllers\Auth;

  

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Student;
use Hash;
use Illuminate\Support\Facades\DB;


  

class AuthController extends Controller
{

    public function index()
    {
        return view('auth.login_new');
    }  

    public function postLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            config(['session.lifetime' => 30]);  // 30 minutes session lifetime
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'username' => 'Invalid credentials. Please try again.',
        ]);
    }

    public function dashboard()
    {
        if(Auth::check()){

            $teacherCount = Teacher::count();
            $subjectCount = Subject::count();
            $studentCount = Student::count();
            $enquiryCount = DB::table('shikshaonline.enquiry_master')->count();
            return view('dashboard_new',compact('teacherCount', 'subjectCount', 'studentCount', 'enquiryCount'));
        }

        return redirect("login")->withSuccess('Opps! You do not have access');
    }


    public function logout() {

        Session::flush();
        Auth::logout();
        return Redirect('login');

    }

}