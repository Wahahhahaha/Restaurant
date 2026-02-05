<?php

namespace App\Http\Controllers;
use App\Models\Table;
use App\Models\SupportTicket;
use App\Models\SupportMessage;
use App\Models\Menu;
use App\Events\NewTicketEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

use Elibyy\TCPDF\Facades\TCPDF;
use App\Exports\UserTransactionExport;
use App\Exports\MenusExport;
use App\Imports\MenusImport;
use App\Exports\PromotionsExport;
use App\Imports\PromotionsImport;
use App\Exports\UsersExport;
use App\Imports\UsersImport;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Models\Activity;

use Carbon\Carbon;

class Ctrl extends Controller
{
    // forget pass whatsapp

    public function forgetphone(Request $request){
        if ($request->has('reset')) {
            session()->forget('otp_pending_phone');
            return redirect('/forgot-password');
        }
        echo view('forget-phone');
    }

    public function sendOtp(Request $request){
       $request->validate([
        'phone' => 'required'
    ]);

       // Check if phone exists and belongs to ACTIVE user
       $exists = DB::table('buyer')
           ->join('user', 'buyer.userid', '=', 'user.userid')
           ->where('buyer.phonenumber', $request->phone)
           ->whereNull('user.deleted_at')
           ->exists();

       if (!$exists) {
           return back()->with('error', 'Nomor WhatsApp tidak terdaftar atau akun non-aktif.')->withInput();
       }

       $otp = rand(100000, 999999);

       DB::table('passotp')->updateOrInsert(
        ['phonenumber' => $request->phone],
        [
            'otp' => $otp,
            'expired_at' => now()->addMinutes(5),
            'created_at' => now(),
        ]
    );

       Http::withHeaders([
        'Authorization' => env('FONNTE_TOKEN')
    ])->post('https://api.fonnte.com/send', [
        'target' => $request->phone,
        'message' => "Kode OTP Reset Password:\n*$otp*\nBerlaku 5 menit.\nJangan bagikan ke siapa pun."
    ]);

    // Store phone in session for the next step (verification)
    session(['otp_pending_phone' => $request->phone]);

    return back()->with('success', 'OTP berhasil dikirim ke WhatsApp')->withInput();
}

public function verifyForm(Request $request){
        $phone = session('otp_pending_phone');

        if ($phone) {
             $request->validate([
                'otp' => 'required'
            ]);
        } else {
             $request->validate([
                'phone' => 'required',
                'otp' => 'required'
            ]);
            $phone = $request->phone;
        }

        $otp = DB::table('passotp')
            ->where('phonenumber', $phone)
            ->where('otp', $request->otp)
            ->where('expired_at', '>', now())
            ->first();

        if (!$otp) {
            return back()->withErrors(['otp' => 'OTP Wrong or Expired'])->withInput();
        }

        // OTP Verified successfully
        session(['reset_phone' => $phone]);
        session()->forget('otp_pending_phone'); // Clear pending session

        return redirect('/forgot-password/reset');
    }

    public function showResetForm() {
        if (!session('reset_phone')) {
            return redirect('/forgot-password')->with('error', 'Session expired');
        }
        return view('reset-whatsapp');
    }

     public function resetPasswordwhatsapp(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $phone = session('reset_phone');
        if (!$phone) {
            return redirect('/forgot-password')->with('error', 'Session expired');
        }

        // Find active user by phone
        $user = DB::table('user')
            ->join('buyer', 'user.userid', '=', 'buyer.userid')
            ->where('buyer.phonenumber', $phone)
            ->whereNull('user.deleted_at')
            ->select('user.userid')
            ->first();
        
        if ($user) {
            // Update user password
            DB::table('user')
                ->where('userid', $user->userid)
                ->update([
                    'password' => Hash::make($request->password)
                ]);
                
            // Clear OTP
            DB::table('passotp')
                ->where('phonenumber', $phone)
                ->delete();

            session()->forget('reset_phone');

            return redirect('/login')->with('success', 'Password berhasil direset. Silakan login.');
        } else {
             return redirect('/forgot-password')->with('error', 'User not found');
        }
    }

    public function adminlogs(){
        $user = Auth::user();
        if (!$user) return redirect('login');
        
        if (!auth()->user()->can('access activity logs') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }

        $query = Activity::with('causer')->latest();

        // Check if user is Super Admin (roleid 8)
        $isSuperAdmin = false;
        $user = auth()->user();
        
        // Check Employer roleid
        $employer = DB::table('employer')->where('userid', $user->userid)->first();
        if ($employer && $employer->roleid == 8) {
            $isSuperAdmin = true;
        }
        
        // Fallback: Check levelid 3 or username superadmin
        if (!$isSuperAdmin && (session('levelid') == 3 || $user->username == 'superadmin')) {
            $isSuperAdmin = true;
        }

        // If NOT Super Admin, filter out Super Admin logs
        if (!$isSuperAdmin) {
             $query->whereDoesntHave('causer', function ($q) {
                 $q->where(function($sub) {
                     // Filter by Employer roleid 8
                     $sub->whereHas('employer', function($e) {
                         $e->where('roleid', 8);
                     });
                     
                     // Filter by levelid 3
                     $sub->orWhere('levelid', 3);
                     
                     // Filter by username 'superadmin'
                     $sub->orWhere('username', 'superadmin');
                 });
             });
        }

        $activities = $query->paginate(20);

        // Process activities to extract location and format data
        $activities->getCollection()->transform(function ($activity) {
            $properties = $activity->properties instanceof \Illuminate\Support\Collection 
                ? $activity->properties 
                : collect($activity->properties ?? []);

            $activity->ip_address = $properties->get('ip', 'N/A');
            
            // Extract location details
            $activity->location = $properties->get('location', 'Unknown');
            $activity->lat = $properties->get('lat');
            $activity->long = $properties->get('long');
            
            // Get username priority: properties['username'] > causer->username > 'System'
            $username = $properties->get('username');
            if (empty($username) && $activity->causer) {
                $username = $activity->causer->username;
            }
            $activity->username = $username ?? 'System';

            // Get Role Name from Employer -> Role table
            $roleName = '-';
            if ($activity->causer) {
                $roleId = null;
                
                // 1. Check Employer table first (User request priority)
                $employer = DB::table('employer')->where('userid', $activity->causer->userid)->first();
                if ($employer) {
                    $roleId = $employer->roleid;
                }
                
                // 2. Fallback to User table roleid
                if (!$roleId && !empty($activity->causer->roleid)) {
                    $roleId = $activity->causer->roleid;
                }

                if ($roleId) {
                    $role = DB::table('role')->where('roleid', $roleId)->first();
                    if ($role) {
                        $roleName = $role->rolename;
                    }
                }
            }
            $activity->user_role = $roleName;

            return $activity;
        });

        $sys = DB::table('system')->first();

        echo view('header');
        echo view('menu',compact('sys'));
        echo view('activitylogadmin', compact('activities'));
    }



    public function createTicket(Request $request)
    {
        if (session('userid') <= 0) {
            return redirect('login');
        }

        $request->validate([
            'subject' => 'required|string|max:255',
        ]);

        $ticket = SupportTicket::create([
            'userid' => session('userid'),
            'subject' => $request->subject,
            'status' => 'waiting',
            'last_reply_by' => 'user',
            'last_reply_at' => now(),
        ]);

        event(new NewTicketEvent($ticket->ticketid));

        // Log ticket creation
        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            Activity::create([
                'log_name' => 'support',
                'description' => 'User created support ticket',
                'causer_type' => get_class($currentUser),
                'causer_id' => $currentUser->userid,
                'subject_type' => get_class($ticket),
                'subject_id' => $ticket->ticketid,
                'properties' => [
                    'ip' => $request->ip(),
                    'ticket_id' => $ticket->ticketid,
                    'subject' => $ticket->subject
                ]
            ]);
        }

        return back()->with('success', 'Ticket terkirim, menunggu CS');
    }

    public function support(Request $request)
    {
        if (session('userid') <= 0) {
            return redirect('login');
        }

        $userId = session('userid');
        $sys = DB::table('system')->first();

        $tickets = SupportTicket::where('userid', $userId)
            ->orderByDesc('created_at')
            ->get();

        $activeTicket = null;
        $messages = collect();

        $ticketId = (int) $request->query('ticketid', 0);

        if ($ticketId) {
            $activeTicket = SupportTicket::where('userid', $userId)
                ->where('ticketid', $ticketId)
                ->first();
        }

        if (!$activeTicket && $tickets->isNotEmpty()) {
            $activeTicket = $tickets->first();
        }

        if ($activeTicket) {
            $messages = $activeTicket->messages()->get();
        }

        echo view('header');
        echo view('menu', compact('sys'));
        echo view('support', [
            'tickets' => $tickets,
            'activeTicket' => $activeTicket,
            'messages' => $messages,
        ]);
    }

    public function sendUserMessage(Request $request, $ticketid)
    {
        if (session('userid') <= 0) {
            return redirect('login');
        }

        $ticket = SupportTicket::where('ticketid', $ticketid)
            ->where('userid', session('userid'))
            ->whereIn('status', ['waiting', 'active'])
            ->first();

        if (!$ticket) {
            return redirect('/support')->with('error', 'Ticket tidak ditemukan atau sudah ditutup');
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        $message = SupportMessage::create([
            'ticketid' => $ticket->ticketid,
            'csid' => 0,
            'sender_role' => 'user',
            'message' => $request->message,
            'created_at' => now(),
        ]);

        $ticket->update([
            'last_reply_by' => 'user',
            'last_reply_at' => now(),
        ]);

        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            activity('ticket')
                ->causedBy($currentUser)
                ->performedOn($ticket)
                ->withProperties([
                    'ip' => $request->ip(),
                    'ticket_id' => $ticket->ticketid,
                    'message_id' => $message->messageid,
                    'sender_role' => 'user'
                ])
                ->log('Support message sent by user');
        }

        return redirect('/support?ticketid=' . $ticket->ticketid);
    }

    public function supportCs(Request $request)
    {
        if (session('userid') <= 0) {
            return redirect('login');
        }

        $sys = DB::table('system')->first();

        $waitingTickets = SupportTicket::where('status', 'waiting')
            ->orderByDesc('created_at')
            ->get();

        $activeTickets = SupportTicket::where('status', 'active')
            ->orderByDesc('updated_at')
            ->get();

        $ticketId = (int) $request->query('ticketid', 0);

        $activeTicket = null;
        $messages = collect();

        if ($ticketId) {
            $activeTicket = SupportTicket::find($ticketId);
        } elseif ($waitingTickets->isNotEmpty()) {
            $activeTicket = $waitingTickets->first();
        }

        if ($activeTicket) {
            $messages = $activeTicket->messages()->get();
        }

        echo view('header');
        echo view('menu', compact('sys'));
        echo view('support_cs', [
            'waitingTickets' => $waitingTickets,
            'activeTickets' => $activeTickets,
            'activeTicket' => $activeTicket,
            'messages' => $messages,
        ]);
    }

    public function sendCsMessage(Request $request, $ticketid)
    {
        if (session('userid') <= 0) {
            return redirect('login');
        }

        if (!auth()->user()->can('access customer service') && session('levelid') != 3) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $ticket = SupportTicket::where('ticketid', $ticketid)
            ->whereIn('status', ['waiting', 'active'])
            ->first();

        if (!$ticket) {
            return redirect('/support/cs')->with('error', 'Ticket tidak ditemukan atau sudah ditutup');
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        $oldStatus = $ticket->status;

        // Map status from form if present
        $newStatus = 'active';
        if ($request->filled('status')) {
            $statusMap = [
                'answered' => 'active',
                'open' => 'waiting',
                'closed' => 'closed',
                'resolved' => 'closed'
            ];
            if (isset($statusMap[$request->status])) {
                $newStatus = $statusMap[$request->status];
            }
        }

        $message = SupportMessage::create([
            'ticketid' => $ticket->ticketid,
            'csid' => session('userid'),
            'sender_role' => 'cs',
            'message' => $request->message,
            'created_at' => now(),
        ]);

        $ticket->update([
            'status' => $newStatus,
            'last_reply_by' => 'cs',
            'last_reply_at' => now(),
        ]);

        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            $description = $oldStatus === 'waiting'
                ? 'Support ticket accepted by CS'
                : 'Support ticket replied by CS';

            activity('ticket')
                ->causedBy($currentUser)
                ->performedOn($ticket)
                ->withProperties([
                    'ip' => $request->ip(),
                    'ticket_id' => $ticket->ticketid,
                    'message_id' => $message->messageid,
                    'sender_role' => 'cs',
                    'old_status' => $oldStatus,
                    'new_status' => $ticket->status
                ])
                ->log($description);
        }

        return redirect('/support/cs?ticketid=' . $ticket->ticketid);
    }

    public function closeTicket($ticketid)
    {
        if (session('userid') <= 0) {
            return redirect('login');
        }

        $ticket = SupportTicket::where('ticketid', $ticketid)
            ->whereIn('status', ['waiting', 'active'])
            ->first();

        if (!$ticket) {
            return back()->with('error', 'Ticket not found or already closed');
        }

        $ticket->update([
            'status' => 'closed',
            'updated_at' => now()
        ]);

        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            Activity::create([
                'log_name' => 'ticket',
                'description' => 'Ticket closed by CS',
                'causer_type' => get_class($currentUser),
                'causer_id' => $currentUser->userid,
                'subject_type' => get_class($ticket),
                'subject_id' => $ticket->ticketid,
                'properties' => [
                    'ticket_id' => $ticket->ticketid,
                    'status' => 'closed'
                ]
            ]);
        }

        return back()->with('success', 'Ticket closed successfully');
    }


    public function getUserRoleId($userId)
    {
        $user = DB::table('user')->where('userid', $userId)->first();

        if (!$user) return null;

        // 1️⃣ Jika roleid langsung ada
        if (!empty($user->roleid)) {
            return $user->roleid;
        }

        // 2️⃣ Employer → ambil dari tabel employer
        if ($user->levelid == 1) {
            return DB::table('employer')
                ->where('userid', $userId)
                ->value('roleid');
        }

        // 3️⃣ Default Buyer
        return DB::table('role')
            ->where('rolename', 'Buyer')
            ->value('roleid');
    }



    public function reloadMenu() {
    $data = DB::table('menu')
        ->whereNull('deleted_at')
        ->orderBy('menuid', 'DESC')
        ->get();

    $html = view('menu')->with(['data' => $data, 'ajax' => true])->render();

    return $html;
}

