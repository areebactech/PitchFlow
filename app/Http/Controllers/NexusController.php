<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class NexusController extends Controller 
{
    public function register(Request $request)
    {
        $request->validate([
            'registration_fullname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:entrepreneur,investor',
        ]);

        DB::table('users')->insert([
            'name' => $request->registration_fullname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/portal-auth')->with('success', 'Account created! Please login.');
    }

    public function dashboard() {
        if (!Session::has('user_id')) {
            return redirect('/portal-auth')->with('error', 'Login zaroori hai!');
        }

        $pitches = DB::table('pitches')->latest()->get();
        
        $watchlist_ids = [];
        if (Session::get('user_role') === 'investor') {
            $watchlist_ids = DB::table('watchlist')
                ->where('user_id', Session::get('user_id'))
                ->pluck('pitch_id')
                ->toArray();
        }

        // Calculate real stats
        $totalCapital = DB::table('pitches')->sum('funding_required');
        $activeInvestors = DB::table('users')->where('role', 'investor')->count();
        $activeEntrepreneurs = DB::table('users')->where('role', 'entrepreneur')->count();
        $activeMemorandums = count($pitches);
        
        return view('dashboard', compact('pitches', 'watchlist_ids', 'totalCapital', 'activeInvestors', 'activeEntrepreneurs', 'activeMemorandums'));
    }

    // Handle Login
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = DB::table('users')->where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('user_id', $user->id);
            Session::put('user_name', $user->name);

            $role = $user->role ?? ($user->account_type ?? 'entrepreneur');
            Session::put('user_role', $role);

            // Handle Remember Me
            if ($request->has('remember')) {
                $token = Str::random(60);
                DB::table('users')->where('id', $user->id)->update([
                    'remember_token' => $token,
                ]);
                Cookie::queue('remember_web_pitchflow', $token, 525600); // 1 year
            }

            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid Credentials')->withInput($request->only('email'));
    }

    public function createPitch() {
        if (!Session::has('user_id') || Session::get('user_role') !== 'entrepreneur') {
            return redirect('/portal-auth')->with('error', 'Unauthorized action.');
        }
        return view('create-pitch');
    }

    public function storePitch(Request $request) {
        if (!Session::has('user_id') || Session::get('user_role') !== 'entrepreneur') {
            return back()->with('error', 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'funding_required' => 'required|numeric|min:0',
            'target_valuation' => 'required|numeric|min:0',
            'description' => 'required|string',
            'highlight1' => 'nullable|string|max:255',
            'highlight2' => 'nullable|string|max:255',
            'highlight3' => 'nullable|string|max:255',
            'use_of_funds' => 'nullable|string',
            'website_url' => 'nullable|url|max:255',
        ]);

        $highlights = [];
        if ($request->highlight1) $highlights[] = $request->highlight1;
        if ($request->highlight2) $highlights[] = $request->highlight2;
        if ($request->highlight3) $highlights[] = $request->highlight3;

        DB::table('pitches')->insert([
            'user_id'          => Session::get('user_id'),
            'user_name'        => Session::get('user_name'),
            'title'            => $request->title,
            'industry'         => $request->industry,
            'funding_required' => $request->funding_required,
            'target_valuation' => $request->target_valuation,
            'description'      => $request->description,
            'key_highlights'   => json_encode($highlights),
            'use_of_funds'     => $request->use_of_funds,
            'website_url'      => $request->website_url,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return redirect('/dashboard')->with('success', 'Deal deployed successfully to network!');
    }

    public function showPitch($id) {
        if (!Session::has('user_id')) {
            return redirect('/portal-auth')->with('error', 'Login required.');
        }

        $pitch = DB::table('pitches')->where('id', $id)->first();
        if (!$pitch) {
            abort(404);
        }

        $is_saved = false;
        if (Session::get('user_role') === 'investor') {
            $is_saved = DB::table('watchlist')
                ->where('user_id', Session::get('user_id'))
                ->where('pitch_id', $id)
                ->exists();
        }

        // Find entrepreneur user id from pitch
        $pitchOwnerId = $pitch->user_id;

        return view('pitch-detail', compact('pitch', 'is_saved', 'pitchOwnerId'));
    }

    public function toggleWatchlist(Request $request, $id) {
        if (!Session::has('user_id') || Session::get('user_role') !== 'investor') {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            return back()->with('error', 'Unauthorized action.');
        }

        $userId = Session::get('user_id');
        $exists = DB::table('watchlist')
            ->where('user_id', $userId)
            ->where('pitch_id', $id)
            ->first();

        if ($exists) {
            DB::table('watchlist')
                ->where('user_id', $userId)
                ->where('pitch_id', $id)
                ->delete();
            $status = 'removed';
            $message = 'Removed from watchlist.';
        } else {
            DB::table('watchlist')->insert([
                'user_id'    => $userId,
                'pitch_id'   => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $status = 'added';
            $message = 'Added to watchlist.';
        }

        if ($request->expectsJson()) {
            // Build updated watchlist for sidebar
            $watchlist = DB::table('watchlist')
                ->join('pitches', 'watchlist.pitch_id', '=', 'pitches.id')
                ->where('watchlist.user_id', $userId)
                ->select('pitches.id', 'pitches.title', 'pitches.industry')
                ->get();
            return response()->json([
                'status'    => $status,
                'message'   => $message,
                'watchlist' => $watchlist,
            ]);
        }

        return back()->with('success', $message);
    }

    public function logout() {
        if (Session::has('user_id')) {
            $userId = Session::get('user_id');
            DB::table('users')->where('id', $userId)->update([
                'remember_token' => null,
            ]);
        }

        Session::flush();
        Cookie::queue(Cookie::forget('remember_web_pitchflow'));
        return redirect('/');
    }

    // ─── Chat Endpoints ──────────────────────────────────────────────────

    /**
     * Return list of conversations for the current user.
     * Each conversation is scoped to a pitch+other_user pair.
     */
    public function getConversations() {
        if (!Session::has('user_id')) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userId = Session::get('user_id');

        $conversations = DB::table('messages')
            ->where(function($q) use ($userId) {
                $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
            })
            ->select(
                'pitch_id',
                DB::raw("CASE WHEN sender_id = $userId THEN receiver_id ELSE sender_id END as other_user_id"),
                DB::raw('MAX(id) as last_message_id'),
                DB::raw("SUM(CASE WHEN receiver_id = $userId AND is_read = 0 THEN 1 ELSE 0 END) as unread_count")
            )
            ->groupBy('pitch_id', DB::raw("CASE WHEN sender_id = $userId THEN receiver_id ELSE sender_id END"))
            ->get();

        // Enrich with pitch title and other user's name
        $result = [];
        foreach ($conversations as $conv) {
            $pitch = DB::table('pitches')->where('id', $conv->pitch_id)->first();
            $otherUser = DB::table('users')->where('id', $conv->other_user_id)->first();
            $lastMsg = DB::table('messages')->where('id', $conv->last_message_id)->first();
            $result[] = [
                'pitch_id'       => $conv->pitch_id,
                'pitch_title'    => $pitch ? $pitch->title : 'Unknown',
                'other_user_id'  => $conv->other_user_id,
                'other_user_name'=> $otherUser ? $otherUser->name : 'Unknown',
                'other_user_role'=> $otherUser ? $otherUser->role : '',
                'unread_count'   => (int) $conv->unread_count,
                'last_message'   => $lastMsg ? $lastMsg->message : '',
                'last_at'        => $lastMsg ? $lastMsg->created_at : null,
            ];
        }

        return response()->json($result);
    }

    /**
     * Return messages between current user and another user for a specific pitch.
     */
    public function getMessages($pitchId, $otherUserId) {
        if (!Session::has('user_id')) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userId = Session::get('user_id');

        $messages = DB::table('messages')
            ->where('pitch_id', $pitchId)
            ->where(function($q) use ($userId, $otherUserId) {
                $q->where(function($inner) use ($userId, $otherUserId) {
                    $inner->where('sender_id', $userId)->where('receiver_id', $otherUserId);
                })->orWhere(function($inner) use ($userId, $otherUserId) {
                    $inner->where('sender_id', $otherUserId)->where('receiver_id', $userId);
                });
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages sent to current user as read
        DB::table('messages')
            ->where('pitch_id', $pitchId)
            ->where('sender_id', $otherUserId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $formatted = $messages->map(function($msg) use ($userId) {
            return [
                'id'        => $msg->id,
                'message'   => $msg->message,
                'is_mine'   => $msg->sender_id == $userId,
                'created_at'=> $msg->created_at,
            ];
        });

        return response()->json($formatted);
    }

    /**
     * Send a message from current user to another user about a pitch.
     */
    public function sendMessage(Request $request) {
        if (!Session::has('user_id')) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'pitch_id'    => 'required|integer',
            'receiver_id' => 'required|integer',
            'message'     => 'required|string|max:2000',
        ]);

        $senderId = Session::get('user_id');

        // Verify the pitch and receiver exist
        $pitch = DB::table('pitches')->where('id', $request->pitch_id)->first();
        $receiver = DB::table('users')->where('id', $request->receiver_id)->first();

        if (!$pitch || !$receiver) {
            return response()->json(['error' => 'Invalid pitch or receiver'], 422);
        }

        $msgId = DB::table('messages')->insertGetId([
            'pitch_id'    => $request->pitch_id,
            'sender_id'   => $senderId,
            'receiver_id' => $request->receiver_id,
            'message'     => $request->message,
            'is_read'     => false,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return response()->json([
            'id'         => $msgId,
            'message'    => $request->message,
            'is_mine'    => true,
            'created_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Get total unread message count for current user.
     */
    public function getUnreadCount() {
        if (!Session::has('user_id')) {
            return response()->json(['count' => 0]);
        }

        $userId = Session::get('user_id');
        $count = DB::table('messages')
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Mark all messages in a conversation as read.
     */
    public function markRead(Request $request) {
        if (!Session::has('user_id')) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userId = Session::get('user_id');

        DB::table('messages')
            ->where('receiver_id', $userId)
            ->where('pitch_id', $request->pitch_id)
            ->where('sender_id', $request->other_user_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['ok' => true]);
    }
}