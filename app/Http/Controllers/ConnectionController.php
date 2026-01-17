<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Connection;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ConnectionController extends Controller
{
    /**
     * Display a listing of the user's connections.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get accepted connections
        $connections = $user->connections();
        
        // Get pending connection requests
        $pendingRequests = $user->receivedConnections()
            ->with('requester')
            ->where('status', 'pending')
            ->get();
        
        // Get sent connection requests
        $sentRequests = $user->sentConnections()
            ->with('receiver')
            ->where('status', 'pending')
            ->get();
        
        return view('connections.index', compact('connections', 'pendingRequests', 'sentRequests'));
    }
    
    /**
     * Send a connection request to another user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sendRequest(Request $request)
    {
        \Log::info('Connection request received', [
            'user_id' => Auth::id(),
            'request_data' => $request->all(),
            'headers' => $request->headers->all()
        ]);
        
        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required|exists:users,id',
            'message' => 'nullable|string|max:500',
        ]);
        
        if ($validator->fails()) {
            \Log::warning('Connection request validation failed', [
                'errors' => $validator->errors(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Invalid request',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $user = Auth::user();
        $receiverId = $request->input('receiver_id');
        
        // Check if user is trying to connect with themselves
        if ($user->id == $receiverId) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot send a connection request to yourself'
            ], 422);
        }
        
        // Check if connection already exists
        $existingConnection = Connection::where(function($query) use ($user, $receiverId) {
            $query->where('requester_id', $user->id)
                  ->where('receiver_id', $receiverId);
        })->orWhere(function($query) use ($user, $receiverId) {
            $query->where('requester_id', $receiverId)
                  ->where('receiver_id', $user->id);
        })->first();
        
        if ($existingConnection) {
            return response()->json([
                'success' => false,
                'message' => 'A connection request already exists between you and this user'
            ], 422);
        }
        
        // Create the connection request
        try {
            \Log::info('Creating connection request', [
                'requester_id' => $user->id,
                'receiver_id' => $receiverId,
                'message' => $request->input('message')
            ]);
            
            $connection = Connection::create([
                'requester_id' => $user->id,
                'receiver_id' => $receiverId,
                'message' => $request->input('message'),
                'status' => 'pending'
            ]);
            
            \Log::info('Connection created successfully', [
                'connection_id' => $connection->id,
                'requester_id' => $user->id,
                'receiver_id' => $receiverId
            ]);
            
            // Create notification for the receiver
            $receiver = User::find($receiverId);
            
            \Log::info('Creating notification for receiver', [
                'receiver_id' => $receiverId,
                'receiver_name' => $receiver->name
            ]);
            
            // Use the new notification method
            Notification::createConnectionRequest(
                $connection->id,
                $user->id,
                $receiverId,
                $user->name,
                $request->input('message')
            );
            
            \Log::info('Connection request completed successfully', [
                'connection_id' => $connection->id
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Connection request sent successfully! The user will be notified.',
                'connection' => $connection
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Connection request failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
                'receiver_id' => $receiverId
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send connection request: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Accept a connection request.
     *
     * @param  \App\Models\Connection  $connection
     * @return \Illuminate\Http\Response
     */
    public function acceptRequest(Connection $connection)
    {
        $user = Auth::user();
        
        // Check if the current user is the receiver of this connection request
        if ($connection->receiver_id != $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to accept this connection request'
            ], 403);
        }
        
        // Check if the connection is pending
        if ($connection->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'This connection request is not pending'
            ], 422);
        }
        
        try {
            $connection->update([
                'status' => 'accepted',
                'accepted_at' => now()
            ]);
            
            // Create notification for the requester using the new method
            Notification::createConnectionAccepted(
                $connection->id,
                $connection->requester_id,
                $user->id,
                $user->name
            );
            
            // Set a session flash message to trigger browser notification for the requester
            $notificationData = [
                'type' => 'connection_accepted',
                'title' => 'Connection Request Accepted',
                'message' => $user->name . ' accepted your connection request',
                'action_url' => route('connections.index'),
                'notification_id' => 'conn_accept_' . $connection->id . '_' . time(),
                'timestamp' => now()->timestamp
            ];
            
            // Store notification data in cache for the requester
            $cacheKey = 'connection_accepted_' . $connection->id . '_' . time();
            \Cache::put($cacheKey, $notificationData, now()->addMinutes(5));
            \Cache::put('latest_connection_accepted_' . $connection->requester_id, $cacheKey, now()->addMinutes(5));
            
            return response()->json([
                'success' => true,
                'message' => 'Connection request accepted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to accept connection request: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Reject a connection request.
     *
     * @param  \App\Models\Connection  $connection
     * @return \Illuminate\Http\Response
     */
    public function rejectRequest(Connection $connection)
    {
        $user = Auth::user();
        
        // Check if the current user is the receiver of this connection request
        if ($connection->receiver_id != $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to reject this connection request'
            ], 403);
        }
        
        // Check if the connection is pending
        if ($connection->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'This connection request is not pending'
            ], 422);
        }
        
        try {
            $connection->update([
                'status' => 'rejected',
                'rejected_at' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Connection request rejected successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject connection request: ' . $e->getMessage()
            ], 500);
        }
    }
}