public function regis()
{
    $sys = DB::table('system')->first();

    // Auto-detect captcha mode
    if ($this->checkConnection()) {
        config(['captcha_mode.mode' => 'online']);
    } else {
        config(['captcha_mode.mode' => 'offline']);
    }

    $a = null;
    $b = null;

    if (
        config('captcha_mode.mode') === 'offline' &&
        in_array('register', config('captcha_mode.enabled_on', []))
    ) {
        $captchaType = random_int(0, 1) === 1 ? 'math' : 'image';
        session()->put('captcha_type_register', $captchaType);

        if ($captchaType === 'math') {
            $a = random_int(1, 9);
            $b = random_int(1, 9);
            session()->put('captcha_answer_register', $a + $b);
        }
    }

    echo view('header');
    echo view('register', compact('sys', 'a', 'b'));
}


public function registact(Request $request)
    {
        $request->validate([
            'Username' => 'required|unique:user,username',
            'Email' => 'required|email|unique:buyer,email',
            'p' => 'required',
            't' => 'required'
        ]);

        // CAPTCHA
        if (in_array('register', config('captcha_mode.enabled_on', []))) {

            // Detect if Online Captcha was used
            if ($request->has('g-recaptcha-response')) {
                $request->validate(['g-recaptcha-response' => 'required']);

                $verify = Http::asForm()->post(
                    'https://www.google.com/recaptcha/api/siteverify',
                    [
                        'secret' => config('services.recaptcha.secret_key'),
                        'response' => $request->input('g-recaptcha-response'),
                        'remoteip' => $request->ip()
                    ]
                );

                if (!data_get($verify->json(), 'success')) {
                    return back()->with('error', 'Captcha gagal');
                }
            } 
            // Otherwise, assume Offline Captcha
            else {
                if (session('captcha_type_register') === 'math') {
                    if ($request->captcha != session('captcha_answer_register')) {
                        return back()->with('error', 'Captcha matematika salah');
                    }
                }

                if (session('captcha_type_register') === 'image') {
                    $request->validate(['captcha' => 'required|captcha']);
                }
            }
        }

    /* ================= REGISTRATION LOGIC ================= */

    $apple = new Table();
    $token = Str::random(64);

    $userid = $apple->regis('user', [
        'username' => $request->Username,
        'password' => Hash::make($request->p),
        'levelid' => 2,
        'activation_token' => $token,
        'activation_expires_at' => now()->addMinutes(5),
        'email_verified_at' => null,
        'created_at' => now()
    ]);

    $apple->regis('buyer', [
        'userid' => $userid,
        'name' => $request->Username,
        'email' => $request->Email,
        'phonenumber' => $request->t,
        'points' => 100
    ]);

    Mail::send('activation', [
        'token' => $token,
        'email' => $request->Email
    ], function ($message) use ($request) {
        $message->to($request->Email)->subject('Aktivasi Akun');
    });

    // Log registration activity
    $newUser = \App\Models\User::find($userid);
    if ($newUser) {
        activity('user')
            ->causedBy($newUser)
            ->withProperties([
                'ip' => $request->ip(),
                'email' => $request->Email,
                'username' => $request->Username
            ])
            ->log('User registered');
    }

    return redirect('/verification')->with('success', 'Cek email untuk aktivasi akun');
}


    public function verification(){
        echo view('header');
        echo view('verification');
    }

    public function activate($token){
        $user = DB::table('user')
            ->where('activation_token', $token)
            ->first();

        if (!$user) {
            return redirect('/login')->with('error','Token not valid');
        }

            if ($user->activation_expires_at < now()) {
        return redirect('/check-email')
            ->with('error', 'The link expired. Please resend your email!.');
    }

        DB::table('user')
            ->where('userid', $user->userid)
            ->update([
                'activation_token' => null,
                'email_verified_at' => now()
            ]);

        return redirect('/login')
            ->with('success','Akun berhasil diaktivasi, silakan login');
    }

    public function resendActivation(Request $request){
    // ambil user terakhir daftar (dari session / flash)
    $email = session('register_email');

    if (!$email) {
        return redirect('/login')
            ->with('error', 'Silakan login atau daftar ulang.');
    }

    $user = DB::table('user')
        ->join('buyer', 'user.userid', '=', 'buyer.userid')
        ->where('buyer.email', $email)
        ->select(
            'user.userid',
            'user.username',
            'user.activation_token',
            'user.email_verified_at',
            'buyer.email'
        )
        ->first();

    if (!$user) {
        return redirect('/login')->with('error', 'Akun tidak ditemukan');
    }

    if ($user->email_verified_at !== null) {
        return redirect('/login')->with('info', 'Akun sudah diverifikasi');
    }

    if (session('last_resend') && now()->diffInMinutes(session('last_resend')) < 2) {
    return back()->with('error', 'Tunggu 2 menit sebelum kirim ulang');
}
session(['last_resend' => now()]);


    // generate token baru
    $token = Str::random(64);

    DB::table('user')
        ->where('userid', $user->userid)
        ->update([
            'activation_token' => $token,
             'activation_expires_at' => now()->addMinutes(5)
        ]);

    Mail::send('activation', [
        'token' => $token
    ], function ($message) use ($user) {
        $message->to($user->email);
        $message->subject('Aktivasi Akun (Ulang)');
    });

    return back()->with(
        'success',
        'Email aktivasi berhasil dikirim ulang. Silakan cek email.'
    );
}

    public function handle(){
        $deleted = DB::table('user')
            ->whereNull('email_verified_at')
            ->where('created_at', '<', now()->subDay())
            ->delete();

        $this->info("Deleted {$deleted} unverified users");
    }

    private function checkConnection()
    {
        // Try connecting to Google (port 80) with 2 seconds timeout
        $connected = @fsockopen("www.google.com", 80, $errno, $errstr, 2);
        if ($connected) {
            fclose($connected);
            return true;
        }
        return false;
    }


public function login()
{
    $sys = DB::table('system')->first();

    $a = null;
    $b = null;

    // hitung gagal login
    $failedAttempts = session('login_failed_attempts', 0);
    $showCaptcha = $failedAttempts >= 3;

    // CAPTCHA OFFLINE (hanya jika perlu)
    if (
        $showCaptcha &&
        config('captcha_mode.mode') === 'offline' &&
        in_array('login', config('captcha_mode.enabled_on', []))
    ) {
        $captchaType = random_int(0, 1) === 1 ? 'math' : 'image';
        session()->put('captcha_type', $captchaType);

        if ($captchaType === 'math') {
            $a = random_int(1, 9);
            $b = random_int(1, 9);
            session()->put('captcha_answer', $a + $b);
        }
    }

    echo view('header')
        . view('login', compact('sys', 'a', 'b', 'showCaptcha'));
}



public function loginact(Request $request)
{
    $failedAttempts = session('login_failed_attempts', 0);
    $captchaRequired = $failedAttempts >= 3;

    /* ================= CAPTCHA VALIDATION ================= */

    if ($captchaRequired && in_array('login', config('captcha_mode.enabled_on', []))) {

        // Detect if Online Captcha was used
        if ($request->has('g-recaptcha-response')) {
            $request->validate([
                'g-recaptcha-response' => 'required'
            ], [
                'g-recaptcha-response.required' => 'Captcha wajib diisi'
            ]);

            $verify = Http::asForm()->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]
            );

            if (!data_get($verify->json(), 'success')) {
                return back()->with('error', 'Captcha Google tidak valid');
            }
        } else {
            // OFFLINE CAPTCHA fallback
            if (session('captcha_type') === 'math') {
                if ($request->captcha != session('captcha_answer')) {
                    return back()->with('error', 'Captcha matematika salah');
                }
            }

            if (session('captcha_type') === 'image') {
                $request->validate([
                    'captcha' => 'required|captcha'
                ], [
                    'captcha.required' => 'Captcha wajib diisi',
                    'captcha.captcha' => 'Captcha tidak valid'
                ]);
            }
        }
    }

    /* ================= LOGIN PROCESS ================= */

    $userInput = $request->u;
    $passInput = $request->p;

    $apple = new Table();

    $data = $apple->login(
        'user',
        'buyer',
        'employer',
        ['user.username' => $userInput],
        ['user.userid', '=', 'buyer.userid'],
        ['user.userid', '=', 'employer.userid']
    );

    // ❌ GAGAL LOGIN
    if (!$data || !Hash::check($passInput, $data->password)) {
        session()->put('login_failed_attempts', $failedAttempts + 1);
        return back()->with('error', 'Username atau password salah');
    }

    // ❌ BELUM VERIFIKASI EMAIL
    if ($data->email_verified_at === null) {
        return back()->with('error', 'Akun belum diverifikasi. Cek email.');
    }

    /* ================= LOGIN SUKSES ================= */

    Auth::loginUsingId($data->userid);

    // reset captcha & counter
    session()->forget([
        'login_failed_attempts',
        'captcha_type',
        'captcha_answer'
    ]);

    $request->session()->put('userid', $data->userid);
    $request->session()->put('username', $data->username);
    $request->session()->put('levelid', $data->levelid);
    $request->session()->put('roleid', $data->roleid ?? 3);

    if ($data->roleid == 2) {
        $request->session()->put('courierid', $data->employerid);
    }

    // Log login activity
    $user = \App\Models\User::find($data->userid);
    if ($user) {
        try {
            // Manual insert to ensure reliability
            Activity::create([
                'log_name' => 'user',
                'description' => 'User logged in',
                'causer_type' => get_class($user),
                'causer_id' => $user->userid,
                'properties' => [
                    'ip' => $request->ip(),
                    'username' => $data->username
                ]
            ]);
            Log::info('Activity logged manually for user: ' . $data->username);
        } catch (\Exception $e) {
            Log::error('Failed to log activity manually: ' . $e->getMessage());
        }
    } else {
        Log::warning('User not found for activity logging: ' . $data->userid);
    }

    return redirect('/home');
}



public function forgetPassword()
{
    echo view('header');
    echo view('forgetpass');
}

