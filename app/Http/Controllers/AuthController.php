<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login'); //this shows the auth/login.blade.php from the resources
    
    }

    /*
        - Request make a Request Object automatically to store everything about the http request
        - Validate checks if the data from the http request matches the conditions stated, if even one is incorrent, user is immediately redirected back, if correct then program continues
        - Attempt first retrieves the user by the email given and take the hashed password of it, then the password input from the user is hashed to see if it will be the hashed password from the table
          
    */
    public function login(Request $request)
    {
        # validates if the request sent matches the condition, if true then programs continues, else it redirects back to origin
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        # tries to login with the credentials and returns boolean, true - login success / false - failed
        if (Auth::attempt(
            [
                'email' => $request->email,
                'password' => $request->password,
            ],
            $request->boolean('remember')
        )) 
        {
            if(Auth::user()->status == 'Inactive')
            {
                Auth::logout();

                $request->session()->regenerateToken();

                return back()
                    ->with('error', 'Your Account is inactive.');
            }

            # regenerate the session id to avoid session fixation and 
            $request->session()->regenerate();
            # redirect to the intended page of the user, if none then default to dashboard
            return redirect()->intended('/dashboard');
        }   
        # return with error if invalid login
        return back()
            ->with('error', 'Invalid Email or Password.')
            ->onlyInput('email'); # so that when you redirect, only the email is remembered and can be used in old()
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('login');
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed|different:current_password',
        ]);

        $user = $request->user();

        if (! $user instanceof User) {
            abort(401);
        }

        # assigns the new password as the new password of the currently logged in user(automatically hashed)
        $user->password = $request->password;
        
        $user->save();

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Password Changed Successfully, Please log in again');
    }   

    public function resetPassword(User $user)
    {
        $temporaryPassword = Str::random(10);

        $user->password = $temporaryPassword;
        $user->save();

        return response()->json([
            'success' => true,
            'password' => $temporaryPassword,
            'email' => $user->email,
        ]);
    }
}
