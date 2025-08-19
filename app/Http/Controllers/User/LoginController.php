<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Generalsetting;
use App\Models\Pagesetting;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Twilio\Rest\Client;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest', ['except' => ['logout', 'userLogout']]);
    }

    public function showLoginForm()
    {
        return view('user.login');
    }

    public function login(Request $request)
    {
        $rules = [
            'email'    => 'required|email',
            'password' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()]);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {

            if (Auth::guard('web')->user()->is_banned == 1) {
                Auth::guard('web')->logout();
                return response()->json(['errors' => [0 => 'You are Banned From this system!']]);
            }

            if (Auth::guard('web')->user()->email_verified == 'No') {
                Auth::guard('web')->logout();
                return response()->json(['errors' => [0 => 'Your Email is not Verified!']]);
            }

            if (session()->get('setredirectroute') != null) {
                return response()->json(session()->get('setredirectroute'));
            }
            $gs   = Generalsetting::first();
            $user = auth()->user();
            if ($gs->two_factor && $user->twofa) {
                return response()->json(route('user.otp'));
            } else {
                $user->update(['verified' => 1]);
                return response()->json(route('user.dashboard'));
            }
        }

        return response()->json(['errors' => [0 => 'Credentials Doesn\'t Match !']]);
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        session()->forget('setredirectroute');
        session()->forget('affilate');
        return redirect('/');
    }

    public function userLoginOtp()
    {
        return view("user.otp_login");
    }

    public function userLoginOtpSend(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'phone_code' => 'required',
            'phone'      => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->messages()]);
        }

        $phone = $request->phone_code . $request->phone;

        $user = User::whereIsBanned(0)->wherePhone($phone)->exists();

        if ($user) {

            $otp  = rand(pow(10, 6 - 1), pow(10, 6) - 1);
            $user = User::wherePhone($phone)->first();
            $user->update(['login_otp' => $otp]);

            $pageSetting = Pagesetting::first();

            $smsBody = "Your Login Otp " . $otp;

            $status = $this->sendSMS($phone, $smsBody, $pageSetting->phone);

            if ($status['status']) {
                return response()->json(route('user.otp.verify'));
            } else {
                return response()->json(['errors' => ['0' => $status['message']]]);
            }

        } else {
            return response()->json(['errors' => [0 => __('Invalid Phone Number')]]);
        }

    }

    public function userOtpVerify()
    {
        return view("user.otp_verify");
    }

    public function userLoginOtpSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->messages()]);
        }

        $user = User::whereLoginOtp($request->otp)->first();

        if (! $user) {
            return response()->json(['errors' => [0 => __('Invalid Otp')]]);
        }

        $user->login_otp = null;
        $user->save();

        auth()->guard('web')->login($user);
        return response()->json(route('user.dashboard'));

    }

    public function sendSMS($recipient, $message, $from)
    {
        $gs = Generalsetting::first();

        if ($gs->nexmo_status) {
            return $this->nexmo($recipient, $message, $from);
        } else if ($gs->twilio_status) {
            return $this->twilio($recipient, $message);
        }
    }

    public function twilio($recipient, $message)
    {
        try {
            $gs          = Generalsetting::first();
            $sid         = $gs->twilio_account_sid;
            $token       = $gs->twilio_auth_token;
            $from_number = $gs->twilio_default_number;

            $client = new Client($sid, $token);
            $client->messages->create(
                $recipient,
                [
                    'from' => $from_number,
                    'body' => $message,
                ]
            );
            return true;
        } catch (Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function nexmo(string $recipient, $message, $from)
    {
        try {
            $gs     = Generalsetting::first();
            $basic  = new \Vonage\Client\Credentials\Basic($gs->nexmo_key, $gs->nexmo_secret);
            $client = new \Vonage\Client($basic);
            $client->sms()->send(
                new \Vonage\SMS\Message\SMS($recipient, $from, $message)
            );
        } catch (Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

}
