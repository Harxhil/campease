<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\VendorApplication;
use App\Models\College;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ChatController extends Controller
{
    public function getMessages($userId)
    {
        $currentUserId = Auth::id();
        $messages = ChatMessage::getConversation($currentUserId, $userId);
        
        // Mark messages as read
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
            'message' => 'nullable|string',
            'image' => 'nullable|image|max:5120', // Max 5MB
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }

        if (!$request->message && !$imagePath) {
            return response()->json(['success' => false, 'message' => 'Message or image required']);
        }

        $message = ChatMessage::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'attachment' => $imagePath,
            'is_read' => false,
        ]);

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function getConversations()
    {
        $userId = Auth::id();
        $college = College::where('admin_user_id', $userId)->first();

        if (!$college) return response()->json(['success' => false, 'conversations' => []]);

        // 1. Get Approved Vendors
        $approvedApps = VendorApplication::whereHas('event', function($q) use ($college) {
                $q->where('college_id', $college->id);
            })
            ->where('status', 'approved')
            ->with(['vendor.vendorProfile'])
            ->get();

        // 2. Format Vendors & Check Online Status
        $vendors = $approvedApps->map(function($app) {
            if ($app->vendor) {
                // Check Online Status (Active in last 5 mins)
                $isOnline = false;
                if ($app->vendor->last_seen_at) {
                    // Ensure we parse it as a Carbon instance
                    $lastSeen = Carbon::parse($app->vendor->last_seen_at);
                    $isOnline = $lastSeen->diffInMinutes(now()) < 5;
                }

                return [
                    'id' => $app->vendor->id,
                    'name' => $app->vendor->name,
                    'business' => $app->vendor->vendorProfile->business_name ?? 'Vendor',
                    'is_online' => $isOnline
                ];
            }
            return null;
        })->filter()->unique('id');

        // 3. Attach Messages
        $conversations = $vendors->map(function($vendor) use ($userId) {
            $lastMessage = ChatMessage::where(function($q) use ($userId, $vendor) {
                $q->where('sender_id', $userId)->where('receiver_id', $vendor['id']);
            })->orWhere(function($q) use ($userId, $vendor) {
                $q->where('sender_id', $vendor['id'])->where('receiver_id', $userId);
            })->latest()->first();

            $unreadCount = ChatMessage::where('sender_id', $vendor['id'])
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->count();

            return [
                'user' => $vendor,
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount
            ];
        })->sortByDesc(function($conv) {
            return $conv['last_message'] ? $conv['last_message']->created_at : '0000-00-00';
        })->values();

        return response()->json(['success' => true, 'conversations' => $conversations]);
    }
}