public function forgetPasswordSend(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    // 🔎 CEK EMAIL ADA ATAU TIDAK
    $emailExist = DB::table('buyer')
        ->where('email', $request->email)
        ->first();

    // $emailExists = DB::table('employer')
    //     ->where('email', $request->email)
    //     ->first();

    if (!$emailExist) {
        return back()->with('error', 'Email not found');
    }
    // if (!$emailExists) {
    //     return back()->with('error', 'Email not found');
    // }

    $token = Str::random(64);

    DB::table('password_resets')->insert([
        'email' => $request->email,
        'token' => $token,
        'created_at' => now()
    ]);

    $link = url('/resetpassword/' . $token);

    Mail::send([], [], function ($message) use ($request, $link) {
    $message->to($request->email)
        ->subject('Reset Password')
        ->html("
            <h2>Reset Password</h2>
            <p>Click the button below to reset your password</p>
            <a href='$link'
               style='padding:12px 18px;
                      background:#ff7a00;
                      color:white;
                      text-decoration:none;
                      border-radius:6px'>
                Reset Password
            </a>
        ");
});


    Activity::create([
        'log_name' => 'user',
        'description' => 'Password reset requested',
        'properties' => [
            'ip' => $request->ip(),
            'email' => $request->email
        ]
    ]);

    return back()->with(
        'success',
        'We have sent the reset password link to your email'
    );
}

public function resetPassword($token)
{
    $data = DB::table('password_resets')
        ->where('token', $token)
        ->first();

    if (!$data) {
        return redirect('/login')->with('error', 'Invalid reset token');
    }

    echo view('header');
    echo view('resetpass', ['token' => $token]);
}

public function resetPasswordAct(Request $request)
{
    $request->validate([
        'password' => 'required|min:6|confirmed'
    ]);

    $reset = DB::table('password_resets')
        ->where('token', $request->token)
        ->first();

    if (!$reset) {
        return redirect('/login')->with('error', 'Token expired');
    }

    // Get user before password reset
    $user = DB::table('user')
        ->join('buyer', 'user.userid', '=', 'buyer.userid')
        ->where('buyer.email', $reset->email)
        ->select('user.userid', 'user.username')
        ->first();

    // 🔒 UPDATE PASSWORD
    DB::table('user')
        ->join('buyer', 'user.userid', '=', 'buyer.userid')
        ->where('buyer.email', $reset->email)
        ->update([
            'password' => Hash::make($request->password)
        ]);

    // 🧹 HAPUS TOKEN
    DB::table('password_resets')
        ->where('email', $reset->email)
        ->delete();

    // Log password reset activity
    if ($user) {
        $userModel = \App\Models\User::find($user->userid);
        if ($userModel) {
            activity('user')
                ->causedBy($userModel)
                ->withProperties([
                    'ip' => $request->ip(),
                    'username' => $user->username
                ])
                ->log('Password reset');
        }
    }

    return redirect('/login')->with('success', 'Password has been reset successfully. Please login.');
}

    public function logout(Request $request){
        // Log logout activity before session is invalidated
        $userId = session('userid');
        if ($userId) {
            $user = \App\Models\User::find($userId);
            if ($user) {
                Activity::create([
                    'log_name' => 'user',
                    'description' => 'User logged out',
                    'causer_type' => get_class($user),
                    'causer_id' => $user->userid,
                    'properties' => [
                        'ip' => $request->ip(),
                        'username' => session('username')
                    ]
                ]);
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect ('/home');
    }

    public function home(Request $request){
        $apple = new Table();
        $menu = DB::table('menu')
          ->whereNull('deleted_at')
          ->inRandomOrder()
          ->limit(9)
          ->get();

        $sys = DB::table('system')->first();

    $bestSeller = DB::table('detail')
        ->join('menu', 'detail.menuid', '=', 'menu.menuid')
        ->select(
            'menu.menuid',
            'menu.menuname',
            'menu.picture',
            'menu.price',
            'menu.detail',
            DB::raw('SUM(detail.orderpcs) as total_sold')
        )
        ->whereNotNull('detail.menuid')
        ->whereNull('menu.deleted_at')
        ->groupBy(
            'menu.menuid',
            'menu.menuname',
            'menu.picture',
            'menu.price',
            'menu.detail'
        )
        ->orderByDesc('total_sold')
        ->limit(3)
        ->get();

    echo view('header');
    echo view('menu',compact('sys'));
    echo view('home', compact('menu', 'bestSeller','sys'));
    echo view('footer',compact('sys'));
}

public function salesChart(Request $request)
{
    $type = $request->type ?? 'daily';

    if ($type === 'daily') {
        $data = DB::table('order')
            ->where('status', 'finished')
            ->select(
                DB::raw('DATE(orderdate) as label'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy(DB::raw('DATE(orderdate)'))
            ->orderBy('label')
            ->limit(7)
            ->get();

    } elseif ($type === 'monthly') {
        $data = DB::table('order')
            ->where('status', 'finished')
            ->select(
                DB::raw("DATE_FORMAT(orderdate,'%Y-%m') as label"),
                DB::raw('SUM(total) as total')
            )
            ->groupBy(DB::raw("DATE_FORMAT(orderdate,'%Y-%m')"))
            ->orderBy('label')
            ->limit(12)
            ->get();

    } else { // yearly
        $data = DB::table('order')
            ->where('status', 'finished')
            ->select(
                DB::raw('YEAR(orderdate) as label'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy(DB::raw('YEAR(orderdate)'))
            ->orderBy('label')
            ->get();
    }

    return response()->json($data);
}


public function account(Request $request)
    {
        if (session('userid') > 0) {

            $userid = session('userid');

            // DATA USER
            $data = DB::table('user')
                ->leftJoin('buyer', 'user.userid', '=', 'buyer.userid')
                ->leftJoin('employer', 'user.userid', '=', 'employer.userid')
                ->select(
                    'user.userid',
                    'user.username',
                    'buyer.points',
                    DB::raw('COALESCE(buyer.email, employer.email) as email'),
                    DB::raw('COALESCE(buyer.phonenumber, employer.phonenumber) as phonenumber')
                )
                ->where('user.userid', $userid)
                ->first();

            // VOUCHER AKTIF LIST
            $activeVouchers = DB::table('user_vouchers')
                ->join('vouchers', 'vouchers.voucherid', '=', 'user_vouchers.voucherid')
                ->where('user_vouchers.userid', $userid)
                ->whereNull('user_vouchers.used_at')
                ->where('vouchers.is_active', 1)
                ->where(function ($q) {
                    $q->whereNull('vouchers.end_date')
                      ->orWhere('vouchers.end_date', '>', now());
                })
                ->select(
                    'vouchers.voucherid',
                    'vouchers.code',
                    'vouchers.type',
                    'vouchers.value',
                    'vouchers.min_transaction',
                    'vouchers.max_discount',
                    'vouchers.end_date'
                )
                ->get();
                
            $voucherCount = $activeVouchers->count();

            // POINT HISTORY
            $pointHistory = DB::table('pointhistory')
                ->where('userid', $userid)
                ->orderBy('created_at', 'desc')
                ->get();

            $sys = DB::table('system')->first();

            echo view('header');
            echo view('menu', compact('sys'));
            echo view('account', [
                'data' => $data,
                'voucherCount' => $voucherCount,
                'activeVouchers' => $activeVouchers,
                'pointHistory' => $pointHistory
            ]);

        } else {
            return redirect('login');
        }
    }


public function profile(Request $request){
    if (session('userid') > 0) {
        $userid = $request->session()->get('userid');

        $data = DB::table('user')
            ->leftJoin('buyer', 'user.userid', '=', 'buyer.userid')
            ->leftJoin('employer', 'user.userid', '=', 'employer.userid')
            ->select(
                'user.userid',
                'user.username',
                DB::raw('COALESCE(buyer.email, employer.email) as email'),
                DB::raw('COALESCE(buyer.phonenumber, employer.phonenumber) as phonenumber')
            )
            ->where('user.userid', $userid)
            ->first();

        echo view('header');
        echo view('profile', ['data' => $data]);
    } else {
        return redirect('login');
    }
}

    public function edituser(Request $request, $id){
    if (session('userid') > 0) {
        $userid = $request->session()->get('userid');

        $data = DB::table('user')
            ->leftJoin('buyer', 'user.userid', '=', 'buyer.userid')
            ->leftJoin('employer', 'user.userid', '=', 'employer.userid')
            ->select(
                'user.userid',
                'user.username',
                DB::raw('COALESCE(buyer.email, employer.email) as email'),
                DB::raw('COALESCE(buyer.phonenumber, employer.phonenumber) as phonenumber')
            )
            ->where('user.userid', $userid)
            ->first();

        echo view('header');
        echo view('inputprofile', ['data' => $data]);
    } else {
        return redirect('login');
    }
}

public function editpassword(Request $request ,$id){
    if (session('userid') > 0) {
        $userid = $request->session()->get('userid');

        $data = DB::table('user')
            ->leftJoin('buyer', 'user.userid', '=', 'buyer.userid')
            ->leftJoin('employer', 'user.userid', '=', 'employer.userid')
            ->select(
                'user.userid',
                'user.username',
                DB::raw('COALESCE(buyer.email, employer.email) as email'),
                DB::raw('COALESCE(buyer.phonenumber, employer.phonenumber) as phonenumber')
            )
            ->where('user.userid', $userid)
            ->first();

        echo view('header');
        echo view('editpass', ['data' => $data]);
    } else {
        return redirect('login');
    }
}

public function updatepass(){
      if (session('userid') <= 0) {
        return redirect('login');
    }

    $apple = new Table();
    $where = ['userid' => $id];

    // Ambil data user lama
    $user = DB::table('user')->where('userid', $id)->first();

    if (!$user) {
        return back()->with('error', 'User not found');
    }

    // ======================
    // UPDATE USERNAME
    // ======================
    $userData = [
        'username' => $request->input('name'),
    ];

    // ======================
    // CEK PASSWORD
    // ======================
    if ($request->filled('oldpassword')) {

        // Cek old password
        if (!Hash::check($request->oldpassword, $user->password)) {
            return back()->with('error', 'Old password is incorrect');
        }

        // Old password benar → update password baru
        if ($request->filled('newpassword')) {
            $userData['password'] = Hash::make($request->newpassword);
        }
    }

    // Update tabel user
    $apple->edit('user', $where, $userData);

    // ======================
    // UPDATE DATA BUYER & EMPLOYER
    // ======================
    $profileData = [
        'email' => $request->input('email'),
        'phonenumber' => $request->input('phonenumber'),
    ];

    $apple->edit('buyer', $where, $profileData);
    $apple->edit('employer', $where, $profileData);

    return redirect('/profile')->with('success', 'Profile updated successfully');
}

    public function updateuser(Request $request,$id){
        if (session ('userid')>0) {
        $apple = new Table();
        $pine = ['userid' => $id];

        $oldUser = DB::table('user')->where('userid', $id)->first();
        $oldBuyer = DB::table('buyer')->where('userid', $id)->first();
        $oldEmployer = DB::table('employer')->where('userid', $id)->first();

        $userData = [
             'username' => $request->input('name'),
        ];
        $apple->edit('user', $pine, $userData);

        $userrData = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phonenumber' => $request->input('phonenumber'),
        ];
        $apple->edit('buyer', $pine, $userrData);

        $apple->edit('employer', $pine, $userrData);

        $currentUser = \App\Models\User::find(session('userid'));
        $updatedUser = \App\Models\User::find($id);
        if ($currentUser && $updatedUser) {
            $oldEmail = $oldBuyer->email ?? ($oldEmployer->email ?? null);
            $oldPhone = $oldBuyer->phonenumber ?? ($oldEmployer->phonenumber ?? null);

            $attributes = [];
            $oldValues = [];

            if ($oldUser && $oldUser->username !== $request->input('name')) {
                $attributes['username'] = $request->input('name');
                $oldValues['username'] = $oldUser->username;
            }
            if ($oldEmail !== $request->input('email')) {
                $attributes['email'] = $request->input('email');
                $oldValues['email'] = $oldEmail;
            }
            if ($oldPhone !== $request->input('phonenumber')) {
                $attributes['phonenumber'] = $request->input('phonenumber');
                $oldValues['phonenumber'] = $oldPhone;
            }

            if (!empty($attributes)) {
                Activity::create([
                    'log_name' => 'user',
                    'description' => 'User updated',
                    'causer_type' => get_class($currentUser),
                    'causer_id' => $currentUser->userid,
                    'subject_type' => get_class($updatedUser),
                    'subject_id' => $updatedUser->userid,
                    'properties' => [
                        'ip' => $request->ip(),
                        'attributes' => $attributes,
                        'old' => $oldValues
                    ]
                ]);
            }
        }

        return redirect('/profile');
        }else{
            return redirect('login');
        }
    }

    public function resetpass(Request $request,$id){
        if (!auth()->user()->can('access user data') && session('levelid') != 3) {
             return redirect('/home')->with('error', 'Unauthorized');
        }
        $apple = new Table();
        $pine = ['userid' => $id];

        $hola=array('password'=>Hash::make('12345'));

        $banana= $apple->edit('user',$pine,$hola);

        // Log admin reset password activity
        $currentUser = \App\Models\User::find(session('userid'));
        $targetUser = \App\Models\User::find($id);

        if ($currentUser && $targetUser) {
            Activity::create([
                'log_name' => 'user',
                'description' => 'Admin reset user password',
                'causer_type' => get_class($currentUser),
                'causer_id' => $currentUser->userid,
                'subject_type' => get_class($targetUser),
                'subject_id' => $targetUser->userid,
                'properties' => [
                    'ip' => $request->ip(),
                    'target_userid' => $targetUser->userid,
                    'target_username' => $targetUser->username
                ]
            ]);
        }

        return redirect('/userdata');
    }

public function historytransaction(Request $request){
        if (!session('userid')) {
            return redirect('login');
        }

        $allowed = auth()->user()->can('access history') || auth()->user()->can('access history transaction') || session('levelid') == 2 || session('levelid') == 3;

        if (!$allowed) {
            return redirect('/home')->with('error', 'Unauthorized');
        }

        // Auto-finish delivered orders older than 24h
    DB::table('order')
        ->where('status', 'delivered')
        ->where('delivered_at', '<', now()->subHours(24))
        ->update(['status' => 'finished']);

    $query = DB::table('order')
        ->where('userid', session('userid'));

    if ($request->filled('date_from') && $request->filled('date_to')) {
        $query->whereBetween('orderdate', [$request->date_from, $request->date_to]);
    } elseif ($request->filled('date_from')) {
        $query->whereDate('orderdate', '>=', $request->date_from);
    } elseif ($request->filled('date_to')) {
        $query->whereDate('orderdate', '<=', $request->date_to);
    }

    $data = $query->orderBy('orderdate', 'desc')->paginate(10);
    $data->appends($request->all());

    $sys = DB::table('system')->first();

    echo view('header');
    echo view('menu',compact('sys'));
    echo view('history', compact('data','sys'));
    echo view('footer',compact('sys'));
}

public function finishOrder($orderid) {
    if (!session('userid')) {
        return redirect('login');
    }

    $order = DB::table('order')
        ->where('orderid', $orderid)
        ->where('userid', session('userid'))
        ->where('status', 'delivered')
        ->first();

    if (!$order) {
        return back()->with('error', 'Order not found or not delivered yet!');
    }

    DB::table('order')
        ->where('orderid', $orderid)
        ->update([
            'status' => 'finished',
            // 'updated_at' => now() // Use if column exists, otherwise skip
        ]);

    return back()->with('success', 'Order finished successfully!');
}

    public function historydetail($id){
        if (session('userid') > 0) {

        $order = DB::table('detail')
            ->join('order', 'detail.orderid', '=', 'order.orderid')
            ->leftJoin('user', 'order.courierid', '=', 'user.userid')
            ->leftJoin('buyer', 'order.userid', '=', 'buyer.userid')
            ->select(
                'order.orderid',
                'buyer.name as buyer_name',
                'user.username as courier_name',
                'order.orderdate',
                'order.address'
            )
            ->where('order.orderid', $id)
            ->first();

        if (!$order) {
            return "Order data with ID $id not found!.";
        }

        $normalItems = DB::table('detail')
            ->join('menu', 'detail.menuid', '=', 'menu.menuid')
            ->where('detail.orderid', $id)
            ->select(
                'menu.menuname',
                'detail.orderpcs',
                'detail.pcsprice',
                DB::raw('(detail.orderpcs * detail.pcsprice) as totalprice')
            )
            ->get();

        $promoItems = DB::table('detail')
            ->join('promotion', 'detail.promotionid', '=', 'promotion.promotionid')
            ->join('promotion as p2', 'promotion.promotionname', '=', 'p2.promotionname')
            ->where('detail.orderid', $id)
            ->groupBy('promotion.promotionname')
            ->select(
                DB::raw('CONCAT("Promo - ", promotion.promotionname) as menuname'),
                DB::raw('1 as orderpcs'),
                DB::raw('SUM(p2.prices) as pcsprice'),
                DB::raw('SUM(p2.prices) as totalprice')
            )
            ->get();

            $details = $normalItems->concat($promoItems);
            echo view('detailhistory', compact('order', 'details'));
        } else {
            return redirect('/login');
        }
    }

    public function promotion(Request $request){
        $promos = DB::table('promotion')
            ->join('menu', 'promotion.menuid', '=', 'menu.menuid')
            ->whereNull('promotion.deleted_at')
            ->select(
                'promotion.promotionid',
                'promotion.promotionname',
                'promotion.menuid',
                'menu.menuname',
                'promotion.prices',
                'promotion.start_time',
                'promotion.end_time'
            )
            ->orderBy('promotion.promotionname')
            ->get();

        $grouped = [];
        $now = now()->format('H:i:s');

        foreach ($promos as $promo) {
            $cat = $promo->promotionname;

            if (!isset($grouped[$cat])) {
                $grouped[$cat] = [
                    'promotionid' => $promo->promotionid,
                    'promotionname' => $promo->promotionname,
                    'start_time' => $promo->start_time,
                    'end_time' => $promo->end_time,
                    'menus' => [],
                    'prices' => [],
                    'total' => 0
                ];
            }
            $grouped[$cat]['menus'][] = [
                'menuid' => $promo->menuid,
                'name' => $promo->menuname,
                'price' => $promo->prices
            ];
            $grouped[$cat]['prices'][$promo->menuid] = $promo->prices;

            $grouped[$cat]['total'] += $promo->prices;
        }

        // Filter promotions based on time for all users
        $grouped = array_filter($grouped, function($p) use ($now) {
            if ($p['start_time'] && $p['end_time']) {
                $start = $p['start_time'];
                $end = $p['end_time'];
                
                if ($start <= $end) {
                    return $now >= $start && $now <= $end;
                } else {
                    // Crosses midnight (e.g. 22:00 - 04:00)
                    return $now >= $start || $now <= $end;
                }
            }
            return true; // No time limit
        });

        $search = $request->search;

    $ban = DB::table('menu')
        ->whereNull('deleted_at')
        ->when($search, function ($q) use ($search) {
            $q->where('menuname', 'LIKE', "%{$search}%");
        })
        ->paginate(10)
        ->withQueryString();

        $sys = DB::table('system')->first();

        echo view('header');
        echo view('menu',compact('sys'));
        echo view('promotion', ['promotions' => $grouped,
         'ban' => $ban]);
    }


public function savepromo(Request $request, $oldname) {

    try {
        $apple = new Table();
    $newname = $request->input('promotionname'); // nama baru
    $prices = $request->input('prices');
    $startTime = $request->input('start_time');
    $endTime = $request->input('end_time');

    if (!$newname) {
        return response()->json(['error' => 'Promotion name is required'], 422);
    }

    if (!$prices || !is_array($prices)) {
        return response()->json(['error' => 'Please select at least one menu for the promotion'], 422);
    }

    // Fetch old data for logging
    $oldPromos = DB::table('promotion')
        ->join('menu', 'promotion.menuid', '=', 'menu.menuid')
        ->where('promotion.promotionname', $oldname)
        ->select('menu.menuname', 'promotion.prices', 'promotion.menuid')
        ->get();

    $oldMenus = [];
    foreach ($oldPromos as $p) {
        $oldMenus[$p->menuid] = ['name' => $p->menuname, 'price' => $p->prices];
    }

    // Hapus data lama berdasarkan nama lama
    $apple->remove('promotion', ['promotionname' => $oldname]);

    // Insert ulang pakai nama baru
    $menus = [];
    $total = 0;

    foreach ($prices as $menuid => $price) {
            if ($price != null && $price > 0) {

                $apple->add('promotion', [
                    'promotionname' => $newname,
                    'menuid' => $menuid,
                    'prices' => $price,
                    'start_time' => $startTime ?: null,
                    'end_time' => $endTime ?: null,
                ]);

                $menu = DB::table('menu')->where('menuid', $menuid)->first();
                
                if (!$menu) continue;

                $menus[] = [
                    'menuid' => $menuid,
                    'name' => $menu->menuname,
                    'price' => $price
                ];

                $total += $price;
            }
        }

        if (empty($menus)) {
             return response()->json(['error' => 'No valid menus selected or prices are zero'], 422);
        }

        // Prepare log description
    $changes = [];
    if ($oldname !== $newname) {
        $changes[] = "Promotion name changed from '$oldname' to '$newname'";
    }

    $addedMenus = [];
    $updatedMenus = [];
    $removedMenus = [];

    $newMenuMap = [];
    foreach ($menus as $m) {
        $newMenuMap[$m['menuid']] = $m;
        if (!isset($oldMenus[$m['menuid']])) {
            $addedMenus[] = $m['name'] . " (Rp " . number_format($m['price']) . ")";
        } else {
            // Check price change
            if ($oldMenus[$m['menuid']]['price'] != $m['price']) {
                $updatedMenus[] = $m['name'] . " price changed from Rp " . number_format($oldMenus[$m['menuid']]['price']) . " to Rp " . number_format($m['price']);
            }
        }
    }

    foreach ($oldMenus as $mid => $m) {
        if (!isset($newMenuMap[$mid])) {
            $removedMenus[] = $m['name'];
        }
    }

    if (!empty($addedMenus)) {
        $changes[] = "Added menus: " . implode(", ", $addedMenus);
    }
    if (!empty($updatedMenus)) {
        $changes[] = "Updated menus: " . implode(", ", $updatedMenus);
    }
    if (!empty($removedMenus)) {
        $changes[] = "Removed menus: " . implode(", ", $removedMenus);
    }

    $description = "Promotion updated";
    if (!empty($changes)) {
        $description .= ": " . implode("; ", $changes);
    }

    // Log promotion update
    $currentUser = \App\Models\User::find(session('userid'));
    if ($currentUser) {
        Activity::create([
            'log_name' => 'promotion',
            'description' => $description,
            'causer_type' => get_class($currentUser),
            'causer_id' => $currentUser->userid,
            'properties' => [
                'ip' => $request->ip(),
                'promotion_name' => $newname,
                'total_price' => $total,
                'changes' => $changes
            ]
        ]);
    }

    return response()->json([
        'success' => true,
        'promotionname' => $newname,
        'menus' => $menus,
        'prices' => $prices,
        'total' => $total,
        'start_time' => $startTime,
        'end_time' => $endTime,
    ]);
    } catch (\Exception $e) {
        Log::error("Error updating promotion: " . $e->getMessage());
        return response()->json(['error' => 'Server Error: ' . $e->getMessage()], 500);
    }
}


public function savepromoadd(Request $request, $id = 0)
{
    if (!auth()->user()->can('access promotion') && session('levelid') != 3) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }
    try {
        $apple = new Table(); // class kamu sendiri
    $promotionname = $request->input('promotionname');
    $prices = $request->input('prices'); 
    $startTime = $request->input('start_time');
    $endTime = $request->input('end_time');

    if (!$promotionname) {
        return response()->json(['error' => 'Promotion name is required'], 422);
    }

    if (!$prices || !is_array($prices)) {
        return response()->json(['error' => 'Please select at least one menu for the promotion'], 422);
    }

    // Kalau edit promo lama
    if ($id != 0) {
        $apple->remove('promotion', ['promotionname' => $promotionname]);
    }

    $menus = [];
    $total = 0;

    foreach ($prices as $menuid => $price) {
        if ($price != null && $price > 0) {

            // simpan ke database
            $apple->add('promotion', [
                'promotionname' => $promotionname,
                'menuid' => $menuid,
                'prices' => $price,
                'start_time' => $startTime ?: null,
                'end_time' => $endTime ?: null,
            ]);

            // ambil nama menu
            $menu = DB::table('menu')->where('menuid', $menuid)->first();

            if (!$menu) continue;

            $menus[] = [
                'menuid' => $menuid,
                'name' => $menu->menuname,
                'price' => $price
            ];

            $total += $price;
        }
    }

    // buat ID baru (kalau kamu butuh)
    $promotionId = DB::table('promotion')
                        ->where('promotionname', $promotionname)
                        ->value('promotionid');

    // Log promotion creation
    $currentUser = \App\Models\User::find(session('userid'));
    if ($currentUser) {
        $menuDetails = [];
        foreach ($menus as $m) {
            $menuDetails[] = $m['name'] . " (Rp " . number_format($m['price']) . ")";
        }
        $description = "Promotion created with menus: " . implode(", ", $menuDetails);

        Activity::create([
            'log_name' => 'promotion',
            'description' => $description,
            'causer_type' => get_class($currentUser),
            'causer_id' => $currentUser->userid,
            'properties' => [
                'ip' => $request->ip(),
                'promotion_name' => $promotionname,
                'total_price' => $total,
                'menus' => $menuDetails
            ]
        ]);
    }

    return response()->json([
        'success' => true,
        'id' => $promotionId,
        'promotionname' => $promotionname,
        'menus' => $menus,
        'prices' => $prices,
        'total' => $total,
        'start_time' => $startTime,
        'end_time' => $endTime,
    ]);
    } catch (\Exception $e) {
        Log::error("Error saving promotion: " . $e->getMessage());
        return response()->json(['error' => 'Server Error: ' . $e->getMessage()], 500);
    }
}


    public function deletepromo($name) {
        if (!auth()->user()->can('access promotion') && session('levelid') != 3) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        DB::table('promotion')
            ->where('promotionname', $name)
            ->update(['deleted_at' => now()]);

        // Log promotion deletion
        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            activity('promotion')
                ->causedBy($currentUser)
                ->withProperties([
                    'ip' => request()->ip(),
                    'promotion_name' => $name
                ])
                ->log("Promotion '$name' deleted");
        }

        return response()->json(['success' => true]);
    }

    public function fetchMenuPartial(Request $request){
        $search = $request->search;

        $ban = DB::table('menu')
            ->whereNull('deleted_at')
            ->when($search, function ($q) use ($search) {
                $q->where('menuname', 'LIKE', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'list' => view('partials.menu_list', ['ban' => $ban])->render(),
            'pagination' => view('partials.menu_pagination', ['ban' => $ban])->render()
        ]);
    }

    public function searchMenu(Request $request){
        $search = $request->search;

        $menus = DB::table('menu')
            ->whereNull('deleted_at')
            ->when($search, function ($q) use ($search) {
                $q->where('menuname', 'LIKE', "%{$search}%");
            })
            ->paginate(10);

        return response()->json([
            'data' => $menus->items(),
            'pagination' => [
                'current_page' => $menus->currentPage(),
                'last_page' => $menus->lastPage()
            ]
        ]);
    }


    public function cart(Request $request){
        if (session('userid') > 0) {
       $cart = session()->get('cart', []);

        echo view('header');
        echo view('cart',  compact('cart'));
        } else {
            return redirect('login');
        }
    }

    public function store(Request $request){
        if (session('userid') > 0) {
        $menuid = $request->input('menuid');
        $menuname = $request->input('menuname');
        $price = $request->input('price');
        $categoryid = $request->input('promotionid');
        $categoryname = $request->input('promotionname');

        $cart = session()->get('cart', []);

        $qty = $request->input('qty', 1);

        if ($categoryid && $categoryname) {

            // Validate Time Restriction
            $promoRule = DB::table('promotion')
                ->where('promotionid', $categoryid)
                ->select('start_time', 'end_time')
                ->first();

            if ($promoRule && $promoRule->start_time && $promoRule->end_time) {
                $now = now()->format('H:i:s');
                $start = $promoRule->start_time;
                $end = $promoRule->end_time;
                $isAllowed = false;

                if ($start <= $end) {
                    $isAllowed = ($now >= $start && $now <= $end);
                } else {
                    // Crosses midnight
                    $isAllowed = ($now >= $start || $now <= $end);
                }

                if (!$isAllowed) {
                    if ($request->ajax()) {
                        return response()->json(['error' => 'This promotion is not available at this time.'], 403);
                    }
                    return redirect()->back()->with('error', 'This promotion is not available at this time.');
                }
            }

            $key = "promo_" . $categoryid; 
            if (isset($cart[$key])) {
                $cart[$key]['quantity'] += $qty;
            } else {
                $cart[$key] = [
                    'menuname' => $categoryname,
                    'price' => $price,
                    'quantity' => $qty,
                    'promotionid' => $categoryid,
                    'promotionname' => $categoryname,
                    'type' => 'promo'
                ];
            }

        } else {
            if (isset($cart[$menuid])) {
                $cart[$menuid]['quantity'] += $qty;
            } else {
                $cart[$menuid] = [
                    'menuname' => $menuname,
                    'price' => $price,
                    'quantity' => $qty,
                    'type' => 'menu'
                ];
            }
        }

        session()->put('cart', $cart);
        $count = array_sum(array_column($cart, 'quantity'));

          // Jika request datang lewat AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'count' => $count
            ]);
        }

        return redirect()->back()->with('success', 'Added to cart!');

    }
}

    public function remove($id){
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Deleted an item!');
    }

public function checkout(Request $request)
{
    if (session('userid') <= 0) {
        return redirect('login');
    }

    $selected = $request->input('selected', []);
    $cart = session()->get('cart', []);

    if (empty($selected)) {
        return redirect('/cart')->with('error', 'Pilih minimal 1 item!');
    }

    // filter item dari cart
    $items = array_filter($cart, function ($key) use ($selected) {
        return in_array($key, $selected);
    }, ARRAY_FILTER_USE_KEY);

    if (empty($items)) {
        return redirect('/cart')->with('error', 'Item tidak valid.');
    }

    // hitung subtotal
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }

    // poin buyer
    $buyer = DB::table('buyer')->where('userid', session('userid'))->first();
    $buyerPoint = $buyer->points ?? 0;

    // max 25%
    $maxDiscount = $subtotal * 0.25;
    $maxPoint = floor($maxDiscount / 100);

    $userVouchers = DB::table('user_vouchers')
    ->join('vouchers', 'vouchers.voucherid', '=', 'user_vouchers.voucherid')
    ->where('user_vouchers.userid', session('userid'))
    ->whereNull('user_vouchers.used_at')
    ->where('vouchers.is_active', 1)
    ->where(function ($q) {
        $q->whereNull('vouchers.end_date')
          ->orWhere('vouchers.end_date', '>', now());
    })
    ->select(
        'vouchers.voucherid',
        'vouchers.code',
        'vouchers.type',
        'vouchers.value',
        'vouchers.max_discount',
        'vouchers.min_transaction'
    )
    ->get();


    echo view('header');
    echo view('checkout', [
        'items'      => $items,
        'subtotal'   => $subtotal,
        'buyerPoint' => $buyerPoint,
        'maxPoint'   => min($buyerPoint, $maxPoint),
        'userVouchers' => $userVouchers
    ]);
}


public function pay(Request $request)
{
    DB::beginTransaction();

    try {
        /* =========================
         * 1. Ambil item checkout
         * ========================= */
        $selected = $request->input('selected', []);
        $cart = session()->get('cart', []);

        if (empty($selected)) {
            return redirect('/cart')->with('error', 'Item checkout tidak valid.');
        }

        $checkoutItems = array_filter($cart, function ($key) use ($selected) {
            return in_array($key, $selected);
        }, ARRAY_FILTER_USE_KEY);

        if (empty($checkoutItems)) {
            return redirect('/cart')->with('error', 'Item checkout tidak ditemukan.');
        }

        /* =========================
         * 2. Hitung SUBTOTAL
         * ========================= */
        $subtotal = 0;
        foreach ($checkoutItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        /* =========================
         * 3. Ambil buyer (LOCK)
         * ========================= */
        $buyer = DB::table('buyer')
            ->where('userid', session('userid'))
            ->lockForUpdate()
            ->first();

        /* =========================
         * 4. PROSES VOUCHER
         * ========================= */
        $voucherId = $request->voucher_id;
        $voucherDiscount = 0;

        if ($voucherId) {
            $voucher = DB::table('user_vouchers')
                ->join('vouchers', 'vouchers.voucherid', '=', 'user_vouchers.voucherid')
                ->where('user_vouchers.userid', session('userid'))
                ->where('user_vouchers.voucherid', $voucherId)
                ->whereNull('user_vouchers.used_at')
                ->where('vouchers.is_active', 1)
                ->lockForUpdate()
                ->first();

            if (!$voucher) {
                throw new \Exception('Voucher tidak valid');
            }

            if ($subtotal < $voucher->min_transaction) {
                throw new \Exception('Minimal transaksi voucher tidak terpenuhi');
            }

            // hitung diskon voucher
            if (strtolower($voucher->type) === 'amount') {
                $voucherDiscount = $voucher->value;
            } else {
                $voucherDiscount = floor($subtotal * ($voucher->value / 100));
                if ($voucher->max_discount) {
                    $voucherDiscount = min($voucherDiscount, $voucher->max_discount);
                }
            }

            // tandai voucher terpakai
            DB::table('user_vouchers')
                ->where('userid', session('userid'))
                ->where('voucherid', $voucherId)
                ->update(['used_at' => now()]);
        }

        /* =========================
         * 5. PROSES POINT
         * ========================= */
        $pointUsedInput = (int) $request->point_used;

        $maxDiscount = $subtotal * 0.25;
        $maxPointAllowed = floor($maxDiscount / 100);

        $pointUsed = min($pointUsedInput, $buyer->points, $maxPointAllowed);
        $pointDiscount = $pointUsed * 100;

        /* =========================
         * 6. TOTAL AKHIR
         * ========================= */
        $totalFinal = $subtotal - $voucherDiscount - $pointDiscount;
        if ($totalFinal < 0) $totalFinal = 0;

        /* =========================
         * 7. INSERT ORDER
         * ========================= */
        $orderId = DB::table('order')->insertGetId([
            'userid'           => session('userid'),
            'ordersource'      => 'online',
            'orderdate'        => now(),
            'address'          => $request->a,
            'subtotal'         => $subtotal,
            'voucherid'       => $voucherId,
            'voucher_discount' => $voucherDiscount,
            'point_used'       => $pointUsed,
            'discount_point'   => $pointDiscount,
            'total'            => $totalFinal,
            'note'             => $request->note,
            'status'           => 'Pending'
        ]);

        /* =========================
         * 8. INSERT DETAIL
         * ========================= */
        foreach ($checkoutItems as $id => $item) {
            DB::table('detail')->insert([
                'orderid'     => $orderId,
                'menuid'      => is_numeric($id) ? (int)$id : null,
                'promotionid' => $item['promotionid'] ?? null,
                'orderpcs'    => $item['quantity'],
                'pcsprice'    => $item['price'],
                'totalprice'  => $item['price'] * $item['quantity'],
            ]);
        }

        /* =========================
         * 9. POINT HISTORY
         * ========================= */
        if ($pointUsed > 0) {
            DB::table('buyer')
                ->where('userid', session('userid'))
                ->decrement('points', $pointUsed);

            DB::table('pointhistory')->insert([
                'userid'     => session('userid'),
                'orderid'    => $orderId,
                'type'       => 'USE',
                'point'      => $pointUsed,
                'created_at' => now()
            ]);
        }

        $earnedPoint = floor($subtotal / 10000);
        if ($earnedPoint > 0) {
            DB::table('buyer')
                ->where('userid', session('userid'))
                ->increment('points', $earnedPoint);

            DB::table('pointhistory')->insert([
                'userid'     => session('userid'),
                'orderid'    => $orderId,
                'type'       => 'EARN',
                'point'      => $earnedPoint,
                'created_at' => now()
            ]);
        }

        /* =========================
         * 10. PAYMENT
         * ========================= */
        DB::table('payment')->insert([
            'orderid'     => $orderId,
            'paymentdate' => now(),
            'method'      => $request->method,
            'total'       => $totalFinal
        ]);

        DB::commit();

        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            activity('order')
                ->causedBy($currentUser)
                ->withProperties([
                    'ip' => $request->ip(),
                    'order_id' => $orderId,
                    'total' => $totalFinal,
                    'subtotal' => $subtotal,
                    'voucher_discount' => $voucherDiscount,
                    'point_used' => $pointUsed,
                    'payment_method' => $request->method,
                    'items_count' => count($checkoutItems),
                    'address' => $request->a,
                    'voucher_id' => $voucherId,
                    'point_discount' => $pointDiscount
                ])
                ->log('Order created and payment completed');
        }

        // bersihkan cart
        foreach ($checkoutItems as $id => $item) {
            unset($cart[$id]);
        }
        session()->put('cart', $cart);

        return redirect('/home')->with('success', 'Pembayaran berhasil 🎉');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', $e->getMessage());
    }
}

// =============================================== MENU ===========================================


public function menudata(Request $request)
    {
        if (session('userid') > 0) {
            if (!auth()->user()->can('access menu') && session('levelid') != 3 && session('levelid') != 2) {
                return redirect('/home')->with('error', 'Unauthorized');
            }

            $query = DB::table('menu')
                ->select('menu.*', 'menu.categoryid')
                ->whereNull('menu.deleted_at')
                ->orderByRaw('CASE WHEN stock = 0 THEN 1 ELSE 0 END')
                ->orderBy('menuname', 'asc');

            // Handle Search
            if ($request->filled('search')) {
                $query->where('menuname', 'like', '%' . $request->search . '%');
            }

            // Handle Category
            if ($request->filled('category') && $request->category != 'all') {
                $query->where('categoryid', $request->category);
            }

            $data = $query->paginate(15)->appends($request->query());

            $categories = DB::table('category')
                ->select('categoryid as id', 'categoryname as name')
                ->orderBy('categoryname')
                ->get();

            $sys = DB::table('system')->first();

            echo view('header');
            echo view('menu', compact('sys'));
            echo view('menudata', compact('data', 'categories'));
            echo view('footer', compact('sys'));

        } else {
            return redirect('login');
        }
    }

    public function exportMenu() 
    {
        if (!auth()->user()->can('access menu') && session('levelid') != 3 && session('roleid') != 1 && session('roleid') != 8) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        return Excel::download(new MenusExport, 'menus.xlsx');
    }

    public function importMenu(Request $request) 
    {
        if (!auth()->user()->can('access menu') && session('levelid') != 3 && session('roleid') != 1 && session('roleid') != 8) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new MenusImport, $request->file('file'));

        return redirect('/menu')->with('success', 'Menu imported successfully!');
    }

    public function exportPromotions()
    {
        if (!auth()->user()->can('access promotion') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        return Excel::download(new PromotionsExport, 'promotions.xlsx');
    }

    public function importPromotions(Request $request)
    {
        if (!auth()->user()->can('access promotion') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }

        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new PromotionsImport, $request->file('file'));

        return redirect('/promotions')->with('success', 'Promotions imported successfully!');
    }

    public function detailmenudata($id){
    $menu = DB::table('menu')
        ->where('menuid', $id)
        ->whereNull('deleted_at')
        ->first();

    if (!$menu) {
        abort(404);
    }

    $terjual = DB::table('detail')
        ->where('menuid', $id)
        ->sum('orderpcs');

    $reviews = DB::table('reviews')
        ->join('user', 'user.userid', '=', 'reviews.userid')
        ->where('reviews.menuid', $id)
        ->select(
            'user.username',
            'reviews.rating',
            'reviews.review as comment',
            'reviews.created_at'
        )
        ->orderBy('reviews.created_at', 'desc')
        ->get();

    $ratingSummary = DB::table('reviews')
        ->where('menuid', $id)
        ->select(
            DB::raw('AVG(rating) as avg_rating'),
            DB::raw('COUNT(*) as total_reviews')
        )
        ->first();

    $averageRating = $ratingSummary && $ratingSummary->total_reviews > 0
        ? round($ratingSummary->avg_rating, 1)
        : null;

    $totalReviews = $ratingSummary ? (int) $ratingSummary->total_reviews : 0;

    $canReview = false;
    $userReview = null;
    $isEditing = false;

    if (session('userid') > 0 && session('levelid') == 2) {
        $userId = session('userid');

        $hasOrdered = DB::table('detail')
            ->join('order', 'detail.orderid', '=', 'order.orderid')
            ->where('detail.menuid', $id)
            ->where('order.userid', $userId)
            ->whereIn('order.status', ['Paid', 'delivered', 'finished'])
            ->exists();

        if ($hasOrdered) {
            $canReview = true;

            $userReview = DB::table('reviews')
                ->where('menuid', $id)
                ->where('userid', $userId)
                ->first();

            $editFlag = request()->query('edit', 0);
            if ($editFlag && $userReview) {
                $isEditing = true;
            }
        }
    }

    $sys = DB::table('system')->first();

    echo view('header');
    echo view('menu',compact('sys'));
    echo view('menudatainfo', compact('menu', 'terjual', 'reviews', 'averageRating', 'totalReviews', 'canReview', 'userReview', 'isEditing'));
}

