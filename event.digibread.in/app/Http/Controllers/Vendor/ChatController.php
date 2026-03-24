<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\VendorApplication;
use App\Models\User; // Add this if needed for fallback
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ChatController extends Controller
{
    public function getMessages($userId)
    {
        $currentUserId = Auth::id();
        $messages = ChatMessage::getConversation($currentUserId, $userId);
        
        // Mark incoming messages as read
        ChatMessage::where('sender_id', $userId)
            ->where('receiver_id', $currentUserId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return response()->json(['success' => true, 'messages' => $messages]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required',
            'message' => 'nullable|string', // Nullable because image might be sent alone
            'image' => 'nullable|image|max:5120', // Max 5MB
        ]);

        // 1. Handle Image Upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }

        // 2. Prevent empty messages (must have text OR image)
        if (!$request->message && !$imagePath) {
            return response()->json(['success' => false, 'message' => 'Message or image required']);
        }

        // 3. Create Message
        $message = ChatMessage::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'attachment' => $imagePath, // Save the path
            'is_read' => false,
        ]);

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function getConversations()
    {
        $vendorId = Auth::id();
        
        // 1. Get Approved Applications (To find connected Colleges)
        $approvedApps = VendorApplication::where('vendor_id', $vendorId)
            ->where('status', 'approved')
            ->with(['event.college'])
            ->get();

        // 2. Extract Unique College Admins
        $collegeAdmins = $approvedApps->map(function($app) {
            if($app->event && $app->event->college) {
                
                // Find the Admin User for that College
                $adminId = $app->event->college->admin_user_id;
                $adminUser = User::find($adminId); // Fetch user to check 'last_seen_at'

                // --- ONLINE STATUS CHECK (45 Seconds) ---
                $isOnline = false;
                if ($adminUser && $adminUser->last_seen_at) {
                    $isOnline = Carbon::parse($adminUser->last_seen_at)->diffInSeconds(now()) < 45;
                }
                // ----------------------------------------

                return [
                    'id' => $adminId,
                    'name' => $app->event->college->name . ' Admin',
                    'event_name' => $app->event->name,
                    'is_online' => $isOnline
                ];
            }
            return null;
        })->filter()->unique('id');

        // 3. Attach Last Message & Unread Count
        $conversations = $collegeAdmins->map(function($admin) use ($vendorId) {
            $lastMessage = ChatMessage::where(function($q) use ($vendorId, $admin) {
                $q->where('sender_id', $vendorId)->where('receiver_id', $admin['id']);
            })->orWhere(function($q) use ($vendorId, $admin) {
                $q->where('sender_id', $admin['id'])->where('receiver_id', $vendorId);
            })->latest()->first();

            $unreadCount = ChatMessage::where('sender_id', $admin['id'])
                ->where('receiver_id', $vendorId)
                ->where('is_read', false)
                ->count();

            return [
                'user' => $admin, // KEY: The frontend expects 'user' object
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount
            ];
        })->sortByDesc(function($conv) {
            return $conv['last_message'] ? $conv['last_message']->created_at : '0000-00-00';
        })->values();

        return response()->json(['success' => true, 'conversations' => $conversations]);
    }
}