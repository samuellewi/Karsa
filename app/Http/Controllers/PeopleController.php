<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Connection;

class PeopleController extends Controller
{
    // Display Incoming Connection Requests
    public function incomingRequests()
    {
        $incomingRequests = auth()->user()
            ->receivedConnections()
            ->where('status', 'pending')
            ->with('sender:id,name,major,bio,avatar,interests')
            ->latest()
            ->get();

        return view('components.connection-requests', compact('incomingRequests'));
    }

    // Display People Page
    public function index()
    {
        // Get All Accepted Connections
        $connections = Connection::with([
                'sender:id,name,major,avatar',
                'receiver:id,name,major,avatar',
            ])
            ->where('status', 'accepted')
            ->where(function ($query) {
                $query->where('sender_id', auth()->id())
                    ->orWhere('receiver_id', auth()->id());
            })
            ->latest()
            ->get()
            ->map(function ($connection) {
                // Get the Other User in the Connection
                return $connection->sender_id == auth()->id()
                    ? $connection->receiver
                    : $connection->sender;
            })
            ->filter()
            ->unique('id')
            ->values();

        // Get Connected User IDs
        $connectedIds = $connections->pluck('id')->all();

        // Get Students Who Are Not Connected Yet
        $people = User::query()
            ->where('id', '!=', auth()->id())
            ->whereNotIn('id', $connectedIds)
            ->select([
                'id',
                'name',
                'major',
                'bio',
                'avatar',
                'interests',
            ])
            ->latest()
            ->get();

        // Get Incoming Pending Requests
        $incomingRequests = auth()->user()
            ->receivedConnections()
            ->where('status', 'pending')
            ->with('sender:id,name,major,avatar')
            ->latest()
            ->get();

        return view('page.people', compact(
            'people',
            'connections',
            'incomingRequests'
        ));
    }

    // Send Team Up Request
    public function sendRequest($id)
    {
        $sender = auth()->user();
        $receiver = User::findOrFail($id);

        // Prevent Sending Request to Yourself
        if ($sender->id === $receiver->id) {
            return redirect()
                ->route('people')
                ->with('error', 'You cannot connect with yourself.');
        }

        // Check Existing Outgoing Request
        $existingRequest = $sender->sentConnections()
            ->where('receiver_id', $receiver->id)
            ->first();

        if ($existingRequest) {

            // Already Connected
            if ($existingRequest->status === 'accepted') {
                return redirect()
                    ->route('people')
                    ->with('error', 'You are already connected.');
            }

            // Request Is Still Pending
            if ($existingRequest->status === 'pending') {
                return redirect()
                    ->route('people')
                    ->with('error', 'Request already sent.');
            }

            // Resend Rejected Request
            if ($existingRequest->status === 'rejected') {
                $existingRequest->update([
                    'status' => 'pending',
                ]);

                return redirect()
                    ->route('people')
                    ->with('success', 'Team Up request sent successfully!');
            }
        }

        // Check Incoming Request from Receiver
        $incomingRequest = $receiver->sentConnections()
            ->where('receiver_id', $sender->id)
            ->first();

        if ($incomingRequest) {

            // Already Connected
            if ($incomingRequest->status === 'accepted') {
                return redirect()
                    ->route('people')
                    ->with('error', 'You are already connected.');
            }

            // Receiver Has Already Sent a Request
            if ($incomingRequest->status === 'pending') {
                return redirect()
                    ->route('people')
                    ->with('error', 'This user has already sent you a request. Please review it.');
            }
        }

        // Create New Connection Request
        $sender->sentConnections()->create([
            'receiver_id' => $receiver->id,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('people')
            ->with('success', 'Team Up request sent successfully!');
    }

    // Accept Incoming Connection Request
    public function acceptRequest($id)
    {
        $connection = Connection::where('id', $id)
            ->where('receiver_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if (!$connection) {
            return redirect()
                ->route('people.requests')
                ->with('error', 'Request not found or already processed.');
        }

        // Update Request Status
        $connection->update([
            'status' => 'accepted',
        ]);

        return redirect()
            ->route('people.requests')
            ->with('success', 'Connection request accepted successfully!');
    }

    // Reject Incoming Connection Request
    public function rejectRequest($id)
    {
        $connection = Connection::where('id', $id)
            ->where('receiver_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if (!$connection) {
            return redirect()
                ->route('people.requests')
                ->with('error', 'Request not found or already processed.');
        }

        // Update Request Status
        $connection->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('people.requests')
            ->with('success', 'Connection request rejected.');
    }
}