public function submitReview(Request $request, $id)
{
    if (session('userid') <= 0 || session('levelid') != 2) {
        return redirect('login');
    }

    $menu = DB::table('menu')
        ->where('menuid', $id)
        ->whereNull('deleted_at')
        ->first();

    if (!$menu) {
        abort(404);
    }

    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'review' => 'nullable|string|max:1000',
    ]);

    $userId = session('userid');

    $hasOrdered = DB::table('detail')
        ->join('order', 'detail.orderid', '=', 'order.orderid')
        ->where('detail.menuid', $id)
        ->where('order.userid', $userId)
        ->whereIn('order.status', ['Paid', 'delivered', 'finished'])
        ->exists();

    if (!$hasOrdered) {
        return redirect('/menu/detail/' . $id)
            ->with('error', 'Anda belum pernah memesan menu ini sehingga tidak bisa memberi rating.');
    }

    $existing = DB::table('reviews')
        ->where('menuid', $id)
        ->where('userid', $userId)
        ->first();

    if ($existing) {
        DB::table('reviews')
            ->where('menuid', $id)
            ->where('userid', $userId)
            ->update([
                'rating' => $request->rating,
                'review' => $request->review,
                'updated_at' => now(),
            ]);
    } else {
        DB::table('reviews')->insert([
            'menuid' => $id,
            'userid' => $userId,
            'rating' => $request->rating,
            'review' => $request->review,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return redirect('/menu/detail/' . $id)
        ->with('success', 'Terima kasih, review Anda berhasil disimpan.');
}


public function menufilter(Request $request)
{
    $query = DB::table('menu')
        ->whereNull('deleted_at')
        ->where('stock','>',0)
        ->orderBy('menuname','asc');

    if ($request->category != 'all') {
        $query->where('categoryid', $request->category);
    }

    if ($request->filled('search')) {
        $query->where('menuname','like','%'.$request->search.'%');
    }

    return response()->json([
        'data' => $query->get()
    ]);
}



public function menudatajson(Request $request)
{
    $query = DB::table('menu')
        ->whereNull('deleted_at')
        ->orderBy('menuname', 'asc');

    if ($request->filled('search')) {
        $query->where('menuname', 'like', '%' . $request->search . '%');
    }

    return response()->json([
        'data' => $query->get()
    ]);
}

    public function inputmenu($id = null){
        $baby = "input";
        $menu = null;   

        echo view('header');
        echo view('inputmenu',compact('baby','menu'));
        echo view('footer',compact('sys'));
    }

    public function editmenu($id){
        $apple = new Table();
        $baby = "edit"; 
        $key = ['menuid' => $id];
        $menu = $apple->where('menu',$key);
        echo view('header');
        echo view('inputmenu',compact('baby','menu'));
        echo view('footer',compact('sys'));
    }

public function savemenu(Request $request, $id)
    {
        if (!auth()->user()->can('access menu') && session('levelid') != 3 && session('roleid') != 8) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
        $apple = new Table();
        $pine  = ['menuid' => $id];

        $old = $id != 0
            ? $apple->where('menu', ['menuid' => $id])
            : null;

        if ($request->hasFile('pic')) {
            $paths = $request->file('pic')->store('uploads', 'public');
        } else {
            $paths = $old->picture ?? null;
        }

        if ($id != 0) {
            // ===== UPDATE =====
            $data = [
                'menuid'     => $id,
                'picture'    => $paths,
                'menuname'   => $request->menuname,
                'price'      => $request->price,
                'detail'     => $request->detail,
                'stock'      => $request->stock,
                'categoryid' => $request->categoryid,
                'updated_at' => now()
            ];

            $updated = $apple->edit('menu', $pine, $data);

            if (!$updated) {
                return response()->json([
                    'success' => false,
                    'error'   => 'No row updated'
                ]);
            }

        } else {
            // ===== ADD =====
            $data = [
                'picture'    => $paths,
                'menuname'   => $request->menuname,
                'price'      => $request->price,
                'detail'     => $request->detail,
                'stock'      => $request->stock,
                'categoryid' => $request->categoryid,
                'created_at' => now(),
                'updated_at' => now()
            ];

            $newId = $apple->GetId('menu', $data);
            $data['menuid'] = $newId;
        }

        // Log menu save
        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            $properties = [
                'ip' => $request->ip(),
                'lat' => $request->input('lat'),
                'long' => $request->input('long'),
                'menu_id' => $id,
                'action' => $id != 0 ? 'update' : 'create',
                'menu_name' => $request->menuname
            ];

            $description = $id != 0 ? 'Menu updated' : 'Menu created';

            if ($id != 0 && $old) {
                $changes = [];
                $oldValues = [];
                $humanReadableChanges = [];
                $fieldsToCheck = ['menuname', 'price', 'detail', 'stock', 'categoryid'];

                foreach ($fieldsToCheck as $field) {
                    // Check if field exists in new data and is different from old data
                    if (isset($data[$field]) && $data[$field] != $old->$field) {
                        $changes[$field] = $data[$field];
                        $oldValues[$field] = $old->$field;

                        // Human readable log
                        $valOld = $old->$field;
                        $valNew = $data[$field];
                        
                        if ($field === 'price') {
                            $valOld = "Rp " . number_format($valOld);
                            $valNew = "Rp " . number_format($valNew);
                        }
                        
                        $humanReadableChanges[] = ucfirst($field) . " changed from $valOld to $valNew";
                    }
                }

                if (!empty($changes)) {
                    $properties['attributes'] = $changes;
                    $properties['old'] = $oldValues;
                    $description .= ": " . implode("; ", $humanReadableChanges);
                }
            } else {
                // For creation, add details
                $description .= ": " . $request->menuname . " (Rp " . number_format($request->price) . ")";
            }

            Activity::create([
                'log_name' => 'menu',
                'description' => $description,
                'causer_type' => get_class($currentUser),
                'causer_id' => $currentUser->userid,
                'properties' => $properties
            ]);
        }

        return response()->json([
            'success' => true,
            'data'    => $data
        ]);

    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'error'   => $e->getMessage(),
            'line'    => $e->getLine()
        ], 500);
    }
}


    public function deletemenu($id){
        if (!auth()->user()->can('access menu') && session('levelid') != 3) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json([
                'success' => false,
                'message' => 'Menu not found'
            ], 404);
        }

        $menu->deleted_by = session('userid');
        $menu->save();
        $menu->delete();

        // Log menu deletion
        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            activity('menu')
                ->causedBy($currentUser)
                ->performedOn($menu)
                ->withProperties([
                    'ip' => request()->ip(),
                    'menu_id' => $id,
                    'menu_name' => $menu->menuname
                ])
                ->log("Menu '{$menu->menuname}' deleted");
        }

        return response()->json([
            'success' => true
        ]);
    }

    public function userdata(Request $request){
        if (session('userid') > 0) {

            $query = DB::table('user')
                ->leftJoin('level', 'user.levelid', '=', 'level.levelid')
                ->leftJoin('employer', 'user.userid', '=', 'employer.userid')
                ->leftJoin('role as role_emp', 'employer.roleid', '=', 'role_emp.roleid')
                ->leftJoin('buyer', 'user.userid', '=', 'buyer.userid')
                ->select(
                    'user.userid',
                    'user.username',
                    'level.levelname',
                    DB::raw("COALESCE(role_emp.rolename, 'Buyer') AS rolename"),
                    DB::raw('COALESCE(employer.email, buyer.email) AS email'),
                    DB::raw('COALESCE(employer.phonenumber, buyer.phonenumber) AS phonenumber')
                );

        if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('user.username', 'like', "%$search%")
              ->orWhere('employer.email', 'like', "%$search%")
              ->orWhere('buyer.email', 'like', "%$search%")
              ->orWhere('employer.phonenumber', 'like', "%$search%")
              ->orWhere('buyer.phonenumber', 'like', "%$search%")
              ->orWhere('level.levelname', 'like', "%$search%")
              ->orWhere('role_emp.rolename', 'like', "%$search%");

            if (stripos($search, 'buyer') !== false) {
                $q->orWhereNotNull('buyer.userid');
            }
        });
        }

            $allowedSortColumns = [
                'user.userid' => 'user.userid',
                'user.username' => 'user.username',
                'level.levelname' => 'level.levelname'
            ];

            $orderBy = $request->input('order_by', 'user.userid');
            if (!array_key_exists($orderBy, $allowedSortColumns)) {
                $orderBy = 'user.userid';
            }

            $sort = strtolower($request->input('sort', 'asc')) === 'desc' ? 'desc' : 'asc';
            $query->orderBy($allowedSortColumns[$orderBy], $sort);

            $perPage = 12;
            $lope = $query->paginate($perPage)
                ->appends($request->only(['username', 'order_by', 'sort']));

                $sys = DB::table('system')->first();

            echo view('header');
            echo view('menu',compact('sys'));
            echo view('userdata', ['lope' => $lope]);
            echo view('footer',compact('sys'));
        } else {
            return redirect('/login');
        }
    }

public function userdataJson(Request $request){
        if (!auth()->user()->can('access user data') && session('levelid') != 3) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
            $query = DB::table('user')
                ->leftJoin('level', 'user.levelid', '=', 'level.levelid')
                ->leftJoin('employer', 'user.userid', '=', 'employer.userid')
                ->leftJoin('role as role_emp', 'employer.roleid', '=', 'role_emp.roleid')
                ->leftJoin('buyer', 'user.userid', '=', 'buyer.userid')
                ->select(
                    'user.userid',
                    'user.username',
                    'level.levelname',
                    DB::raw("COALESCE(role_emp.rolename, 'Buyer') AS rolename"),
                    DB::raw('COALESCE(employer.email, buyer.email) AS email'),
                    DB::raw('COALESCE(employer.phonenumber, buyer.phonenumber) AS phonenumber')
                );

        if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('user.username', 'like', "%$search%")
              ->orWhere('employer.email', 'like', "%$search%")
              ->orWhere('buyer.email', 'like', "%$search%")
              ->orWhere('employer.phonenumber', 'like', "%$search%")
              ->orWhere('buyer.phonenumber', 'like', "%$search%")
              ->orWhere('level.levelname', 'like', "%$search%")
              ->orWhere('role_emp.rolename', 'like', "%$search%");

            if (stripos($search, 'buyer') !== false) {
                $q->orWhereNotNull('buyer.userid');
            }
        });
        }

            $allowedSortColumns = [
                'user.userid' => 'user.userid',
                'user.username' => 'user.username',
                'level.levelname' => 'level.levelname'
            ];

            $orderBy = $request->input('order_by', 'user.userid');
            if (!array_key_exists($orderBy, $allowedSortColumns)) {
                $orderBy = 'user.userid';
            }

            $sort = strtolower($request->input('sort', 'asc')) === 'desc' ? 'desc' : 'asc';
            $query->orderBy($allowedSortColumns[$orderBy], $sort);

            $perPage = 10;
            $lope = $query->paginate($perPage)
                ->appends($request->only(['username', 'order_by', 'sort']));
    return response()->json([
        'success' => true,
        'data' => $query->get()
    ]);
}

    public function exportUsers()
    {
        if (!auth()->user()->can('access user data') && session('levelid') != 3) {
             return redirect('/home')->with('error', 'Unauthorized');
        }
        return Excel::download(new UsersExport, 'users.xlsx');
    }

    public function importUsers(Request $request)
    {
        if (!auth()->user()->can('access user data') && session('levelid') != 3) {
             return redirect('/home')->with('error', 'Unauthorized');
        }
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new UsersImport, $request->file('file'));
            return redirect('/userdata')->with('success', 'User data imported successfully');
        } catch (\Exception $e) {
            return redirect('/userdata')->with('error', 'Error importing users: ' . $e->getMessage());
        }
    }

    public function deleteuser($id){
        if (!auth()->user()->can('access user data') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        // Get user info before deletion
        $deletedUser = \App\Models\User::find($id);
        
        if (!$deletedUser) {
             return redirect('/userdata')->with('error', 'User not found');
        }

        $deletedUsername = $deletedUser->username;

        // Soft delete the user
        $deletedUser->delete();

        // Note: Related data in 'buyer' and 'employer' tables are NOT deleted 
        // to ensure they are available when the user is restored.
        // If permanent deletion is required, use forceDeleteUser.

        // Log user deletion activity
        $currentUser = \App\Models\User::find(session('userid'));
        if ($currentUser) {
            activity('user')
                ->causedBy($currentUser)
                ->withProperties([
                    'ip' => request()->ip(),
                    'deleted_user_id' => $id,
                    'deleted_username' => $deletedUsername
                ])
                ->log('User deleted (Soft Delete)');
        }

        return redirect('/userdata');
    }

   public function report(Request $request)
{
    if (session('userid') > 0) {
        if (!auth()->user()->can('access report') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $data = DB::table('order')
            ->whereIn('status', ['Paid', 'delivered'])
            ->selectRaw('MONTH(orderdate) as bulan, YEAR(orderdate) as tahun, MAX(orderdate) as tanggal')
            ->groupBy('bulan', 'tahun')
            ->get();

        $bulanTahun = collect($data)
            ->unique(fn($item) => $item->bulan . '-' . $item->tahun)
            ->values();

        if ($request->filled('date_from') || $request->filled('date_to')) {
            $dateFrom = $request->input('date_from', '0000-00-00');
            $dateTo = $request->input('date_to', now()->format('Y-m-d'));

            $bulanTahun = $bulanTahun->filter(fn($item) =>
                $item->tanggal >= $dateFrom && $item->tanggal <= $dateTo
            );
        }

        $sort = $request->input('sort', 'desc');
        $bulanTahun = $sort === 'asc'
            ? $bulanTahun->sortBy(fn($item) => $item->tahun . str_pad($item->bulan, 2, '0', STR_PAD_LEFT))->values()
            : $bulanTahun->sortByDesc(fn($item) => $item->tahun . str_pad($item->bulan, 2, '0', STR_PAD_LEFT))->values();

            $sys = DB::table('system')->first();

        echo view('header');
        echo view('menu',compact('sys'));
        echo view('report', [
            'bulanTahun' => $bulanTahun,
            'sort' => $sort
        ]);
        echo view('footer',compact('sys'));
    } else {
        return redirect('/login');
    }
}

    public function reports(Request $request){
        if (!auth()->user()->can('access report') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $data = DB::table('order')
                ->where('status', 'finished')
                ->selectRaw('MONTH(orderdate) as bulan, YEAR(orderdate) as tahun, MAX(orderdate) as tanggal')
                ->groupBy('bulan', 'tahun')
                ->get();

        $bulanTahun = collect($data)
            ->unique(fn($item) => $item->bulan . '-' . $item->tahun)
            ->values();

        if ($request->filled('date_from') || $request->filled('date_to')) {
            $dateFrom = $request->input('date_from', '0000-00-00');
            $dateTo = $request->input('date_to', now()->format('Y-m-d'));

            $bulanTahun = $bulanTahun->filter(fn($item) =>
                $item->tanggal >= $dateFrom && $item->tanggal <= $dateTo
            );
        }

        $sort = $request->input('sort', 'desc');
        $bulanTahun = $sort === 'asc'
            ? $bulanTahun->sortBy(fn($item) => $item->tahun . str_pad($item->bulan, 2, '0', STR_PAD_LEFT))->values()
            : $bulanTahun->sortByDesc(fn($item) => $item->tahun . str_pad($item->bulan, 2, '0', STR_PAD_LEFT))->values();
    return view('report', [
            'bulanTahun' => $bulanTahun,
            'sort' => $sort
        ]);
    }


    public function monthreport(Request $request){ 
        $bulan = $request->input('bulan', date('m')); 
        $tahun = $request->input('tahun', date('Y')); 

        $pemasukan = DB::table('order')
            ->whereIn('status', ['Paid', 'delivered'])
            ->whereMonth('orderdate', $bulan)
            ->whereYear('orderdate', $tahun)
            ->sum('total');

        $pengeluaran = DB::table('expense')->sum('total'); 

        $laba = $pemasukan - $pengeluaran; 

        $detailPemasukan = DB::table('order')
            ->whereIn('status', ['Paid', 'delivered'])
            ->whereMonth('orderdate', $bulan)
            ->whereYear('orderdate', $tahun)
            ->get();
        $detailPengeluaran = DB::table('expense')->get();

        $sys = DB::table('system')->first();

        echo view('header'); 
        echo view('monthlyreport', compact(
            'bulan', 'tahun', 'pemasukan', 'pengeluaran', 'laba', 'detailPemasukan', 'detailPengeluaran','sys'
        )); 
    }

    public function pdfmonth(Request $request){
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $pemasukan = DB::table('order')
            ->whereIn('status', ['Paid', 'delivered'])
            ->whereMonth('orderdate', $bulan)
            ->whereYear('orderdate', $tahun)
            ->sum('total');

        $pengeluaran = DB::table('expense')->sum('total');

        $laba = $pemasukan - $pengeluaran;

        $detailPemasukan = DB::table('order')
            ->whereIn('status', ['Paid', 'delivered'])
            ->whereMonth('orderdate', $bulan)
            ->whereYear('orderdate', $tahun)
            ->get();

        $detailPengeluaran = DB::table('expense')->get();

        $sys = DB::table('system')->first();

        $html = view('monthlyreport', compact(
            'bulan', 'tahun', 'pemasukan', 'pengeluaran', 'laba', 'detailPemasukan', 'detailPengeluaran','sys'
        ))->render();

        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('HappyDining');
        $pdf->SetAuthor('HappyDining');
        $pdf->SetTitle('Laporan Keuangan Bulan ' . $bulan . ' Tahun ' . $tahun);
        $pdf->SetMargins(10, 10, 10);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');

        $filename = 'Laporan_Keuangan_' . $bulan . '_' . $tahun . '.pdf';
        $pdf->Output($filename, 'I');
    }


    public function excelmonth(Request $request){
        if (!auth()->user()->can('access report') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $pemasukan = DB::table('order')
            ->where('status', 'finished')
            ->whereMonth('orderdate', $bulan)
            ->whereYear('orderdate', $tahun)
            ->sum('total');

        $pengeluaran = DB::table('expense')->sum('total');

        $laba = $pemasukan - $pengeluaran;

        $detailPemasukan = DB::table('order')
            ->where('status', 'finished')
            ->whereMonth('orderdate', $bulan)
            ->whereYear('orderdate', $tahun)
            ->get();

        $detailPengeluaran = DB::table('expense')
            ->select('expensename', 'total')
            ->get();

        $data = [
            ['Laporan Keuangan Bulan ' . $bulan . ' Tahun ' . $tahun],
            [],
            ['Pemasukan'],
            ['Tanggal', 'Keterangan', 'Jumlah (Rp)'],
        ];

        foreach ($detailPemasukan as $p) {
            $data[] = [
                \Carbon\Carbon::parse($p->orderdate)->format('d-m-Y H:i'),
                'Penjualan #' . $p->orderid,
                $p->total,
            ];
        }

        $data[] = ['', 'Total Pemasukan', $pemasukan];
        $data[] = [];
        $data[] = ['Pengeluaran'];
        $data[] = ['Nama Pengeluaran', 'Jumlah (Rp)'];

        foreach ($detailPengeluaran as $e) {
            $data[] = [
                $e->expensename,
                $e->total,
            ];
        }

        $data[] = ['', 'Total Pengeluaran', $pengeluaran];
        $data[] = [];
        $data[] = ['Laba Bersih', '', $laba];
        $data[] = [];
        $data[] = ['', '', 'Tanggal Cetak: ' . date('d-m-Y H:i')];

        return Excel::download(new class($data) implements FromArray, WithStyles {
            private $data;
            public function __construct($data) { $this->data = $data; }

            public function array(): array {
                return $this->data;
            }

            public function styles(Worksheet $sheet)
            {
                $sheet->mergeCells('A1:C1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

                foreach (['A3', 'A8', 'A15'] as $cell) {
                    if ($sheet->getCell($cell)->getValue()) {
                        $sheet->getStyle($cell)->getFont()->setBold(true)->setSize(12);
                    }
                }

                foreach (range('A', 'C') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle("A4:C{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                return [];
            }
        }, 'Financial_report_' . $bulan . '_' . $tahun . '.xlsx');
    }

public function daily(Request $request){
        if (session('userid') > 0) {
            if (!auth()->user()->can('access report') && session('levelid') != 3) {
                return redirect('/home')->with('error', 'Unauthorized');
            }

            // Ambil tanggal dari payment (transaksi sudah dibayar DAN order finished)
            $tanggalPemasukan = DB::table('payment')
                ->join('order', 'payment.orderid', '=', 'order.orderid')
                ->where('order.status', 'finished')
                ->select(DB::raw('DATE(payment.paymentdate) as tanggal'))
                ->groupBy(DB::raw('DATE(payment.paymentdate)'))
                ->pluck('tanggal')
                ->toArray();

        $tanggalSemua = collect($tanggalPemasukan)
            ->unique()
            ->sort()
            ->values();

        // Filter rentang tanggal
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $tanggalSemua = $tanggalSemua->filter(fn($tgl) =>
                $tgl >= $request->date_from && $tgl <= $request->date_to
            );
        } elseif ($request->filled('date_from')) {
            $tanggalSemua = $tanggalSemua->filter(fn($tgl) => $tgl >= $request->date_from);
        } elseif ($request->filled('date_to')) {
            $tanggalSemua = $tanggalSemua->filter(fn($tgl) => $tgl <= $request->date_to);
        }

        // Sorting
        $sort = $request->input('sort', 'desc');
        $tanggalSemua = $sort === 'asc'
            ? $tanggalSemua->sort()->values()
            : $tanggalSemua->sortDesc()->values();

            $sys = DB::table('system')->first();

        echo view('header');
        echo view('menu',compact('sys'));
        echo view('daily', [
            'tanggalSemua' => $tanggalSemua,
            'sort' => $sort,
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ]);
        echo view('footer',compact('sys'));

    } else {
        return redirect('/login');
    }
}

    public function dailys(Request $request){
        if (session('userid') > 0) {
            if (!auth()->user()->can('access report') && session('levelid') != 3) {
                return redirect('/home')->with('error', 'Unauthorized');
            }

            // Ambil hanya tanggal dari order yang Paid atau delivered
            $tanggalPemasukan = DB::table('payment')
            ->select(DB::raw('DATE(paymentdate) as tanggal'))
            ->groupBy(DB::raw('DATE(paymentdate)'))
            ->pluck('tanggal')
            ->toArray();

            $tanggalSemua = collect($tanggalPemasukan)
                ->unique()
                ->sort()
                ->values();

            // Filter rentang tanggal bila diisi
            if ($request->filled('date_from') && $request->filled('date_to')) {
                $tanggalSemua = $tanggalSemua->filter(fn($tgl) =>
                    $tgl >= $request->date_from && $tgl <= $request->date_to
                );
            } elseif ($request->filled('date_from')) {
                $tanggalSemua = $tanggalSemua->filter(fn($tgl) => $tgl >= $request->date_from);
            } elseif ($request->filled('date_to')) {
                $tanggalSemua = $tanggalSemua->filter(fn($tgl) => $tgl <= $request->date_to);
            }

            $sort = $request->input('sort', 'desc');
            $tanggalSemua = $sort === 'asc'
                ? $tanggalSemua->sort()->values()
                : $tanggalSemua->sortDesc()->values();
            echo view('header');
            echo view('daily', [
                'tanggalSemua' => $tanggalSemua,
                'sort' => $sort,
                'date_from' => $request->input('date_from'),
                'date_to' => $request->input('date_to'),
            ]);
            echo view('footer',compact('sys'));
        } else {
            return redirect('/login');
        }
    }
 
    public function dailyreport(Request $request){
        if (!auth()->user()->can('access report') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $carbonTanggal = \Carbon\Carbon::parse($tanggal);
        $hariDalamBulan = $carbonTanggal->daysInMonth;
        $hariKe = $carbonTanggal->day;
        $isAkhirBulan = $hariKe == $hariDalamBulan;

        $detailMenu = DB::table('detail')
            ->join('order', 'detail.orderid', '=', 'order.orderid')
            ->join('payment', 'payment.orderid', '=', 'order.orderid')  // ← FIX
            ->leftJoin('menu', 'detail.menuid', '=', 'menu.menuid')
            ->leftJoin('promotion', 'detail.promotionid', '=', 'promotion.promotionid')
            ->select(
                DB::raw("COALESCE(promotion.promotionname, menu.menuname) as menuname"),
                DB::raw('SUM(detail.orderpcs) as totalpcs'),
                DB::raw('SUM(
                    CASE 
                        WHEN detail.promotionid IS NOT NULL THEN promotion.prices * detail.orderpcs
                        ELSE menu.price * detail.orderpcs
                    END
                ) as totaltotal')
            )
            ->whereDate('payment.paymentdate', $tanggal)
            ->groupBy(DB::raw("COALESCE(promotion.promotionname, menu.menuname)"))
            ->get();

        $pemasukan = $detailMenu->sum('totaltotal');

        // expense
        $expenseBulanan = DB::table('expense')->get();

        $detailPengeluaran = $expenseBulanan->map(function ($item) use ($hariDalamBulan, $isAkhirBulan, $tanggal) {
            $total = $isAkhirBulan
                ? $item->total
                : round($item->total / $hariDalamBulan);

            return (object)[
                'expensename' => $item->expensename,
                'date' => $tanggal,
                'total' => $total
            ];
        });

        $pengeluaran = $detailPengeluaran->sum('total');
        $laba = $pemasukan - $pengeluaran;

        $sys = DB::table('system')->first();

        return view('dailyreport', compact(
            'tanggal',
            'pemasukan',
            'pengeluaran',
            'laba',
            'detailMenu',
            'detailPengeluaran',
            'sys'
        ));
    }



    public function pdfdaily(Request $request){
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $carbon = \Carbon\Carbon::parse($tanggal);
        $hariDalamBulan = $carbon->daysInMonth;

        $detailMenu = DB::table('detail')
            ->join('menu', 'detail.menuid', '=', 'menu.menuid')
            ->join('order', 'detail.orderid', '=', 'order.orderid')
            ->select(
                'menu.menuname',
                DB::raw('SUM(detail.orderpcs) as totalpcs'),
                DB::raw('SUM(detail.totalprice) as totaltotal')
            )
            ->whereDate('order.orderdate', $tanggal)
            ->where('order.status', 'finished')
            ->groupBy('menu.menuname')
            ->get();

        $pemasukan = $detailMenu->sum('totaltotal');

        $expenseBulanan = DB::table('expense')->get();
        $detailPengeluaran = $expenseBulanan->map(function ($item) use ($hariDalamBulan, $tanggal) {
            return (object)[
                'expensename' => $item->expensename,
                'date' => $tanggal,
                'total' => round($item->total / $hariDalamBulan)
            ];
        });

        $pengeluaran = $detailPengeluaran->sum('total');
        $laba = $pemasukan - $pengeluaran;

        $sys = DB::table('system')->first();

        $html = view('dailyreport', compact(
            'tanggal',
            'pemasukan',
            'pengeluaran',
            'laba',
            'detailMenu',
            'detailPengeluaran',
            'sys'
        ))->render();

        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('HappyDining');
        $pdf->SetAuthor('HappyDining');
        $pdf->SetTitle('Daily Report - ' . $tanggal);
        $pdf->SetMargins(10, 10, 10);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Daily_Report_' . $tanggal . '.pdf', 'I');
    }

    public function exceldaily(Request $request){
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $carbon = \Carbon\Carbon::parse($tanggal);
        $hariDalamBulan = $carbon->daysInMonth;

        $detailMenu = DB::table('detail')
            ->join('menu', 'detail.menuid', '=', 'menu.menuid')
            ->join('order', 'detail.orderid', '=', 'order.orderid')
            ->select(
                'menu.menuname',
                DB::raw('SUM(detail.orderpcs) as totalpcs'),
                DB::raw('SUM(detail.totalprice) as totaltotal')
            )
            ->whereDate('order.orderdate', $tanggal)
            ->where('order.status', 'finished')
            ->groupBy('menu.menuname')
            ->get();

        $pemasukan = $detailMenu->sum('totaltotal');

        $expenseBulanan = DB::table('expense')->get();
        $detailPengeluaran = $expenseBulanan->map(function ($item) use ($hariDalamBulan, $tanggal) {
            return (object)[
                'expensename' => $item->expensename,
                'date' => $tanggal,
                'total' => round($item->total / $hariDalamBulan)
            ];
        });

        $pengeluaran = $detailPengeluaran->sum('total');
        $laba = $pemasukan - $pengeluaran;

        $data = [
            ['Daily Report - ' . $carbon->format('d M Y')],
            [],
            ['Total Income:', 'Rp ' . number_format($pemasukan, 0, ',', '.')],
            ['Total Expenses:', 'Rp ' . number_format($pengeluaran, 0, ',', '.')],
            ['Net Profit:', 'Rp ' . number_format($laba, 0, ',', '.')],
            [],
            ['Menu Sold'],
            ['Menu', 'Quantity Sold', 'Total (Rp)'],
        ];

        foreach ($detailMenu as $item) {
            $data[] = [
                $item->menuname,
                $item->totalpcs,
                'Rp ' . number_format($item->totaltotal, 0, ',', '.')
            ];
        }

        $data[] = [];
        $data[] = ['Expense (Divided per Day)'];
        $data[] = ['Date', 'Expense Name', 'Daily Cost (Rp)'];

        foreach ($detailPengeluaran as $e) {
            $data[] = [
                $e->date,
                $e->expensename,
                'Rp ' . number_format($e->total, 0, ',', '.')
            ];
        }

        $data[] = [];
        $data[] = ['', '', 'Printed on: ' . date('d-m-Y H:i')];

        return Excel::download(new class($data) implements FromArray, WithStyles {
            private $data;
            public function __construct($data) { $this->data = $data; }

            public function array(): array { return $this->data; }

            public function styles(Worksheet $sheet)
            {
                $sheet->mergeCells('A1:C1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

                foreach (['A7', 'A15'] as $cell) {
                    $sheet->getStyle($cell)->getFont()->setBold(true)->setSize(12);
                }

                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle('A8:C'.$highestRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                foreach (range('A','C') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                return [];
            }
        }, 'Daily_Report_' . $tanggal . '.xlsx');
    }


public function courierOrders()
{
    if (!session('courierid') && session('levelid') != 3) {
        return redirect('login')
            ->with('error', 'Please login as courier!');
    }

    $orders = DB::table('order')
        ->whereNull('courierid')      // 🔥 BELUM ADA KURIR
        ->where('status', 'Pending') // 🔥 HANYA PENDING
        ->orderBy('orderdate', 'desc')
        ->paginate(10);

    $sys = DB::table('system')->first();

    echo view('header');
    echo view('menu',compact('sys'));
    echo view('courierorder', compact('orders', 'sys'));
}

public function acceptStatus(Request $request, $orderid)
{
    $courierId = session('courierid');

    if (!$courierId) {
        return redirect()->back()
            ->with('error', 'Please login as courier!');
    }

    // 🔴 Cek: courier memiliki maksimal 5 order aktif?
    $activeOrderCount = DB::table('order')
        ->where('courierid', $courierId)
        ->whereIn('status', ['pickup_assigned', 'on_delivery'])
        ->count();

    if ($activeOrderCount >= 5) {
        return redirect()->back()
            ->with('error', 'You can only have 5 active orders at a time! Finish your current orders first.');
    }

    $order = DB::table('order')
        ->where('orderid', $orderid)
        ->whereNull('courierid')
        ->where('status', 'Pending')
        ->first();

    if (!$order) {
        return redirect()->back()
            ->with('error', 'Order already taken by another courier!');
    }

    DB::table('order')
        ->where('orderid', $orderid)
        ->update([
            'courierid' => $courierId,
            'status'    => 'pickup_assigned'
        ]);

    $currentUser = \App\Models\User::find(session('userid'));
    if ($currentUser) {
        activity('order')
            ->causedBy($currentUser)
            ->withProperties([
                'ip' => $request->ip(),
                'order_id' => $orderid,
                'courier_userid' => $currentUser->userid,
                'courier_employerid' => $courierId,
                'old_status' => $order->status,
                'new_status' => 'pickup_assigned'
            ])
            ->log('Courier accepted order');
    }

    return redirect()->back()
        ->with('success', 'Order accepted successfully!');
}


public function myOrders()
{
    $courierId = session('courierid');

    if (!$courierId && session('levelid') != 3) {
        return redirect('login')
            ->with('error', 'Please login as courier!');
    }

    $orders = DB::table('order')
        ->where('courierid', $courierId) // 🔒 HANYA ORDER MILIK COURIER INI
        ->whereIn('status', [
            'pickup_assigned',
            'on_delivery',
            'delivered'
        ])
        ->orderBy('orderdate', 'desc')
        ->paginate(10);

    $sys = DB::table('system')->first();

    echo view('header');
    echo view('menu',compact('sys'));
    echo view('myorder', compact('orders', 'sys'));
}


public function updateStatus(Request $request, $orderid)
{
    $courierId = session('courierid');

    if (!$courierId) {
        return redirect('login');
    }

    $request->validate([
        'status' => 'required|in:on_delivery,delivered'
    ]);

    $order = DB::table('order')
        ->where('orderid', $orderid)
        ->where('courierid', $courierId)
        ->first();

    if (!$order) {
        return redirect()->back()->with('error', 'Order not found!');
    }

    // 🔒 CEK URUTAN STATUS
    if ($order->status === 'pickup_assigned' && $request->status !== 'on_delivery') {
        return back()->with('error', 'Invalid status flow!');
    }

    if ($order->status === 'on_delivery' && $request->status !== 'delivered') {
        return back()->with('error', 'Invalid status flow!');
    }

    if ($order->status === 'delivered') {
        return back()->with('error', 'Order already completed!');
    }

    DB::table('order')
        ->where('orderid', $orderid)
        ->update([
            'status' => $request->status
        ]);

    $currentUser = \App\Models\User::find(session('userid'));
    if ($currentUser) {
        activity('order')
            ->causedBy($currentUser)
            ->withProperties([
                'ip' => $request->ip(),
                'order_id' => $orderid,
                'courier_userid' => $currentUser->userid,
                'courier_employerid' => $courierId,
                'old_status' => $order->status,
                'new_status' => $request->status
            ])
            ->log('Courier updated order status');
    }

    return redirect()->back()->with('success', 'Status updated!');
}

public function deliverOrder(Request $request, $orderid)
{
    $courierId = session('courierid');

    if (!$courierId) {
        return redirect('login');
    }

    $request->validate([
        'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $order = DB::table('order')
        ->where('orderid', $orderid)
        ->where('courierid', $courierId)
        ->where('status', 'on_delivery')
        ->first();

    if (!$order) {
        return redirect()->back()->with('error', 'Invalid order!');
    }

    // 📸 simpan foto
    $path = $request->file('photo')->store('delivery_proof', 'public');

    DB::table('order')
        ->where('orderid', $orderid)
        ->update([
            'status'       => 'delivered',
            'proof_photo'  => $path,
            'delivered_at' => now()
        ]);

    $currentUser = \App\Models\User::find(session('userid'));
    if ($currentUser) {
        Activity::create([
            'log_name' => 'order',
            'description' => 'Courier delivered order',
            'causer_type' => get_class($currentUser),
            'causer_id' => $currentUser->userid,
            'properties' => [
                'ip' => $request->ip(),
                'order_id' => $orderid,
                'courier_userid' => $currentUser->userid,
                'courier_employerid' => $courierId,
                'old_status' => $order->status,
                'new_status' => 'delivered',
                'proof_photo' => $path
            ]
        ]);
    }

    return redirect()->back()
        ->with('success', 'Order delivered successfully!');
}


public function setting()
{
    if (!auth()->user()->can('access setting') && session('levelid') != 3) {
        return redirect('/home')->with('error', 'Unauthorized');
    }
    $sys = DB::table('system')->first();
    echo view ('header');
    echo view ('menu',compact('sys'));
    echo view('setting', compact('sys'));
}


    public function updatesetting(Request $request){
        if (!auth()->user()->can('access setting') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
 $old = DB::table('system')
        ->where('systemid', $request->systemid)
        ->first();

    // validasi
    $request->validate([
        'name' => 'required',
        'address' => 'required',
        'manager' => 'required',
        'contact' => 'required',
        'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
    ]);

    // upload logo jika ada
    if ($request->hasFile('logo')) {

        // hapus logo lama
        if ($old && $old->systemlogo) {
            Storage::delete('public/' . $old->systemlogo);
        }

        $fotoPath = $request->file('logo')->store('uploads', 'public');
    } else {
        $fotoPath = $old->systemlogo; // pakai logo lama
    }

    // data update
    $data = [
        'systemname'     => $request->name,
        'systemlogo'     => $fotoPath,
        'systemaddress'  => $request->address,
        'manager'        => $request->manager,
        'systemcontact'  => $request->contact,
    ];

    DB::table('system')
        ->where('systemid', $request->systemid)
        ->update($data);

    $currentUser = \App\Models\User::find(session('userid'));
    if ($currentUser) {
        $changedFields = [];
        if ($old && $old->systemname !== $request->name) {
            $changedFields[] = 'systemname';
        }
        if ($old && $old->systemaddress !== $request->address) {
            $changedFields[] = 'systemaddress';
        }
        if ($old && $old->manager !== $request->manager) {
            $changedFields[] = 'manager';
        }
        if ($old && $old->systemcontact !== $request->contact) {
            $changedFields[] = 'systemcontact';
        }
        if ($old && $old->systemlogo !== $fotoPath) {
            $changedFields[] = 'systemlogo';
        }

        $description = 'System settings updated';
        if ($changedFields) {
            $description .= ': ' . implode(', ', $changedFields);
        }

        Activity::create([
            'log_name' => 'system',
            'description' => $description,
            'causer_type' => get_class($currentUser),
            'causer_id' => $currentUser->userid,
            'properties' => [
                'ip' => $request->ip(),
                'changed_fields' => $changedFields,
                'old_systemname' => $old->systemname ?? null,
                'new_systemname' => $request->name,
                'old_systemaddress' => $old->systemaddress ?? null,
                'new_systemaddress' => $request->address,
                'old_manager' => $old->manager ?? null,
                'new_manager' => $request->manager,
                'old_systemcontact' => $old->systemcontact ?? null,
                'new_systemcontact' => $request->contact,
                'old_systemlogo' => $old->systemlogo ?? null,
                'new_systemlogo' => $fotoPath
            ]
        ]);
    }

    return redirect('/setting')->with('success','Setting berhasil diupdate');
    }

    public function restore(Request $request){
        if (!auth()->user()->can('access restore') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $sys = DB::table('system')->first();

        $type = $request->query('type', 'menu');
        $deletedMenus = [];
        $deletedPromotions = [];
        $deletedUsers = [];
        $historyLogs = [];

        if ($type == 'menu') {
            $deletedMenus = Menu::onlyTrashed()
                ->leftJoin('user', 'menu.deleted_by', '=', 'user.userid')
                ->select('menu.*', 'user.username as deleter_name')
                ->orderBy('menu.deleted_at', 'desc')
                ->get();
        } elseif ($type == 'promotion') {
            $deletedPromotions = DB::table('promotion')
                ->leftJoin('user', 'promotion.deleted_by', '=', 'user.userid')
                ->whereNotNull('promotion.deleted_at')
                ->select(
                    'promotion.promotionname',
                    'user.username as deleter_name',
                    DB::raw('MIN(promotion.created_at) as created_at'),
                    DB::raw('MAX(promotion.updated_at) as updated_at'),
                    DB::raw('MAX(promotion.deleted_at) as deleted_at')
                )
                ->groupBy('promotion.promotionname', 'user.username')
                ->orderBy(DB::raw('MAX(promotion.deleted_at)'), 'desc')
                ->get();
        } elseif ($type == 'user') {
            $deletedUsers = \App\Models\User::onlyTrashed()
                ->orderBy('deleted_at', 'desc')
                ->get();
        } elseif ($type == 'history') {
            $historyLogs = Activity::where('log_name', 'permanent_delete')
                ->with('causer')
                ->latest()
                ->get();
        }

        echo view('header');
        echo view('menu',compact('sys'));
        echo view('restore', compact('deletedMenus', 'deletedPromotions', 'deletedUsers', 'historyLogs', 'type'));
        echo view('footer', compact('sys'));
    }

    public function restoreUser($id){
        if (!auth()->user()->can('access restore') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $user = \App\Models\User::onlyTrashed()->find($id);

        if ($user) {
            $user->restore();
        }

        return redirect('/restore?type=user');
    }

    public function forceDeleteUser($id){
        if (!auth()->user()->can('access restore') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $user = \App\Models\User::onlyTrashed()->find($id);

        if ($user) {
            // Log permanent deletion
            $currentUser = Auth::user();
            Activity::create([
                'log_name' => 'permanent_delete',
                'description' => 'User permanently deleted: ' . $user->username,
                'causer_type' => $currentUser ? get_class($currentUser) : null,
                'causer_id' => $currentUser ? $currentUser->userid : null,
                'properties' => [
                    'type' => 'user',
                    'data' => $user->toArray(),
                    'deleted_by_user' => $currentUser ? $currentUser->username : 'Unknown'
                ]
            ]);

            // Also delete related buyer and employer data if needed for permanent deletion
            // For now, we just force delete the user
            $user->forceDelete();
            
            // Clean up related tables (optional, but consistent with original deleteuser)
            $apple = new Table();
            $w = array('userid' => $id);
            $apple->remove('buyer', $w);
            $apple->remove('employer', $w);
        }

        return redirect('/restore?type=user');
    }

    public function restoreMenu($id){
        if (!auth()->user()->can('access restore') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $menu = Menu::onlyTrashed()->find($id);

        if ($menu) {
            $menu->restore();
        }

        return redirect('/restore');
    }

    public function forceDeleteMenu($id){
        if (!auth()->user()->can('access restore') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        $menu = Menu::onlyTrashed()->find($id);

        if ($menu) {
            // Log permanent deletion
            $currentUser = Auth::user();
            Activity::create([
                'log_name' => 'permanent_delete',
                'description' => 'Menu permanently deleted: ' . $menu->menuname,
                'causer_type' => $currentUser ? get_class($currentUser) : null,
                'causer_id' => $currentUser ? $currentUser->userid : null,
                'properties' => [
                    'type' => 'menu',
                    'data' => $menu->toArray(),
                    'deleted_by_user' => $currentUser ? $currentUser->username : 'Unknown'
                ]
            ]);

            $menu->forceDelete();
        }

        return redirect('/restore');
    }

    public function restorePromotion($name){
        if (!auth()->user()->can('access restore') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
        DB::table('promotion')
            ->where('promotionname', $name)
            ->whereNotNull('deleted_at')
            ->update(['deleted_at' => null]);

        return redirect('/restore');
    }

    public function forceDeletePromotion($name){
        if (!auth()->user()->can('access restore') && session('levelid') != 3) {
            return redirect('/home')->with('error', 'Unauthorized');
        }

        // Fetch data before delete
        $promos = DB::table('promotion')
            ->where('promotionname', $name)
            ->whereNotNull('deleted_at')
            ->get();

        if ($promos->count() > 0) {
            $currentUser = Auth::user();
            Activity::create([
                'log_name' => 'permanent_delete',
                'description' => 'Promotion permanently deleted: ' . $name,
                'causer_type' => $currentUser ? get_class($currentUser) : null,
                'causer_id' => $currentUser ? $currentUser->userid : null,
                'properties' => [
                    'type' => 'promotion',
                    'data' => $promos->toArray(),
                    'deleted_by_user' => $currentUser ? $currentUser->username : 'Unknown'
                ]
            ]);

            DB::table('promotion')
                ->where('promotionname', $name)
                ->whereNotNull('deleted_at')
                ->delete();
        }

        return redirect('/restore');
    }

    public function activity(){
        if (!auth()->check() || (!auth()->user()->can('access activity logs') && session('levelid') != 3)) {
            abort(403, 'Unauthorized.');
        }

        // Get activity logs with user information
        $query = Activity::with('causer')
            ->orderBy('created_at', 'desc');

        // Check if user is Super Admin (roleid 8)
        $user = auth()->user();
        $isSuperAdmin = false;
        
        // Check Employer roleid
        $employer = DB::table('employer')->where('userid', $user->userid)->first();
        if ($employer && $employer->roleid == 8) {
            $isSuperAdmin = true;
        }
        
        // Fallback: Check levelid 3 or username superadmin
        if (!$isSuperAdmin && (session('levelid') == 3 || $user->username == 'superadmin')) {
            $isSuperAdmin = true;
        }

        // Filter: Admin cannot see Superadmin logs
        if (!$isSuperAdmin) {
             $query->whereDoesntHave('causer', function ($q) {
                 $q->where(function($sub) {
                     // Filter by Employer roleid 8
                     $sub->whereHas('employer', function($e) {
                         $e->where('roleid', 8);
                     });
                     
                     // Filter by levelid 3
                     $sub->orWhere('levelid', 3);
                     
                     // Filter by username 'superadmin'
                     $sub->orWhere('username', 'superadmin');
                 });
             });
        }

        $activities = $query->paginate(20);

        // Process activities to extract location and format data
        $activities->getCollection()->transform(function ($activity) {
            $properties = $activity->properties instanceof \Illuminate\Support\Collection 
                ? $activity->properties 
                : collect($activity->properties ?? []);

            $activity->ip_address = $properties->get('ip', 'N/A');
            
            // Extract location details
            $activity->location = $properties->get('location', 'Unknown');
            $activity->lat = $properties->get('lat');
            $activity->long = $properties->get('long');
            
            // Get username priority: properties['username'] > causer->username > 'System'
            $username = $properties->get('username');
            if (empty($username) && $activity->causer) {
                $username = $activity->causer->username;
            }
            $activity->username = $username ?? 'System';

            // Get Role Name from Employer -> Role table
            $roleName = '-';
            if ($activity->causer) {
                $roleId = null;
                
                // 1. Check Employer table first (User request priority)
                $employer = DB::table('employer')->where('userid', $activity->causer->userid)->first();
                if ($employer) {
                    $roleId = $employer->roleid;
                }
                
                // 2. Fallback to User table roleid
                if (!$roleId && !empty($activity->causer->roleid)) {
                    $roleId = $activity->causer->roleid;
                }

                if ($roleId) {
                    $role = DB::table('role')->where('roleid', $roleId)->first();
                    if ($role) {
                        $roleName = $role->rolename;
                    }
                }
            }
            $activity->user_role = $roleName;

            return $activity;
        });

        $sys = DB::table('system')->first();
        echo view('header');
        echo view('menu', compact('sys'));
        echo view('activitylog', compact('activities', 'sys'));
        echo view('footer', compact('sys'));
    }



}



